<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::where('role', 'employee')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'nip' => 'required|string|max:20|unique:'.User::class,
            'position' => 'required|string|max:255',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['role'] = 'employee';
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function destroy(User $employee)
    {
        if ($employee->role !== 'employee') {
            abort(403);
        }
        $employee->delete();
        return back()->with('success', 'Employee deleted.');
    }
}
