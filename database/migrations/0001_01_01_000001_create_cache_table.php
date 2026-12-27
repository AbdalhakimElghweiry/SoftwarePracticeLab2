<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Default Laravel migration for the database cache.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cached values and when they expire.
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->bigInteger('expiration')->index();
        });

        // Locks that stop two processes doing the same job at once.
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->bigInteger('expiration')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove both tables.
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
