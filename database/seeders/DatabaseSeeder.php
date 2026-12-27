<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\Database\Seeder;

/**
 * Fills the database with starting data: run "php artisan db:seed".
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Creates two employee accounts, three sections and five menu items.
     */
    public function run(): void
    {
        // An admin account (can manage employees).
        Employee::create([
            'name' => 'Admin',
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        // An "operation" account (cannot manage employees).
        Employee::create([
            'name' => 'Operator',
            'role' => 'operation',
            'email' => 'operator@example.com',
            'password' => 'password123',
        ]);

        // Order matters: the section_id column defaults to 2, so id 2 must exist.
        $starters = Section::create(['name' => 'Starters']);
        $drinks = Section::create(['name' => 'Drinks']);
        $desserts = Section::create(['name' => 'Desserts']);

        // Each entry is [name, price, section].
        foreach ([['Salad', 8, $starters], ['Soup', 6, $starters],
                  ['Lemonade', 4, $drinks], ['Coffee', 3, $drinks],
                  ['Cheesecake', 7, $desserts]] as [$name, $price, $section]) {
            MenuItem::create(['name' => $name, 'price' => $price, 'section_id' => $section->id]);
        }
    }
}
