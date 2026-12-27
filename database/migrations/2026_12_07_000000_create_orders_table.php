<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the orders table.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // The customer who ordered, the total price and the status (starts as "pending").
            $table->foreignId('customer_id')->constrained();
            $table->integer('total');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove the table.
        Schema::dropIfExists('orders');
    }
};
