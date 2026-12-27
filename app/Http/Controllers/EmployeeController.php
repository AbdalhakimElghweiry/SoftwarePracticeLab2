<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Manage employee accounts (create, read, update, delete).
 * Only employees with the "admin" role are allowed: every method checks
 * this first and answers 403 (Forbidden) to anyone else.
 */
class EmployeeController extends Controller
{
    /**
     * List all employees.
     */
    public function index(): View
    {
        // Admins only.
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.index', ['employees' => Employee::all()]);
    }

    /**
     * Show the "add employee" form.
     */
    public function create(): View
    {
        // Admins only.
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.create');
    }

    /**
     * Save a new employee. The input is validated by StoreEmployeeRequest.
     */
    public function store(StoreEmployeeRequest $request)
    {
        // Admins only.
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        // Insert the record. The model hashes the password automatically.
        Employee::create($request->validated());

        // Back to the list with a success message.
        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Show one employee. Laravel finds it from the ID in the URL (route model binding).
     */
    public function show(Employee $employee): View
    {
        // Admins only.
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.show', ['employee' => $employee]);
    }

    /**
     * Show the edit form, filled with the employee's current data.
     */
    public function edit(Employee $employee): View
    {
        // Admins only.
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.edit', ['employee' => $employee]);
    }

    /**
     * Save changes to an employee. The input is validated by UpdateEmployeeRequest.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        // Admins only.
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        // Take the validated input and drop an empty password before saving.
        $data = $request->validated();
        if (blank($data['password'] ?? null)) {
            unset($data['password']); // empty password = keep the old one
        }
        $employee->update($data);

        // Back to the list with a success message.
        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Delete an employee.
     */
    public function destroy(Employee $employee)
    {
        // Admins only.
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        // Remove the record from the database.
        $employee->delete();

        // Back to the list with a success message.
        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
