<?php

namespace App\Models;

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

    public function getFullName(): string
    {
        $parts = array_filter([
            $this->first_name,
            $this->insertion,
            $this->last_name,
        ]);

        return implode(' ', $parts);
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
