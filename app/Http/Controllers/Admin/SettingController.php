<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/** 
 * Class SettingController
 *
 * Handles the management of application settings.
 *
 * @package App\Http\Controllers\Admin
 */
class SettingController extends Controller
{
    /**
     * Display the settings update form.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function update(Request $request)
    {
        $setting = $this->general->getAllSettings();
        $settings = new Setting();
        $savedRazorpayKey = $settings->getOne('services.razorpay.key');
        $savedRazorpaySecret = $settings->getOne('services.razorpay.secret');
        $razorpayKeyId = $savedRazorpayKey !== false
            ? $savedRazorpayKey
            : config('services.razorpay.key');
        $razorpaySecretConfigured = $savedRazorpaySecret !== false
            ? true
            : (bool) config('services.razorpay.secret');
        $homepageContent = isset($setting['setting.homepage_dynamic_content'])
            ? array_replace_recursive(
                config('homepage.dynamic_content'),
                json_decode($setting['setting.homepage_dynamic_content'], true, 512, JSON_THROW_ON_ERROR)
            )
            : config('homepage.dynamic_content');

        return view('admin/setting/update', [
            'setting' => $setting,
            'homepageContent' => $homepageContent,
            'razorpayKeyId' => $razorpayKeyId,
            'razorpaySecretConfigured' => $razorpaySecretConfigured,
        ]);
    }

    public function saveRazorpay(Request $request)
    {
        $validated = $request->validate([
            'razorpay_key' => ['nullable', 'string', 'max:255'],
            'razorpay_secret' => ['nullable', 'string', 'max:255'],
        ]);

        $key = trim((string) ($validated['razorpay_key'] ?? ''));
        $secret = trim((string) ($validated['razorpay_secret'] ?? ''));

        if ($key === '' && $secret === '') {
            return response()->json([
                'status' => 0,
                'message' => 'Enter a new Key ID or Key Secret to save.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $values = [];
            $key = trim((string) ($validated['razorpay_key'] ?? ''));
            $secret = trim((string) ($validated['razorpay_secret'] ?? ''));

            if ($key !== '') {
                $values['services.razorpay.key'] = $key;
            }
            if ($secret !== '') {
                $values['services.razorpay.secret'] = Crypt::encryptString($secret);
            }

            foreach ($values as $settingKey => $value) {
                $setting = Setting::firstOrNew(['key' => $settingKey]);
                $setting->value = $value;
                $setting->type = 1;
                $setting->save();
            }
        });

        (new Setting())->clearCache();

        return response()->json([
            'status' => 1,
            'message' => 'Razorpay credentials saved successfully.',
        ]);
    }

    /**
     * Save application settings.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function save(Request $request)
    {   
        return response()->json((new Setting())->store($request->all()));
    }

    public function saveHomepageContent(Request $request)
    {
        $linkRules = ['required', 'string', 'max:2048', 'regex:/^(https?:\/\/|\/(?!\/)|#|javascript:void\(0\)$)/i'];
        $imageRules = ['required', 'string', 'max:2048', 'regex:/^(https?:\/\/|\/(?!\/)|[A-Za-z0-9._\/ -]+)$/i'];
        $validated = $request->validate([
            'homepage_dynamic_content' => 'required|array',
            'homepage_dynamic_content.tools.title' => 'required|string|max:150',
            'homepage_dynamic_content.tools.visible' => 'required|boolean',
            'homepage_dynamic_content.tools.items' => 'required|array|min:1|max:20',
            'homepage_dynamic_content.tools.items.*.icon' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9 _-]+$/'],
            'homepage_dynamic_content.tools.items.*.title' => 'required|string|max:150',
            'homepage_dynamic_content.tools.items.*.description' => 'required|string|max:1000',
            'homepage_dynamic_content.tools.items.*.link_text' => 'required|string|max:80',
            'homepage_dynamic_content.tools.items.*.url' => $linkRules,
            'homepage_dynamic_content.guide.title' => 'required|string|max:150',
            'homepage_dynamic_content.guide.industry_title' => 'required|string|max:150',
            'homepage_dynamic_content.guide.industry_items' => 'required|array|min:1|max:20',
            'homepage_dynamic_content.guide.industry_items.*.icon' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9 _-]+$/'],
            'homepage_dynamic_content.guide.industry_items.*.title' => 'required|string|max:250',
            'homepage_dynamic_content.guide.industry_items.*.url' => $linkRules,
            'homepage_dynamic_content.guide.industry_link_text' => 'required|string|max:80',
            'homepage_dynamic_content.guide.industry_link_url' => $linkRules,
            'homepage_dynamic_content.guide.legal_title' => 'required|string|max:150',
            'homepage_dynamic_content.guide.legal_link_text' => 'required|string|max:80',
            'homepage_dynamic_content.guide.legal_link_url' => $linkRules,
            'homepage_dynamic_content.guide.explore_text' => 'required|string|max:80',
            'homepage_dynamic_content.guide.explore_url' => $linkRules,
            'homepage_dynamic_content.property_snapshot.title' => 'required|string|max:150',
            'homepage_dynamic_content.property_snapshot.description' => 'required|string|max:10000',
            'homepage_dynamic_content.property_snapshot.read_more_text' => 'required|string|max:80',
            'homepage_dynamic_content.property_snapshot.read_less_text' => 'required|string|max:80',
            'homepage_dynamic_content.property_snapshot.items' => 'required|array|min:1|max:20',
            'homepage_dynamic_content.property_snapshot.items.*.metric' => 'required|string|in:low_budget_flats,properties_for_sale,agents,residential_projects,custom',
            'homepage_dynamic_content.property_snapshot.items.*.count' => 'required|string|max:80',
            'homepage_dynamic_content.property_snapshot.items.*.title' => 'required|string|max:150',
            'homepage_dynamic_content.property_snapshot.items.*.location' => 'required|string|max:150',
            'homepage_dynamic_content.property_snapshot.items.*.url' => $linkRules,
            'homepage_dynamic_content.localities.title' => 'required|string|max:150',
            'homepage_dynamic_content.localities.items' => 'required|array|min:1|max:30',
            'homepage_dynamic_content.localities.items.*.name' => 'required|string|max:150',
            'homepage_dynamic_content.localities.items.*.price_range' => 'required|string|max:150',
            'homepage_dynamic_content.localities.items.*.rating' => 'required|numeric|between:0,5',
            'homepage_dynamic_content.localities.items.*.review_count' => 'required|integer|min:0|max:10000000',
            'homepage_dynamic_content.localities.items.*.image' => $imageRules,
            'homepage_dynamic_content.localities.items.*.url' => $linkRules,
            'homepage_dynamic_content.encyclopedia.title' => 'required|string|max:150',
            'homepage_dynamic_content.encyclopedia.image' => $imageRules,
            'homepage_dynamic_content.encyclopedia.features' => 'required|array|min:1|max:20',
            'homepage_dynamic_content.encyclopedia.features.*.icon' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9 _-]+$/'],
            'homepage_dynamic_content.encyclopedia.features.*.title' => 'required|string|max:150',
            'homepage_dynamic_content.encyclopedia.features.*.description' => 'required|string|max:1000',
            'homepage_dynamic_content.encyclopedia.button_text' => 'required|string|max:100',
            'homepage_dynamic_content.encyclopedia.button_url' => $linkRules,
        ]);

        $setting = new Setting();
        $setting->setOne(
            'setting.homepage_dynamic_content',
            json_encode($validated['homepage_dynamic_content'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );
        $setting->clearCache();

        return response()->json(['status' => 1, 'message' => 'Homepage dynamic content saved successfully']);
    }


    /**
     * Clear the settings cache.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cacheClear(Request $request)
    {
        (new Setting())->clearCache();
        return response()->json(['status' => 1, 'message' => 'Setting cache cleared']);
    }

    /**
     * Save an uploaded file for the setting.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveLogo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string',
            'image' => $this->general->fileRules('image')
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'message' => $this->general->getError($validator)]);
        }
        $key = $request->input('key');
        $setting = Setting::where('key', $key)->first();
        if ($setting) {
            $result = $this->general->uploadFile($request->file('image'), 'logo','','same');
            if ($result['status']) {
                if ($setting->value != $result['file_name']) {
                    $this->general->deleteFile($setting->value, 'logo');
                }
                $setting->value = $result['file_name'];
                $setting->save();
                $setting->clearCache();
            }
        }
        return response()->json($result);
    }



    /**
     * Send a test email.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function mailProcess(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 0, 'message' => $this->general->getError($validator)]);
        }
        $subject = 'Email Test | ' . config('setting.app_name');
        $body = view('email/template', ['subject' => $subject, 'body' => 'Email Test'])->render();
        $this->general->sendEmailSMTP($request->input('email'), $subject, $body);
        return response()->json(['status' => 1, 'message' => 'Email Sent Successfully']);
    }
}
