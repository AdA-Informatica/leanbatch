<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Auth\User as Authenticatable;

class Account extends Authenticatable
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $table = 'accounts';

    protected $fillable = [
        'first_name',
        'insertion',
        'last_name',
        'date_of_birth',
        'prep_day',
        'username',
        'email',
        'password',
        'taste_profile',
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

    public function getPrepDayInt(): int {
        return match (strtolower($this->prep_day)) {
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
            'sunday' => 0,
            default => -1, // Invalid prep_day
        };
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'taste_profile' => 'array',
        ];
    }
}
