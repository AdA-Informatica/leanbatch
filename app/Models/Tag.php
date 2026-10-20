<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use MongoDB\Laravel\Eloquent\Model;

class Tag extends Model
{
    protected $connection = 'mongodb';
    protected string $collection = 'tags';

    protected $fillable = ['name'];

    // Altijd getrimd en lowercase opslaan, net als in de recepten.
    protected function name(): Attribute
    {
        return Attribute::make(set: fn (string $value) => mb_strtolower(trim($value)));
    }
}
