<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get();
        $roles = Role::all();
        return view('frontend.admin.users', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'type' => 'required|in:Student,Faculty,Admin',
            'status' => 'required|in:Active,Inactive',
        ]);

        $user = User::create([
            'role_id' => $request->role_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'cnic' => $request->cnic,
            'father_name' => $request->father_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'blood_group' => $request->blood_group,
            'marital_status' => $request->marital_status,
            'type' => $request->type,
            'nationality' => $request->nationality,
            'religion' => $request->religion,
            'status' => $request->status,
        ]);

        // Assign role using Spatie
        if ($request->role_id) {
            $role = Role::find($request->role_id);
            $user->assignRole($role->name);
        }

        return back()->with('success', 'User created successfully!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role_id' => 'required|exists:roles,id',
            'type' => 'required|in:Student,Faculty,Admin',
            'status' => 'required|in:Active,Inactive',
        ]);

        $user->update([
            'role_id' => $request->role_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'cnic' => $request->cnic,
            'father_name' => $request->father_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'blood_group' => $request->blood_group,
            'marital_status' => $request->marital_status,
            'type' => $request->type,
            'nationality' => $request->nationality,
            'religion' => $request->religion,
            'status' => $request->status,
        ]);

        // Update role
        $role = Role::find($request->role_id);
        $user->syncRoles([$role->name]);

        return back()->with('success', 'User updated successfully!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return back()->with('success', 'User deleted successfully!');
    }
}