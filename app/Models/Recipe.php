<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Recipe extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'recipes';

    protected $fillable = [
        'account_id',
        'title',
        'ingredients',
    ];

    public function getTotalsAttribute(): array
    {
        $totals = ['kcal' => 0, 'protein' => 0, 'carbs' => 0, 'fat' => 0];

        foreach ($this->ingredients ?? [] as $ingredient) {
            // Waarden gelden per 100 g/ml, "stuk" kan niet omgerekend worden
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

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
