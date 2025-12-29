<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Department;
use App\Models\Batch;
use App\Models\Semester;
use App\Models\DropdownGroup;
use App\Models\DropdownGroupList;
use App\Models\Course;
use App\Actions\GetCoursesAction;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request, GetCoursesAction $action)
    {
        if ($request->ajax()) {
            $filters = $request->only(['program', 'batch', 'department', 'semester', 'course', 'status']);
            $courses = $action->handle($filters);
            return response()->json(['courses' => $courses]);
        }

        $programs = Program::all();
        $departments = Department::all();
        $batches = Batch::all();
        $semesters = Semester::all();
        $instructors = DropdownGroupList::whereHas('dropdownGroup', function($query) {
            $query->where('name', 'Instructor');
        })->get();
        
        $courses = $action->handle();
        
        return view('frontend.admin.manage-courses', compact('programs', 'departments', 'batches', 'semesters', 'instructors', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:255',
            'credit_hours' => 'required|integer',
            'minimum_contact_hours' => 'required|integer',
            'program_id' => 'required|exists:programs,id',
            'department_id' => 'required|exists:departments,id',
            'semester_id' => 'required|exists:semesters,id',
            'batch_id' => 'required|exists:batches,id',
            'instructor_dropdown_id' => 'required|exists:dropdown_group_list,id',
            'is_optional' => 'boolean',
            'course_options' => 'array'
        ]);

        $data = [
            'course_name' => $request->course_name,
            'course_code' => $request->course_code,
            'credit_hours' => $request->credit_hours,
            'minimum_contact_hours' => $request->minimum_contact_hours,
            'program_id' => $request->program_id,
            'department_id' => $request->department_id,
            'semester_id' => $request->semester_id,
            'batch_id' => $request->batch_id,
            'instructor_dropdown_id' => $request->instructor_dropdown_id,
            'course_description' => $request->course_description,
            'is_optional' => $request->has('is_optional'),
            'course_options' => $request->course_options,
            'status' => 'Active'
        ];

        // Check if course_id is provided for update
        if ($request->has('course_id') && $request->course_id) {
            $course = Course::findOrFail($request->course_id);
            $course->update($data);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Course updated successfully!']);
            }
            return redirect()->route('course.index')->with('success', 'Course updated successfully!');
        } else {
            Course::create($data);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Course created successfully!']);
            }
            return redirect()->route('course.index')->with('success', 'Course added successfully!');
        }
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return response()->json(['course' => $course]);
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();
        return redirect()->route('course.index')->with('success', 'Course deleted successfully!');
    }
}
