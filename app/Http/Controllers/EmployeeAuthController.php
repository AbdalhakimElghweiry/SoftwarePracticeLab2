<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Login and logout for employees, using the "employee" guard.
 * There is no employee registration: admins create employee accounts.
 */
class EmployeeAuthController extends Controller
{
    /**
     * Show the employee login form.
     */
    public function showLogin(): View
    {
        return view('employees.login');
    }

    /**
     * Log an employee in. The input is validated by EmployeeLoginRequest.
     */
    public function login(EmployeeLoginRequest $request): RedirectResponse
    {
        // Check the email and password. If wrong, go back with an error.
        if (! Auth::guard('employee')->attempt($request->validated())) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        // New session ID, to protect against session fixation attacks.
        $request->session()->regenerate();

        // Return to the page they first tried to open, or to the employee list.
        return redirect()->intended(route('employees.index'));
    }

    /**
     * Log the employee out.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Log out, destroy the session and create a new CSRF token.
        Auth::guard('employee')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Back to the employee login page.
        return redirect()->route('employee.login');
    }
}
