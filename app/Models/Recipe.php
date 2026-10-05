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

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
