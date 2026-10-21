<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::create('user_events', function (Blueprint $collection) {
            $collection->index(['account_id' => 1, 'created_at' => -1]);
        });
    }

    public function down(): void
    {
        Schema::drop('user_events');
    }
};
