<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class UserEvent extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'user_events';

    protected $fillable = [
        'account_id',
        'type',
        'recipe_id',
    ];

    public const string TYPE_LOOKED_AT = 'looked_at';
    public const string TYPE_IGNORED = 'ignored';
}
