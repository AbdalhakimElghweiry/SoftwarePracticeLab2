<?php

/*
| All web routes. Each one links a URL and HTTP method to a controller method.
| name() gives a route a name for route() links; middleware() adds checks
| that run before the controller.
*/
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeAuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

// Home page.
Route::get('/', function () {
    return view('welcome');
});

/* ---------- Public: menu and sections (list + show) ---------- */
Route::get('/menuitems', [MenuItemController::class, 'index'])->name('menuitems.index');
Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');

/* ---------- Employee login (Task 7: throttle 5 tries / minute) ---------- */
// guest:employee = only for employees who are NOT logged in.
Route::middleware('guest:employee')->group(function () {
    Route::get('/employee/login', [EmployeeAuthController::class, 'showLogin'])->name('employee.login');
    Route::post('/employee/login', [EmployeeAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('employee.login.attempt');
});

// Log out: only for a logged-in employee.
Route::post('/employee/logout', [EmployeeAuthController::class, 'logout'])
    ->middleware('auth:employee')
    ->name('employee.logout');

/* ---------- Employee-only ---------- */
// auth:employee = everything in this group needs an employee login.
Route::middleware('auth:employee')->group(function () {
    // menu items
    Route::get('/menuitems/create', [MenuItemController::class, 'create'])->name('menuitems.create');
    Route::post('/menuitems', [MenuItemController::class, 'store'])->name('menuitems.store');
    Route::get('/menuitems/edit/{menuItem}', [MenuItemController::class, 'edit'])->name('menuitems.edit');
    Route::put('/menuitems/{menuItem}', [MenuItemController::class, 'update'])->name('menuitems.update');
    Route::delete('/menuitems/{menuItem}', [MenuItemController::class, 'destroy'])->name('menuitems.destroy');

    // sections
    Route::get('/sections/create', [SectionController::class, 'create'])->name('sections.create');
    Route::post('/sections', [SectionController::class, 'store'])->name('sections.store');
    Route::get('/sections/edit/{section}', [SectionController::class, 'edit'])->name('sections.edit');
    Route::put('/sections/{section}', [SectionController::class, 'update'])->name('sections.update');
    Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy');

    // employees (admin check inside the controller)
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

    // orders (Task 11)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

// Public show pages: AFTER the group, or "create" would be caught as an id.
Route::get('/menuitems/{menuItem}', [MenuItemController::class, 'show'])->name('menuitems.show');
Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sections.show');

/* ---------- Customers (Task 7: throttle on login) ---------- */
// Register and login pages, only for customers who are NOT logged in.
Route::middleware('guest:customer')->group(function () {
    Route::get('/customers/register', [CustomerController::class, 'showRegister'])->name('customers.register');
    Route::post('/customers/register', [CustomerController::class, 'register'])->name('customers.register.store');
    Route::get('/customers/login', [CustomerController::class, 'showLogin'])->name('customers.login');
    Route::post('/customers/login', [CustomerController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('customers.login.attempt');
});

// Profile, cart and orders: need a customer login.
Route::middleware('auth:customer')->group(function () {
    Route::get('/customers/me', [CustomerController::class, 'me'])->name('customers.me');
    Route::post('/customers/logout', [CustomerController::class, 'logout'])->name('customers.logout');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{menuItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{menuItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // orders (Tasks 9 + 10)
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class, 'mine'])->name('orders.mine');
});
