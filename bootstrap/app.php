<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Is this request for the employee side of the site?
        $isEmployeeArea = fn (Request $request): bool =>
            $request->is('employee', 'employee/*', 'employees', 'employees/*', 'menuitems/*', 'sections/*')
            // /orders is shared: only "POST /orders" (place an order) belongs to customers.
            || ($request->is('orders', 'orders/*') && ! $request->isMethod('POST'));

        $middleware->redirectGuestsTo(fn (Request $request) => $isEmployeeArea($request)
            ? route('employee.login')
            : route('customers.login'));

        $middleware->redirectUsersTo(fn (Request $request) => $isEmployeeArea($request)
            ? route('employees.index')
            : route('customers.me'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
