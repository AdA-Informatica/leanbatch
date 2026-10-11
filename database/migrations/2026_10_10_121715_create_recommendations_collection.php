<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::connection('mongodb')->create('recommendations', function (Blueprint $collection) {
            $collection->index('account_id');
            $collection->unique(['account_id', 'recipe_id']);
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('recommendations');
    }
};
