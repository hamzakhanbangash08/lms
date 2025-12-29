<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Department;
use App\Models\Batch;
use App\Models\Semester;
use App\Models\Course;
use App\Models\OnlineClass;
use App\Actions\GetOnlineClassesAction;
use Illuminate\Http\Request;

class OnlineClassController extends Controller
{
    public function index(Request $request, GetOnlineClassesAction $action)
    {
        if ($request->ajax()) {
            $filters = $request->only(['program', 'department', 'batch', 'semester', 'course', 'status']);
            $onlineClasses = $action->handle($filters);
            return response()->json(['onlineClasses' => $onlineClasses]);
        }

        $programs = Program::all();
        $departments = Department::all();
        $batches = Batch::all();
        $semesters = Semester::all();
        $courses = Course::all();
        $onlineClasses = $action->handle();
        
        return view('frontend.admin.online-classes', compact('programs', 'departments', 'batches', 'semesters', 'courses', 'onlineClasses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id',
            'department_id' => 'required|exists:departments,id',
            'semester_id' => 'required|exists:semesters,id',
            'batch_id' => 'required|exists:batches,id',
            'course_id' => 'required|exists:courses,id',
            'day_date' => 'required|date',
            'time' => 'required',
            'status' => 'required|in:Active,Pending,Inactive'
        ]);

        // Check if online_class_id is provided for update
        if ($request->has('online_class_id') && $request->online_class_id) {
            $onlineClass = OnlineClass::findOrFail($request->online_class_id);
            $onlineClass->update([
                'program_id' => $request->program_id,
                'department_id' => $request->department_id,
                'semester_id' => $request->semester_id,
                'batch_id' => $request->batch_id,
                'course_id' => $request->course_id,
                'course_code' => $request->course_code,
                'description' => $request->description,
                'day_date' => $request->day_date,
                'time' => $request->time,
                'meeting_type' => $request->meeting_type,
                'meeting_link' => $request->meeting_link,
                'status' => $request->status
            ]);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Online class updated successfully!']);
            }
            return redirect()->route('online-classes.index')->with('success', 'Online class updated successfully!');
        } else {
            OnlineClass::create([
                'program_id' => $request->program_id,
                'department_id' => $request->department_id,
                'semester_id' => $request->semester_id,
                'batch_id' => $request->batch_id,
                'course_id' => $request->course_id,
                'course_code' => $request->course_code,
                'description' => $request->description,
                'day_date' => $request->day_date,
                'time' => $request->time,
                'meeting_type' => $request->meeting_type,
                'meeting_link' => $request->meeting_link,
                'status' => $request->status
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Online class created successfully!']);
        }
        
        return redirect()->route('online-classes.index')->with('success', 'Online class created successfully!');
    }

    public function edit($id)
    {
        $onlineClass = OnlineClass::findOrFail($id);
        return response()->json(['onlineClass' => $onlineClass]);
    }

    public function destroy($id)
    {
        OnlineClass::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Online class deleted successfully!']);
    }

    public function getCourseCode($courseId)
    {
        $course = Course::find($courseId);
        return response()->json(['course_code' => $course ? $course->course_code : '']);
    }
}
