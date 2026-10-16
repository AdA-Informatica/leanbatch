<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ScanHistory extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'scan_histories';

    protected $fillable = [
        'account_id',
        'barcode',
        'name',
        'brand',
        'image',
        'protein_per_100g',
        'protein_per_serving',
        'calories_per_100g',
        'serving_size',
        'alternative',
    ];

    protected $casts = [
        'alternative' => 'array',
        'protein_per_100g' => 'float',
        'protein_per_serving' => 'float',
        'calories_per_100g' => 'float',
    ];
}
