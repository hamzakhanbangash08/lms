<?php

namespace App\Http\Controllers;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
class RolesPresmissionController extends Controller
{
    public function index()
    {
        // Get all roles with their permissions and users
        $roles = Role::with('permissions')->get();
        $users = User::with('role')->latest()->get();
        $permissions = Permission::all();
        return view('frontend.admin.roles-permissions', compact('roles', 'users', 'permissions'));
    }

    // User management methods
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'role_id' => 'required|exists:roles,id',
            'type' => 'nullable|in:Student,Faculty,Admin',
            'status' => 'required|in:Active,Inactive',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle profile picture upload
        $profilePicturePath = null;
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('profile'), $filename);
            $profilePicturePath = 'profile/' . $filename;
        }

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
            'profile_picture' => $profilePicturePath,
        ]);

        // Assign role using Spatie
        if ($request->role_id) {
            $role = Role::find($request->role_id);
            $user->assignRole($role->name);
            
            // Also give user direct permissions from the role
            foreach ($role->permissions as $permission) {
                $user->givePermissionTo($permission->name);
            }
        }

        return back()->with('success', 'User created successfully!');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role_id' => 'required|exists:roles,id',
            'type' => 'nullable|in:Student,Faculty,Admin',
            'status' => 'required|in:Active,Inactive',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle profile picture upload
        $profilePicturePath = $user->profile_picture;
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture
            if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
                unlink(public_path($user->profile_picture));
            }
            
            $file = $request->file('profile_picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('profile'), $filename);
            $profilePicturePath = 'profile/' . $filename;
        }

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
            'profile_picture' => $profilePicturePath,
        ]);

        // Update role
        $role = Role::find($request->role_id);
        $user->syncRoles([$role->name]);
        
        // Sync direct permissions
        $user->syncPermissions($role->permissions->pluck('name')->toArray());

        return response()->json(['success' => true, 'message' => 'User updated successfully!']);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Delete profile picture if exists
        if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
            unlink(public_path($user->profile_picture));
        }
        
        $user->delete();
        
        return back()->with('success', 'User deleted successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'string'
        ]);


        dd('hamza khan');

        $created = [];
        foreach ($request->permissions as $permName) {
            // normalize name (optional)
            $permName = trim($permName);
            if ($permName === '') continue;

            $permission = Permission::firstOrCreate([
                'name' => $permName,
                'guard_name' => 'web'
            ]);
            $created[] = $permission->name;
        }

        return back()->with('success', 'Permissions created: ' . implode(', ', $created));
    }

    public function storeRole(Request $request)
    {
        try {
            $created = [];
            $role = null;
            
            // Store role if selected
            if ($request->has('role')) {
                $role = Role::firstOrCreate([
                    'name' => $request->role,
                    'guard_name' => 'web'
                ]);
                $created[] = "Role: {$role->name}";
            }

            // Store permissions and assign to role
            if ($request->has('permissions')) {
                foreach ($request->permissions as $permName) {
                    $permission = Permission::firstOrCreate([
                        'name' => $permName,
                        'guard_name' => 'web'
                    ]);
                    $created[] = "Permission: {$permission->name}";
                    
                    // Assign permission to role if role exists
                    if ($role) {
                        $role->givePermissionTo($permission);
                    }
                }
            }

            if (empty($created)) {
                return back()->with('error', 'Please select at least one role or permission!');
            }

            return back()->with('success', 'Created: ' . implode(', ', $created));
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    
    // Check role permissions
    public function getRolePermissions($roleId)
    {
        $role = Role::with('permissions')->find($roleId);
        
        if (!$role) {
            return response()->json(['error' => 'Role not found'], 404);
        }
        
        return response()->json([
            'role' => $role->name,
            'permissions' => $role->permissions->pluck('name')
        ]);
    }
}
