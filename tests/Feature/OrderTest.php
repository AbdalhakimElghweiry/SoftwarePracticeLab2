<?php

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Tests for ordering. RefreshDatabase gives every test a clean database.
uses(RefreshDatabase::class);

// Helper: create a customer.
function orderCustomer(string $email = 'sam@example.com', string $phone = '0911111111'): Customer
{
    return Customer::create([
        'name' => 'Sam', 'phone_number' => $phone, 'email' => $email, 'password' => 'password123',
    ]);
}

// Helper: create a menu item, making sure the sections exist first.
function orderItem(string $name, int $price): MenuItem
{
    Section::firstOrCreate(['id' => 1], ['name' => 'Starters']);
    Section::firstOrCreate(['id' => 2], ['name' => 'Drinks']);

    return MenuItem::create(['name' => $name, 'price' => $price, 'section_id' => 2]);
}

// Placing an order saves the lines and total, and empties the cart.
it('turns the cart into an order, keeps the price, and empties the cart (task 9)', function () {
    $customer = orderCustomer();
    $cola = orderItem('Cola', 3);
    $tea = orderItem('Tea', 5);
    $customer->cart()->attach($cola->id, ['qty' => 2]);
    $customer->cart()->attach($tea->id, ['qty' => 1]);

    $this->actingAs($customer, 'customer')
        ->post('/orders')
        ->assertRedirect('/my-orders');

    $order = Order::first();
    expect($order->total)->toBe(11);
    expect($order->status)->toBe('pending');
    expect($order->items)->toHaveCount(2);
    expect($customer->cart()->count())->toBe(0);

    // price is frozen: changing the menu price later does not change the old order
    $cola->update(['price' => 99]);
    expect($order->items()->where('menu_item_id', $cola->id)->first()->price)->toBe(3);
});

// No order is created from an empty cart.
it('refuses to order an empty cart', function () {
    $this->actingAs(orderCustomer(), 'customer')
        ->from('/cart')
        ->post('/orders')
        ->assertRedirect('/cart')
        ->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
});

// You must be logged in to order.
it('sends a guest who posts an order to the customer login', function () {
    $this->post('/orders')->assertRedirect('/customers/login');
});

// Customers cannot see each other's orders.
it('shows a customer only their own orders (task 10)', function () {
    $sam = orderCustomer();
    $other = orderCustomer('other@example.com', '0922222222');
    $item = orderItem('Cola', 3);

    $mine = Order::create(['customer_id' => $sam->id, 'total' => 3]);
    $mine->items()->create(['menu_item_id' => $item->id, 'qty' => 1, 'price' => 3]);
    $theirs = Order::create(['customer_id' => $other->id, 'total' => 77]);
    $theirs->items()->create(['menu_item_id' => $item->id, 'qty' => 1, 'price' => 77]);

    $this->actingAs($sam, 'customer')
        ->get('/my-orders')
        ->assertOk()
        ->assertSee("Order #{$mine->id}")
        ->assertDontSee("Order #{$theirs->id}");
});

// Employees update the status and the customer sees the change.
it('lets an employee see all orders and change the status (task 11)', function () {
    $sam = orderCustomer();
    $item = orderItem('Cola', 3);
    $order = Order::create(['customer_id' => $sam->id, 'total' => 3]);
    $order->items()->create(['menu_item_id' => $item->id, 'qty' => 1, 'price' => 3]);

    $this->actingAs(createEmployee('operation', 'op@example.com'), 'employee')
        ->get('/orders')->assertOk()->assertSee('Sam');

    $this->patch("/orders/{$order->id}/status", ['status' => 'preparing'])
        ->assertRedirect('/orders');

    expect($order->fresh()->status)->toBe('preparing');

    $this->actingAs($sam, 'customer')
        ->get('/my-orders')->assertSee('preparing');
});

// Only the four allowed statuses pass validation.
it('rejects an invalid status', function () {
    $sam = orderCustomer();
    $order = Order::create(['customer_id' => $sam->id, 'total' => 3]);

    $this->actingAs(createEmployee(), 'employee')
        ->patch("/orders/{$order->id}/status", ['status' => 'teleported'])
        ->assertSessionHasErrors('status');
});

// The employee order page is protected.
it('keeps customers out of the employee orders page and guests on the employee login', function () {
    $this->get('/orders')->assertRedirect('/employee/login');

    $this->actingAs(orderCustomer(), 'customer')
        ->get('/orders')
        ->assertRedirect('/employee/login');
});

// Ordered items are kept, so order history stays complete.
it('does not delete a menu item that is part of an order', function () {
    $sam = orderCustomer();
    $item = orderItem('Cola', 3);
    $order = Order::create(['customer_id' => $sam->id, 'total' => 3]);
    $order->items()->create(['menu_item_id' => $item->id, 'qty' => 1, 'price' => 3]);

    $this->actingAs(createEmployee(), 'employee')
        ->delete("/menuitems/{$item->id}")
        ->assertRedirect('/menuitems')
        ->assertSessionHas('error');

    $this->assertDatabaseHas('menu_items', ['id' => $item->id]);
});

// The 6th attempt within a minute is blocked (HTTP 429).
it('throttles customer login after 5 tries per minute (task 7)', function () {
    orderCustomer();

    foreach (range(1, 5) as $try) {
        $this->post('/customers/login', ['email' => 'sam@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
    }

    $this->post('/customers/login', ['email' => 'sam@example.com', 'password' => 'wrong-password'])
        ->assertStatus(429);
});
