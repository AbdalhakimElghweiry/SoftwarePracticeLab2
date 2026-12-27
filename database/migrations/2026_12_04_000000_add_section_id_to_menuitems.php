<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Links menu items to sections.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Foreign key to sections.id. Items get section 2 if none is given.
            $table->foreignId('section_id')->default(2)->constrained('sections');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Remove the foreign key and the column.
            $table->dropConstrainedForeignId('section_id');
        });
    }
};
