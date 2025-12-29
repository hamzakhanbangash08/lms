<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Department;
use App\Models\DropdownGroup;
use App\Actions\GetDepartmentsAction;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request, GetDepartmentsAction $action)
    {
        if ($request->ajax()) {
            $filters = $request->only(['program', 'department_name', 'hod']);
            $departments = $action->handle($filters);
            return response()->json(['departments' => $departments]);
        }

        $departments = $action->handle();
        $programs = Program::all();
        
        // Get Head of Department dropdown group and its items
        $hodDropdownGroup = DropdownGroup::where('name', 'Head Of Department')->first();
        $headOfDepartments = $hodDropdownGroup ? $hodDropdownGroup->dropdownGroupLists : collect();
        
        return view('frontend.admin.departments', compact('programs', 'headOfDepartments', 'departments'));
    }


    public function store(Request $request)
    {
        // Check if this is an update operation
        if ($request->has('department_id') && $request->department_id) {
            return $this->update($request);
        }

        $request->validate([
            'program_id'       => 'required|array',
            'department_name'  => 'required|string|max:255',
            'hod_id'           => 'required|integer|exists:dropdown_group_list,id',
            'email'            => 'required|email',
            'mobile'           => 'required',
           'status' => 'required|in:Active,Inactive,Pending',
            'profile_picture'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('departments'), $fileName);
            $imagePath = 'departments/' . $fileName;
        }

        foreach ($request->program_id as $programId) {
            Department::create([
                'program_id'       => $programId,
                'department_name'  => $request->department_name,
                'hod_id'           => $request->hod_id, // Foreign key to dropdown_group_list
                'profile_picture'  => $imagePath,
                'email'            => $request->email,
                'mobile'           => $request->mobile,
                'status'           => $request->status,
            ]);
        }

        return redirect()->back()->with('success', 'Department data are submitted successfully!');
    }

    private function update(Request $request)
    {
        $request->validate([
            'department_id'    => 'required|exists:departments,id',
            'program_id'       => 'required|exists:programs,id',
            'department_name'  => 'required|string|max:255',
            'hod_id'           => 'required|integer|exists:dropdown_group_list,id',
            'email'            => 'required|email',
            'mobile'           => 'required',
            'status'           => 'required|in:Active,Inactive,Pending',
            'profile_picture'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $department = Department::findOrFail($request->department_id);
        $imagePath = $department->profile_picture;

        if ($request->hasFile('profile_picture')) {
            // Delete old image if exists
            if ($imagePath && file_exists(public_path($imagePath))) {
                unlink(public_path($imagePath));
            }
            
            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('departments'), $fileName);
            $imagePath = 'departments/' . $fileName;
        }

        $department->update([
            'program_id'       => $request->program_id,
            'department_name'  => $request->department_name,
            'hod_id'           => $request->hod_id,
            'profile_picture'  => $imagePath,
            'email'            => $request->email,
            'mobile'           => $request->mobile,
            'status'           => $request->status,
        ]);

        return redirect()->back()->with('success', 'Department updated successfully!');
    }

    public function destroy(Department $department)
    {
        // Delete profile picture if exists
        if ($department->profile_picture && file_exists(public_path($department->profile_picture))) {
            unlink(public_path($department->profile_picture));
        }

        // Delete department record
        $department->delete();

        return response()->json([
            'success' => true,
            'message' => 'Department deleted successfully!'
        ]);
    }

    public function edit(Department $department)
    {
        return response()->json([
            'department' => $department->load(['program', 'headOfDepartment'])
        ]);
    }
}
