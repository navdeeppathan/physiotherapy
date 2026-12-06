<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminStaffController extends Controller
{
    public function index(Request $request)
    {
        LeadService::ensureTablesExist();

        $query = User::whereIn('role', ['sales', 'telecaller'])->latest('id');

        if ($request->filled('role') && in_array($request->role, ['sales', 'telecaller'])) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('assigned_hospital', 'like', "%{$s}%");
            });
        }

        $staff = $query->paginate(20)->withQueryString();

        return view('admin.staff.index', compact('staff'));
    }

    public function store(Request $request)
    {
        LeadService::ensureTablesExist();

        $request->merge([
            'email' => trim((string) $request->input('email')),
            'phone' => trim((string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'name'              => 'required|string|max:191',
            'email'             => 'required|email|unique:users,email',
            'phone'             => 'required|string|max:25|unique:users,phone',
            'role'              => 'required|in:sales,telecaller',
            'assigned_hospital' => 'nullable|string|max:191',
            'password'          => 'required|string|min:6',
        ]);

        try {
            User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'phone'             => $validated['phone'],
                'role'              => $validated['role'],
                'assigned_hospital' => $validated['role'] === 'sales' ? ($validated['assigned_hospital'] ?? null) : null,
                'password'          => Hash::make($validated['password']),
                'status'            => 'active',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withInput()->withErrors([
                'phone' => 'This phone number or email is already registered with another account. Please use a different one.',
            ]);
        }

        return redirect()->route('admin.staff.index')->with('success', ucfirst($validated['role']) . ' account created successfully.');
    }

    public function update(Request $request, $id)
    {
        LeadService::ensureTablesExist();
        $user = User::whereIn('role', ['sales', 'telecaller'])->findOrFail($id);

        $request->merge([
            'email' => trim((string) $request->input('email')),
            'phone' => trim((string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'name'              => 'required|string|max:191',
            'email'             => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'             => ['required', 'string', 'max:25', Rule::unique('users', 'phone')->ignore($user->id)],
            'role'              => 'required|in:sales,telecaller',
            'assigned_hospital' => 'nullable|string|max:191',
            'status'            => 'required|in:active,inactive',
            'password'          => 'nullable|string|min:6',
        ]);

        $data = [
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'],
            'role'              => $validated['role'],
            'assigned_hospital' => $validated['role'] === 'sales' ? ($validated['assigned_hospital'] ?? null) : null,
            'status'            => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        try {
            $user->update($data);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withInput()->withErrors([
                'phone' => 'This phone number or email is already registered with another account.',
            ]);
        }

        return redirect()->route('admin.staff.index')->with('success', 'Staff account updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::whereIn('role', ['sales', 'telecaller'])->findOrFail($id);
        $user->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff account deleted.');
    }
}
