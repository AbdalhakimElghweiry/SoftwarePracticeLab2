<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the employees table.
return new class extends Migration
{
    public function up(): void
    {
        // email + password are included here because this is a fresh build.
        // (On a database that already has employees, add them in a NEW migration instead.)
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('password');
            // The email is used to log in, so no two employees can share one.
            $table->string('email')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove the table.
        Schema::dropIfExists('employees');
    }
};
