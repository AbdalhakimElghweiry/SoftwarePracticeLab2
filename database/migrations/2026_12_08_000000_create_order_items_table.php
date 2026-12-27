<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the order_items table: the lines of each order.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Lines are deleted with their order. A menu item used here cannot be deleted.
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->constrained();
            $table->integer('qty');
            $table->integer('price'); // price on the day of the order
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove the table.
        Schema::dropIfExists('order_items');
    }
};
