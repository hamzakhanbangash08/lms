<?php

// Add this to your FacultyController.php imports:
use App\Actions\GetFacultiesAction;

// Replace your existing index method with this:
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
    
    return view('frontend.admin.teachers', compact('departments', 'faculties'));
}