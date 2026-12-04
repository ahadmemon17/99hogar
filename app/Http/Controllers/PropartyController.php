<?php

namespace App\Http\Controllers;

use App\Helpers\General;
use App\Models\Ads;
use App\Models\MainUsers;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Area;
use App\Models\Property;
use App\Models\PropertyFavorite;
use App\Models\PropertyEnquiry;
use App\Models\PropertyViewEvent;
use App\Models\PropertyTypes;
use App\Models\Category;
use App\Models\User;
use App\Services\PropertyDetailsHistoryService;
use WhichBrowser\Analyser\Header\Useragent\Device\Printer;
use Illuminate\Support\Facades\DB;
 
class PropartyController extends Controller
{
    /**
     * Display the front index page.
     *
     * @return \Illuminate\View\View
     */
    // public function index(Request $request)
    // {
    //     // dd($request->all());
    //     $query = Property::with('user')
    //         ->where('status', 1)
    //         ->where('deactivated_property', '!=', 1)
    //         ->where('delete', 0);

    //     $data = $request->all();
    //     // $localities = array_values(array_filter(array_map('trim', (array) $request->get('locality', []))));
    //     // if (!empty($localities)) {
    //     //     $query->where(function ($q) use ($localities) {
    //     //         foreach ($localities as $locality) {
    //     //             $q->orWhereRaw('LOWER(area) LIKE ?', ['%' . strtolower($locality) . '%']);
    //     //         }
    //     //     });
    //     // }

    //     // $bhks = array_values(array_filter(array_map('trim', (array) $request->get('bhk', [])))) ;
    //     // if (!empty($bhks)) {
    //     //     $query->where(function ($q) use ($bhks) {
    //     //         foreach ($bhks as $bhk) {
    //     //             $numericBhk = preg_replace('/[^0-9]/', '', $bhk);
    //     //             if ($numericBhk !== '') {
    //     //                 $q->orWhere('bedroomtype', $numericBhk);
    //     //             }
    //     //         }
    //     //     });
    //     // }

    //     // $propertyTypes = array_values(array_filter(array_map('trim', (array) $request->get('property_type', [])))) ;
    //     // if (!empty($propertyTypes)) {
    //     //     $query->where(function ($q) use ($propertyTypes) {
    //     //         foreach ($propertyTypes as $propertyType) {
    //     //             $q->orWhere('category', $propertyType);
    //     //         }
    //     //     });
    //     // }

    //     // $budget = $request->get('budget');
    //     // if ($budget) {
    //     //     switch ($budget) {
    //     //         case 'below-25':
    //     //             $query->where('expectedprice', '<=', 2500000);
    //     //             break;
    //     //         case '25-50':
    //     //             $query->whereBetween('expectedprice', [2500000, 5000000]);
    //     //             break;
    //     //         case '50-75':
    //     //             $query->whereBetween('expectedprice', [5000000, 7500000]);
    //     //             break;
    //     //         case '75-100':
    //     //             $query->whereBetween('expectedprice', [7500000, 10000000]);
    //     //             break;
    //     //         case '100-150':
    //     //             $query->whereBetween('expectedprice', [10000000, 15000000]);
    //     //             break;
    //     //         case '150-200':
    //     //             $query->whereBetween('expectedprice', [15000000, 20000000]);
    //     //             break;
    //     //         case '200-300':
    //     //             $query->whereBetween('expectedprice', [20000000, 30000000]);
    //     //             break;
    //     //         case '300-500':
    //     //             $query->whereBetween('expectedprice', [30000000, 50000000]);
    //     //             break;
    //     //         case '500-1000':
    //     //             $query->whereBetween('expectedprice', [50000000, 100000000]);
    //     //             break;
    //     //         case 'above-1000':
    //     //             $query->where('expectedprice', '>=', 100000000);
    //     //             break;
    //     //     }
    //     // }

    //     // $postedBy = $request->get('posted_by');
    //     // if ($postedBy) {
    //     //     $query->whereHas('user', function ($q) use ($postedBy) {
    //     //         $q->where(function ($sub) use ($postedBy) {
    //     //             $sub->whereRaw('LOWER(seller_type) = ?', [strtolower($postedBy)])
    //     //                 ->orWhereRaw('LOWER(role) = ?', [strtolower($postedBy)]);
    //     //         });
    //     //     });
    //     // }

    //     $proparty_all = $query->orderBy('add_date', 'desc')->get();
    //     $ads = Ads::whereIn('banner_type', [2, 0])->get();
    //      $amdArea = Area::where('city_id', 125)->get();
    //     $TotalProperties = Property::all()->count();

    //     return view('proparty.index', compact('proparty_all', 'ads','data','amdArea', 'TotalProperties'));
    // }


public function index(Request $request)
{
    if ($request->has('locality')) {
        $localities = (array) $request->input('locality', []);
        $request->merge([
            'area' => array_values(array_filter($localities, 'is_numeric')),
            'area_name' => array_values(array_filter($localities, static function ($locality) {
                return !is_numeric($locality);
            })),
        ]);
    }

    if ($request->has('bhk')) {
        $request->merge(['bedroomtype' => (array) $request->input('bhk', [])]);
    }

    if ($request->has('propertyType')) {
        $request->merge(['property_type_name' => (array) $request->input('propertyType', [])]);
    }

    $query = Property::with(['user', 'areaRecord', 'cityRecord', 'stateRecord'])
        ->where('status', 1)
        ->where('deactivated_property', '!=', 1)
        ->where('delete', 0);

    $data = $request->all();
    $data['tab'] = $request->input(
        'tab',
        (string) $request->input('purpose') === '3' ? 'rent' : 'buy'
    );
    $categories = Category::orderBy('category_name')->get();
    $propertyTypes = PropertyTypes::orderBy('property_type_name')->get();

    /*
    |--------------------------------------------------------------------------
    | User ID
    |--------------------------------------------------------------------------
    */

    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    /*
    |--------------------------------------------------------------------------
    | Search Text
    |--------------------------------------------------------------------------
    */

    if ($request->filled('searched_text')) {

        $searchedText = trim((string) $request->input('searched_text'));

        $query->where(function ($q) use ($searchedText) {

            $q->where('property_name', 'like', '%' . $searchedText . '%')
                ->orWhere('address', 'like', '%' . $searchedText . '%')
                ->orWhere('description_of_property', 'like', '%' . $searchedText . '%')
                ->orWhere('society_apartment', 'like', '%' . $searchedText . '%')
                ->orWhereHas('areaRecord', function ($areaQuery) use ($searchedText) {
                    $areaQuery->where('areaname', 'like', '%' . $searchedText . '%');
                })
                ->orWhereHas('cityRecord', function ($cityQuery) use ($searchedText) {
                    $cityQuery->where('city', 'like', '%' . $searchedText . '%');
                });

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Purpose
    |--------------------------------------------------------------------------
    */

    if ($request->filled('purpose')) {
        $query->where('purpose', $request->purpose);
    }

    if ($request->boolean('top_project_status')) {
        $query->where('top_project_status', 1);
    }

    /*
    |--------------------------------------------------------------------------
    | Category
    |--------------------------------------------------------------------------
    */

    if (!empty($request->category)) {

        $category = (array) $request->category;

        $category = array_filter($category, function ($value) {
            return $value != 0 && $value != 'NULL' && $value != '';
        });

        if (!empty($category)) {
            $query->whereIn('category', $category);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Property Type
    |--------------------------------------------------------------------------
    */

    if (!empty($request->property_type)) {

        $propertyTypes = (array) $request->property_type;

        $propertyTypes = array_filter($propertyTypes);

        if (!empty($propertyTypes)) {
            $query->whereIn('property_type', $propertyTypes);
        }
    }

    if (!empty($request->property_type_name)) {
        $propertyTypeNames = (array) $request->property_type_name;
        $query->whereHas('typeRecord', function ($typeQuery) use ($propertyTypeNames) {
            $typeQuery->where(function ($nameQuery) use ($propertyTypeNames) {
                foreach ($propertyTypeNames as $name) {
                    $name = trim($name);
                    if ($name !== '') {
                        $nameQuery->orWhere('property_type_name', 'like', '%' . $name . '%');
                    }
                }
            });
        });
    }
    /*
    |--------------------------------------------------------------------------
    | Posted By
    |--------------------------------------------------------------------------
    */

    if (!empty($request->posted_by)) {

        $postedBy = (array) $request->posted_by;

        $postedBy = array_filter($postedBy);

        if (!empty($postedBy)) {
            $query->whereIn('posted_by', $postedBy);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Furnishing Status
    |--------------------------------------------------------------------------
    */

    if (!empty($request->furnishing_status)) {

        $furnishingStatus = (array) $request->furnishing_status;

        $furnishingStatus = array_filter($furnishingStatus);

        if (!empty($furnishingStatus)) {
            $query->whereIn('furnishing_status', $furnishingStatus);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | City
    |--------------------------------------------------------------------------
    */

    if (!empty($request->city)) {

        $city = (array) $request->city;

        $city = array_filter($city);

        if (!empty($city)) {
            $query->whereIn('city', $city);
        }
    }

    if ($request->filled('city_name')) {
        $cityNames = (array) $request->city_name;
        $query->whereHas('cityRecord', function ($cityQuery) use ($cityNames) {
            $cityQuery->whereIn('city', $cityNames);
        });
    }

    if (!empty($request->area)) {
        $areaIds = array_filter((array) $request->area);
        if (!empty($areaIds)) {
            $query->whereIn('area', $areaIds);
        }
    }

    if (!empty($request->area_name)) {
        $areaNames = (array) $request->area_name;
        $query->whereHas('areaRecord', function ($areaQuery) use ($areaNames) {
            $areaQuery->whereIn('areaname', $areaNames);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Bedroom Type
    |--------------------------------------------------------------------------
    */

    if (!empty($request->bedroomtype)) {

        $bedroomTypes = (array) $request->bedroomtype;

        $query->where(function ($q) use ($bedroomTypes) {

            foreach ($bedroomTypes as $bedroomType) {

                $bedroomType = trim($bedroomType);

                if ($bedroomType != '') {

                    $q->orWhereRaw(
                        'FIND_IN_SET(?, bedroomtype) <> 0',
                        [$bedroomType]
                    );

                }
            }

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Number Of Bedroom
    |--------------------------------------------------------------------------
    */

    if ($request->filled('noofbedroom')) {

        $query->whereRaw(
            'FIND_IN_SET(?, noofbedroom) <> 0',
            [$request->noofbedroom]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Number Of Bathrooms
    |--------------------------------------------------------------------------
    */

    if ($request->filled('noofbathrooms')) {

        $query->whereRaw(
            'FIND_IN_SET(?, noofbathrooms) <> 0',
            [$request->noofbathrooms]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Number Of Balconies
    |--------------------------------------------------------------------------
    */

    if ($request->filled('noofbalconies')) {

        $query->whereRaw(
            'FIND_IN_SET(?, noofbalconies) <> 0',
            [$request->noofbalconies]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Area
    |--------------------------------------------------------------------------
    */

    if (!empty($request->area)) {

        $areas = (array) $request->area;

        $areas = array_filter($areas, function ($value) {
            return $value != 0 && $value != 'NULL' && $value != '';
        });

        if (!empty($areas)) {
            $query->whereIn('area', $areas);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Property Facing
    |--------------------------------------------------------------------------
    */

    if (!empty($request->property_facing)) {

        $propertyFacing = (array) $request->property_facing;

        $propertyFacing = array_filter($propertyFacing);

        if (!empty($propertyFacing)) {
            $query->whereIn('property_facing', $propertyFacing);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Society Features
    |--------------------------------------------------------------------------
    */

    if (!empty($request->society_features)) {

        $societyFeatures = (array) $request->society_features;

        $query->where(function ($q) use ($societyFeatures) {

            foreach ($societyFeatures as $feature) {

                if ($feature != '') {

                    $q->orWhereRaw(
                        'FIND_IN_SET(?, society_features) <> 0',
                        [$feature]
                    );

                }
            }

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Location Advantages
    |--------------------------------------------------------------------------
    */

    if (!empty($request->location_advantages)) {

        $locationAdvantages = (array) $request->location_advantages;

        $query->where(function ($q) use ($locationAdvantages) {

            foreach ($locationAdvantages as $advantage) {

                if ($advantage != '') {

                    $q->orWhereRaw(
                        'FIND_IN_SET(?, location_advantages) <> 0',
                        [$advantage]
                    );

                }
            }

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Property Features
    |--------------------------------------------------------------------------
    */

    if (!empty($request->property_features)) {

        $propertyFeatures = (array) $request->property_features;

        $query->where(function ($q) use ($propertyFeatures) {

            foreach ($propertyFeatures as $feature) {

                if ($feature != '') {

                    $q->orWhereRaw(
                        'FIND_IN_SET(?, property_features) <> 0',
                        [$feature]
                    );

                }
            }

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Minimum / Maximum Price
    |--------------------------------------------------------------------------
    */

    $minimumAmount = $request->minimum_amount;
    $maximumAmount = $request->maximum_amount;

    if (
        $request->filled('minimum_amount') &&
        $request->filled('maximum_amount') &&
        is_numeric($minimumAmount) &&
        is_numeric($maximumAmount)
    ) {

        /*
        |--------------------------------------------------------------------------
        | Posted By = 3
        |--------------------------------------------------------------------------
        */

        if ($request->posted_by == 3) {

            $query->where(function ($q) use ($minimumAmount, $maximumAmount) {

                $q->where('pricepersqftfrom', '>=', $minimumAmount)
                    ->where('pricepersqftfrom', '<=', $maximumAmount)
                    ->where('pricepersqftto', '>=', $minimumAmount)
                    ->where('pricepersqftto', '<=', $maximumAmount);

            });

        /*
        |--------------------------------------------------------------------------
        | Posted By = 1 OR 2
        |--------------------------------------------------------------------------
        */

        } elseif (
            $request->posted_by == 1 ||
            $request->posted_by == 2
        ) {

            $query->whereBetween(
                'expectedprice',
                [$minimumAmount, $maximumAmount]
            );

        /*
        |--------------------------------------------------------------------------
        | All
        |--------------------------------------------------------------------------
        */

        } else {

            $query->where(function ($q) use (
                $minimumAmount,
                $maximumAmount
            ) {

                $q->whereBetween(
                    'expectedprice',
                    [$minimumAmount, $maximumAmount]
                )

                ->orWhere(function ($q2) use (
                    $minimumAmount,
                    $maximumAmount
                ) {

                    $q2->whereBetween(
                        'pricepersqftfrom',
                        [$minimumAmount, $maximumAmount]
                    )

                    ->orWhereBetween(
                        'pricepersqftto',
                        [$minimumAmount, $maximumAmount]
                    );

                });

            });
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Exclude Logged In User
    |--------------------------------------------------------------------------
    */

    if (auth()->check()) {

        $query->where(
            'user_id',
            '!=',
            auth()->id()
        );
    }

    $listingTab = strtolower((string) $request->input('listing_tab', 'all'));
    $listingTabs = ['all', 'best_deals', 'top_agents', 'exclusive'];
    if (!in_array($listingTab, $listingTabs, true)) {
        $listingTab = 'all';
    }
    $allPropertyCount = (clone $query)->count();

    switch ($listingTab) {
        case 'best_deals':
            $query->where('featured_status', 1);
            break;
        case 'top_agents':
            $query->where('posted_by', 2);
            break;
        case 'exclusive':
            $query->where('popular_status', 1);
            break;
    }

    /*
    |--------------------------------------------------------------------------
    | Sorting
    |--------------------------------------------------------------------------
    */

    $sortBy = strtolower((string) $request->input('sort_by', 'relevance'));
    $sortOptions = ['relevance', 'price_asc', 'price_desc', 'recent', 'rate_asc', 'rate_desc'];

    if (!in_array($sortBy, $sortOptions, true)) {
        $legacySortOrder = strtolower((string) $request->input('sort_order', ''));
        $sortBy = $legacySortOrder === 'asc'
            ? 'price_asc'
            : ($legacySortOrder === 'desc' ? 'price_desc' : 'relevance');
    }

    switch ($sortBy) {
        case 'price_asc':
            $query->orderByRaw('CASE WHEN expectedprice IS NULL OR expectedprice <= 0 THEN 1 ELSE 0 END')
                ->orderBy('expectedprice', 'asc');
            break;
        case 'price_desc':
            $query->orderByRaw('CASE WHEN expectedprice IS NULL OR expectedprice <= 0 THEN 1 ELSE 0 END')
                ->orderBy('expectedprice', 'desc');
            break;
        case 'recent':
            $query->orderBy('add_date', 'desc');
            break;
        case 'rate_asc':
            $query->orderByRaw('CASE WHEN pricepersqft IS NULL OR pricepersqft <= 0 THEN 1 ELSE 0 END')
                ->orderBy('pricepersqft', 'asc');
            break;
        case 'rate_desc':
            $query->orderByRaw('CASE WHEN pricepersqft IS NULL OR pricepersqft <= 0 THEN 1 ELSE 0 END')
                ->orderBy('pricepersqft', 'desc');
            break;
        default:
            $sortBy = 'relevance';
            $query->orderBy('featured_status', 'desc');
            break;
    }

    /*
    |--------------------------------------------------------------------------
    | Get Properties
    |--------------------------------------------------------------------------
    */

    $proparty_all = $query
        ->orderBy('add_date', 'desc')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Ads
    |--------------------------------------------------------------------------
    */

    $ads = Ads::whereIn('banner_type', [2, 0])->get();
    $mobileAgents = MainUsers::where('seller_type', 2)
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Ahmedabad Areas
    |--------------------------------------------------------------------------
    */

    $amdArea = Area::where('city_id', 125)
        ->orderBy('areaname', 'ASC')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Total Properties
    |--------------------------------------------------------------------------
    */

    $TotalProperties = Property::where('status', 1)
        ->where('deactivated_property', '!=', 1)
        ->where('delete', 0)
        ->count();

    /*
    |--------------------------------------------------------------------------
    | Filter Data
    |--------------------------------------------------------------------------
    */

    $construction_status = DB::table('construction_status')->get();

    $furnishing_status_list = DB::table('furnishing_status')->get();

    $states = DB::table('states')->get();

    $bedroomlist = DB::table('bedroomlist')
        ->where('category_id', 1)
        ->get();

    $property_features_list = DB::table('property_features')->get();

    $society_features_list = DB::table('society_features')->get();

    $property_facing_list = DB::table('property_facing')->get();

    $location_advantages_list = DB::table('location_advantages')->get();

    $property_type_list = DB::table('property_type')->get();

    $area_list = DB::table('area')
        ->where('city_id', 125)
        ->orderBy('areaname', 'ASC')
        ->get();

    $footer = DB::table('footer_area')
        ->limit(1)
        ->first();

    $area_for_header = DB::table('area')
        ->orderBy('areaname', 'ASC')
        ->limit(10)
        ->get();

    $category_list = DB::table('category')->get();

    /*
    |--------------------------------------------------------------------------
    | Return View
    |--------------------------------------------------------------------------
    */

    return view(
        'proparty.index',
        compact(
            'proparty_all',
            'listingTab',
            'allPropertyCount',
            'sortBy',
            'ads',
            'mobileAgents',
            'data',
            'amdArea',
            'TotalProperties',
            'construction_status',
            'furnishing_status_list',
            'states',
            'bedroomlist',
            'property_features_list',
            'society_features_list',
            'property_facing_list',
            'location_advantages_list',
            'property_type_list',
            'area_list',
            'footer',
            'area_for_header',
            'category_list'
        )
    );
}

    /**
     * Filter and display properties based on selected criteria from filter modal.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function filterProperties(Request $request)
    {
        return redirect()->route('proparty-list', $request->except('_token'));
    }

    public function chatSearchProperties(Request $request)
    {
        $validated = $request->validate([
            'q' => 'required|string|max:255',
        ]);
        $searchText = trim($validated['q']);
        $searchText = preg_replace('/\bjuhpura\b/i', 'Juhapura', $searchText);

        $query = Property::query()
            ->with(['typeRecord', 'cityRecord', 'areaRecord'])
            ->where('status', 1)
            ->where('deactivated_property', '!=', 1)
            ->where('delete', 0);

        if (preg_match('/(?<!\d)(\d{1,2})\s*(?:bhk|bck|bed(?:room)?s?)\b/i', $searchText, $bedroomMatch)) {
            $query->whereRaw('FIND_IN_SET(?, noofbedroom) <> 0', [$bedroomMatch[1]]);
        }

        $typeKeywords = [];
        if (preg_match('/\bflats?\b|\bapartments?\b/i', $searchText)) {
            $typeKeywords = ['flat', 'apartment'];
        } elseif (preg_match('/\bvillas?\b|\bhouses?\b|\bbungalows?\b/i', $searchText)) {
            $typeKeywords = ['villa', 'house', 'bungalow'];
        } elseif (preg_match('/\bplots?\b/i', $searchText)) {
            $typeKeywords = ['plot'];
        } elseif (preg_match('/\bcommercial\b/i', $searchText)) {
            $typeKeywords = ['commercial', 'office', 'shop', 'showroom', 'warehouse'];
        }

        if ($typeKeywords) {
            $query->whereHas('typeRecord', function ($typeQuery) use ($typeKeywords) {
                $typeQuery->where(function ($nameQuery) use ($typeKeywords) {
                    foreach ($typeKeywords as $keyword) {
                        $nameQuery->orWhere('property_type_name', 'like', '%' . $keyword . '%');
                    }
                });
            });
        }

        $locationTerms = array_values(array_filter(
            array_map('trim', preg_split('/[,\s]+/', $searchText))
        ));
        $locationTerms = array_values(array_filter($locationTerms, function ($term) {
            return !preg_match('/^(property|properties|home|houses?|flats?|apartments?|rent|buy|sale|sell|price|location|area|plots?|commercial|villas?|bungalows?|for|in|at|near|of|with|and|under|below|looking|need|want|show|please)$/i', $term)
                && !preg_match('/^\d+(?:\s*(?:bhk|bck|bed(?:room)?s?))?$/i', $term);
        }));

        foreach ($locationTerms as $locationTerm) {
            $query->where(function ($locationQuery) use ($locationTerm) {
                $likeTerm = '%' . $locationTerm . '%';
                $locationQuery
                    ->whereHas('areaRecord', function ($areaQuery) use ($likeTerm) {
                        $areaQuery->where('areaname', 'like', $likeTerm);
                    })
                    ->orWhereHas('cityRecord', function ($cityQuery) use ($likeTerm) {
                        $cityQuery->where('city', 'like', $likeTerm);
                    })
                    ->orWhereHas('stateRecord', function ($stateQuery) use ($likeTerm) {
                        $stateQuery->where('name', 'like', $likeTerm);
                    })
                    ->orWhere('address', 'like', $likeTerm)
                    ->orWhere('property_name', 'like', $likeTerm);
            });
        }

        $properties = $query
            ->orderByDesc('add_date')
            ->limit(5)
            ->get()
            ->map(function (Property $property) {
                $images = json_decode($property->property_images ?? '[]', true);
                $image = is_array($images) ? reset($images) : null;

                if (!is_string($image) || trim($image) === '') {
                    $imageUrl = asset('uploads/no-property.png');
                } else {
                    $image = trim(str_replace('\\', '/', $image));
                    $imageUrl = preg_match('/^https?:\/\//i', $image)
                        ? $image
                        : asset('uploads/property_add/' . basename($image));
                }

                return [
                    'title' => $property->property_name,
                    'type' => $property->typeRecord->property_type_name ?? 'Property',
                    'bedrooms' => $property->noofbedroom,
                    'location' => collect([
                        $property->areaRecord?->areaname,
                        $property->cityRecord?->city,
                    ])->filter()->implode(', '),
                    'price' => is_numeric($property->expectedprice) ? (float) $property->expectedprice : null,
                    'image' => $imageUrl,
                    'url' => route('proparty-details', ['id' => $property->id]),
                ];
            })
            ->values();

        return response()->json(['properties' => $properties]);
    }

    /**
     * Display a specific page based on the slug.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     * 
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */ 
    public function details(Request $request)
    {
        $property = Property::with([
            'user',
            'areaRecord',
            'cityRecord',
            'stateRecord',
            'typeRecord',
        ])->findOrFail($request->integer('id'));

        app(PropertyDetailsHistoryService::class)->recordVisit($request, (int) $property->id);

        if ((int) $property->user_id !== (int) auth()->id()) {
            $property->increment('view_count');
            // PropertyViewEvent::create([
            //     'property_id' => $property->id,
            //     'owner_id' => $property->user_id,
            //     'viewer_id' => auth()->id(),
            // ]);
        }

        $relatedProperties = Property::with(['areaRecord', 'cityRecord', 'typeRecord'])
            ->where('status', 1)
            ->where('deactivated_property', '!=', 1)
            ->where('delete', 0)
            ->where('id', '!=', $property->id)
            ->where('category', $property->category)
            ->where('purpose', $property->purpose)
            ->where(function ($query) use ($property) {
                if ($property->city) {
                    $query->where('city', $property->city);
                } elseif ($property->property_type) {
                    $query->where('property_type', $property->property_type);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->latest('add_date')
            ->take(6)
            ->get();

        return view('proparty.details', compact('property', 'relatedProperties'));
    }


    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('front.contact');
    }

    /**
     * Process the contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function contactProcess(Request $request)
    {
        return response()->json((new \App\Services\GeneralService())->contactProcess($request->only(['name', 'email', 'subject', 'message'])));
    }

    public function demo()
    {
        return view('front.demo');
    }

    public function getPropertyTypes(Request $request)
    {
        $category_id = $request->category;
        $propertyTypes = PropertyTypes::where('category_id', $category_id)->get();

        $html = '';
        if ($category_id == 1) {
            foreach ($propertyTypes as $row) {
                $html .= '
                <li>
                    <input type="radio" name="residential_property_type"
                        id="res_' . $row->id . '" value="' . $row->id . '">
                    <label for="res_' . $row->id . '">' . $row->property_type_name . '</label>
                </li>';
            }
        }

        if ($category_id == 2) {
            foreach ($propertyTypes as $row) {
                $html .= '
                <li>
                    <input type="radio" name="commercial_property_type"
                        id="com_' . $row->id . '" value="' . $row->id . '">
                    <label for="com_' . $row->id . '">' . $row->property_type_name . '</label>
                </li>';
            }
        }
        return response()->json(['html' => $html]);
    }

    public function AddPropertySubmit(Request $request)
    {
        // dd($request->all());
        $auth = auth()->user();
        if ($auth) {
            $request->validate([
                'res_image' => 'required|array|min:1|max:24',
                'res_image.*' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            ], [
                'res_image.required' => 'Please select at least 1 photo of the property.',
                'res_image.min' => 'Please select at least 1 photo of the property.',
            ]);

            return response()->json((new Property())->AddPropertySubmit($request->all(), $auth));
        } else {
            return response()->json(['status' => 'error', 'message' => 'You must be logged in to add a property.']);
        }
    }

    public function getPhone(Request $request)
    {
        $auth = auth()->user();
        if (!$auth) {
            return response()->json([
                'status' => 'unauthenticated',
                'message' => 'You must be logged in to view the phone number.',
                'redirect' => route('login')
            ]);
        }

        $validated = $request->validate([
            'property_id' => 'required|integer|exists:property,id',
        ]);
        $pid = (int) $validated['property_id'];
        $uid = (int) $auth->id;
        $datass = Property::with('user')->find($pid);

        if (!$datass || !$datass->user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Property or owner not found.',
            ], 404);
        }

        $phone = $datass->phone ?: $datass->user->phone;
        $email = $datass->email ?: $datass->user->email;
        $html = '<a class="text-decoration fw600">Mobile Number: ' . e($phone) . '</a><br>';
        $html .= '<a class="text-decoration fw600">Email: ' . e($email) . '</a>';

        $result = DB::transaction(function () use ($uid, $pid, $datass, $auth) {
            $viewAccount = User::whereKey($uid)->lockForUpdate()->first();
            if (!$viewAccount) {
                return ['status' => 'account_not_found'];
            }

            $existingEnquiry = PropertyEnquiry::where('u_id', $uid)
                ->where('property_id', $pid)
                ->exists();
            if ($existingEnquiry) {
                return ['status' => 'already_viewed'];
            }

            if ((int) $viewAccount->view_count <= 0) {
                return ['status' => 'views_exhausted'];
            }

            $createdAt = now();
            $enquiry = PropertyEnquiry::create([
                'name' => trim($auth->first_name . ' ' . $auth->last_name),
                'phone' => $auth->phone,
                'email' => $auth->email,
                'message' => 'Contact details viewed',
                'created_at' => $createdAt,
                'property_id' => $pid,
                'u_id' => $uid,
                'postedby_id' => $datass->user_id,
                'status' => !empty($datass->expire_date)
                    && $createdAt->greaterThan(\Illuminate\Support\Carbon::parse($datass->expire_date)) ? 1 : 0,
            ]);

            $viewAccount->decrement('view_count');

            return [
                'status' => 'created',
                'enquiry_id' => $enquiry->id,
            ];
        });

        if ($result['status'] === 'account_not_found') {
            return response()->json([
                'status' => 'error',
                'message' => 'Contact-view account was not found.',
            ], 404);
        }

        if ($result['status'] === 'views_exhausted') {
            return response()->json([
                'status' => 'false',
                'message' => 'You Have Exhausted Your Contact Views.',
                'base_url' => route('my-packages'),
                'errormessage' => 'You Have Exhausted Your Contact Views.',
                'buypackagesllink' => 'Buy Views',
            ]);
        }

        if ($result['status'] === 'created') {
            $apiKey = config('services.third_party.api_key');
            if (!$apiKey) {
                \Illuminate\Support\Facades\Log::warning('NetSMS API key is not configured; property contact SMS notifications were not sent.', [
                    'property_id' => $pid,
                ]);
            } else {
                try {
                    $general = new General();
                    $senderId = '99HOGR';
                    $smsType = '2';
                    $mobileNo = '9825348690';
                    $entityId = '1001399880346460483';
                    $detailsUrl = route('proparty-details', ['id' => $pid]);
                    $ownerName = $datass->user->first_name;

                    $inquirerMessage = 'Contact ' . $ownerName . ' at ' . $phone . ' for details on ' . $datass->property_name . ' Location: ' . $datass->address . ' Price: ' . $datass->expectedprice . ' posted on ' . $detailsUrl . ' Thanks';
                    $general->textMessage($apiKey, $senderId, $smsType, $mobileNo, $inquirerMessage, $entityId, '1607100000000369985');

                    $ownerMessage = 'You can contact ' . $ownerName . ' at ' . $phone . ' for details on ' . $datass->property_name . ' Location: ' . $datass->address . ' Price: ' . $datass->expectedprice . ' ' . $detailsUrl . ' Thanks';
                    $general->textMessage($apiKey, $senderId, $smsType, $mobileNo, $ownerMessage, $entityId, '1607100000000369982');
                } catch (\Throwable $exception) {
                    \Illuminate\Support\Facades\Log::error('Property contact SMS notification failed.', [
                        'property_id' => $pid,
                        'exception' => $exception->getMessage(),
                    ]);
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'phone' => $phone,
            'email' => $email,
            'html' => $html,
        ]);
    }
}
