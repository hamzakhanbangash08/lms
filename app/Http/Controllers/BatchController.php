<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Program;
use App\Actions\GetBatchesAction;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function index(Request $request, GetBatchesAction $action)
    {
        if ($request->ajax()) {
            $filters = $request->only(['program', 'session', 'batch_name']);
            $batches = $action->handle($filters);
            return response()->json(['batches' => $batches]);
        }

        $batches = $action->handle();
        $programs = Program::all();
        return view('frontend.admin.batch', compact('programs', 'batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'batchName' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-_]+$/',
            'session_year' => 'required|string|max:255',
            'program_id' => 'required|exists:programs,id'
        ]);

        $data = [
            'batch_name' => $request->batchName,
            'session_year' => $request->session_year,
            'program_id' => $request->program_id
        ];

        // Check if batch_id is provided for update
        if ($request->has('batch_id') && $request->batch_id) {
            $batch = Batch::findOrFail($request->batch_id);
            $batch->update($data);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Batch updated successfully!']);
            }
            return back()->with('success', 'Batch updated successfully!');
        } else {
            Batch::create($data);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Batch created successfully!']);
            }
            return back()->with('success', 'Batch created successfully!');
        }
    }

    public function edit($id)
    {
        $batch = Batch::with('program')->findOrFail($id);
        return response()->json(['batch' => $batch]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'batchName' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-_]+$/',
            'session_year' => 'required|string|max:255',
            'program_id' => 'required|exists:programs,id'
        ]);

        $batch = Batch::findOrFail($id);
        $batch->update([
            'batch_name' => $request->batchName,
            'session_year' => $request->session_year,
            'program_id' => $request->program_id
        ]);

        return response()->json(['success' => true, 'message' => 'Batch updated successfully!']);
    }

    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->delete();
        
        return response()->json(['success' => true]);
    }
}
