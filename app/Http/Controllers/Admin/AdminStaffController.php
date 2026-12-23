<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminPermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminStaffController extends Controller
{
    public function index(Request $request)
    {
        AdminPermissionService::ensureColumnExists();

        $allowedRoles = array_keys(AdminPermissionService::STAFF_ROLES);
        $query = User::whereIn('role', $allowedRoles)->latest('id');

        if ($request->filled('role') && in_array($request->role, $allowedRoles, true)) {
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

        $staff        = $query->paginate(20)->withQueryString();
        $roles        = AdminPermissionService::STAFF_ROLES;
        $tabs         = AdminPermissionService::TABS;
        $roleDefaults = AdminPermissionService::ROLE_DEFAULTS;

        return view('admin.staff.index', compact('staff', 'roles', 'tabs', 'roleDefaults'));
    }

    public function create()
    {
        AdminPermissionService::ensureColumnExists();

        $member       = null;
        $roles        = AdminPermissionService::STAFF_ROLES;
        $tabs         = AdminPermissionService::TABS;
        $roleDefaults = AdminPermissionService::ROLE_DEFAULTS;

        return view('admin.staff.form', compact('member', 'roles', 'tabs', 'roleDefaults'));
    }

    public function edit($id)
    {
        AdminPermissionService::ensureColumnExists();

        $allowedRoles = array_keys(AdminPermissionService::STAFF_ROLES);
        $member       = User::whereIn('role', $allowedRoles)->findOrFail($id);
        $roles        = AdminPermissionService::STAFF_ROLES;
        $tabs         = AdminPermissionService::TABS;
        $roleDefaults = AdminPermissionService::ROLE_DEFAULTS;

        return view('admin.staff.form', compact('member', 'roles', 'tabs', 'roleDefaults'));
    }

    public function store(Request $request)
    {
        AdminPermissionService::ensureColumnExists();

        $allowedRoles = array_keys(AdminPermissionService::STAFF_ROLES);

        $request->merge([
            'email' => trim((string) $request->input('email')),
            'phone' => trim((string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'name'              => 'required|string|max:191',
            'email'             => 'required|email|unique:users,email',
            'phone'             => 'required|string|max:25|unique:users,phone',
            'role'              => ['required', Rule::in($allowedRoles)],
            'assigned_hospital' => 'nullable|string|max:191',
            'password'          => 'required|string|min:6',
            'permissions'       => 'nullable|array',
        ]);

        $permissions = AdminPermissionService::sanitizePermissions($request->input('permissions', []));

        try {
            User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'phone'             => $validated['phone'],
                'role'              => $validated['role'],
                'assigned_hospital' => $validated['role'] === 'sales' ? ($validated['assigned_hospital'] ?? null) : null,
                'permissions'       => $permissions,
                'password'          => Hash::make($validated['password']),
                'status'            => 'active',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withInput()->withErrors([
                'phone' => 'This phone number or email is already registered with another account. Please use a different one.',
            ]);
        }

        $roleLabel = AdminPermissionService::STAFF_ROLES[$validated['role']] ?? ucfirst($validated['role']);
        return redirect()->route('admin.staff.index')->with('success', $roleLabel . ' account created successfully.');
    }

    public function update(Request $request, $id)
    {
        AdminPermissionService::ensureColumnExists();

        $allowedRoles = array_keys(AdminPermissionService::STAFF_ROLES);
        $user = User::whereIn('role', $allowedRoles)->findOrFail($id);

        $request->merge([
            'email' => trim((string) $request->input('email')),
            'phone' => trim((string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'name'              => 'required|string|max:191',
            'email'             => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'             => ['required', 'string', 'max:25', Rule::unique('users', 'phone')->ignore($user->id)],
            'role'              => ['required', Rule::in($allowedRoles)],
            'assigned_hospital' => 'nullable|string|max:191',
            'status'            => 'required|in:active,inactive',
            'password'          => 'nullable|string|min:6',
            'permissions'       => 'nullable|array',
        ]);

        $data = [
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'],
            'role'              => $validated['role'],
            'assigned_hospital' => $validated['role'] === 'sales' ? ($validated['assigned_hospital'] ?? null) : null,
            'permissions'       => AdminPermissionService::sanitizePermissions($request->input('permissions', [])),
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

        return redirect()->route('admin.staff.index')->with('success', 'Staff account & permissions updated successfully.');
    }

    public function destroy($id)
    {
        AdminPermissionService::ensureColumnExists();
        $allowedRoles = array_keys(AdminPermissionService::STAFF_ROLES);
        $user = User::whereIn('role', $allowedRoles)->findOrFail($id);
        $user->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff account deleted.');
    }
}
