<?php

namespace App\Services;

use App\Contracts\TasteProfileProvider;
use App\Services\Recommendation\IngredientTagModelService;
use App\Services\Recommendation\OwnRecipeStats;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**

 * Elk ingrediënt krijgt een gewogen som van vijf componenten (samen 100 punten).
 * Per component worden er punten verdeeld, maximum, percentage en een leesbare reden,
 * die de UI toont. Alleen de smaakcomponent gebruikt machine learning,
 * de rest is gewone, controleerbare logica
 */
final class PrepScoreService
{
    private const int RELEVANCE = 30;
    private const int TASTE = 25;
    private const int INTERACTION = 20;
    private const int QUALITY = 15;
    private const int COMPLETENESS = 10;

    private const MAXIMA = [
        'Relevantie' => self::RELEVANCE,
        'Smaakprofiel' => self::TASTE,
        'Jouw recepten' => self::INTERACTION,
        'Productkwaliteit' => self::QUALITY,
        'Volledigheid' => self::COMPLETENESS,
    ];

    // Dieet werkt als filter op de smaakscore en telt nooit als smaakkenmerk
    private const DIETS = ['vegan', 'vegetarisch', 'vis', 'vlees'];

    public function __construct(
        private readonly TasteProfileProvider $tasteProfiles,
        private readonly IngredientTagModelService $tagModel,
        private readonly OwnRecipeStats $ownStats,
    ) {}

    /**
     * Berekent de score van de ingrediënten voor één account en sorteert ze aflopend.
     *
     * @param  Collection<int, array>  $ingredients  gemapte OFF-producten
     */
    public function rank(
        Collection $ingredients,
        string $query,
        string $accountId,
        ?array $tasteProfile = null,
    ): Collection {
        $profile = $this->tasteProfiles->forAccount($accountId, $tasteProfile);
        $own = $this->ownStats->forAccount($accountId);
        $usage = $own['usage'];

        // Het aandeel eigen recepten met een tag (0..1) vervangt het vaste profielgewicht 1.0, zodat gebruikers met andere recepten andere gewichten krijgen
        // De + behoudt de sleutels (ook numerieke tags als "6", die array_merge zou hernummeren)
        // bij dubbele tags wint het aandeel aan de linkerkant
        $tagWeights = array_filter(
                $own['tagShares'],
                fn (float $share, int|string $tag): bool => $this->isTasteTag((string) $tag),
                ARRAY_FILTER_USE_BOTH,
            ) + $this->tagWeights($profile['weights']);

        // Leeg als er geen model is of als er geen tags overlappen taste() valt dan terug op keywords
        // Eén aanroep voor alle producten, zodat het model de rijen in één keer voorspelt
        $affinity = $this->tagModel->affinities($ingredients, $tagWeights);

        return $ingredients
            ->map(function (array $item) use ($query, $profile, $usage, $tagWeights, $affinity) {
                $parts = [
                    'Relevantie' => $this->relevance($item, $query),
                    'Smaakprofiel' => $this->taste($item, $profile, $tagWeights, $affinity),
                    'Jouw recepten' => $this->interaction($item, $profile, $usage),
                    'Productkwaliteit' => $this->quality($item),
                    'Volledigheid' => $this->completeness($item),
                ];

                $item['prep_score'] = (int) round(array_sum(array_column($parts, 0)));
                $item['prep_score_tone'] = $this->tone($item['prep_score']);
                $item['prep_score_parts'] = $this->present($parts);

                return $item;
            })
            ->sortByDesc('prep_score')
            ->values();
    }

    // Hoe goed past de productnaam bij de zoekterm
    private function relevance(array $item, string $query): array
    {
        $name = Str::lower($item['name']);
        $q = Str::lower($query);

        return match (true) {
            $name === $q => [self::RELEVANCE, 'Naam komt exact overeen met je zoekterm'],
            str_starts_with($name, $q) => [self::RELEVANCE * 0.85, 'Naam begint met je zoekterm'],
            preg_match('/\b' . preg_quote($q, '/') . '/u', $name) === 1 => [self::RELEVANCE * 0.6, 'Zoekterm is een los woord in de naam'],
            str_contains($name, $q) => [self::RELEVANCE * 0.4, 'Zoekterm komt voor in de naam'],
            default => [self::RELEVANCE * 0.1, 'Alleen indirect gerelateerd'],
        };
    }

    /**
     * Basis is 0.5 (neutraal) of 0.85 (past bij het dieet).
     * De tagbonus is maximaal 15% van de component, omdat het model getraind is op ruisige labels op receptniveau.
     * In de praktijk is de bonus klein: score = tagaandeel × modelkans, en die kansen liggen dicht bij de gokwaarde.
     */
    private function taste(array $item, array $profile, array $tagWeights, array $affinity): array
    {
        $diet = $profile['diet'];

        if ($diet === null && $tagWeights === []) {
            return [self::TASTE * 0.5, 'Geen smaakvoorkeuren ingesteld, neutrale score'];
        }

        $reasons = [];
        $score = 0.5;

        if ($diet !== null) {
            $fit = $this->dietFit($item['analysis'] ?? [], $diet);

            // Geen enkel smaakpunt, ongeacht de rest
            if ($fit === false) {
                return [0, "Past niet bij je dieet ({$diet})"];
            }

            if ($fit === true) {
                $score = 0.85;
                $reasons[] = "past bij je dieet ({$diet})";
            } else {
                $reasons[] = 'dieet niet te bepalen uit productdata';
            }
        }

        // Met een model: bonus op basis van de beste tag per product (zie affinities())
        // Zonder model: terugval op een eenvoudige keywordmatch
        if ($affinity !== []) {
            $match = $affinity[(string) $item['code']] ?? null;

            if ($match !== null && $match['score'] > 0) {
                $score = min(1, $score + 0.15 * $match['score']);

                // De uitlegtekst verschijnt alleen bij een sterke match. onder deze drempel telt de bonus wel mee, maar is hij te zwak om aan de gebruiker uit te leggen.
                if ($match['score'] >= 0.3) {
                    $reasons[] = "lijkt op ingrediënten uit recepten met tag '{$match['tag']}'";
                }
            }
        } else {
            // Terugval zonder getraind model: keywordmatch op naam, categorie en labels
            $haystack = Str::lower($item['name'] . ' ' . ($item['category'] ?? '') . ' ' . implode(' ', $item['labels'] ?? []));
            $hits = array_filter(array_keys($tagWeights), fn (string $t) => str_contains($haystack, $t));

            if ($hits !== []) {
                $score = min(1, $score + 0.15);
                $reasons[] = 'raakt je voorkeur voor ' . implode(', ', array_slice($hits, 0, 2));
            }
        }

        return [
            self::TASTE * $score,
            $reasons === [] ? 'Geen directe match met je voorkeuren' : ucfirst(implode('; ', $reasons)),
        ];
    }

    /**
     * Smaaktags uit de profielgewichten ("tag:italiaans" => "italiaans").
     *
     * @return array<string, float>
     */
    private function tagWeights(array $weights): array
    {
        $result = [];

        foreach ($weights as $key => $weight) {
            if (! str_starts_with($key, 'tag:')) {
                continue;
            }

            $tag = substr($key, 4);

            if ($this->isTasteTag($tag)) {
                $result[$tag] = (float) $weight;
            }
        }

        return $result;
    }

    private function isTasteTag(string $tag): bool
    {
        // Dieten zijn een filter (zie dietFit) en geen smaakkenmerk
        return $tag !== '' && ! in_array($tag, self::DIETS, true);
    }

    /**
     * True = past, false = conflict, null = niet te bepalen uit de productdata.
     * Diëten van streng naar los: vegan < vegetarisch < vis < vlees.
     */
    private function dietFit(array $analysis, string $diet): ?bool
    {
        $limit = array_search($diet, self::DIETS, true);

        // Index 3 is vlees: dan is alles toegestaan
        if ($limit === 3) {
            return true;
        }

        // Productniveau uit OFF-labels: 0 = vegan, 1 = vegetarisch, 2 = niet vegetarisch.
        // Een product past als het niveau niet losser is dan het gekozen dieet.
        $level = match (true) {
            in_array('en:vegan', $analysis, true) => 0,
            in_array('en:vegetarian', $analysis, true) => 1,
            in_array('en:non-vegetarian', $analysis, true) => 2,
            default => null,
        };

        if ($level === null) {
            return null;
        }

        if ($level <= $limit) {
            return true;
        }

        // OFF onderscheidt vis niet van ander vlees, dus bij 'vis' blijft een conflict onbepaald
        return $diet === 'vis' ? null : false;
    }

    /**
     * Hoe vaak gebruikt de gebruiker dit product al?
     * Volgorde: exact product (via OFF-code) > zelfde naam in eigen recepten
     * > geen geschiedenis (neutraal) > wel recepten, maar dit product niet.
     */
    private function interaction(array $item, array $profile, array $usage): array
    {
        $code = (string) $item['code'];
        $weight = $profile['weights']["ingredient:{$code}"] ?? null;

        if ($weight !== null) {
            return [
                self::INTERACTION * min(1, 0.6 + $weight * 0.4),
                'Dit exacte product gebruik je vaak in je recepten',
            ];
        }

        $used = $usage[Str::lower($item['name'])] ?? 0;

        if ($used > 0) {
            return [self::INTERACTION * 0.75, "Dit product zit in {$used} van je recepten"];
        }

        if ($profile['weights'] === [] && $usage === []) {
            return [self::INTERACTION * 0.5, 'Nog geen receptgeschiedenis, neutrale score'];
        }

        return [self::INTERACTION * 0.4, 'Nog niet gebruikt in jouw recepten'];
    }

    private function quality(array $item): array
    {
        // Nutri-Score en NOVA worden omgezet naar 0..1 (minder bewerkt = hoger).
        // Ontbreekt er één van beide, dan telt alleen de andere.
        $nutri = ['a' => 1, 'b' => 0.8, 'c' => 0.55, 'd' => 0.3, 'e' => 0.1];
        $nova = [1 => 1, 2 => 0.8, 3 => 0.4, 4 => 0.1];

        $values = array_filter([
            $nutri[$item['nutriscore'] ?? ''] ?? null,
            $nova[(int) ($item['nova'] ?? 0)] ?? null,
        ], fn ($v) => $v !== null);

        if ($values === []) {
            return [self::QUALITY * 0.4, 'Geen Nutri-Score of NOVA bekend'];
        }

        return [
            self::QUALITY * (array_sum($values) / count($values)),
            'Op basis van Nutri-Score en NOVA (minder bewerkt scoort hoger)',
        ];
    }

    // Kijkt welke data er mist om score uit te halen
    private function completeness(array $item): array
    {
        $filled = collect([
            $item['image'],
            $item['brand'],
            $item['category'],
            $item['kcal'] > 0 ? 1 : null,
            $item['nutriscore'],
        ])->filter()->count();

        return [self::COMPLETENESS * $filled / 5, "{$filled}/5 productgegevens aanwezig"];
    }

    /** Zet [punten, reden]-paren om naar de structuur die de prep-score blade-component toont. */
    private function present(array $parts): array
    {
        return array_map(function (string $label, array $part): array {
            [$points, $reason] = $part;
            $max = self::MAXIMA[$label];

            return [
                'label' => $label,
                // Nederlandse notatie zonder overbodige nullen: 12,5 / 14 / 0
                'points' => rtrim(rtrim(number_format($points, 1, ',', ''), '0'), ','),
                'max' => $max,
                'percent' => (int) round($points / $max * 100),
                'reason' => $reason,
            ];
        }, array_keys($parts), $parts);
    }

    private function tone(int $score): string
    {
        return match (true) {
            $score >= 75 => 'bg-green-100 text-green-800',
            $score >= 50 => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
