<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class WeekMenu extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'week_menus';

    protected $fillable = [
        'account_id',
        'days',
    ];

    protected $casts = [
        'days' => 'array',
    ];
}
