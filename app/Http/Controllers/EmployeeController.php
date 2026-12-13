<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.index', ['employees' => Employee::all()]);
    }

    public function create(): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        Employee::create($request->validated());

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.show', ['employee' => $employee]);
    }

    public function edit(Employee $employee): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.edit', ['employee' => $employee]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        $data = $request->validated();
        if (blank($data['password'] ?? null)) {
            unset($data['password']); // empty password = keep the old one
        }
        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
