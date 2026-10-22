<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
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
        $daysLeft = ($prepDayInt - $dateNow->dayOfWeek + 7) % 7;
        $prepDate = $dateNow->copy()->addDays($daysLeft);

        $order = [];
        for ($i = 0; $i < 7; $i++) {
            $order[] = ($prepDayInt + $i) % 7;
        }

        $days = collect($order)->map(fn(int $dow) => [
            'key' => $dow,
            'label' => self::DAY_LABELS[$dow],
            'is_prep' => $dow === $prepDayInt,
            'meals' => [],
        ])->values();

        $recipes = Recipe::whereBelongsTo($user)
            ->limit(8)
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
}
