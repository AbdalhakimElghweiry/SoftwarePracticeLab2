<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginCustomerRequest;
use App\Http\Requests\RegisterCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Customer accounts: register, log in, view profile and log out.
 * Uses the "customer" guard, which is separate from the employee login.
 */
class CustomerController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegister(): View
    {
        return view('customers.register');
    }

    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('customers.login');
    }

    /**
     * Create a new customer account. The input is validated by RegisterCustomerRequest.
     */
    public function register(RegisterCustomerRequest $request): RedirectResponse
    {
        // Save the customer. The model hashes the password automatically.
        $customer = Customer::create($request->validated());
        // Log the new customer in straight away.
        Auth::guard('customer')->login($customer);
        // New session ID, to protect against session fixation attacks.
        $request->session()->regenerate();

        // Send them to their profile page.
        return redirect()->route('customers.me');
    }

    /**
     * Log an existing customer in.
     */
    public function login(LoginCustomerRequest $request): RedirectResponse
    {
        // attempt() checks the email and password, and logs in if they match.
        if (! Auth::guard('customer')->attempt($request->validated())) {
            // Wrong details: go back to the form with an error, keeping only the email filled in.
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        // Success: new session ID, to protect against session fixation attacks.
        $request->session()->regenerate();

        // Return to the page they first tried to open, or to the profile page.
        return redirect()->intended(route('customers.me'));
    }

    /**
     * Show the profile page of the logged-in customer.
     */
    public function me(): View
    {
        return view('customers.me', ['customer' => Auth::guard('customer')->user()]);
    }

    /**
     * Log the customer out.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Log out, destroy the session and create a new CSRF token.
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Back to the login page.
        return redirect()->route('customers.login');
    }
}
