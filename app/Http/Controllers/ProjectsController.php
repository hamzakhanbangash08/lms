<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Project;

class ProjectsController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Validation
            if ($request->filled('project_id')) {
                $validate = Validator::make($request->all(), [
                    'project_id'   => 'required|exists:projects,id',
                    'project_services' => 'nullable|array',
                    'documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
                ]);
            } else {
                $validate = Validator::make(
                    $request->all(),
                    [
                    'company_id'   => 'required|integer',
                    'client_id'    => 'required|integer',
                    'title'        => 'required|string',
                    'description'  => 'nullable|string',
                    'address'      => 'nullable|string',
                    'code' => 'nullable|string',
                    'dropdown_id'  => 'nullable|integer',
                    'sector_id'    => 'nullable|integer',
                    'resource_id'  => 'nullable|array',
                    'project_services' => 'nullable|array',
                    'type'         => 'nullable|string|in:private,public',
                    
                    'continue_service_contract' => 'nullable|in:0,1',
                    'contract_id' => 'nullable|exists:dropdown_group_list,id',
                ],
                [
                    'client_id.required'  => 'The client field is required.',
                    'company_id.required' => 'The company field is required.',
                    'title.required'      => 'The project title is required.',
                ]
                );
            }

            if ($validate->fails()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $validate->errors()
                ], 422);
            }

            // Project find or create
            if ($request->filled('project_id')) {
                $project = Project::findOrFail($request->project_id);
            } else {
                $project = Project::create([
                    'company_id'  => $request->company_id,
                    'client_id'   => $request->client_id,
                    'title'       => $request->title,
                    'code'        => $request->code,
                    'dropdown_id' => $request->dropdown_id,
                    'sector_id'   => $request->dropdown_id,
                    'description' => $request->description,
                    'address'     => $request->address,
                    'is_active'   => 1,
                    'type'        => $request->input('type', null),
                    'continue_service_contract' => $request->input('continue_service_contract', 0),
                    'contract_id' => $request->input('continue_service_contract') == '1' 
                    ? $request->input('contract_id', null) 
                    : null,
                    'slug'        => \Str::slug($request->title),
                ]);
            }

            // Attach resources
            if ($request->filled('resource_id')) {
                $project->resources()->sync($request->resource_id);
            }

            // Attach documents
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('projects/documents', 'public');
                    $project->documents()->create(['path' => $path]);
                }
            }

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Project saved successfully!',
                'project_id'  => $project->id,
                'project'     => $project->load(['services']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}