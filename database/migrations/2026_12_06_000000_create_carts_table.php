<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the cart table: one row per item in a customer's cart.
return new class extends Migration
{
    public function up(): void
    {
        // Migration is named create_carts_table, the table is cartsitems.
        Schema::create('cartsitems', function (Blueprint $table) {
            $table->id();
            // Cart rows are deleted automatically if the customer or menu item is deleted.
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('menu_items')->cascadeOnDelete();
            $table->integer('qty')->default(1);
            $table->timestamps();

            // An item appears once per cart; adding it again raises the quantity.
            $table->unique(['customer_id', 'item_id']);
        });
    }

    public function down(): void
    {
        // Remove the table.
        Schema::dropIfExists('cartsitems');
    }
};
