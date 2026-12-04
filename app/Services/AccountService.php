<?php

namespace App\Services;

use App\Helpers\General;
use App\Models\MainUsers;
use App\Models\UserActivity;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class AccountService
{

    /**
     * Process user registration.
     *
     * @param array $postData
     * @return array
     */
    public function registerProcess(array $postData): array
    {
        $general = new General();
        if ($general->rateLimit('register')) {
            return ['status' => 0, 'message' => 'Too many attempts, please try again later.'];
        }
        // if ($general->recaptchaFails()) {
        //     return ['status' => 0, 'message' => 'Please check recaptcha.'];
        // }
        
        $validator = Validator::make($postData, [
            'first_name' => 'required|alpha|max:255',
            // 'last_name' => 'required|alpha|max:255',
            'phone' => ['required', 'regex:/^\+91[0-9]{10}$/', 'unique:user,phone'],
            'email' => 'required|email|unique:user,email',
            'password' => [
                'required',
                $general->passwordType()
            ],
            // 'password_confirm' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }

        $result = $general->verifyEmail($postData['email']);
        // dd($postData); 
        if (!$result['status']) {
            return $result;
        }

        $ip = $general->getClientIp();
        $userObj = new User();
        if ($postData['radio'] == "buyer") {
            $type = 1;
        } elseif ($postData['radio'] == "agent") {
            $type = 2;
        } elseif ($postData['radio'] == "builder") {
            $type = 3;
        }

        // @dd($general->getIpInfoCountry($ip));
        $user = $userObj->create([
            'first_name' => $postData['first_name'],
            'email' => $postData['email'],
            'phone' => $postData['phone'],
            'password' => (new AuthService())->encryptPassword($postData['password']),
            'country' => $general->getIpInfoCountry($ip),
            'status' => 1,
            'timezone' => $general->getClientTimezone(),
            'seller_type' => $type,
            'registered_ip' => $ip,
            'role' => 4,
        ]);
        $rand_otp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
       

        if ($postData['radio'] != "buyer") {
            $user->compny_name = $postData['compny_name'];
        }
        $user->otp = $rand_otp . '_' . time();
        $user->otp_failed = 0;
        $user->save();
        $apiKey = 's01CEHFjuu6h8vmIXkDzx8YP7a';
        $sender_id  = '99HOGR';
        $sms_type   = '2';
        $mobile_no  = $user->phone;
        $msg_text   = $rand_otp . ' is your OTP to verify your mobile number to 99HOGAR.';
        $entity_id  = '1001399880346460483';
        $template_id = '1607100000000369987';

        $sms =  $general->textMessage($apiKey, $sender_id, $sms_type, $mobile_no, $msg_text, $entity_id, $template_id);

        (new UserActivity())->add($user->id, 3);
        if (config('setting.user_email_verify')) {

            // (new TfaService())->sendOTP($user, 'verify_account');
            $token = base64_encode($user->email);
            // dd($token);
            // return ['status' => 1, 'message' => 'Thank you for registration, Please verify your email.', 'next' => 'redirect', 'url' => 'site/verify-account?code=' . $token];
        } else {
            Auth::guard()->login($user);
            (new UserAuth())->login($user->id, 0);
            (new UserActivity())->add($user->id, 1);
        }
        // dd(1111);
        $mail = (new General())->sendEmail($user->email, 'welcome', [
            'first_name' => $user->first_name,
            'last_name' => $user->last_name
        ]);
        // dd($mail);
        // dd($user);
        return [
            'status'  => 1,
            'message' => 'Thank you for registration, Please verify your Mobail number.',
            'next'    => 'redirect',
            'url' => route('otp.register', ['email' => $user->email]),
        ];
    }

    public function registerOtpVerify(array $data): array
    {
        $otp = $data['otp'] ?? null;
        $email = $data['email'] ?? null;

        if (!$otp || !$email) {
            return ['status' => 0, 'message' => 'OTP or email is missing.'];
        }

        $user = User::where('email', $email)->first();
        $userOtp = $user->otp ?? null;
        $loginOtpParts = explode('_', $userOtp);
        $time = $loginOtpParts[1] ?? 0;
        if ($time < (time() - config('setting.token_expire_time'))) {
            return ['status' => 0, 'message' => 'OTP is expired'];
        }
        if ($otp != ($loginOtpParts[0] ?? null)) {
            return ['status' => 0, 'message' => 'OTP is invalid'];
        }
        // Mark user as verified
        $user->email_verified = 1;
        $user->otp = null; // clear OTP
        $user->save();

        return [
            'status' => 1,
            'message' => 'OTP verified successfully.',
            'next' => 'redirect',
            'url' => route('login'), // redirect after verification
        ];
    }
    /**
     * Verify the OTP process.
     *
     * @param array $postData The post data containing the OTP and other details.
     * @return array The result of the OTP verification process.
     */
    public function verifyAccountProcess(array $postData): array
    {
        $general = new General();
        if ($general->rateLimit('verify_tfa')) {
            return ['status' => 0, 'message' => 'Too many attempts, please try again later.'];
        }

        $validator = Validator::make($postData, [
            'otp' => 'required|digits:4',
            'code' => 'required',
        ]);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }
        $tfaService = (new TfaService());
        $email = $tfaService->decryptCode($postData['code']);
        $user = User::where('email', $email)->first();

        if ($user->status == 0) {
            return ['status' => 0, 'message' => 'Your Account is blocked'];
        }
        if ($user->otp_failed >= config('setting.login_max_attempt')) {
            return ['status' => 0, 'message' => 'Too many attempts, please try again later.'];
        }
        $result = $tfaService->checkOtp($postData['otp'], $user->otp);
        if (!$result['status']) {
            $user->otp_failed = $user->otp_failed + 1;
            $user->save();
            return $result;
        }

        $user->email_verified = 1;
        $user->otp = '';
        $user->save();
        return ['status' => 1, 'message' => 'OTP verified successfully.', 'next' => 'redirect', 'url' => 'login'];
    }

    /**
     * Process the password forgot.
     *
     * @param array $postData
     * @param int $type
     * @return array
     */
    public function passwordForgotProcess($postData)
    {
        $general = new General();
        if ($general->rateLimit('password_forgot')) {
            return ['status' => 0, 'message' => 'Too many attempts, please try again later.'];
        }
        $step = $postData['step'];
        if ($step == 1 && $general->recaptchaFails()) {
            return ['status' => 0, 'message' => 'Please complete the captcha.'];
        }

        $validationRules = ['email' => 'required|email'];
        if ($step == 2) {
            $validationRules['otp'] = 'required';
        }
        if ($step == 3) {
            $validationRules['otp'] = 'required';
            $validationRules['password'] = [
                'required',
                $general->passwordType()
            ];
            $validationRules['password_confirm'] = 'required|same:password';
        }

        $validator = Validator::make($postData, $validationRules);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }

        $user = User::where(function ($query) use ($postData) {
            $query->where('email', $postData['email'])
                ->orWhere("phone", $postData['email']);
        })->first();

        if (!$user) {
            return ['status' => 0, 'message' => 'Email Not Valid'];
        }
        $tfaService = new TfaService();
        if ($step == 1) {
            $tfaService->sendOTP($user, 'forgot_password');
            return ['status' => 1, 'message' => 'Otp sent successfully', 'next' => 'step_2'];
        }

        if ($user->otp_failed >= config('setting.login_max_attempt')) {
            return ['status' => 0, 'message' => 'Too many attempts, please try again later.'];
        }

        $result = $tfaService->checkOtp($postData['otp'], $user->otp);
        if (!$result['status']) {
            $user->otp_failed = $user->otp_failed + 1;
            $user->save();
            return $result;
        }

        if ($step == 2) {
            return ['status' => 1, 'message' => 'Otp is valid', 'next'  => 'step_3'];
        } else {
            $user->update([
                'password' => (new AuthService())->encryptPassword($postData['password']),
                'data' => $user->otp = '',
            ]);
            return ['status' => 1, 'message' => 'Password reset successfully. You can now log in', 'next' => 'redirect', 'url' => 'admin/auth/login'];
        }
    }

    /**
     * Save user account details.
     *
     * @param Request $request
     * @param User $user
     * @return array
     */
    public function updateProcess(Request $request, User $user): array
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|alpha',
            'last_name' => 'required|alpha',
            'phone' => 'required',
            'email' => 'required|email|regex:/(.+)@(.+)\.(.+)/i',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 0,
                'message' => $validator->errors()->first()
            ];
        }
        $user->update([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
        ]);

        if ($request->input('phone') != $user->phone || $request->input('email') != $user->email) {
            $user->new_phone = $request->input('phone');
            $user->new_email = $request->input('email');
            $user->save();
            (new \App\Services\TfaService())->sendOTP($user, 'otp');
            return ['status' => 1, 'message' => 'Account Updated Successfully', 'next' => 'redirect', 'url' => 'auth/verify?type=new_email'];
        }

        return ['status' => 1, 'message' => 'Account Updated Successfully', 'next' => 'reload'];
    }

    /**
     * Change user password.
     *
     * @param Request $request
     * @param User $user
     * @return array
     */
    public function changePassword(Request $request, User $user): array
    {
        $general = new General();
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => [
                'required',
                $general->passwordType()
            ],
            'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return ['status' => 0, 'message' => 'Old password does not match!'];
        }

        $user->update(['password' => bcrypt($request->input('confirm_password'))]);

        return ['status' => 1, 'message' => 'Password Updated Successfully', 'next' => 'refresh'];
    }

    /**
     * Save user profile image.
     *
     * @param Request $request
     * @param User $user
     * @return array
     */
    public function saveImage(Request $request, User $user): array
    {
        $general = new General();
        $validator = Validator::make($request->all(), [
            'image' => 'required|' . $general->fileRules('image'),
        ]);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }
        $uploadResult = $general->uploadFile($request->file('image'), 'profile');
        if (!$uploadResult['status']) {
            return $uploadResult;
        }
        if ($uploadResult['file_name']) {
            if ($user->image) {
                $general->deleteFile($user->image, 'profile');
            }
            $user->update(['image' => $uploadResult['file_name']]);
            return ['status' => 1, 'message' => 'Account Updated Successfully', 'next' => 'hide_modal,reload'];
        }
        return ['status' => 0, 'message' => 'Upload Unsuccessful'];
    }

    /**
     * Delete user profile image.
     *
     * @param User $user
     * @return array
     */
    public function deleteImage(User $user): array
    {
        $general = new General();
        if (!$user->image) {
            return ['status' => 0, 'message' => 'Image not found'];
        }
        $general->deleteFile($user->image, 'profile');
        $user->update(['image' => null]);
        return ['status' => 1, 'message' => 'Image Deleted Successfully', 'next' => 'reload'];
    }

    /**
     * Save an agent's company logo.
     *
     * @param Request $request
     * @param User $user
     * @return array
     */
    public function saveCompanyLogo(Request $request, User $user): array
    {
        if ((int) $user->seller_type !== 2) {
            return ['status' => 0, 'message' => 'Company logos are only available for agents.'];
        }

        $general = new General();
        $validator = Validator::make($request->all(), [
            'company_logo' => 'required|' . $general->fileRules('image', 2048),
        ]);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }

        $uploadResult = $general->uploadFile($request->file('company_logo'), 'logo');
        if (!$uploadResult['status']) {
            return $uploadResult;
        }

        if (!$uploadResult['file_name']) {
            return ['status' => 0, 'message' => 'Company logo upload unsuccessful.'];
        }

        $oldLogo = $user->company_logo;
        $user->update(['company_logo' => $uploadResult['file_name']]);
        if ($oldLogo) {
            $general->deleteFile($oldLogo, 'logo');
        }

        return ['status' => 1, 'message' => 'Company logo updated successfully.', 'next' => 'reload'];
    }

    /**
     * Update an agent's company name.
     *
     * @param Request $request
     * @param User $user
     * @return array
     */
    public function updateCompanyName(Request $request, User $user): array
    {
        if ((int) $user->seller_type !== 2) {
            return ['status' => 0, 'message' => 'Company names can only be updated by agents.'];
        }

        $validator = Validator::make($request->all(), [
            'compny_name' => 'required|string|max:125',
        ]);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }

        $user->compny_name = $validator->validated()['compny_name'];
        $user->save();

        return ['status' => 1, 'message' => 'Company name updated successfully.', 'next' => 'reload'];
    }

    /**
     * Revoke all TFA devices for the user.
     *
     * @param User $user
     * @return array
     */
    public function revokeAll2FADevices(User $user): array
    {
        $user->ignore_tfa_device = '';
        $user->save();
        // dd($user);
        return ['status' => 1, 'message' => 'Your Devices Revoked Successfully.', 'next' => 'refresh'];
    }
    public function profileUpdate($data)
    {
        $validator = Validator::make($data, [
            'agent_areas' => 'sometimes|array',
            'agent_areas.*' => 'integer|exists:area,id',
        ]);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }

        $user = Auth::user();
        $user->first_name = $data['name'];
        $user->phone = $data['phone'];
        $user->email = $data['email'];
        $user->state = $data['state'];
        $user->city = $data['city'];
        if ((int) $user->seller_type === 2) {
            $agentAreas = array_values(array_unique(array_map('intval', $data['agent_areas'] ?? [])));
            $user->agent_areas = json_encode($agentAreas);
        }
        $user->save();
        return [
            'status'  => 1,
            'message' => 'Profile updated successfully',
            'next'    => 'redirect',
            'url' => route('profile'),
        ];
    }
    public function socialProfileUpdate($data)
    {
        // dd($data); --- IGNORE ---
        $user = Auth::user();
        $user->facebook_url = $data['facebook_url'];
        $user->youtube_url = $data['youtube_url'];
        $user->twitter_url = $data['twitter_url'];
        $user->linkedin_url = $data['linkedin_url'];
        $user->instagram_url = $data['instagram_url'];
        $user->save();
        return [
            'status'  => 1,
            'message' => 'Social Profile updated successfully',
            'next'    => 'redirect',
            'url' => route('profile'),
        ];
    }
    public function passwordChange($data)
    {
        $user = Auth::user();
        $general = new General();
        $validator = Validator::make($data, [
            'old_password' => 'required',
            'new_password' => [
                'required',
                $general->passwordType()
            ],
            'confirm_new_password' => 'required|same:new_password',
        ]);
        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }
        if (!Hash::check($data['old_password'], $user->password)) {
            return ['status' => 0, 'message' => 'Old password does not match!'];
        }
        $user->update(['password' => bcrypt($data['confirm_new_password'])]);
        return [
            'status'  => 1,
            'message' => 'Password Updated Successfully',
            'next'    => 'redirect',
            'url' => route('profile'),
        ];
    }
}
