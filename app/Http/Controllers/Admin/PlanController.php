<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index()
    {
        $plans = PricingPlan::orderBy('sort_order')->orderBy('id')->get();
        $settings = new Setting();
        $currency = $settings->getOne('plans.currency') ?: 'USD';
        $pageKicker = $settings->getOne('plans.kicker') ?: 'Real Estate Plans';
        $pageHeading = $settings->getOne('plans.heading') ?: 'Choose Your Real Estate Plan';

        return view('admin/plans/index', compact('plans', 'currency', 'pageKicker', 'pageHeading'));
    }

    public function create()
    {
        $plan = new PricingPlan([
            'plan_type' => 'Silver',
            'icon' => 'las la-home',
            'button_label' => 'Contact us',
            'is_active' => true,
            'features' => [['text' => '', 'included' => true]],
        ]);
        $currency = (new Setting())->getOne('plans.currency') ?: 'USD';

        return view('admin/plans/form', compact('plan', 'currency'));
    }

    public function view(PricingPlan $plan)
    {
        $currency = (new Setting())->getOne('plans.currency') ?: 'USD';

        return view('admin/plans/view', compact('plan', 'currency'));
    }

    public function store(Request $request)
    {
        PricingPlan::create($this->validatedPlan($request));

        return redirect()->route('admin/plans')->with('success', 'Plan created successfully.');
    }

    public function edit(PricingPlan $plan)
    {
        $currency = (new Setting())->getOne('plans.currency') ?: 'USD';

        return view('admin/plans/form', compact('plan', 'currency'));
    }

    public function update(Request $request, PricingPlan $plan)
    {
        $plan->update($this->validatedPlan($request));

        return redirect()->route('admin/plans')->with('success', 'Plan updated successfully.');
    }

    public function toggle(PricingPlan $plan)
    {
        $plan->is_active = !$plan->is_active;
        $plan->save();

        return redirect()->route('admin/plans')->with(
            'success',
            $plan->is_active ? 'Plan enabled successfully.' : 'Plan disabled successfully.'
        );
    }

    public function destroy(PricingPlan $plan)
    {
        $plan->delete();

        return redirect()->route('admin/plans')->with('success', 'Plan deleted successfully.');
    }

    public function saveSettings(Request $request)
    {
        $data = $request->validate([
            'currency' => ['required', Rule::in(['USD', 'INR'])],
            'page_kicker' => 'required|string|max:100',
            'page_heading' => 'required|string|max:180',
        ]);

        $settings = new Setting();
        $settings->setOne('plans.currency', $data['currency']);
        $settings->setOne('plans.kicker', $data['page_kicker']);
        $settings->setOne('plans.heading', $data['page_heading']);

        return redirect()->route('admin/plans')->with('success', 'Plan page settings saved successfully.');
    }

    private function validatedPlan(Request $request): array
    {
        $data = $request->validate([
            'plan_type' => ['required', Rule::in(['Free', 'Silver', 'Gold', 'Platinum', 'Diamond'])],
            'price' => 'required|numeric|min:0|max:999999999.99',
            'view_limit' => 'nullable|integer|min:0|max:100000000',
            'icon' => ['required', 'string', 'max:100', 'regex:/^las la-[a-z0-9-]+$/'],
            'features_text' => [
                'required',
                'string',
                'max:8000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (!is_string($value)) {
                        $fail('Enter plan features as one feature per line.');
                        return;
                    }

                    $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $value))));
                    if (count($lines) < 1 || count($lines) > 30) {
                        $fail('Enter between 1 and 30 plan features.');
                        return;
                    }

                    foreach ($lines as $line) {
                        if (!preg_match('/^[+-]\s+\S/u', $line)) {
                            $fail('Start each feature with "+ " if included or "- " if not included.');
                            return;
                        }

                        if (mb_strlen(trim(substr($line, 1))) > 255) {
                            $fail('Each plan feature must be 255 characters or fewer.');
                            return;
                        }
                    }
                },
            ],
            'button_label' => 'required|string|max:100',
            'button_url' => [
                'nullable',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || (is_string($value) && trim($value) === '')) {
                        return;
                    }

                    if (!is_string($value)) {
                        $fail('Enter a site path or a full http/https URL.');
                        return;
                    }

                    $url = trim($value);
                    $scheme = parse_url($url, PHP_URL_SCHEME);
                    $relativePath = str_starts_with($url, '/') && !str_starts_with($url, '//');
                    $httpUrl = in_array(strtolower((string) $scheme), ['http', 'https'], true)
                        && filter_var($url, FILTER_VALIDATE_URL);

                    if (!$relativePath && !$httpUrl) {
                        $fail('Enter a site path beginning with / or a full http/https URL.');
                    }
                },
            ],
            'sort_order' => 'required|integer|min:0|max:1000000',
            'is_active' => 'nullable|boolean',
        ]);

        $featureLines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $data['features_text']))));
        $features = array_map(static function (string $line): array {
            return [
                'text' => trim(substr($line, 1)),
                'included' => substr($line, 0, 1) === '+',
            ];
        }, $featureLines);

        return [
            'plan_type' => $data['plan_type'],
            'price' => $data['price'],
            'view_limit' => $data['view_limit'] ?? null,
            'icon' => $data['icon'],
            'features' => $features,
            'button_label' => $data['button_label'],
            'button_url' => trim($data['button_url'] ?? '') ?: null,
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
