<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use App\Models\Program;
use App\Models\Department;
use App\Models\Batch;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\SemesterDetail;
use App\Actions\GetSemestersAction;

class SemesterController extends Controller
{
    public function index(Request $request, GetSemestersAction $action)
    {
        if ($request->ajax()) {
            $filters = $request->only(['department', 'program', 'batch', 'semester']);
            $semesters = $action->handle($filters);
            return response()->json(['semesters' => $semesters]);
        }

        $semesters = $action->handle();
        $programs = Program::all();
        $departments = Department::all();
        $batches = Batch::with('program')->get();
        
        return view('frontend.admin.semesters', compact('programs', 'departments', 'batches', 'semesters'));
    }



public function store(Request $request)
{
    $request->validate([
        'program_id'     => 'required',
        'department_id'  => 'required',
        'batch_id'       => 'required',
        'semester_name'  => 'required',
        'courses'        => 'required|array|min:1'
    ]);

    if ($request->semester_id) {
        // Update existing semester
        $semester = Semester::findOrFail($request->semester_id);
        $semester->update([
            'program_id'    => $request->program_id,
            'department_id' => $request->department_id,
            'batch_id'      => $request->batch_id,
            'semester_name' => $request->semester_name,
        ]);
        
        // Delete existing courses and add new ones
        $semester->details()->delete();
        $message = 'Semester updated successfully';
    } else {
        // Create new semester
        $semester = Semester::create([
            'program_id'    => $request->program_id,
            'department_id' => $request->department_id,
            'batch_id'      => $request->batch_id,
            'semester_name' => $request->semester_name,
        ]);
        $message = 'Semester added successfully';
    }

    // Save courses
    foreach ($request->courses as $course) {
        if ($course) {
            SemesterDetail::create([
                'semester_id' => $semester->id,
                'course_code' => $course
            ]);
        }
    }

    if ($request->ajax()) {
        return response()->json(['success' => true, 'message' => $message]);
    }
    
    return back()->with('success', $message);
}

public function edit($id)
{
    try {
        $semester = Semester::with(['details', 'program', 'department', 'batch'])->findOrFail($id);
        return response()->json(['semester' => $semester]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 404);
    }
}

public function destroy($id)
{
    try {
        $semester = Semester::findOrFail($id);
        $semester->details()->delete(); // Delete related semester details first
        $semester->delete();
        
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}

}
