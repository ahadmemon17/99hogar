<?php

namespace App\Http\Controllers\Admin;

use App\Models\Property;
use App\Models\Area;
use App\Models\Cities;
use App\Models\PropertyTypes;
use App\Models\States;
use App\Models\User;
use App\Models\UserAuth;
use App\Models\UserActivity;
use App\Services\AccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PropertyController extends Controller
{

    public function propertyList(Request $request)
    {
        return view('admin.property.index');
    }
    public function propertyListlist(Request $request)
    {
        return response()->json((new Property())->listAdmin_property($request->all()));
    }
    public function pendingProperty(Request $request)
    {
        return view('admin.property.pending.index');
    }

    public function pendingPropertyList(Request $request)
    {
        return response()->json((new Property())->listAdmin_panding_property($request->all()));
    }

    public function approvedProperty(Request $request)
    {
        return view('admin.property.approved.index');
    }
    public function deletedProperty(Request $request)
    {
        return view('admin.property.deleted.index');
    }
    public function deletedPropertyList(Request $request)
    {
        return response()->json((new Property())->listAdmin_deleted_property($request->all()));
    }
    public function approvedPropertyList(Request $request)
    {
        return response()->json((new Property())->listAdmin_approved_property($request->all()));
    }
    public function rejectedProperty(Request $request)
    {
        return view('admin.property.rejected.index');
    }
    public function rejectedPropertyList(Request $request)
    {
        return response()->json((new Property())->listAdmin_rejected_property($request->all()));
    }

    public function PropertyView(Request $request)
    {
        $id = $request->input('id');
        $model = Property::with(['user', 'stateRecord', 'cityRecord', 'areaRecord', 'typeRecord'])
            ->where('id', $id)
            ->first();
        return view('admin/property/view', compact('model'));
    }

    public function propertyCreate()
    {
        $model = new Property();
        $isCreate = true;
        $states = States::orderBy('name')->get();
        $cities = Cities::orderBy('city')->get();
        $areas = Area::orderBy('areaname')->get();
        $propertyTypes = PropertyTypes::orderBy('property_type_name')->get();
        $owners = User::where('role', 4)->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'email']);

        return view('admin/property/pending/update', compact('model', 'isCreate', 'states', 'cities', 'areas', 'propertyTypes', 'owners'));
    }

    public function pendingPropertyUpdate(Request $request)
    {
        $model = Property::findOrFail($request->input('id'));
        $isCreate = false;
        $states = States::orderBy('name')->get();
        $cities = Cities::orderBy('city')->get();
        $areas = Area::orderBy('areaname')->get();
        $propertyTypes = PropertyTypes::orderBy('property_type_name')->get();
        $owners = collect();

        return view('admin/property/pending/update', compact('model', 'isCreate', 'states', 'cities', 'areas', 'propertyTypes', 'owners'));
    }

    public function pendingPropertySave(Request $request)
    {
        $isCreate = !$request->filled('id');
        $requiredOnCreate = $isCreate ? 'required|' : 'nullable|';
        $validated = $request->validate([
            'id' => 'nullable|integer|exists:property,id',
            'user_id' => $isCreate ? 'required|integer|exists:user,id' : 'sometimes|integer|exists:user,id',
            'property_name' => 'required|string|max:255',
            'purpose' => 'required|in:2,3',
            'category' => 'required|in:1,2',
            'property_type' => 'required|integer|exists:property_type,id',
            'state' => 'required|integer|exists:states,id',
            'city' => 'required|integer|exists:cities,id',
            'area' => 'required|integer|exists:area,id',
            'house_no' => $requiredOnCreate . 'string|max:100',
            'society_apartment' => $requiredOnCreate . 'string|max:255',
            'floor_no' => $isCreate ? 'required|digits:6' : 'nullable|string|max:20',
            'address' => $requiredOnCreate . 'string|max:2000',
            'bedroomtype' => $requiredOnCreate . 'string|max:50',
            'noofbedroom' => $requiredOnCreate . 'integer|min:0|max:100',
            'noofbathrooms' => $requiredOnCreate . 'integer|min:0|max:100',
            'noofbalconies' => $requiredOnCreate . 'integer|min:0|max:100',
            'carpetarea' => $requiredOnCreate . 'numeric|min:0',
            'carpetareafrom' => 'nullable|numeric|min:0',
            'carpetareato' => 'nullable|numeric|min:0',
            'carpet_area_type' => $requiredOnCreate . 'in:1,2',
            'furnishing_status' => $requiredOnCreate . 'in:1,2,3',
            'totalfloor' => $requiredOnCreate . 'integer|min:0|max:200',
            'property_on_floor' => $requiredOnCreate . 'string|max:50',
            'construction_status' => $requiredOnCreate . 'in:1,2',
            'age_of_property' => $requiredOnCreate . 'in:1,2,3,4',
            'expectedprice' => $requiredOnCreate . 'numeric|min:0',
            'pricepersqft' => $requiredOnCreate . 'numeric|min:0',
            'pricepersqftfrom' => 'nullable|numeric|min:0',
            'pricepersqftto' => 'nullable|numeric|min:0',
            'charge_brokerage' => 'nullable|in:0,1',
            'brokerage' => 'nullable|integer|min:0',
            'description_of_property' => $isCreate ? 'required|string|min:10|max:10000' : 'nullable|string|max:10000',
            'property_facing' => $requiredOnCreate . 'in:1,2,3,4,5,6,7,8',
            'pantry' => 'nullable|string|max:255',
            'cabin' => 'nullable|string|max:255',
            'work_station' => 'nullable|string|max:255',
            'confrence_room' => 'nullable|string|max:255',
            'alloted_parking' => 'nullable|string|max:255',
            'private_washroom' => 'nullable|string|max:255',
            'common_washroom' => 'nullable|string|max:255',
            'phone' => $isCreate ? 'required|string|min:10|max:30' : 'nullable|string|max:30',
            'alt_phone' => 'nullable|string|max:30',
            'email' => $isCreate ? 'required|email|max:255' : 'nullable|email|max:255',
            'property_features' => 'nullable|array',
            'property_features.*' => 'integer|in:1,2,3,4,5,6,7,8,9,10',
            'society_features' => 'nullable|array',
            'society_features.*' => 'integer|in:2,3,4,5,6,7,8',
            'location_advantages' => 'nullable|array',
            'location_advantages.*' => 'integer|in:1,2,3,4,5,6,7,8',
            'image' => ($isCreate ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png|max:10240',
            'res_image' => 'nullable|array|max:24',
            'res_image.*' => 'image|mimes:jpg,jpeg,png|max:10240',
            'youtubelink' => 'nullable|url|max:2048',
            'remove_gallery_images' => 'nullable|array',
            'remove_gallery_images.*' => 'string|max:255',
        ]);

        foreach (['property_features', 'society_features', 'location_advantages'] as $field) {
            $validated[$field] = json_encode($validated[$field] ?? []);
        }

        foreach (['cabin', 'work_station', 'confrence_room', 'alloted_parking', 'private_washroom', 'common_washroom', 'pantry'] as $field) {
            $validated[$field] = $validated[$field] ?? '';
        }
        $validated['noofbalconies'] = $validated['noofbalconies'] ?? 0;
        $validated['alt_phone'] = $validated['alt_phone'] ?? 0;
        $validated['brokerage'] = $validated['brokerage'] ?? 0;

        $propertyId = $validated['id'] ?? null;
        $coverImage = $validated['image'] ?? null;
        $galleryUploads = $validated['res_image'] ?? [];
        $imagesToRemove = $validated['remove_gallery_images'] ?? [];
        unset($validated['id']);
        unset($validated['image'], $validated['res_image'], $validated['remove_gallery_images']);
        $model = $propertyId ? Property::findOrFail($propertyId) : new Property();

        $galleryImages = json_decode((string) $model->property_images, true);
        $galleryImages = is_array($galleryImages) ? $galleryImages : [];
        $galleryImages = array_values(array_filter($galleryImages, function ($filename) use ($imagesToRemove) {
            return is_string($filename) && !in_array($filename, $imagesToRemove, true);
        }));

        if (count($galleryImages) + count($galleryUploads) > 24) {
            return back()->withErrors(['res_image' => 'A property can have up to 24 gallery images.'])->withInput();
        }

        $uploadDirectory = public_path('uploads/property_add');
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            return back()->withErrors(['image' => 'The image upload directory could not be created.'])->withInput();
        }

        if ($coverImage) {
            $coverFilename = Str::uuid() . '.' . $coverImage->extension();
            $coverImage->move($uploadDirectory, $coverFilename);
            $validated['first_image'] = $coverFilename;
        }

        foreach ($galleryUploads as $galleryUpload) {
            $galleryFilename = Str::uuid() . '.' . $galleryUpload->extension();
            $galleryUpload->move($uploadDirectory, $galleryFilename);
            $galleryImages[] = $galleryFilename;
        }

        $validated['property_images'] = json_encode($galleryImages);
        if ($isCreate) {
            $validated['posted_by'] = 1;
            $validated['status'] = 0;
            $validated['featured_status'] = 0;
            $validated['popular_status'] = 0;
            $validated['view_count'] = 0;
            $validated['delete'] = 0;
            $validated['deactivated_property'] = 0;
            $validated['add_date'] = now()->toDateTimeString();
        }
        $model->fill($validated);
        $model->save();

        if ($isCreate) {
            return redirect()->route('admin/pending-property')
                ->with('success', 'Property created successfully and is pending approval.');
        }

        return redirect()->route('admin/pending-property/update', ['id' => $model->id])
            ->with('success', 'Property updated successfully.');
    }

    public function pendingPropertyDelete(Request $request)
    {
        $model = Property::find($request->input('id'));
        // dd($model); 
        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Property not found']);
        }
        $model->delete = 1;
        $model->save();
        return response()->json(['status' => 1, 'message' => 'Property deleted successfully.', 'next' => 'redirect', 'url' => 'admin/pending-property']);
    }

    public function pendingPropertyApproved(Request $request)
    {
        $model = Property::find($request->input('id'));
        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Property not found']);
        }
        $model->status = 1; // Approved
        $model->save();
        return response()->json(['status' => 'success', 'message' => 'Property approved successfully', 'next' => 'refresh']);
    }
    public function pendingPropertyReject(Request $request)
    {
        $model = Property::find($request->input('id'));
        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Property not found']);
        }
        $model->status = 2; // Rejected
        $model->save();
        return response()->json(['status' => 'success', 'message' => 'Property rejected successfully', 'next' => 'refresh']);
    }

    public function makeFeatured(Request $request)
    {
        $model = Property::find($request->input('id'));
        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Property not found']);
        }
        if ($model->featured_status == 1) {
            $model->featured_status = 0;
        } else {
            $model->featured_status = 1;
        }
        $model->save();
        $status = $model->featured_status ? 'marked as Featured' : 'removed from Featured';
        return response()->json(['status' => 'success', 'message' => "Property has been $status successfully", 'next' => 'refresh']);
    }
    public function makePopular(Request $request)
    {
        $model = Property::find($request->input('id'));
        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Property not found']);
        }
        if ($model->popular_status == 1) {
            $model->popular_status = 0;
        } else {
            $model->popular_status = 1;
        }
        $model->save();
        $status = $model->popular_status ? 'marked as Exclusive' : 'removed from Exclusive';
        return response()->json(['status' => 'success', 'message' => "Property has been $status successfully", 'next' => 'refresh']);
    }
    public function makeTopProject(Request $request)
    {
        $model = Property::find($request->input('id'));
        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Property not found']);
        }
        if ($model->top_project_status == 1) {
            $model->top_project_status = 0;
        } else {
            $model->top_project_status = 1;
        }
        $model->save();
        $status = $model->top_project_status ? 'marked as top project' : 'removed from top project';
        return response()->json(['status' => 'success', 'message' => "Property has been $status successfully", 'next' => 'refresh']);
    }

}
