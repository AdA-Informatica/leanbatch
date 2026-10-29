<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
use App\Models\WeekMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class WeekMenuController extends Controller
{
    private const array DAY_LABELS = [
        1 => 'Maandag',
        2 => 'Dinsdag',
        3 => 'Woensdag',
        4 => 'Donderdag',
        5 => 'Vrijdag',
        6 => 'Zaterdag',
        0 => 'Zondag',
    ];

    public function __construct(
        private readonly RecipeMapper $recipeMapper,
    ) {}

    public function index(): View
    {
        $user = auth()->user();
        $dateNow = now()->startOfDay();
        $prepDayInt = $user->getPrepDayInt();
        $todayDow = $dateNow->dayOfWeek;
        $daysLeft = ($prepDayInt - $todayDow + 7) % 7;
        $prepDate = $dateNow->copy()->addDays($daysLeft);

        $menu = $this->menuFor($user);
        $saved = collect($menu->days ?? []);

        $order = [];
        for ($i = 0; $i < 7; $i++) {
            $order[] = ($prepDayInt + $i) % 7;
        }

        $days = collect($order)->map(function (int $dow) use ($saved, $prepDayInt, $todayDow) {
            $day = $saved->firstWhere('key', $dow);

            return [
                'key' => $dow,
                'label' => self::DAY_LABELS[$dow],
                'is_prep' => $dow === $prepDayInt,
                'is_today' => $dow === $todayDow,
                'meals' => $day['meals'] ?? [],
            ];
        })->values();

        $recipes = Recipe::whereBelongsTo($user)
            ->limit(12)
            ->get()
            ->map(fn(Recipe $recipe) => $this->recipeMapper->map($recipe));

        $shoppingList = $this->buildShoppingList($menu->days ?? [], $user);

        return view('weekly_menu', [
            'days' => $days,
            'recipes' => $recipes,
            'shoppingList' => $shoppingList,
            'prepDayLabel' => self::DAY_LABELS[$prepDayInt] ?? null,
            'prepDayDate' => $prepDate,
            'daysLeft' => $daysLeft,
        ]);
    }

    public function addMeal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'day_key' => 'required|integer|min:0|max:6',
            'recipe_id' => 'required|string',
        ]);

        $user = auth()->user();
        $recipe = Recipe::whereBelongsTo($user)->findOrFail($validated['recipe_id']);
        $menu = $this->menuFor($user);
        $days = $this->normalizedDays($menu->days);

        $dayKey = (int) $validated['day_key'];

        if ($this->totalPortions($days) >= 105) {
            return back()->with('error', 'Je hebt het maximum van 105 porties per week bereikt.');
        }

        if ($this->dayPortions($days, $dayKey) >= 15) {
            return back()->with('error', 'Je kunt maximaal 15 porties per dag inplannen.');
        }

        foreach ($days as &$day) {
            if ((int) $day['key'] === $dayKey) {
                $day['meals'][] = [
                    'recipe_id' => (string) $recipe->getKey(),
                    'title' => $recipe->title,
                    'portions' => 1,
                ];
                break;
            }
        }
        unset($day);

        $menu->days = $days;
        $menu->save();

        return back();
    }

    public function updatePortions(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'day_key' => 'required|integer|min:0|max:6',
            'meal_index' => 'required|integer|min:0',
            'delta' => 'required|integer|in:-1,1',
        ]);

        $menu = $this->menuFor(auth()->user());
        $days = $this->normalizedDays($menu->days);

        $dayKey = (int) $validated['day_key'];
        $index = (int) $validated['meal_index'];
        $delta = (int) $validated['delta'];

        $targetDay = null;

        foreach ($days as $dayIndex => $day) {
            if ((int) $day['key'] === $dayKey) {
                $targetDay = $dayIndex;
                break;
            }
        }

        if ($targetDay === null || !isset($days[$targetDay]['meals'][$index])) {
            return back();
        }

        if ($delta === 1) {
            if ($this->totalPortions($days) >= 105) {
                return back()->with('error', 'Je hebt het maximum van 105 porties per week bereikt.');
            }

            if ($this->dayPortions($days, $dayKey) >= 15) {
                return back()->with('error', 'Je kunt maximaal 15 porties per dag inplannen.');
            }
        }

        $portions = (int) $days[$targetDay]['meals'][$index]['portions'];
        $days[$targetDay]['meals'][$index]['portions'] = max(1, $portions + $delta);

        $menu->days = $days;
        $menu->save();

        return back();
    }

    public function removeMeal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'day_key' => 'required|integer|min:0|max:6',
            'meal_index' => 'required|integer|min:0',
        ]);

        $menu = $this->menuFor(auth()->user());
        $days = $this->normalizedDays($menu->days);

        foreach ($days as &$day) {
            if ((int) $day['key'] !== (int) $validated['day_key']) {
                continue;
            }

            unset($day['meals'][$validated['meal_index']]);
            $day['meals'] = array_values($day['meals']);
            break;
        }
        unset($day);

        $menu->days = $days;
        $menu->save();

        return back();
    }

    public function clear(): RedirectResponse
    {
        $menu = $this->menuFor(auth()->user());
        $menu->days = $this->emptyDays();
        $menu->save();

        return back()->with('status', 'Weekmenu gewist.');
    }

    private function buildShoppingList(?array $days, $user): Collection
    {
        $meals = collect($days ?? [])
            ->flatMap(fn(array $day) => $day['meals'] ?? []);

        if ($meals->isEmpty()) {
            return collect();
        }

        $recipeIds = $meals->pluck('recipe_id')->unique()->filter()->values();

        $recipes = Recipe::whereBelongsTo($user)
            ->whereIn('_id', $recipeIds)
            ->get()
            ->keyBy(fn(Recipe $recipe) => (string) $recipe->getKey());

        $items = [];

        foreach ($meals as $meal) {
            $recipe = $recipes->get((string) ($meal['recipe_id'] ?? ''));
            if ($recipe === null) {
                continue;
            }

            $portions = max(1, (int) ($meal['portions'] ?? 1));

            foreach ($recipe->ingredients ?? [] as $ingredient) {
                $name = trim((string) ($ingredient['name'] ?? ''));
                if ($name === '') {
                    continue;
                }

                $unit = (string) ($ingredient['unit'] ?? 'g');
                $code = (string) ($ingredient['code'] ?? '');
                $key = $code !== ''
                    ? 'code:' . $code
                    : 'name:' . mb_strtolower($name) . '|' . $unit;

                $quantity = ((float) ($ingredient['quantity'] ?? 0)) * $portions;

                if (!isset($items[$key])) {
                    $items[$key] = [
                        'name' => $name,
                        'brand' => $ingredient['brand'] ?? null,
                        'unit' => $unit,
                        'quantity' => 0,
                    ];
                }

                $items[$key]['quantity'] += $quantity;
            }
        }

        return collect($items)
            ->map(function (array $item) {
                $quantity = $item['quantity'];
                $item['quantity'] = abs($quantity - round($quantity)) < 0.05
                    ? (int) round($quantity)
                    : round($quantity, 1);

                return $item;
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    private function menuFor($user): WeekMenu
    {
        return WeekMenu::firstOrCreate(
            ['account_id' => (string) $user->getKey()],
            ['days' => $this->emptyDays()]
        );
    }

    private function emptyDays(): array
    {
        return collect(range(0, 6))
            ->map(fn(int $key) => ['key' => $key, 'meals' => []])
            ->values()
            ->all();
    }

    private function normalizedDays(?array $days): array
    {
        $existing = collect($days ?? []);

        return collect(range(0, 6))
            ->map(function (int $key) use ($existing) {
                $day = $existing->firstWhere('key', $key);

                return [
                    'key' => $key,
                    'meals' => array_values($day['meals'] ?? []),
                ];
            })
            ->values()
            ->all();
    }

    private function dayPortions(array $days, int $dayKey): int
    {
        foreach ($days as $day) {
            if ((int) $day['key'] === $dayKey) {
                return collect($day['meals'])
                    ->sum(fn(array $meal) => max(0, (int) ($meal['portions'] ?? 0)));
            }
        }

        return 0;
    }

    private function totalPortions(array $days): int
    {
        return collect($days)
            ->sum(fn(array $day) => $this->dayPortions($days, (int) $day['key']));
    }
}
