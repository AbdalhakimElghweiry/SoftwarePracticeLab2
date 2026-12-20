<?php

use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the employee login page to guests', function () {
    $this->get('/employee/login')->assertOk();
});

it('rejects a wrong password', function () {
    createEmployee();

    $this->from('/employee/login')
        ->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'wrong-password'])
        ->assertRedirect('/employee/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest('employee');
});

it('logs an employee in and sends them to the employee list', function () {
    createEmployee();

    $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'password123'])
        ->assertRedirect('/employees');

    $this->assertAuthenticated('employee');
});

it('sends guests on employee pages to the employee login (task 1)', function () {
    $this->get('/employees')->assertRedirect('/employee/login');
});

it('still sends guests on the cart to the customer login', function () {
    $this->get('/cart')->assertRedirect('/customers/login');
});

it('lands back on /employees after logging in', function () {
    createEmployee();

    $this->get('/employees');
    $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'password123'])
        ->assertRedirect('/employees');
});

it('logs an employee out', function () {
    $this->actingAs(createEmployee(), 'employee')
        ->post('/employee/logout')
        ->assertRedirect('/employee/login');

    $this->assertGuest('employee');
});

it('does not let a customer into the employee pages', function () {
    $customer = Customer::create([
        'name' => 'Sam', 'phone_number' => '111', 'email' => 'sam@example.com', 'password' => 'password123',
    ]);

    $this->actingAs($customer, 'customer')
        ->get('/employees')
        ->assertRedirect('/employee/login');
});

it('throttles employee login after 5 tries per minute (task 7)', function () {
    createEmployee();

    foreach (range(1, 5) as $try) {
        $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
    }

    $this->post('/employee/login', ['email' => 'admin@example.com', 'password' => 'wrong-password'])
        ->assertStatus(429);
});
