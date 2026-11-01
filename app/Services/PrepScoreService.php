<?php

namespace App\Services;

use App\Contracts\TasteProfileProvider;
use App\Services\Recommendation\IngredientTagModelService;
use App\Services\Recommendation\OwnRecipeStats;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Explainable prep score for Open Food Facts ingredients.
 *
 * Every ingredient gets a weighted sum of five components, each with points,
 * a maximum, a percentage and a human readable reason (shown in the UI).
 */
final class PrepScoreService
{
    private const RELEVANCE = 30;
    private const TASTE = 25;
    private const INTERACTION = 20;
    private const QUALITY = 15;
    private const COMPLETENESS = 10;

    private const MAXIMA = [
        'Relevantie' => self::RELEVANCE,
        'Smaakprofiel' => self::TASTE,
        'Jouw recepten' => self::INTERACTION,
        'Productkwaliteit' => self::QUALITY,
        'Volledigheid' => self::COMPLETENESS,
    ];

    /** Diets act as a filter on the taste score, never as a taste feature. */
    private const DIETS = ['vegan', 'vegetarisch', 'vis', 'vlees'];

    /** Meal moments say nothing about taste, and almost every recipe has one. */
    private const MEAL_TYPES = ['ontbijt', 'lunch', 'avondeten', 'diner', 'snack'];

    public function __construct(
        private readonly TasteProfileProvider $tasteProfiles,
        private readonly IngredientTagModelService $tagModel,
        private readonly OwnRecipeStats $ownStats,
    ) {}

    /**
     * Scores and sorts the given ingredients for one account.
     *
     * @param  Collection<int, array>  $ingredients  mapped OFF products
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

        // The share of own recipes carrying a tag (0..1) replaces the profile's flat 1.0 weight,
        // so users with different recipes end up with different weights.
        $tagWeights = array_merge(
            $this->tagWeights($profile['weights']),
            array_filter(
                $own['tagShares'],
                fn (float $share, int|string $tag): bool => $this->isTasteTag((string) $tag),
                ARRAY_FILTER_USE_BOTH,
            ),
        );

        // Empty when no model is trained or no tag overlaps; taste() then falls back to keywords.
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
     * Taste = diet fit (hard filter) + a small bonus for matching the user's tags.
     * The tag bonus is capped at 15% of the component (max ~3.75 of 100 points)
     * because the tag model is trained on noisy, recipe-level labels.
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

        if ($affinity !== []) {
            $match = $affinity[(string) $item['code']] ?? null;

            if ($match !== null && $match['score'] > 0) {
                $score = min(1, $score + 0.15 * $match['score']);

                if ($match['score'] >= 0.3) {
                    $reasons[] = "lijkt op ingrediënten uit recepten met tag '{$match['tag']}'";
                }
            }
        } else {
            // Fallback without a trained model: plain keyword match on name, category and labels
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
     * Taste tags from the profile weights ("tag:italiaans" => "italiaans").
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
        // Diets are a filter (see dietFit), not a taste feature
        return $tag !== '' && ! in_array($tag, self::DIETS, true);
    }

    /**
     * True = fits, false = conflicts, null = cannot be determined from the product data.
     * Diets are ordered strict to loose: vegan < vegetarisch < vis < vlees.
     */
    private function dietFit(array $analysis, string $diet): ?bool
    {
        $limit = array_search($diet, self::DIETS, true);

        if ($limit === 3) {
            return true; // vlees: everything is allowed
        }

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

        // OFF does not tell fish from other meat, so a pescatarian conflict stays undetermined
        return $diet === 'vis' ? null : false;
    }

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

    /** Turns [points, reason] pairs into the structure the prep-score blade component renders. */
    private function present(array $parts): array
    {
        return array_map(function (string $label, array $part): array {
            [$points, $reason] = $part;
            $max = self::MAXIMA[$label];

            return [
                'label' => $label,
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
