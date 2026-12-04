<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PricingPlan;
use App\Models\Setting;

class PlanController extends Controller
{
    /**
     * Display the front index page.
     *
     * @return \Illuminate\View\View
     */
    public function plan()
    {
        $plans = PricingPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $settings = new Setting();
        $currency = strtoupper((string) ($settings->getOne('plans.currency') ?: 'USD'));
        $pageKicker = $settings->getOne('plans.kicker') ?: 'Real Estate Plans';
        $pageHeading = $settings->getOne('plans.heading') ?: 'Choose Your Real Estate Plan';

        return view('plan.index', compact('plans', 'currency', 'pageKicker', 'pageHeading'));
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
       
        return view('proparty.details');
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
