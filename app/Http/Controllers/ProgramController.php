<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
     public function index()
    {
        $departments = Department::get();
        $programs = Program::get();
        return view('frontend.admin.program', compact('departments', 'programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_title' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
        ]);

        // Check if program with same title already exists
        $existingProgram = Program::where('program_title', $request->program_title)->first();
        
        if ($existingProgram) {
            // Update existing program
            $existingProgram->duration = $request->duration;
            $existingProgram->save();
            $message = 'Program updated successfully!';
        } else {
            // Create new program
            Program::create([
                'program_title' => $request->program_title,
                'duration' => $request->duration,
            ]);
            $message = 'Program created successfully!';
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function edit($id)
    {
        $editprogram = Program::findOrFail($id);
        
        return response()->json([
            'editprogram' => $editprogram,
        ]);
    }

   public function update(Request $request, $id)
{
    $program = Program::find($id);
    if (!$program) {
        return response()->json([
            'success' => false,
            'message' => 'Program not found'
        ], 404);
    }

    // Validation
    $request->validate([
        'program_title' => 'required|string|max:255',
        'duration' => 'required|string|max:255',
    ]);

    // Update data
    $program->program_title = $request->program_title;
    $program->duration = $request->duration;
    $program->save();

    return response()->json([
        'success' => true,
        'message' => 'Program updated successfully'
    ]);
}

// ProgramController.php
public function destroy($id)
{
    $program = Program::find($id);

    if (!$program) {
        return response()->json([
            'success' => false,
            'message' => 'Program not found'
        ]);
    }

    $program->delete();

    return response()->json([
        'success' => true,
        'message' => 'Program deleted successfully'
    ]);
}

public function search(Request $request)
{
    $query = Program::query();
    
    if ($request->filled('program')) {
        $query->where('program_title', 'LIKE', '%' . $request->program . '%');
    }
    
    if ($request->filled('duration')) {
        $query->where('duration', 'LIKE', '%' . $request->duration . '%');
    }
    
    $programs = $query->get();
    
    return response()->json([
        'programs' => $programs
    ]);
}

}
