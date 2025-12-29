<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // public function store(Request $request)
    // {
    //     try {
    //         $created = [];
            
    //         // Store role if selected
    //         if ($request->has('role')) {
    //             $role = Role::firstOrCreate([
    //                 'name' => $request->role,
    //                 'guard_name' => 'web'
    //             ]);
    //             $created[] = "Role: {$role->name}";
    //         }

    //         // Store permissions if selected
    //         if ($request->has('permissions')) {
    //             foreach ($request->permissions as $permName) {
    //                 $permission = Permission::firstOrCreate([
    //                     'name' => $permName,
    //                     'guard_name' => 'web'
    //                 ]);
    //                 $created[] = "Permission: {$permission->name}";
                    
    //                 // Assign permission to role if role exists
    //                 if (isset($role)) {
    //                     $role->givePermissionTo($permission);
    //                 }
    //             }
    //         }

    //         if (empty($created)) {
    //             return back()->with('error', 'Please select at least one role or permission!');
    //         }

    //         return back()->with('success', 'Created: ' . implode(', ', $created));
    //     } catch (\Exception $e) {
    //         return back()->with('error', 'Error: ' . $e->getMessage());
    //     }
    // }

    public function updatePermissions(Request $request)
    {
        try {
            $request->validate([
                'role_id' => 'required|exists:roles,id',
                'permissions' => 'array'
            ]);

            $role = Role::findOrFail($request->role_id);
            
            // Convert permission IDs to permission names
            $permissionNames = [];
            if ($request->has('permissions') && !empty($request->permissions)) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $permissionNames = $permissions->pluck('name')->toArray();
            }
            
            // Sync permissions using names
            $role->syncPermissions($permissionNames);

            return response()->json(['success' => true, 'message' => "Permissions updated for role '{$role->name}' successfully!"]);
        } catch (\Exception $e) {
            \Log::error('Permission update error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name'
        ]);


        try {
            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web'
            ]);

            return back()->with('success', "Role '{$role->name}' created successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $role = Role::findOrFail($id);
            $roleName = $role->name;
            $role->delete();

            return response()->json(['success' => true, 'message' => "Role '{$roleName}' deleted successfully!"]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}