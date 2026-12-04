<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use App\Models\Area;
use App\Models\Blog;
use App\Models\Cities;
use App\Models\MainUsers;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Property;
use App\Models\PropertyTypes;
use App\Models\Setting;
use App\Models\Story;

class FrontController extends Controller
{
    /**
     * Display the front index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // dd(1111);
        $allSettings = (new Setting())->getAllSettings();
        $homepageContent = !isset($allSettings['setting.homepage_dynamic_content'])
            ? config('homepage.dynamic_content')
            : array_replace_recursive(
                config('homepage.dynamic_content'),
                json_decode($allSettings['setting.homepage_dynamic_content'], true, 512, JSON_THROW_ON_ERROR)
            );
        $ads = Ads::whereIn('banner_type', [3, 0])->get() ?? [];
        $latestVideoBlog = Blog::query()
            ->whereNotNull('video')
            ->where('video', '!=', '')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
        $latestImageBlog = Blog::query()
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->where(function ($query) {
                $query->whereNull('video')->orWhere('video', '');
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
        $latest_blogs = collect([$latestVideoBlog, $latestImageBlog])
            ->filter()
            ->sortByDesc(fn (Blog $blog) => [$blog->created_at?->timestamp ?? 0, $blog->id])
            ->values();
        $latestStories = Story::where('is_active', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();
        $availableProperties = Property::query()
            ->where('status', 1)
            ->where('deactivated_property', '!=', 1)
            ->where('delete', 0);
        $ownerPropertyCount = (clone $availableProperties)->where('posted_by', 1)->count();
        $agentPropertyCount = (clone $availableProperties)->where('posted_by', 2)->count();
        $newProjectCount = (clone $availableProperties)->where('top_project_status', 1)->count();
        $rentPropertyCount = (clone $availableProperties)->where('purpose', 3)->count();
        $propWorthCityId = 125;
        $snapshotCity = Cities::findOrFail($propWorthCityId);
        $cityProperties = (clone $availableProperties)->where('city', $propWorthCityId);
        $snapshotCounts = [
            'low_budget_flats' => (clone $cityProperties)
                ->where('category', 1)
                ->where('purpose', 2)
                ->where('expectedprice', '<=', 5000000)
                ->whereHas('typeRecord', function ($query) {
                    $query->where(function ($typeQuery) {
                        $typeQuery->where('property_type_name', 'like', '%flat%')
                            ->orWhere('property_type_name', 'like', '%apartment%');
                    });
                })
                ->count(),
            'properties_for_sale' => (clone $cityProperties)->where('purpose', 2)->count(),
            'agents' => MainUsers::where('seller_type', 2)->where('city', $propWorthCityId)->count(),
            'residential_projects' => (clone $cityProperties)
                ->where('category', 1)
                ->where('top_project_status', 1)
                ->count(),
        ];
        $snapshotAreas = Area::where('city_id', $propWorthCityId)
            ->orderBy('areaname')
            ->get();
        $snapshotAreasByName = $snapshotAreas->keyBy(
            fn (Area $area): string => mb_strtolower(trim($area->areaname))
        );
        $localitySaleCounts = (clone $cityProperties)
            ->where('purpose', 2)
            ->whereIn('area', $snapshotAreas->pluck('id'))
            ->selectRaw('area, COUNT(*) as aggregate')
            ->groupBy('area')
            ->pluck('aggregate', 'area');
        $homepageContent['localities']['items'] = array_map(
            function (array $item) use ($snapshotAreasByName, $localitySaleCounts): array {
                $area = $snapshotAreasByName->get(mb_strtolower(trim($item['name'])));
                $item['property_count'] = $area
                    ? (int) $localitySaleCounts->get($area->id, 0)
                    : 0;
                if ($area && ($item['url'] ?? '') === '/proparty-list') {
                    $item['url'] = route('proparty-list', [
                        'purpose' => 2,
                        'area_name' => [$area->areaname],
                    ]);
                }

                return $item;
            },
            $homepageContent['localities']['items']
        );
        $homepageContent['localities']['items'] = array_values(array_filter(
            $homepageContent['localities']['items'],
            fn (array $item): bool => $item['property_count'] > 0
        ));
        $homepageContent['property_snapshot']['items'] = array_map(
            function (array $item) use ($snapshotCounts, $snapshotCity): array {
                $metric = $item['metric'] ?? 'custom';
                if (array_key_exists($metric, $snapshotCounts)) {
                    $item['count'] = number_format($snapshotCounts[$metric]) . '+';
                    $item['location'] = $metric === 'agents'
                        ? 'Agents in ' . $snapshotCity->city
                        : 'in ' . $snapshotCity->city;
                }

                return $item;
            },
            $homepageContent['property_snapshot']['items']
        );
        $exclusive_properties = Property::where('popular_status', 1)->get();
        $top_projects = Property::where('top_project_status', 1)->get();

        if ($exclusive_properties->isEmpty()) {
            $exclusive_properties = Property::latest('add_date')->take(8)->get();
        }

        if ($top_projects->isEmpty()) {
            $top_projects = Property::latest('add_date')->take(6)->get();
        }

        $agents = MainUsers::where('seller_type', 2)->orderBy('created_at', 'desc')->take(12)->get();

        $TotalProperties = Property::all()->count();
        $amdArea = Area::where('city_id', $propWorthCityId)
            ->orderBy('areaname')
            ->get();
        $proparty_type = PropertyTypes::all();
        $cities = Cities::whereNotNull('city')->orderBy('city')->get();
        return view('front.demo', compact(
            'exclusive_properties',
            'top_projects',
            'agents',
            'ads',
            'TotalProperties',
            'amdArea',
            'proparty_type',
            'cities',
            'latest_blogs',
            'latestStories',
            'propWorthCityId',
            'ownerPropertyCount',
            'agentPropertyCount',
            'newProjectCount',
            'rentPropertyCount',
            'homepageContent'
        ));
    }

    public function stories()
    {
        $stories = Story::where('is_active', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('front.stories', compact('stories'));
    }

    /**
     * Display a specific page based on the slug.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     * 
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function page(Request $request)
    {
        $page = Page::where('slug', $request->slug)->firstOrFail();
        return view('front.page', compact('page'));
    }


    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        $setting = $this->general->getAllSettings();
        return view('front.contact', compact('setting'));
    }

    public function aboutUs()
    {
                $setting = $this->general->getAllSettings();
        return view('front.about_us', compact('setting'));
    }

    /**
     * Process the contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function contactProcess(Request $request)
    {
        return response()->json((new \App\Services\GeneralService())->contactProcess($request->only(['name', 'email', 'subject', 'message', 'phone'])));
    }

    public function demo()
    {
        return view('front.demo');
    }
    public function privacyPolicy()
    {
        return view('front.privacy-policy');
    }
    public function termsCondition()
    {
        return view('front.termscondition');
    }

    public function comingSoon()
    {
        return view('front.coming-soon');
    }
}
