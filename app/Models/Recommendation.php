<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class Recommendation extends Model
{
    public const string TYPE_RECOMMENDATION = 'aanbeveling';
    public const string TYPE_SUGGESTION = 'suggestie';

    protected $connection = 'mongodb';
    protected $table = 'recommendations';

    protected $fillable = [
        'account_id',
        'recipe_id',
        'model_version',
        'matching_ingredients',
        'matching_tags',
        'score',
        'type',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'float',
            'calculated_at' => 'datetime',
            'matching_ingredients' => 'integer',
            'matching_tags' => 'integer',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }
}
