<?php

use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Tests for employee login, logout and page protection.
// RefreshDatabase gives every test a clean database.
uses(RefreshDatabase::class);

// The login page opens for a visitor.
it('shows the employee login page to guests', function () {
    $this->get('/employee/login')->assertOk();
});

// A wrong password shows an error and does not log in.
it('rejects a wrong password', function () {
    createEmployee();

    $this->from('/employee/login')
        ->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'wrong-password'])
        ->assertRedirect('/employee/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest('employee');
});

// Correct details log in and redirect to the employee list.
it('logs an employee in and sends them to the employee list', function () {
    createEmployee();

    $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'password123'])
        ->assertRedirect('/employees');

    $this->assertAuthenticated('employee');
});

// Visitors are redirected to the employee login.
it('sends guests on employee pages to the employee login (task 1)', function () {
    $this->get('/employees')->assertRedirect('/employee/login');
});

// Customer pages redirect to the customer login instead.
it('still sends guests on the cart to the customer login', function () {
    $this->get('/cart')->assertRedirect('/customers/login');
});

// After logging in you return to the page you first asked for.
it('lands back on /employees after logging in', function () {
    createEmployee();

    $this->get('/employees');
    $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'password123'])
        ->assertRedirect('/employees');
});

// Logout ends the session.
it('logs an employee out', function () {
    $this->actingAs(createEmployee(), 'employee')
        ->post('/employee/logout')
        ->assertRedirect('/employee/login');

    $this->assertGuest('employee');
});

// A customer login does not open employee pages.
it('does not let a customer into the employee pages', function () {
    $customer = Customer::create([
        'name' => 'Sam', 'phone_number' => '111', 'email' => 'sam@example.com', 'password' => 'password123',
    ]);

    $this->actingAs($customer, 'customer')
        ->get('/employees')
        ->assertRedirect('/employee/login');
});

// The 6th attempt within a minute is blocked (HTTP 429).
it('throttles employee login after 5 tries per minute (task 7)', function () {
    createEmployee();

    foreach (range(1, 5) as $try) {
        $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
    }

    $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'wrong-password'])
        ->assertStatus(429);
});
