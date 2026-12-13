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
        // Task 1 + 2: employee-only areas send guests to the EMPLOYEE login.
        $employeeArea = ['employee', 'employee/*', 'employees', 'employees/*', 'menuitems/*', 'sections/*'];

        $middleware->redirectGuestsTo(fn (Request $request) => $request->is(...$employeeArea)
            ? route('employee.login')
            : route('customers.login'));

        $middleware->redirectUsersTo(fn (Request $request) => $request->is(...$employeeArea)
            ? route('employees.index')
            : route('customers.me'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
