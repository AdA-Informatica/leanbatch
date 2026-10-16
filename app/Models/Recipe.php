<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

use App\Observers\RecipeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy(RecipeObserver::class)]
class Recipe extends Model
{
    protected $connection = 'mongodb';
    protected string $collection = 'recipes';

    protected $fillable = [
        'account_id',
        'title',
        'tags',
        'ingredients',
    ];

    // TODO: methode gaan gebruiken
    public function getTotalsAttribute(): array
    {
        $totals = ['kcal' => 0, 'protein' => 0, 'carbs' => 0, 'fat' => 0];

        foreach ($this->ingredients ?? [] as $ingredient) {
            if (!in_array($ingredient['unit'] ?? null, ['g', 'ml'], true)) {
                continue;
            }

            $factor = ($ingredient['quantity'] ?? 0) / 100;

            foreach ($totals as $key => $value) {
                $totals[$key] += ($ingredient[$key] ?? 0) * $factor;
            }
        }

        return array_map(fn ($value) => round($value), $totals);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
