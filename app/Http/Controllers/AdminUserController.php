<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(15);
        $roles = Role::all();
        $permissions = Permission::all();

        return view('frontend.admin.roles-permissions', compact('users', 'roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName'  => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name'         => $request->firstName . ' ' . $request->lastName,
            'email'        => $request->email,
            'password'     => Hash::make('password123'),
            'phone'        => $request->phone,
            'department'   => $request->department,
            'joining_date' => $request->joiningDate,
            'status'       => $request->status ?? 'Active',
        ]);

        $user->assignRole($request->role);

        return response()->json(['success' => true, 'message' => 'User created successfully!']);
    }

    public function assignRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|exists:roles,name']);
        $user->syncRoles($request->role);

        return response()->json(['success' => true, 'message' => 'Role assigned!']);
    }

    public function syncPermissions(Request $request, User $user)
    {
        $user->syncPermissions($request->permissions ?? []);
        return response()->json(['success' => true, 'message' => 'Permissions updated!']);
    }

    public function destroy(User $user)
    {
        if ($user->hasRole('super-admin') && User::role('super-admin')->count() === 1) {
            return response()->json(['success' => false, 'message' => 'Cannot delete the only Super Admin!']);
        }

        $user->delete();
        return response()->json(['success' => true, 'message' => 'User deleted!']);
    }
}