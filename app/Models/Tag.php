<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Tag extends Model
{
    protected $connection = 'mongodb';
    protected string $collection = 'tags';

    protected $fillable = ['name'];

    // Altijd getrimd en lowercase opslaan, net als in de recepten.
    public function setNameAttribute(string $value): void
    {
        $this->attributes['name'] = mb_strtolower(trim($value));
    }
}
