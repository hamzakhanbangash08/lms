<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Program;
use App\Models\Department;
use App\Models\Batch;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['program', 'department', 'batch', 'semester', 'user'])->get();
        $programs = Program::all();
        $departments = Department::with('program')->get();
        $batches = Batch::all();
        $semesters = Semester::all();
        
        return view('frontend.admin.students', compact('students', 'programs', 'departments', 'batches', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullName' => 'required|string|max:255',
            'fatherName' => 'required|string|max:255',
            'cnic' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'contact' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'program' => 'required|exists:programs,id',
            'batch' => 'required|exists:batches,id',
            'department' => 'required|exists:departments,id',
            'studentId' => 'required|string|unique:students,student_id',
            'admissionDate' => 'required|date',
            'semester' => 'nullable|exists:semesters,id',
            'status' => 'required|string',
            'profilePicture' => 'nullable|image|max:10000',
        ]);



        try {
            DB::beginTransaction();

            // Handle profile picture upload
            $profilePicture = null;
            if ($request->hasFile('profilePicture')) {
                $file = $request->file('profilePicture');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('profile'), $filename);
                $profilePicture = 'profile/' . $filename;
            }

            // Create user record (personal information)
            $user = User::create([
                'name' => $request->fullName,
                'father_name' => $request->fatherName,
                'cnic' => $request->cnic,
                'date_of_birth' => $request->dob,
                'gender' => $request->gender,
                'blood_group' => $request->bloodGroup,
                'phone_number' => $request->contact,
                'email' => $request->email,
                'profile_picture' => $profilePicture,
                'type' => 'Student',
                'status' => 'Active',
                'password' => Hash::make('password123') // Default password
            ]);

            // Create student record (enrollment information)
            Student::create([
                'user_id' => $user->id,
                'student_id' => $request->studentId,
                'program_id' => $request->program,
                'batch_id' => $request->batch,
                'department_id' => $request->department,
                'semester_id' => $request->semester,
                'admission_date' => $request->admissionDate,
                'is_late_admission' => $request->has('flexCheckDefault') ? 1 : 0,
                'status' => $request->status
            ]);

            DB::commit();

            // return response()->json([
            //     'success' => true,
            //     'message' => 'Student added successfully!'
            // ]);

            return redirect()->back()->with('success', 'Student added successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error adding student: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDepartmentsByProgram()
    {
        $departments = Department::with('program')->get();
        
        $groupedDepartments = [
            'Bachelor Programs (4 years)' => [],
            'DAE Programs (3 years)' => [],
            'Short Technical/Skill Courses (6 months)' => []
        ];

        foreach ($departments as $department) {
            if ($department->program) {
                $duration = $department->program->duration;
                
                if (strpos($duration, '4') !== false) {
                    $groupedDepartments['Bachelor Programs (4 years)'][] = $department;
                } elseif (strpos($duration, '3') !== false) {
                    $groupedDepartments['DAE Programs (3 years)'][] = $department;
                } elseif (strpos($duration, '6') !== false || strpos($duration, 'month') !== false) {
                    $groupedDepartments['Short Technical/Skill Courses (6 months)'][] = $department;
                }
            }
        }

        return response()->json($groupedDepartments);
    }

    public function edit($id)
    {
        try {
            $student = Student::with(['user', 'program', 'department', 'batch', 'semester'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'student' => $student
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fullName' => 'required|string|max:255',
            'fatherName' => 'required|string|max:255',
            'cnic' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'contact' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . Student::findOrFail($id)->user_id,
            'program' => 'required|exists:programs,id',
            'batch' => 'required|exists:batches,id',
            'department' => 'required|exists:departments,id',
            'studentId' => 'required|string|unique:students,student_id,' . $id,
            'admissionDate' => 'required|date',
            'semester' => 'nullable|exists:semesters,id',
            'status' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $student = Student::with('user')->findOrFail($id);
            
            // Handle profile picture upload
            $profilePicture = $student->user->profile_picture;
            if ($request->hasFile('profilePicture')) {
                // Delete old picture
                if ($profilePicture && file_exists(public_path($profilePicture))) {
                    unlink(public_path($profilePicture));
                }
                
                $file = $request->file('profilePicture');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('profile'), $filename);
                $profilePicture = 'profile/' . $filename;
            }

            // Update user record
            $student->user->update([
                'name' => $request->fullName,
                'father_name' => $request->fatherName,
                'cnic' => $request->cnic,
                'date_of_birth' => $request->dob,
                'gender' => $request->gender,
                'blood_group' => $request->bloodGroup,
                'phone_number' => $request->contact,
                'email' => $request->email,
                'profile_picture' => $profilePicture,
            ]);

            // Update student record
            $student->update([
                'student_id' => $request->studentId,
                'program_id' => $request->program,
                'batch_id' => $request->batch,
                'department_id' => $request->department,
                'semester_id' => $request->semester,
                'admission_date' => $request->admissionDate,
                'status' => $request->status
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Student updated successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error updating student: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $student = Student::with(['program', 'department', 'batch', 'semester', 'user'])->findOrFail($id);
            
            // Delete profile picture if exists
            if ($student->user->profile_picture && file_exists(public_path($student->user->profile_picture))) {
                unlink(public_path($student->user->profile_picture));
            }
            
            // Delete student record first (foreign key constraint)
            $student->delete();
            
            // Delete user record
            $student->user->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Student deleted successfully!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting student: ' . $e->getMessage()
            ], 500);
        }
    }
}
