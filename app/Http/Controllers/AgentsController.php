<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\Cities;
use App\Models\Page;
use App\Models\User;

class AgentsController extends Controller
{
    /**
     * Display the front index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $cities = Cities::query()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->orderBy('city')
            ->get(['id', 'city']);

        $agents = User::where('seller_type', 2)
            ->orderByDesc('created_at')
            ->get();

        $agentAreaIds = $agents->flatMap(function ($agent) {
            $areaIds = json_decode($agent->agent_areas ?? '[]', true);

            return is_array($areaIds) ? $areaIds : [];
        })->unique()->values();
        $areaNamesById = Area::whereIn('id', $agentAreaIds)->pluck('areaname', 'id');

        $agents->each(function ($agent) use ($areaNamesById) {
            $areaIds = json_decode($agent->agent_areas ?? '[]', true);
            $areaIds = is_array($areaIds) ? $areaIds : [];

            $agent->service_areas = collect($areaIds)
                ->map(function ($areaId) use ($areaNamesById) {
                    return $areaNamesById->get($areaId);
                })
                ->filter()
                ->implode(', ');
        });

        return view('agents.index', compact('agents', 'cities'));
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
        return view('agents.details');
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
}
