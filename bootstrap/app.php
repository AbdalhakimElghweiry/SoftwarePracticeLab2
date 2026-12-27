<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Creates and configures the Laravel application.
return Application::configure(basePath: dirname(__DIR__))
    // Where the routes are defined. /up is a health check URL.
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Middleware settings.
    ->withMiddleware(function (Middleware $middleware): void {
        // Is this request for the employee side of the site?
        $isEmployeeArea = fn (Request $request): bool =>
            $request->is('employee', 'employee/*', 'employees', 'employees/*', 'menuitems/*', 'sections/*')
            // /orders is shared: only "POST /orders" (place an order) belongs to customers.
            || ($request->is('orders', 'orders/*') && ! $request->isMethod('POST'));

        // Not logged in: send to the login page that matches the area.
        $middleware->redirectGuestsTo(fn (Request $request) => $isEmployeeArea($request)
            ? route('employee.login')
            : route('customers.login'));

        // Already logged in and opening a login page: send to that area's main page.
        $middleware->redirectUsersTo(fn (Request $request) => $isEmployeeArea($request)
            ? route('employees.index')
            : route('customers.me'));
    })
    // Custom error handling would go here.
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
