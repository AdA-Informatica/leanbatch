<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Recipe extends Model
{
    // De default connection is sqlite, dus MongoDB expliciet kiezen
    protected $connection = 'mongodb';
    protected $collection = 'recipes';

    protected $fillable = [
        'user_id',
        'title',
        'ingredients',
    ];

    protected function casts(): array
    {
        return [
            'ingredients' => 'array',
        ];
    }
}
