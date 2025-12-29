<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Faculty;
use App\Models\Department;
use App\Actions\GetFacultiesAction;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index(Request $request, GetFacultiesAction $action)
{
    if ($request->ajax()) {
        $filters = $request->only(['search', 'department', 'designation', 'status']);
        $faculties = $action->handle($filters);

        return response()->json([
            'success' => true,
            'faculties' => $faculties
        ]);
    }

    $departments = Department::all();
    $faculties = $action->handle([]);
    
    // Debug: Check for orphaned faculty records
    $allFaculties = Faculty::all();
    $facultiesWithUsers = Faculty::whereHas('user')->get();
    
    if ($allFaculties->count() !== $facultiesWithUsers->count()) {
        \Log::info('Orphaned faculty records found:', [
            'total_faculty' => $allFaculties->count(),
            'faculty_with_users' => $facultiesWithUsers->count(),
            'orphaned_ids' => $allFaculties->whereNotIn('id', $facultiesWithUsers->pluck('id'))->pluck('id')
        ]);
    }

    // Clean up orphaned faculty records
    $this->cleanupOrphanedFaculties();
    
    return view('frontend.admin.teachers', compact('departments', 'faculties'));
}


    public function store(Request $request)
{
    $request->validate([
        'name' => 'nullable|string|max:255',
        'email' => 'nullable|email|unique:users,email',
        'father_name' => 'required|string|max:255',
        'cnic' => 'nullable|string|max:20',
        'date_of_birth' => 'nullable|date',
        'gender' => 'nullable|in:Male,Female',
        'phone_number' => 'nullable|string|max:20',
        'department_id' => 'nullable|exists:departments,id',
        'designation_id' => 'required|string|max:255',
        'experience' => 'nullable|integer|min:0',
        'joining_date' => 'nullable|date',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10000'
    ]);

    try {
        // Handle profile image upload
        $profileImage = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('profile'), $imageName);
            $profileImage = 'profile/' . $imageName;
        }

        // Create user record
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('password123'), // Default password
            'father_name' => $request->father_name,
            'cnic' => $request->cnic,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'phone_number' => $request->phone_number,
            'marital_status' => $request->marital_status,
            'profile_picture' => $profileImage,
            'type' => 'Faculty',
            'status' => 'Active',
        ]);

        // Create faculty record - skip designation_id for now since it's integer field
        Faculty::create([
            'user_id' => $user->id,
            'department_id' => $request->department_id,
            'total_experience' => $request->experience,
            'joining_date' => $request->joining_date
        ]);

        return back()->with('success', 'Faculty member added successfully!');
    } catch (\Exception $e) {
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}

public function show($id)
{
    $faculty = Faculty::with('user', 'department')->findOrFail($id);
    
    if (request()->ajax()) {
        return response()->json($faculty);
    }
    
    return view('frontend.admin.profile-detail', compact('faculty'));
}

public function edit($id)
{
    $faculty = Faculty::with('user', 'department')->findOrFail($id);
    $departments = Department::all();
    
    return response()->json([
        'faculty' => $faculty,
        'departments' => $departments
    ]);
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'nullable|string|max:255',
        'email' => 'nullable|email',
        'father_name' => 'nullable|string|max:255',
        'cnic' => 'nullable|string|max:20',
        'date_of_birth' => 'nullable|date',
        'gender' => 'nullable|in:Male,Female',
        'phone_number' => 'nullable|string|max:20',
        'marital_status' => 'nullable|string|max:50',
        'department_id' => 'nullable|numeric',
        'designation_id' => 'nullable|numeric',
        'experience' => 'nullable|numeric|min:0',
        'joining_date' => 'nullable|date'
    ]);
    try {
        $faculty = Faculty::with('user')->findOrFail($id);
        
        // Update user record - only update fields that have values
        $userUpdateData = array_filter([
            'name' => $request->name,
            'email' => $request->email,
            'father_name' => $request->father_name,
            'cnic' => $request->cnic,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'phone_number' => $request->phone_number,
            'marital_status' => $request->marital_status
        ], function($value) { return !is_null($value) && $value !== ''; });
        
        if (!empty($userUpdateData)) {
            $faculty->user->update($userUpdateData);
        }

        // Update faculty record - only update fields that have values
        $facultyUpdateData = array_filter([
            'department_id' => $request->department_id ?: null,
            'designation_id' => $request->designation_id ?: null,
            'total_experience' => $request->experience,
            'joining_date' => $request->joining_date
        ], function($value) { return !is_null($value) && $value !== ''; });
        
        if (!empty($facultyUpdateData)) {
            $faculty->update($facultyUpdateData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Faculty updated successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error updating faculty: ' . $e->getMessage()
        ], 500);
    }
}

public function bulkUpload(Request $request)
{
    try {
        $request->validate([
            'facultyFile' => 'required|file|mimes:csv'
        ]);

        $file = $request->file('facultyFile');
        $data = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($data);
        $successCount = 0;
        $errors = [];
        
        foreach ($data as $rowIndex => $row) {
            try {
                if (empty(array_filter($row))) continue; // Skip empty rows
                
                $rowData = array_combine($header, $row);
                
                // Validate required fields
                if (empty($rowData['name']) || empty($rowData['email'])) {
                    $errors[] = "Row " . ($rowIndex + 2) . ": Name and email are required";
                    continue;
                }
                
                // Check if email already exists
                if (User::where('email', $rowData['email'])->exists()) {
                    $errors[] = "Row " . ($rowIndex + 2) . ": Email {$rowData['email']} already exists";
                    continue;
                }
                
                // Find department
                $departmentId = null;
                if (!empty($rowData['department_id'])) {
                    if (is_numeric($rowData['department_id'])) {
                        $departmentId = $rowData['department_id'];
                    } else {
                        $deptName = trim($rowData['department_id']);
                        $dept = Department::where('department_name', 'LIKE', '%' . $deptName . '%')
                                         ->orWhere('department_name', $deptName)
                                         ->first();
                        if (!$dept) {
                            // Try exact matches for common variations
                            $deptMappings = [
                                'Computer Science' => 'Computer Science',
                                'Mathematics' => 'Management Sciences', 
                                'Physics' => 'Electrical Engineering',
                                'CS' => 'Computer Science',
                                'Math' => 'Management Sciences',
                                'EE' => 'Electrical Engineering'
                            ];
                            if (isset($deptMappings[$deptName])) {
                                $dept = Department::where('department_name', $deptMappings[$deptName])->first();
                            }
                        }
                        if (!$dept) {
                            $errors[] = "Row " . ($rowIndex + 2) . ": Department '{$deptName}' not found. Available: " . Department::pluck('department_name')->implode(', ');
                            continue;
                        }
                        $departmentId = $dept->id;
                    }
                }
                
                // Format dates
                $dateOfBirth = null;
                if (!empty($rowData['date_of_birth'])) {
                    try {
                        $dateOfBirth = date('Y-m-d', strtotime($rowData['date_of_birth']));
                    } catch (\Exception $e) {
                        $errors[] = "Row " . ($rowIndex + 2) . ": Invalid date format for date_of_birth";
                        continue;
                    }
                }
                
                $joiningDate = null;
                if (!empty($rowData['joining_date'])) {
                    try {
                        // Handle different date formats
                        $dateStr = trim($rowData['joining_date']);
                        if (strpos($dateStr, '/') !== false) {
                            // Handle MM/DD/YYYY format
                            $joiningDate = date('Y-m-d', strtotime($dateStr));
                        } else {
                            $joiningDate = date('Y-m-d', strtotime($dateStr));
                        }
                    } catch (\Exception $e) {
                        $errors[] = "Row " . ($rowIndex + 2) . ": Invalid date format for joining_date: {$rowData['joining_date']}";
                        continue;
                    }
                }
                
                // Handle profile image
                $profileImage = null;
                if (!empty($rowData['profile_image'])) {
                    $imagePath = trim($rowData['profile_image']);
                    // Check if image file exists in public/profile directory
                    if (file_exists(public_path('profile/' . $imagePath))) {
                        $profileImage = 'profile/' . $imagePath;
                    }
                }
                
                // Create user
                $user = User::create([
                    'name' => trim($rowData['name']),
                    'email' => trim($rowData['email']),
                    'password' => bcrypt('password123'),
                    'father_name' => trim($rowData['father_name'] ?? ''),
                    'cnic' => trim($rowData['cnic'] ?? ''),
                    'date_of_birth' => $dateOfBirth,
                    'gender' => ucfirst(strtolower(trim($rowData['gender'] ?? ''))),
                    'phone_number' => trim($rowData['phone_number'] ?? ''),
                    'marital_status' => ucfirst(strtolower(trim($rowData['marital_status'] ?? ''))),
                    'profile_picture' => $profileImage,
                    'type' => 'Faculty',
                    'status' => 'Active'
                ]);
                
                // Create faculty
                Faculty::create([
                    'user_id' => $user->id,
                    'department_id' => $departmentId,
                    'designation_id' => null, // Set to null since it's expecting integer but we have text
                    'total_experience' => intval($rowData['experience'] ?? 0),
                    'joining_date' => $joiningDate
                ]);
                
                $successCount++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($rowIndex + 2) . ": " . $e->getMessage();
            }
        }
        
        $message = "Successfully uploaded {$successCount} faculty members.";
        if (count($errors) > 0) {
            $message .= " Errors: " . implode('; ', array_slice($errors, 0, 5));
        }
        
        if (request()->ajax()) {
            return response()->json([
                'success' => $successCount > 0,
                'message' => $message,
                'uploaded' => $successCount,
                'errors' => count($errors),
                'error_details' => $errors
            ]);
        }
        
        // For non-AJAX requests, redirect with session data
        if ($successCount > 0) {
            return redirect()->route('faculty.index')->with('success', $message);
        } else {
            return redirect()->route('faculty.index')->with('error', 'Upload failed: ' . implode('; ', array_slice($errors, 0, 3)));
        }
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Upload failed: ' . $e->getMessage()
        ]);
    }
}

private function cleanupOrphanedFaculties()
{
    // Find faculty records without associated users
    $orphanedFaculties = Faculty::whereDoesntHave('user')->get();
    
    foreach ($orphanedFaculties as $faculty) {
        // Delete orphaned faculty records
        $faculty->delete();
        \Log::info('Deleted orphaned faculty record with ID: ' . $faculty->id);
    }
}

public function destroy($id)
{
    try {
        $faculty = Faculty::with('user')->findOrFail($id);
        
        // Delete the user record (this will cascade delete the faculty record if set up properly)
        $faculty->user->delete();
        
        // Delete the faculty record
        $faculty->delete();
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Faculty deleted successfully!'
            ]);
        }
        
        return redirect()->back()->with('success', 'Faculty deleted successfully!');
    } catch (\Exception $e) {
        if (request()->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting faculty: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()->with('error', 'Error deleting faculty: ' . $e->getMessage());
    }
}


}
