<?php

namespace App\Http\Controllers;

use App\Contracts\TasteProfileProvider;
use Illuminate\Contracts\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function __construct(
        private readonly TasteProfileProvider $tasteProfiles,
    ) {
    }

    public function show(): View
    {
        $account = auth()->user();
        $stored = $account->taste_profile ?? [];

        try {
            $profile = $this->tasteProfiles->forAccount(
                (string) $account->getKey(),
                $account->taste_profile,
            );

            $diet = $profile['diet'];
            $tags = collect($profile['weights'])
                ->filter(fn (float $weight, string $feature): bool => str_starts_with($feature, 'tag:'))
                ->sortDesc()
                ->keys()
                ->map(fn (string $feature): string => substr($feature, 4))
                ->reject(fn (string $tag): bool => $tag === $diet)
                ->values()
                ->all();
        } catch (RuntimeException) {
            // Model is nog niet getraind: val terug op de gekozen voorkeuren.
            $diet = $stored['diet'] ?? null;
            $tags = $stored['preferences'] ?? [];
        }

        return view('profile', [
            'diet' => $diet ? ucfirst($diet) : null,
            'preferences' => array_map('ucfirst', $tags),
        ]);
    }
}
