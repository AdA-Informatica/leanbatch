<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Services\Recommendation\RecipeTasteProfileService;
use Illuminate\Contracts\View\View;

class ShowRegisterController extends Controller
{
    private int $tagsLimit = 15;

    public function __invoke(): View
    {
        $diets = collect(RecipeTasteProfileService::DIETS)
            ->mapWithKeys(fn (string $diet): array => [$diet => ucfirst($diet)]);

        $tags = Tag::orderBy('name')
            ->pluck('name')
            ->reject(fn (string $name): bool => in_array($name, RecipeTasteProfileService::DIETS, true))
            ->values()
            ->take($this->tagsLimit);

        return view('authetication.register', compact('diets', 'tags'));
    }
}
