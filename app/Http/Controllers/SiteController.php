<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\AccountService;
use Illuminate\Http\Request;
use App\Models\States;
use App\Models\Cities;
use App\Models\Area;
use App\Models\Property;
use App\Models\PropertyDetailsHistory;
use App\Models\PropertyEnquiry;
use App\Models\PropertyFavorite;
use App\Models\PropertyTypes;
use Illuminate\Support\Str;

/**
 * Class SiteController
 *
 * Controller for handling site-related actions such as user registration, email verification, and dashboard.
 */
class SiteController extends Controller
{
    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $auth = auth()->user();
        $states = States::all();
        $totalProperties = Property::where('user_id', $auth->id)->count();
        $totalContactViews = PropertyEnquiry::where('u_id', $auth->id)->count();
        $totalFavorites = PropertyFavorite::where('user_id', $auth->id)
            ->whereHas('property', function ($query) {
                $query->where('status', 1)
                    ->where('deactivated_property', '!=', 1)
                    ->where('delete', 0);
            })
            ->count();
        $remainingContactViews = (int) ($auth->view_count ?? 0);
        $totalPropertyViews = Property::where('user_id', $auth->id)->sum('view_count');
        $totalEnquiries = PropertyEnquiry::where('postedby_id', $auth->id)->count();

        return view('site/dashboard', compact(
            'auth',
            'states',
            'totalProperties',
            'totalContactViews',
            'totalFavorites',
            'remainingContactViews',
            'totalPropertyViews',
            'totalEnquiries'
        ));
    }
    public function profile()
    {
        $auth = auth()->user();
        $states = States::all();
        $authState = $auth->state_name = $auth->state ? States::where('id', $auth->state)->value('name') : '';
        $authCity = $auth->city_name = $auth->city ? Cities::where('id', $auth->city)->value('city') : '';
        $agentAreaIds = json_decode($auth->agent_areas ?? '[]', true);
        $agentAreaIds = is_array($agentAreaIds) ? $agentAreaIds : [];
        $selectedAgentAreas = Area::whereIn('id', $agentAreaIds)->orderBy('areaname')->get(['id', 'areaname']);

        return view('site/profile', compact('auth', 'states', 'authState', 'authCity', 'selectedAgentAreas'));
    }
    public function profileUpdate(Request $request)
    {
        $response = (new AccountService())->profileUpdate($request->all());
        // Ensure the response is returned as JSON
        return response()->json($response);
    }
    public function companyLogoSave(Request $request)
    {
        $response = (new AccountService())->saveCompanyLogo($request, auth()->user());
        return response()->json($response);
    }
    public function companyNameUpdate(Request $request)
    {
        $response = (new AccountService())->updateCompanyName($request, auth()->user());
        return response()->json($response);
    }
    public function socialProfileUpdate(Request $request)
    {
        $response = (new AccountService())->socialProfileUpdate($request->all());
        // Ensure the response is returned as JSON
        return response()->json($response);
    }
    public function passwordChange(Request $request)
    {
        $response = (new AccountService())->passwordChange($request->all());
        // Ensure the response is returned as JSON
        return response()->json($response);
    }
    public function RecentlyView()
    {
        $properties = PropertyDetailsHistory::with('property')
            ->where('user_id', (string) auth()->id())
            ->whereHas('property')
            ->orderByDesc('created_at')
            ->get();

        return view('site/recently-view', compact('properties'));
    }

    public function favoriteProperties()
    {
        $properties = PropertyFavorite::with('property.user')
            ->where('user_id', auth()->id())
            ->whereHas('property', function ($query) {
                $query->where('status', 1)
                    ->where('deactivated_property', '!=', 1)
                    ->where('delete', 0);
            })
            ->orderByDesc('created_at')
            ->get()
            ->pluck('property')
            ->filter();

        return view('site/favorite-properties', compact('properties'));
    }

    public function toggleFavorite(Request $request, Property $property)
    {
        $favorite = PropertyFavorite::where('user_id', auth()->id())
            ->where('property_id', $property->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $isFavorite = false;
        } else {
            PropertyFavorite::create([
                'user_id' => auth()->id(),
                'property_id' => $property->id,
            ]);
            $isFavorite = true;
        }

        if ($request->expectsJson()) {
            return response()->json(['is_favorite' => $isFavorite]);
        }

        return back();
    }
    public function myProperties()
    {
        $auth = auth()->user();
        $userId = $auth->id;
        $properties = Property::where('user_id', $userId)->orderBy('id', 'desc')->get();
        return view('site/my-property', compact('properties'));
    }

    public function viewProperty(Property $property)
    {
        abort_unless((int) $property->user_id === (int) auth()->id(), 404);

        $property->load(['stateRecord', 'cityRecord', 'areaRecord', 'typeRecord']);

        return view('site.view-property', compact('property'));
    }

    public function editProperty(Request $request)
    {
        $property = Property::where('user_id', auth()->id())
            ->findOrFail($request->query('id'));

        $states = States::orderBy('name')->get();
        $cities = Cities::where('state_id', $property->state)->orderBy('city')->get();
        $areas = Area::where('city_id', $property->city)->orderBy('areaname')->get();
        $propertyTypes = PropertyTypes::orderBy('property_type_name')->get();

        return view('site.edit-property', compact('property', 'states', 'cities', 'areas', 'propertyTypes'));
    }

    public function updateProperty(Request $request, Property $property)
    {
        abort_unless((int) $property->user_id === (int) auth()->id(), 404);

        $data = $request->validate([
            'property_name' => 'required|string|max:255',
            'purpose' => 'required|in:2,3',
            'category' => 'required|in:1,2',
            'property_type' => [
                'nullable',
                'integer',
                \Illuminate\Validation\Rule::exists('property_type', 'id')->where('category_id', $request->input('category')),
            ],
            'state' => 'nullable|integer|exists:states,id',
            'city' => 'nullable|integer|exists:cities,id',
            'area' => 'nullable|integer|exists:area,id',
            'house_no' => 'nullable|string|max:255',
            'society_apartment' => 'nullable|string|max:255',
            'floor_no' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:2000',
            'expectedprice' => 'nullable|numeric|min:0',
            'pricepersqft' => 'nullable|numeric|min:0',
            'carpetarea' => 'nullable|numeric|min:0',
            'carpet_area_type' => 'nullable|in:1,2',
            'bedroomtype' => 'nullable|integer|between:0,7',
            'noofbedroom' => 'nullable|integer|between:0,6',
            'noofbathrooms' => 'nullable|integer|between:0,6',
            'noofbalconies' => 'nullable|integer|between:0,6',
            'furnishing_status' => 'nullable|in:1,2,3',
            'totalfloor' => 'nullable|integer|min:0',
            'property_on_floor' => 'nullable|string|max:50',
            'construction_status' => 'nullable|in:1,2',
            'age_of_property' => 'nullable|in:1,2,3,4',
            'hide_hide_hide' => 'nullable|in:1',
            'youtubelink' => 'nullable|string|max:2048',
            'description_of_property' => 'nullable|string|max:10000',
            'first_image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'res_image' => 'nullable|array|max:24',
            'res_image.*' => 'image|mimes:jpg,jpeg,png|max:5120',
            'property_features' => 'nullable|array',
            'property_features.*' => 'integer|between:1,10',
            'society_features' => 'nullable|array',
            'society_features.*' => 'integer|between:2,8',
            'location_advantages' => 'nullable|array',
            'location_advantages.*' => 'integer|between:1,8',
            'property_facing' => 'nullable|in:1,2,3,4,5,6,7,8',
            'cabin' => 'nullable|string|max:255',
            'work_station' => 'nullable|string|max:255',
            'confrence_room' => 'nullable|string|max:255',
            'alloted_parking' => 'nullable|string|max:255',
            'private_washroom' => 'nullable|string|max:255',
            'common_washroom' => 'nullable|string|max:255',
            'pantry' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'alt_phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        if (($data['hide_hide_hide'] ?? null) == 1) {
            $data['furnishing_status'] = null;
            $data['construction_status'] = null;
        }
        unset($data['hide_hide_hide']);

        foreach (['cabin', 'work_station', 'confrence_room', 'alloted_parking', 'private_washroom', 'common_washroom', 'pantry'] as $optionalCommercialField) {
            $data[$optionalCommercialField] = $data[$optionalCommercialField] ?? '';
        }
        $data['alt_phone'] = $data['alt_phone'] ?? 0;

        foreach (['property_features', 'society_features', 'location_advantages'] as $featureField) {
            $data[$featureField] = !empty($data[$featureField])
                ? json_encode(array_values($data[$featureField]))
                : '0';
        }

        if ($request->hasFile('first_image')) {
            $image = $request->file('first_image');
            $directory = public_path('uploads/property_add');
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $filename = Str::uuid() . '.' . strtolower($image->getClientOriginalExtension());
            $image->move($directory, $filename);

            if ($property->first_image) {
                $oldImage = $directory . DIRECTORY_SEPARATOR . basename($property->first_image);
                if (is_file($oldImage)) {
                    unlink($oldImage);
                }
            }

            $data['first_image'] = $filename;
        }

        $galleryImages = json_decode((string) $property->property_images, true);
        $galleryImages = is_array($galleryImages) ? $galleryImages : [];
        $galleryDirectory = public_path('uploads/property_add');
        if (!is_dir($galleryDirectory)) {
            mkdir($galleryDirectory, 0755, true);
        }
        foreach ($request->file('res_image', []) as $image) {
            $filename = Str::uuid() . '.' . strtolower($image->getClientOriginalExtension());
            $image->move($galleryDirectory, $filename);
            $galleryImages[] = $filename;
        }

        if (empty($data['first_image']) && !empty($galleryImages)) {
            $data['first_image'] = $galleryImages[0];
        }

        $data['property_images'] = json_encode($galleryImages);

        $property->fill($data)->save();

        return redirect()->route('my-properties')->with('success', 'Property updated successfully.');
    }

    public function Inquiries()
    {
        return view('site/inquiries');
    }
    public function myPackages()
    {
        return view('site/my-packages');
    }
    public function fetchCities(Request $request)
    {
        $cities = Cities::where('state_id', $request->state)->get();
        return response()->json($cities);
    }
    public function fetchAllCities()
    {
        $cities = Cities::select('id', 'city')
            ->orderBy('city')
            ->get();

        return response()->json($cities);
    }
    public function fetchLocalities(Request $request)
    {
        $cityId = $request->query('city_id');

        if (!$cityId) {
            return response()->json([]);
        }

        $city = Cities::find($cityId);

        $areas = Area::where('city_id', $cityId)
            ->orderBy('areaname')
            ->get()
            ->map(function ($area) use ($city) {
                return [
                    'id' => $area->id,
                    'areaname' => $area->areaname,
                    'city' => $city->city,
                ];
            })
            ->values();

        return response()->json($areas);
    }
    public function addProperty()
    {
        $states = States::all();
        return view('site/add_property', compact('states'));
    }

    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function register()
    {
        return view('site/register');
    }

    /**
     * Handle the registration process.
     *
     * @param Request $request The incoming request.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function registerProcess(Request $request)
    {
        $response = (new AccountService())->registerProcess($request->all());

        // Ensure the response is returned as JSON
        return response()->json($response);
    }

    public function registerOtpVerify(Request $request)
    {

        $data = $request->only(['otp', 'email']); // <-- include email
        $response = (new AccountService())->registerOtpVerify($data);
        return response()->json($response);
    }

    /**
     * Show the TFA verification page.
     *
     * @return View
     */
    public function verifyAccount(Request $request)
    {
        $code = $request->get('code', '');
        return view('site.verify_account', compact('code'));
    }

    /** 
     * Process TFA OTP verification.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function verifyAccountProcess(Request $request)
    {
        return response()->json((new AccountService())->verifyAccountProcess($request->only(['otp', 'code'])));
    }

    /**
     * Display the password forgot view.
     *
     * @return \Illuminate\View\View
     */
    public function passwordForgot()
    {
        return view('site.password_forgot');
    }

    /**
     * Process password forgot request.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function passwordForgotProcess(Request $request)
    {

        return (new AccountService())->passwordForgotProcess($request->only(['email', 'otp', 'password', 'password_confirm', 'step']));
    }

    public function registerOtp(Request $request)
    {
        $email = $request->email ?? null; // get email from query string or AJAX redirect
        $user = \App\Models\User::where('email', $email)->first();
        $phone = $user ? $user->phone : null;

        return view('site.register_otp', compact('email', 'phone'));
    }

    public function fetchAreas(Request $request)
    {
        $areas = Area::where('city_id', $request->city)->get();
        return response()->json($areas);
    }
}
