<?php

use App\Models\Employee;

/*
| Feature tests get the Laravel TestCase. Each test file adds
| `uses(RefreshDatabase::class);` itself.
*/
pest()->extend(Tests\TestCase::class)->in('Feature');

/*
| Shared helper (Task 5): an employee that can log in with password123.
*/
function createEmployee(string $role = 'admin', string $email = 'admin@example.com'): Employee
{
    return Employee::create([
        'name' => ucfirst($role),
        'role' => $role,
        'email' => $email,
        'password' => 'password123',
    ]);
}
