<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DropdownGroupList;
use App\Enums\ProjectServiceTypeEnum;
use App\Models\Service;
use App\Models\DropdownGroup;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class GeneralSettingsController extends Controller
{
    public function index()
    {
        $groups = DropdownGroup::with([
            'dropdownGroupLists' => fn($query) => $query->orderBy('name')
        ])
        ->orderBy('name')
        ->get()
        ->keyBy('name');
        // $services = Service::all()->groupBy(function ($service) {
        //     return $service->type->label(); 
        // });
        // $usertype = User::select('resource_type')->distinct()->pluck('resource_type')->filter();
        // $sectorGroup = DropdownGroup::where('name', 'Sector')->first();
        return view('frontend.pages.app.admin.general-setting', [
            'groups' => $groups,
            // 'sectorGroup' => $sectorGroup,
        ]);
    }

    public function storeModule(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $dropdownGroup = DropdownGroup::query()->create($validated);

        return response()->json([
            'message' => "{$dropdownGroup->name} Module Created Successfully."
        ]);
    }

    public function storeModuleItem(Request $request, DropdownGroup $dropdownGroup)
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

    public function storeService(Request $request, int $projectServiceTypeEnum)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:4|max:255',
            'value' => 'nullable|string|max:255',
        ]);

        $service = Service::create([
            'title' => $validated['name'],
            'name' => $projectServiceTypeEnum == 2 ? ($validated['value'] ?? null) : null,
            'type' => $projectServiceTypeEnum,
        ]);

        return response()->json([
            'message' => ProjectServiceTypeEnum::from($projectServiceTypeEnum)->label() . ' service created successfully.',
            'service' => $service,
        ], 201);
    }

    public function updateService(Request $request, int $projectServiceTypeEnum, Service $service)
    {
        if ($service->type->value != $projectServiceTypeEnum) {
            abort(403, "This service does not belong to ". ProjectServiceTypeEnum::from($projectServiceTypeEnum)->label() . ".");
        }

        $validated = $request->validate([
            'name' => 'required|string|min:4|max:255',
            'value' => 'nullable|string|max:255',
        ]);

        $service->update([
            'title' => $validated['name'],
            'name' => $projectServiceTypeEnum == 2 ? ($validated['value'] ?? null) : null,
        ]);

        return response()->json([
            'message' => ProjectServiceTypeEnum::from($projectServiceTypeEnum)->label() . ' service updated successfully.',
            'data' => $service,
        ]);
    }

    public function destroyService(int $projectServiceTypeEnum, Service $service)
    {
        if ($service->type->value !== $projectServiceTypeEnum) {
            abort(403, "This service does not belong to ". ProjectServiceTypeEnum::from($projectServiceTypeEnum)->label() . ".");
        }

        $service->delete();

        return response()->json([
            'message' => ProjectServiceTypeEnum::from($projectServiceTypeEnum)->label() . ' service deleted successfully.',
        ]);
    }

   public function show()
{
    $user = Auth::user();
    $user->load('tasks.resource', 'logs.project', 'logs.resource', 'notes.user', 'documents');

    $roleGroup = DropdownGroup::with('dropdownGroupLists')
        ->where('name', 'ROLE')
        ->first();

    $ptoGroup = DropdownGroup::with('dropdownGroupLists')
        ->where('name', 'PTO')
        ->first();

    $designationGroup = DropdownGroup::with('dropdownGroupLists')
        ->where('name', 'Designations')
        ->first();

    $companies = Company::where('is_active', 1)->get();
    $usertype = $user->resource_type;

    // 👇 front-end ke liye display path (pehle signature, warna document)
    $signatureDisplayPath = null;
    if (!empty($user->signature)) {
        $signatureDisplayPath = asset($user->signature);
    } elseif ($user->documents && $user->documents->count() > 0) {
        $signatureDisplayPath = asset($user->documents->first()->path);
    }

    return view(
        'frontend.pages.settings',
        compact('user', 'roleGroup', 'ptoGroup', 'designationGroup', 'companies', 'usertype', 'signatureDisplayPath')
    );
}

    public function updateProfileImage(Request $request)
    {
        try {
            $user = Auth::user();

            // Check if file is present
            if (!$request->hasFile('image_url')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No image file provided',
                    'errors' => ['image_url' => ['Image file is required']]
                ], 422);
            }

            $validated = $request->validate([
                'image_url' => 'required|image|mimes:jpg,jpeg,png,gif|max:5120',
            ]);

            // Create directory if it doesn't exist
            $uploadPath = public_path('userprofile');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $imagePath = $user->image_url;
            if ($request->hasFile('image_url')) {
                $file = $request->file('image_url');
                $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $imageName);
                $imagePath = 'userprofile/' . $imageName;
            }

            $user->update([
                'image_url' => $imagePath,
            ]);

            return response()->json([
                'success'   => true,
                'message'   => 'Profile image updated successfully.',
                'image_url' => asset($imagePath)
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function resetPassword(Request $request)
{
    $user = Auth::user();

    // 1) Validate input
    $request->validate([
        'current_password' => 'required|string',
        'password'         => 'required|string|min:6|confirmed',
    ]);

    // 2) Check current password
    if (!Hash::check($request->current_password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Current password is incorrect'
        ], 422);
    }

    // 3) Update password in DB
    $user->update([
        'password'       => Hash::make($request->password),
        'plain_password' => $request->password
    ]);

    // 4) Send email to user
    // Mail::send([], [], function ($message) use ($user, $request) {
    //     $message->to($user->email)
    //             ->subject('Password Reset Successfully')
    //             ->html("
    //                 <h3>Your login credentials updated</h3>
    //                 <p><strong>New Password:</strong> {$request->password}</p>
    //                 <p>Please keep it secure.</p>
    //             ");
    // });

     // 4. Send Updated Password Email
    Mail::to($user->email)->send(new PasswordUpdatedMail($user, $request->password));

    // 5) Return success response
    return response()->json([
        'success' => true,
        'message' => 'Password updated and email sent successfully'
    ]);

}


    public function edit($id)
    {
        $user = User::findOrFail($id);
        $user->plain_password = $user->plain_password ?? '';
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:191',
                'email' => 'nullable|email|unique:users,email,' . $id,
                'password' => 'nullable',
                'phone' => 'nullable|string|max:191',
                'role_id' => 'nullable|exists:dropdown_group_list,id',
                'pto_id' => 'nullable|exists:dropdown_group_list,id',
                'designation_id' => 'nullable|exists:dropdown_group_list,id',
                'company_id' => 'nullable|exists:companies,id',
                'joined_date' => 'nullable|date',
                'resource_type' => 'nullable|array',
                'image_url' => 'nullable|image|mimes:jpg,jpeg,png|max:5120'
            ]);


            if (!empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            if ($request->hasFile('image_url')) {
                if ($user->image_url && file_exists(public_path($user->image_url))) {
                    unlink(public_path($user->image_url));
                }

                $imageName = time() . '.' . $request->file('image_url')->getClientOriginalExtension();
                $request->file('image_url')->move(public_path('userprofile'), $imageName);
                $validated['image_url'] = 'userprofile/' . $imageName;
            } else {
                unset($validated['image_url']);
            }
            
            // Convert resource_type array to JSON
            if(isset($validated['resource_type'])) {
                $validated['resource_type'] = json_encode($validated['resource_type']);
            }
            
            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Resource updated successfully',
                'user' => $user->fresh()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the resource.'
            ], 500);
        }
    }


public function saveUserSignature(Request $request)
{
    $request->validate([
        'signature_data' => 'nullable|string',
        'document_file'  => 'nullable|file|max:10000',
    ]);

    $user    = Auth::user();
    $updated = false;
    $message = '';

    // 🧹 Helper: purane documents delete karne ka function
    $deleteAllDocuments = function($user) {
        foreach ($user->documents as $doc) {
            if ($doc->path && file_exists(public_path($doc->path))) {
                @unlink(public_path($doc->path));
            }
            $doc->delete();
        }
    };

    // 🧹 Helper: purana signature delete
    $deleteSignature = function($user) {
        if ($user->signature && file_exists(public_path($user->signature))) {
            @unlink(public_path($user->signature));
        }
        $user->signature = null;
        $user->save();
    };

    // ✅ 1) Agar DOCUMENT (image) upload hua hai → isko latest/primary maana jayega
    if ($request->hasFile('document_file')) {

        // 🔥 Sab purana clean karo: old signature + old documents
        $deleteSignature($user);
        $deleteAllDocuments($user);

        $file = $request->file('document_file');
        $uploadPath = public_path('uploads');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $fileName = 'doc_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $fileName);
        $filePath = 'uploads/' . $fileName;

        // Ab clean state me sirf new document create karo
        $user->documents()->create([
            'path'      => $filePath,
            'is_active' => 1,
        ]);

        $updated = true;
        $message = 'Document (image) updated successfully';
    }

    // ✅ 2) Agar document upload NAHI hua, tab hi signature_data handle karein
    if (! $request->hasFile('document_file')) {

        $signatureData = $request->input('signature_data');

        if ($signatureData && preg_match('/^data:image\/(\w+);base64,/', $signatureData, $type)) {
            $data = substr($signatureData, strpos($signatureData, ',') + 1);
            $ext  = ($type[1] === 'jpeg') ? 'jpg' : $type[1];

            $decoded = base64_decode($data);
            if ($decoded === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid signature data'
                ], 422);
            }

            $signaturePath = public_path('signature');
            if (!file_exists($signaturePath)) {
                mkdir($signaturePath, 0755, true);
            }

            // 🔥 Signature save karne se pehle:
            // purane documents + purana signature clean karo
            $deleteAllDocuments($user);
            $deleteSignature($user);

            $signatureFileName = 'user_signature_' . $user->id . '_' . time() . '.' . $ext;
            file_put_contents($signaturePath . '/' . $signatureFileName, $decoded);

            $pathForDB = 'signature/' . $signatureFileName;
            $user->update(['signature' => $pathForDB]);

            $updated = true;
            $message = 'Signature updated successfully';
        }
    }

    if ($updated) {
        return response()->json([
            'success'   => true,
            'message'   => $message,
            'signature' => $user->signature ?? null
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'No signature or document data provided'
    ], 422);
}

}