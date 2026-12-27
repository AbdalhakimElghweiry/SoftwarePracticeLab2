<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the menu_items table. up() applies the change, down() reverses it.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            // Primary key, name, price (whole number) and created_at / updated_at.
            $table->id();
            $table->string('name');
            $table->integer('price');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove the table.
        Schema::dropIfExists('menu_items');
    }
};
