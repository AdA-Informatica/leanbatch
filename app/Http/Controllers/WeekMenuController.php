<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
use App\Models\WeekMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('weekly_menu', [
            'days' => $days,
            'recipes' => $recipes,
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

        foreach ($days as &$day) {
            if ((int) $day['key'] === (int) $validated['day_key']) {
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

        foreach ($days as &$day) {
            if ((int) $day['key'] !== (int) $validated['day_key']) {
                continue;
            }

            $index = $validated['meal_index'];
            if (!isset($day['meals'][$index])) {
                break;
            }

            $portions = (int) $day['meals'][$index]['portions'] + $validated['delta'];
            $day['meals'][$index]['portions'] = max(1, $portions);
            break;
        }
        unset($day);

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
}
