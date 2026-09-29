<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use MongoDB\Laravel\Auth\User as Authenticatable;

class Account extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $table = 'accounts';

    protected $fillable = [
        'first_name',
        'insertion',
        'last_name',
        'date_of_birth',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
