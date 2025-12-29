<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name'
        ]);

      
        try {
            $permission = Permission::create([
                'name' => $request->name,
                'guard_name' => 'web'
            ]);

            return back()->with('success', "Permission '{$permission->name}' created successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id
        ]);

        try {
            $permission = Permission::findOrFail($id);
            $permission->update([
                'name' => $request->name
            ]);

            return response()->json(['success' => true, 'message' => "Permission '{$permission->name}' updated successfully!"]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    function destroy($id)
    {
        try {
            $permission = Permission::findOrFail($id);
            $permissionName = $permission->name;
            $permission->delete();

            return response()->json(['success' => true, 'message' => "Permission '{$permissionName}' deleted successfully!"]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
