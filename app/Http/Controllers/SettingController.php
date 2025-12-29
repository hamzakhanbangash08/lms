<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DropdownGroup;
use App\Models\DropdownGroupList;

class SettingController extends Controller
{
    public function index()
    {
        $groups = DropdownGroup::with([
            'dropdownGroupLists' => fn($query) => $query->orderBy('name')
        ])
        ->orderBy('name')
        ->get()
        ->keyBy('name');

        return view('frontend.admin.general-setting', compact('groups'));
    }

    public function storeModule(Request $request)
    {
        // Debug: Check if data is coming
       
        
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $dropdownGroup = DropdownGroup::create($validated);

        return response()->json([
            'message' => "{$dropdownGroup->name} Module Created Successfully.",
            'data' => $dropdownGroup
        ]);
    }

    public function storeModuleItem(Request $request, DropdownGroup $dropdownGroup)
    {
        // Debug: Check if data is coming
        // dd([
        //     'request_data' => $request->all(),
        //     'dropdown_group' => $dropdownGroup->toArray()
        // ]);
        
        $rules = [
            'name' => 'required|string|max:255',
        ];

        if ($dropdownGroup->name === 'Sector') {
            $rules['value'] = 'required|string|max:50';
        } elseif ($dropdownGroup->name === 'Field') {
            $rules['value'] = 'nullable|string|max:255';
        } else {
            $rules['value'] = 'nullable';
        }

        $validated = $request->validate($rules);

        $value = match ($dropdownGroup->name) {
            'Field'  => $validated['value'] ?? $validated['name'],
            'Sector' => $validated['value'] ?? null,  
            default  => $validated['name'],
        };

        $dropdownGroup->dropdownGroupLists()->create([
            'name'  => $validated['name'],
            'value' => $value,
        ]);

        return response()->json([
            'message' => "{$dropdownGroup->name} created successfully."
        ]);
    }

    public function updateModuleItem(Request $request, DropdownGroup $dropdownGroup, DropdownGroupList $dropdownGroupList)
    {
        $rules = [
            'name' => 'required|string|max:255',
        ];

        if ($dropdownGroup->name === 'Sector') {
            $rules['value'] = 'required|string|max:50';
        } elseif ($dropdownGroup->name === 'Field') {
            $rules['value'] = 'nullable|string|max:255';
        } else {
            $rules['value'] = 'nullable';
        }

        $validated = $request->validate($rules);

        $value = match ($dropdownGroup->name) {
            'Field'  => $validated['value'] ?? $validated['name'],
            'Sector' => $validated['value'] ?? $dropdownGroupList->value,
            default  => $validated['name'],
        };

        $dropdownGroupList->update([
            'name'  => $validated['name'],
            'value' => $value,
        ]);

        return response()->json([
            'message' => "{$dropdownGroup->name} updated successfully.",
            'data'    => [
                'id'     => $dropdownGroupList->id,
                'name'   => $dropdownGroupList->name,
                'value'  => $dropdownGroupList->value,
                'title'  => $dropdownGroupList->name,
            ]
        ]);
    }

    public function destroyModuleItem(DropdownGroup $dropdownGroup, DropdownGroupList $dropdownGroupList)
    {
        abort_unless(
            $dropdownGroupList->dropdown_group_id === $dropdownGroup->id,
            404,
            'This item does not belong to the provided group.'
        );

        $dropdownGroupList->delete();

        return response()->json([
            'message' => "{$dropdownGroupList->name} deleted successfully."
        ]);
    }
}
