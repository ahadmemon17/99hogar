<?php

use Illuminate\Support\Facades\Route;

/* User routes =========================================================================== */

Route::get('cron/schedule/run', function () {
    $artisan = new \Illuminate\Support\Facades\Artisan();
    $artisan::call("schedule:run");
    return $artisan::output();
})->name('cron/schedule/run');
Route::get('/', function () {
    return view('welcome'); 
});

Route::group(['middleware' => ['web']], function () {
    Route::get('/', '\App\Http\Controllers\FrontController@index')->name('home');
    Route::get('/plan', '\App\Http\Controllers\PlanController@plan')->name('plan');
    Route::get('/reels', '\App\Http\Controllers\ReelsController@reels')->name('reels');
    Route::post('/reels/{reel}/like', '\App\Http\Controllers\ReelsController@like')->name('reels.like');
    Route::post('/reels/{reel}/save', '\App\Http\Controllers\ReelsController@save')->name('reels.save');

    // Route::get('/demo', '\App\Http\Controllers\FrontController@demo')->name('demo');
    Route::get('page/{slug}', '\App\Http\Controllers\FrontController@page')->name('page');
    Route::get('stories', '\App\Http\Controllers\FrontController@stories')->name('stories');
    Route::get('contact', '\App\Http\Controllers\FrontController@contact')->name('contact');
    Route::post('contact-process', '\App\Http\Controllers\FrontController@contactProcess')->name('contact-process');

    Route::get('register', '\App\Http\Controllers\SiteController@register')->name('register');
    Route::any('site/register-process', '\App\Http\Controllers\SiteController@registerProcess')->name('site/register-process');
    Route::get('register-otp', '\App\Http\Controllers\SiteController@registerOtp')->name('otp.register');
    Route::post('site/register-otp-verify', '\App\Http\Controllers\SiteController@registerOtpVerify')->name('site/register-otp-verify');
    Route::get('site/verify-account', '\App\Http\Controllers\SiteController@verifyAccount')->name('site/verify-account');
    Route::post('site/verify-account-process', '\App\Http\Controllers\SiteController@verifyAccountProcess')->name('site/verify-account-process');
    Route::get('site/password-forgot', '\App\Http\Controllers\SiteController@passwordForgot')->name('site/password-forgot');
    Route::post('site/password-forgot-process', '\App\Http\Controllers\SiteController@passwordForgotProcess')->name('site/password-forgot-process');

    Route::get('login', '\App\Http\Controllers\AuthController@login')->name('login');
    Route::post('auth/login-process', '\App\Http\Controllers\AuthController@loginProcess')->name('auth/login-process');
    Route::any('logout', '\App\Http\Controllers\AuthController@logout')->name('logout');
    Route::get('auth/login-otp', '\App\Http\Controllers\AuthController@loginOtp')->name('auth/login-otp');
    Route::post('auth/login-otp-process', '\App\Http\Controllers\AuthController@loginOtpProcess')->name('auth/login-otp-process');
    Route::get('auth/verify', '\App\Http\Controllers\AuthController@verify')->name('auth/verify');
    Route::post('auth/verify-process', '\App\Http\Controllers\AuthController@verifyProcess')->name('auth/verify-process');
    Route::post('auth/resend-otp', '\App\Http\Controllers\AuthController@resendOTP')->name('auth/resend-otp');

    Route::get('oauth/login/{type}', '\App\Http\Controllers\AuthController@socialLogin')->name('oauth/login');
    Route::get('oauth/callback/{type}', '\App\Http\Controllers\AuthController@socialLoginCallback')->name('oauth/callback');

    // proparty page
    Route::get('proparty-list', '\App\Http\Controllers\PropartyController@index')->name('proparty-list');
    Route::get('chatbot/properties', '\App\Http\Controllers\PropartyController@chatSearchProperties')->name('chatbot.properties');

    Route::any('proparty-list-filter', '\App\Http\Controllers\PropartyController@filterProperties')->name('proparty-list-filter');
    Route::get('proparty-details', '\App\Http\Controllers\PropartyController@details')->name('proparty-details');
    Route::post('get-property-types', '\App\Http\Controllers\PropartyController@getPropertyTypes')->name('get.property.types');
    Route::post('add-property-submit', '\App\Http\Controllers\PropartyController@AddPropertySubmit')->name('add-property-submit');
    Route::post('get-property-phone', '\App\Http\Controllers\PropartyController@getPhone')->name('get.property.phone');

    // proparty page
    // agents page
    Route::get('agents-list', '\App\Http\Controllers\AgentsController@index')->name('agents-list');
    Route::get('agent-details', '\App\Http\Controllers\AgentsController@details')->name('agent-details');
    // agents page  
    // blog page
    Route::get('blog-list', '\App\Http\Controllers\BlogController@index')->name('blog-list');
    Route::get('blog-details', '\App\Http\Controllers\BlogController@details')->name('blog-details');
    // blog page
    //privacy policy
    Route::get('privacy-policy', '\App\Http\Controllers\FrontController@privacyPolicy')->name('privacy-policy');
    //terms and condition
    Route::get('terms-condition', '\App\Http\Controllers\FrontController@termsCondition')->name('terms-condition');
    Route::get('coming-soon', '\App\Http\Controllers\FrontController@comingSoon')->name('coming-soon');
    Route::get('/fetch-all-cities', '\App\Http\Controllers\SiteController@fetchAllCities')->name('fetch.all-cities');
    Route::get('/fetch-localities', '\App\Http\Controllers\SiteController@fetchLocalities')->name('fetch.all-localities');
    Route::get('property-valuation/details', '\App\Http\Controllers\PropertyValuationController@details')->name('property-valuation.details');
    Route::post('property-valuation/calculate', '\App\Http\Controllers\PropertyValuationController@calculate')->name('property-valuation.calculate');

    Route::post('create-order', '\App\Http\Controllers\RazorpayController@createOrder')
        ->name('create-order');

    // about us
    Route::get('about-us', '\App\Http\Controllers\FrontController@aboutUs')->name('about-us');


    Route::post('payment-success', '\App\Http\Controllers\RazorpayController@paymentSuccess')
        ->name('payment-success');
});
Route::group(['middleware' => ['web', 'user']], function () {
    Route::get('dashboard', '\App\Http\Controllers\SiteController@dashboard')->name('dashboard');
    Route::get('add-property', '\App\Http\Controllers\SiteController@addProperty')->name('add-property');
    Route::get('edit-property', '\App\Http\Controllers\SiteController@editProperty')->name('edit-property');
    Route::put('my-properties/{property}', '\App\Http\Controllers\SiteController@updateProperty')->name('my-properties.update');

    Route::get('/fetch-cities', '\App\Http\Controllers\SiteController@fetchCities')->name('fetch.cities');
    Route::get('/fetch-areas', '\App\Http\Controllers\SiteController@fetchAreas')->name('fetch.areas');




    Route::get('profile', '\App\Http\Controllers\SiteController@profile')->name('profile');
    Route::post('profile-update', '\App\Http\Controllers\SiteController@profileUpdate')->name('profile.update');
    Route::post('profile/company-name', '\App\Http\Controllers\SiteController@companyNameUpdate')->name('profile.company-name');
    Route::post('profile/company-logo', '\App\Http\Controllers\SiteController@companyLogoSave')->name('profile.company-logo');
    Route::post('social-profile-update', '\App\Http\Controllers\SiteController@socialProfileUpdate')->name('social.profile.update');
    Route::post('password-change', '\App\Http\Controllers\SiteController@passwordChange')->name('password.change');

    Route::get('recently-view', '\App\Http\Controllers\SiteController@RecentlyView')->name('recently-view');
    Route::get('favorite-properties', '\App\Http\Controllers\SiteController@favoriteProperties')->name('favorite-properties');
    Route::post('favorite-properties/{property}/toggle', '\App\Http\Controllers\SiteController@toggleFavorite')->name('favorite-properties.toggle');
    Route::get('my-properties', '\App\Http\Controllers\SiteController@myProperties')->name('my-properties');
    Route::get('my-properties/{property}/view', '\App\Http\Controllers\SiteController@viewProperty')->name('my-properties.view');
    Route::get('inquiries', '\App\Http\Controllers\SiteController@Inquiries')->name('inquiries');
    Route::get('my-packages', '\App\Http\Controllers\SiteController@myPackages')->name('my-packages');
    Route::get('my-reels', '\App\Http\Controllers\UserReelsController@index')->name('my-reels');
    Route::post('my-reels', '\App\Http\Controllers\UserReelsController@store')->name('my-reels.store');
    Route::get('my-reels/{reel}/edit', '\App\Http\Controllers\UserReelsController@edit')->name('my-reels.edit');
    Route::put('my-reels/{reel}', '\App\Http\Controllers\UserReelsController@update')->name('my-reels.update');
    Route::post('my-reels/{reel}/delete', '\App\Http\Controllers\UserReelsController@destroy')->name('my-reels.delete');
    Route::get('/get-qr-modal', '\App\Http\Controllers\AuthController@getTotpModel')->name('get-qr-modal');
    Route::get('otp.verify', '\App\Http\Controllers\AuthController@verifyOtpModal')->name('otp.verify');
    Route::post('otp.confirm', '\App\Http\Controllers\AuthController@optVerifyProcess')->name('otp.confirm');
    Route::get('backup-code', '\App\Http\Controllers\AuthController@backupCode')->name('backup-code');
    Route::get('backup-codes.regenerate', '\App\Http\Controllers\AuthController@optVerifyProcess')->name('backup-codes.regenerate');
    Route::get('/copy-secret-key', '\App\Http\Controllers\AuthController@getTotpModel')->name('copy.secret.key');
    Route::post('/remove-totp', '\App\Http\Controllers\AuthController@removeTotp')->name('remove-totp');

    Route::get('account/update', '\App\Http\Controllers\AccountController@update')->name('account/update');
    Route::post('account/update-process', '\App\Http\Controllers\AccountController@updateProcess')->name('account/update-process');
    Route::get('account/image', '\App\Http\Controllers\AccountController@image')->name('account/image');
    Route::post('account/image-save', '\App\Http\Controllers\AccountController@imageSave')->name('account/image-save');
    Route::post('account/image-delete', '\App\Http\Controllers\AccountController@imageDelete')->name('account/image-delete');
    Route::get('account/password-change', '\App\Http\Controllers\AccountController@passwordChange')->name('account/password-change');
    Route::post('account/password-change-process', '\App\Http\Controllers\AccountController@passwordChangeProcess')->name('account/password-change-process');
    Route::get('account/tfa', '\App\Http\Controllers\AccountController@tfa')->name('account/tfa');
    Route::post('account/tfa-status-change', '\App\Http\Controllers\AccountController@tfaStatusChange')->name('account/tfa-status-change');
    Route::post('account/revoke-all', '\App\Http\Controllers\AccountController@revokeAll')->name('account/revoke-all');

    Route::get('account/device', '\App\Http\Controllers\AccountController@device')->name('account/device');
    Route::post('account/device-list', '\App\Http\Controllers\AccountController@deviceList')->name('account/device-list');
    Route::post('account/device-logout', '\App\Http\Controllers\AccountController@deviceLogout')->name('account/device-logout');

    Route::get('account/user-activity', '\App\Http\Controllers\AccountController@userActivity')->name('account/user-activity');
    Route::post('account/user-activity-list', '\App\Http\Controllers\AccountController@userActivityList')->name('account/user-activity-list');
    Route::post('account/deactivate', '\App\Http\Controllers\Admin\AccountController@accountDeactivate')->name('account/deactivate');
});


/* Admin routes =========================================================================== */
Route::group(['prefix' => 'admin', 'middleware' => 'web'], function () {
    Route::get('auth/login', '\App\Http\Controllers\Admin\AuthController@login')->name('admin/auth/login');
    Route::post('auth/login-process', '\App\Http\Controllers\Admin\AuthController@loginProcess')->name('admin/auth/login-process');
    Route::get('auth/logout', '\App\Http\Controllers\Admin\AuthController@logout')->name('admin/auth/logout');

    Route::get('auth/verify', '\App\Http\Controllers\Admin\AuthController@verify')->name('admin/auth/verify');
    Route::post('auth/verify-process', '\App\Http\Controllers\Admin\AuthController@verifyProcess')->name('admin/auth/verify-process');
    Route::post('auth/resend-otp', '\App\Http\Controllers\Admin\AuthController@resendOTP')->name('admin/auth/resend-otp');

    Route::get('site/password-forgot', '\App\Http\Controllers\Admin\SiteController@passwordForgot')->name('admin/site/password-forgot');
    Route::post('site/password-forgot-process', '\App\Http\Controllers\Admin\SiteController@passwordForgotProcess')->name('admin/site/password-forgot-process');
});

Route::group(['prefix' => 'admin', 'middleware' => ['web', 'admin']], function () {
    Route::get('dashboard', '\App\Http\Controllers\Admin\SiteController@dashboard')->name('admin/dashboard');
    Route::post('site/get-chart-user', '\App\Http\Controllers\Admin\SiteController@getChartUser')->name('admin/site/get-chart-user');

    Route::get('account/tfa', '\App\Http\Controllers\Admin\AccountController@tfa')->name('admin/account/tfa');
    Route::post('account/tfa-status-change', '\App\Http\Controllers\Admin\AccountController@tfaStatusChange')->name('admin/account/tfa-status-change');
    Route::post('account/revoke-all', '\App\Http\Controllers\Admin\AccountController@revokeAll')->name('admin/account/revoke-all');

    Route::get('account/update', '\App\Http\Controllers\Admin\AccountController@update')->name('admin/account/update');
    Route::post('account/save', '\App\Http\Controllers\Admin\AccountController@save')->name('admin/account/save');
    Route::get('account/image', '\App\Http\Controllers\Admin\AccountController@image')->name('admin/account/image');
    Route::post('account/image-save', '\App\Http\Controllers\Admin\AccountController@imageSave')->name('admin/account/image-save');
    Route::post('account/image-delete', '\App\Http\Controllers\Admin\AccountController@deleteImage')->name('admin/account/image-delete');
    Route::get('account/password-change', '\App\Http\Controllers\Admin\AccountController@passwordChange')->name('admin/account/password-change');
    Route::post('account/password-change-process', '\App\Http\Controllers\Admin\AccountController@changePasswordProcess')->name('admin/account/password-change-process');

    Route::get('account/device', '\App\Http\Controllers\Admin\AccountController@device')->name('admin/account/device');
    Route::any('account/device-list', '\App\Http\Controllers\Admin\AccountController@deviceList')->name('admin/account/device-list');
    Route::any('account/device-logout', '\App\Http\Controllers\Admin\AccountController@deviceLogout')->name('admin/account/device-logout');

    Route::get('account/user-activity', '\App\Http\Controllers\Admin\AccountController@userActivity')->name('admin/account/user-activity');
    Route::any('account/user-activity-list', '\App\Http\Controllers\Admin\AccountController@userActivityList')->name('admin/account/user-activity-list');
    Route::post('account/deactivate', '\App\Http\Controllers\Admin\AccountController@accountDeactivate')->name('admin/account/deactivate');


    Route::get('user', '\App\Http\Controllers\Admin\UserController@index')->name('admin/user');
    Route::any('user/list', '\App\Http\Controllers\Admin\UserController@list')->name('admin/user/list');
    Route::get('user/create', '\App\Http\Controllers\Admin\UserController@create')->name('admin/user/create');
    Route::get('user/update', '\App\Http\Controllers\Admin\UserController@update')->name('admin/user/update');
    Route::post('user/save', '\App\Http\Controllers\Admin\UserController@save')->name('admin/user/save');
    Route::get('user/view', '\App\Http\Controllers\Admin\UserController@view')->name('admin/user/view');
    Route::post('user/delete', '\App\Http\Controllers\Admin\UserController@delete')->name('admin/user/delete');
    Route::post('user/change_status', '\App\Http\Controllers\Admin\UserController@changeStatus')->name('admin/user/change_status');
    Route::get('user/autologin', '\App\Http\Controllers\Admin\UserController@autoLogin')->name('admin/user/autologin');
    Route::get('user/send-tfa-mail', '\App\Http\Controllers\Admin\UserController@sendTfaMail')->name('admin/user/send-tfa-mail');

    // ownwer user
    Route::get('owner-user', '\App\Http\Controllers\Admin\OwnerUserController@index')->name('admin/owner-user');
    Route::any('owner-user/list', '\App\Http\Controllers\Admin\OwnerUserController@list')->name('admin/owner-user/list');
    Route::get('owner-user/create', '\App\Http\Controllers\Admin\OwnerUserController@create')->name('admin/owner-user/create');
    Route::get('owner-user/update', '\App\Http\Controllers\Admin\OwnerUserController@update')->name('admin/owner-user/update');
    Route::post('owner-user/save', '\App\Http\Controllers\Admin\OwnerUserController@save')->name('admin/owner-user/save');
    Route::get('owner-user/view', '\App\Http\Controllers\Admin\OwnerUserController@view')->name('admin/owner-user/view');
    Route::post('owner-user/delete', '\App\OwnerUserController\Controllers\Admin\OwnerUserController@delete')->name('admin/owner-user/delete');
    Route::post('owner-user/change_status', '\App\Http\Controllers\Admin\OwnerUserController@changeStatus')->name('admin/owner-user/change_status');
    Route::get('owner-user/autologin', '\App\Http\Controllers\Admin\OwnerUserController@autoLogin')->name('admin/owner-user/autologin');
    Route::get('owner-user/send-tfa-mail', '\App\Http\Controllers\Admin\OwnerUserController@sendTfaMail')->name('admin/owner-user/send-tfa-mail');
    // owner user

    // agent user
    Route::get('agent-user', '\App\Http\Controllers\Admin\AgentUserController@index')->name('admin/agent-user');
    Route::any('agent-user/list', '\App\Http\Controllers\Admin\AgentUserController@list')->name('admin/agent-user/list');
    Route::get('agent-user/create', '\App\Http\Controllers\Admin\AgentUserController@create')->name('admin/agent-user/create');
    Route::get('agent-user/update', '\App\Http\Controllers\Admin\AgentUserController@update')->name('admin/agent-user/update');
    Route::post('agent-user/save', '\App\Http\Controllers\Admin\AgentUserController@save')->name('admin/agent-user/save');
    Route::get('agent-user/view', '\App\Http\Controllers\Admin\AgentUserController@view')->name('admin/agent-user/view');
    Route::post('agent-user/delete', '\App\Http\Controllers\Admin\AgentUserController@delete')->name('admin/agent-user/delete');
    Route::post('agent-user/change_status', '\App\Http\Controllers\Admin\AgentUserController@changeStatus')->name('admin/agent-user/change_status');
    Route::get('agent-user/autologin', '\App\Http\Controllers\Admin\AgentUserController@autoLogin')->name('admin/agent-user/autologin');
    Route::get('agent-user/send-tfa-mail', '\App\Http\Controllers\Admin\AgentUserController@sendTfaMail')->name('admin/agent-user/send-tfa-mail');
    // agent user
     // builder user
    Route::get('builder-user', '\App\Http\Controllers\Admin\BuilderUserController@index')->name('admin/builder-user');
    Route::any('builder-user/list', '\App\Http\Controllers\Admin\BuilderUserController@list')->name('admin/builder-user/list');
    Route::get('builder-user/create', '\App\Http\Controllers\Admin\BuilderUserController@create')->name('admin/builder-user/create');
    Route::get('builder-user/update', '\App\Http\Controllers\Admin\BuilderUserController@update')->name('admin/builder-user/update');
    Route::post('builder-user/save', '\App\Http\Controllers\Admin\BuilderUserController@save')->name('admin/builder-user/save');
    Route::get('builder-user/view', '\App\Http\Controllers\Admin\BuilderUserController@view')->name('admin/builder-user/view');
    Route::post('builder-user/delete', '\App\Http\Controllers\Admin\BuilderUserController@delete')->name('admin/builder-user/delete');
    Route::post('builder-user/change_status', '\App\Http\Controllers\Admin\BuilderUserController@changeStatus')->name('admin/builder-user/change_status');
    Route::get('builder-user/autologin', '\App\Http\Controllers\Admin\BuilderUserController@autoLogin')->name('admin/builder-user/autologin');
    Route::get('builder-user/send-tfa-mail', '\App\Http\Controllers\Admin\BuilderUserController@sendTfaMail')->name('admin/builder-user/send-tfa-mail');
    // builder user

    Route::get('admin', '\App\Http\Controllers\Admin\AdminController@index')->name('admin/admin');
    Route::post('admin/list', '\App\Http\Controllers\Admin\AdminController@list')->name('admin/admin/list');
    Route::get('admin/create', '\App\Http\Controllers\Admin\AdminController@create')->name('admin/admin/create');
    Route::get('admin/update', '\App\Http\Controllers\Admin\AdminController@update')->name('admin/admin/update');
    Route::post('admin/save', '\App\Http\Controllers\Admin\AdminController@save')->name('admin/admin/save');
    Route::get('admin/view', '\App\Http\Controllers\Admin\AdminController@view')->name('admin/admin/view');
    Route::post('admin/delete', '\App\Http\Controllers\Admin\AdminController@delete')->name('admin/admin/delete');
    Route::post('admin/status-save', '\App\Http\Controllers\Admin\AdminController@statusSave')->name('admin/admin/status-save');

    Route::get('seo/meta', '\App\Http\Controllers\Admin\SeoController@index')->name('admin/seo/meta');
    Route::post('seo/list', '\App\Http\Controllers\Admin\SeoController@list')->name('admin/seo/list');
    Route::get('seo/create', '\App\Http\Controllers\Admin\SeoController@create')->name('admin/seo/create');
    Route::get('seo/update', '\App\Http\Controllers\Admin\SeoController@update')->name('admin/seo/update');
    Route::post('seo/save', '\App\Http\Controllers\Admin\SeoController@save')->name('admin/seo/save');
    Route::post('seo/delete', '\App\Http\Controllers\Admin\SeoController@delete')->name('admin/seo/delete');
    Route::get('seo/sitemap-update', '\App\Http\Controllers\Admin\SeoController@sitemapUpdate')->name('admin/seo/sitemap-update');

    Route::get('pages', '\App\Http\Controllers\Admin\PageController@index')->name('admin/page');
    Route::post('page/list', '\App\Http\Controllers\Admin\PageController@list')->name('admin/page/list');
    Route::get('page/update', '\App\Http\Controllers\Admin\PageController@update')->name('admin/page/update');
    Route::post('page/save', '\App\Http\Controllers\Admin\PageController@save')->name('admin/page/save');
    Route::post('page/save-image', '\App\Http\Controllers\Admin\PageController@saveImage')->name('admin/page/save-image');

    Route::get('setting/update', '\App\Http\Controllers\Admin\SettingController@update')->name('admin/setting/update');
    Route::post('setting/save', '\App\Http\Controllers\Admin\SettingController@save')->name('admin/setting/save');
    Route::post('setting/razorpay-save', '\App\Http\Controllers\Admin\SettingController@saveRazorpay')->name('admin/setting/razorpay-save');
    Route::get('web-setting', '\App\Http\Controllers\Admin\SettingController@webTheme')->name('admin/web-setting');
    Route::post('web-setting/save', '\App\Http\Controllers\Admin\SettingController@saveWebTheme')->name('admin/web-setting/save');
    Route::post('setting/homepage-content/save', '\App\Http\Controllers\Admin\SettingController@saveHomepageContent')->name('admin/setting/homepage-content/save');
    Route::post('setting/save-logo', '\App\Http\Controllers\Admin\SettingController@saveLogo')->name('admin/setting/save-logo');
    Route::get('setting/cache-clear', '\App\Http\Controllers\Admin\SettingController@cacheClear')->name('admin/setting/cache-clear');
    Route::post('setting/mail-process', '\App\Http\Controllers\Admin\SettingController@mailProcess')->name('admin/setting/mail-process');


    Route::get('user-activity', '\App\Http\Controllers\Admin\UserActivityController@index')->name('admin/user-activity');
    Route::post('user-activity/list', '\App\Http\Controllers\Admin\UserActivityController@list')->name('admin/user-activity/list');

    Route::get('device', '\App\Http\Controllers\Admin\DeviceController@index')->name('admin/device');
    Route::post('device/list', '\App\Http\Controllers\Admin\DeviceController@list')->name('admin/device/list');
    Route::post('device/logout', '\App\Http\Controllers\Admin\DeviceController@logout')->name('admin/device/logout');

    Route::get('email-template', '\App\Http\Controllers\Admin\EmailTemplateController@index')->name('admin/email-template');
    Route::get('email-template/list', '\App\Http\Controllers\Admin\EmailTemplateController@list')->name('admin/email-template/list');
    Route::get('email-template/update', '\App\Http\Controllers\Admin\EmailTemplateController@update')->name('admin/email-template/update');
    Route::get('email-template/view', '\App\Http\Controllers\Admin\EmailTemplateController@view')->name('admin/email-template/view');
    Route::post('email-template/save', '\App\Http\Controllers\Admin\EmailTemplateController@save')->name('admin/email-template/save');
    Route::post('email-template/save-file', '\App\Http\Controllers\Admin\EmailTemplateController@saveFile')->name('admin/email-template/save-file');
    Route::get('email-template/create', '\App\Http\Controllers\Admin\EmailTemplateController@create')->name('admin/email-template/create');

    Route::get('email-template/create', '\App\Http\Controllers\Admin\EmailTemplateController@create')->name('admin/email-template/create');

    Route::get('property-list', '\App\Http\Controllers\Admin\PropertyController@propertyList')->name('admin/property-list');
    Route::post('property-list/list', '\App\Http\Controllers\Admin\PropertyController@propertyListlist')->name('admin/property-list/list');
    Route::get('property-list/create', '\App\Http\Controllers\Admin\PropertyController@propertyCreate')->name('admin/property-list/create');
    Route::post('property-list/create', '\App\Http\Controllers\Admin\PropertyController@pendingPropertySave')->name('admin/property-list/create/save');
    Route::any('property-list/view', '\App\Http\Controllers\Admin\PropertyController@PropertyView')->name('admin/property-list/view');

    // pending property
    Route::get('pending-property', '\App\Http\Controllers\Admin\PropertyController@pendingProperty')->name('admin/pending-property');
    Route::post('pending-property/list', '\App\Http\Controllers\Admin\PropertyController@pendingPropertyList')->name('admin/pending-property/list');
    Route::get('pending-property/update', '\App\Http\Controllers\Admin\PropertyController@pendingPropertyUpdate')->name('admin/pending-property/update');
    Route::post('pending-property/update', '\App\Http\Controllers\Admin\PropertyController@pendingPropertySave')->name('admin/pending-property/update/save');
    Route::any('pending-property/delete', '\App\Http\Controllers\Admin\PropertyController@pendingPropertyDelete')->name('admin/pending-property/delete');
    Route::any('pending-property/approved', '\App\Http\Controllers\Admin\PropertyController@pendingPropertyApproved')->name('admin/pending-property/approved');
    Route::any('pending-property/reject', '\App\Http\Controllers\Admin\PropertyController@pendingPropertyReject')->name('admin/pending-property/reject');

    // approved property
    Route::get('approved-property', '\App\Http\Controllers\Admin\PropertyController@approvedProperty')->name('admin/approved-property');
    Route::post('approved-property/list', '\App\Http\Controllers\Admin\PropertyController@approvedPropertyList')->name('admin/approved-property/list');
    Route::get('approved-property/view', '\App\Http\Controllers\Admin\PropertyController@approvedPropertyView')->name('admin/approved-property/view');


    // rejected property
    Route::get('rejected-property', '\App\Http\Controllers\Admin\PropertyController@rejectedProperty')->name('admin/rejected-property');
    Route::post('rejected-property/list', '\App\Http\Controllers\Admin\PropertyController@rejectedPropertyList')->name('admin/rejected-property /list');
    Route::post('rejected-property/view', '\App\Http\Controllers\Admin\PropertyController@rejectedPropertyView')->name('admin/rejected-property/view');

    Route::get('deleted-property', '\App\Http\Controllers\Admin\PropertyController@deletedProperty')->name('admin/deleted-property');
    Route::post('deleted-property/list', '\App\Http\Controllers\Admin\PropertyController@deletedPropertyList')->name('admin/deleted-property/list');

    Route::post('property/make-featured', '\App\Http\Controllers\Admin\PropertyController@makeFeatured')->name('admin/property/make-featured');
    Route::post('property/make-popular', '\App\Http\Controllers\Admin\PropertyController@makePopular')->name('admin/property/make-popular');
    Route::post('property/make-top-project', '\App\Http\Controllers\Admin\PropertyController@makeTopProject')->name('admin/property/make-top-project');


    Route::get('property-master/category', '\App\Http\Controllers\Admin\PropertyMasterController@CategoryIndex')->name('admin/property-master/make-category');
    Route::post('property-master/category/list', '\App\Http\Controllers\Admin\PropertyMasterController@CategoryList')->name('admin/property-master/make-category/list');
    Route::get('property-master/make-category/view', '\App\Http\Controllers\Admin\PropertyMasterController@CategoryView')->name('admin/property-master/make-category/view');
    Route::get('property-master/category/upadte', '\App\Http\Controllers\Admin\PropertyMasterController@CategoryUpdate')->name('admin/property-master/make-category/update');


    Route::get('property-master/purpos', '\App\Http\Controllers\Admin\PropertyMasterController@TypeIndex')->name('admin/property-master/make-type');
    Route::get('property-master/purpos/list', '\App\Http\Controllers\Admin\PropertyMasterController@TypeList')->name('admin/property-master/make-type/update');
    Route::post('property-master/purpos/view', '\App\Http\Controllers\Admin\PropertyMasterController@TypeView')->name('admin/property-master/make-type/view');
    Route::post('property-master/purpos/update', '\App\Http\Controllers\Admin\PropertyMasterController@TypeUpdate')->name('admin/property-master/make-type/update');

    Route::get('property-master/feature', '\App\Http\Controllers\Admin\PropertyMasterController@FeatureIndex')->name('admin/property-master/make-feature');
    Route::get('property-master/feature/list', '\App\Http\Controllers\Admin\PropertyMasterController@FeatureList')->name('admin/property-master/make-feature/list');
    Route::post('property-master/feature/view', '\App\Http\Controllers\Admin\PropertyMasterController@FeatureView')->name('admin/property-master/make-feature/view');
    Route::post('property-master/feature/update', '\App\Http\Controllers\Admin\PropertyMasterController@FeatureUpdate')->name('admin/property-master/make-feature/update');

    // Route::get('/get-qr-modal',' \App\Http\Controllers\QrcodeControlle@getModel')->name('get/qr/modal');
    // advrtisement
    Route::get('advrtisement', '\App\Http\Controllers\Admin\AdsController@index')->name('admin/advrtisement');
    Route::post('advrtisement/list', '\App\Http\Controllers\Admin\AdsController@list')->name('admin/advrtisement/list');
    Route::get('advrtisement/update', '\App\Http\Controllers\Admin\AdsController@update')->name('admin/advrtisement/update');
    Route::get('advrtisement/create', '\App\Http\Controllers\Admin\AdsController@create')->name('admin/advrtisement/create');
    Route::post('advrtisement/save', '\App\Http\Controllers\Admin\AdsController@save')->name('admin/advrtisement/save');
    Route::post('advrtisement/delete', '\App\Http\Controllers\Admin\AdsController@delete')->name('admin/advrtisement/delete');

    Route::get('blog-list', '\App\Http\Controllers\Admin\BlogController@index')->name('admin/blog-list');
    Route::get('blog-list/create', '\App\Http\Controllers\Admin\BlogController@create')->name('admin/blog-list/create');
    Route::post('blog-list/video-chunk', '\App\Http\Controllers\Admin\BlogController@uploadVideoChunk')->name('admin/blog-list/video-chunk');
    Route::post('blog-list/video-chunk/cancel', '\App\Http\Controllers\Admin\BlogController@cancelVideoUpload')->name('admin/blog-list/video-chunk/cancel');
    Route::post('blog-list', '\App\Http\Controllers\Admin\BlogController@store')->name('admin/blog-list/store');
    Route::get('blog-list/{blog}/edit', '\App\Http\Controllers\Admin\BlogController@edit')->name('admin/blog-list/edit');
    Route::post('blog-list/{blog}', '\App\Http\Controllers\Admin\BlogController@update')->name('admin/blog-list/update');
    Route::post('blog-list/{blog}/delete', '\App\Http\Controllers\Admin\BlogController@destroy')->name('admin/blog-list/delete');

    Route::get('stories', '\App\Http\Controllers\Admin\StoryController@index')->name('admin/stories');
    Route::get('stories/create', '\App\Http\Controllers\Admin\StoryController@create')->name('admin/stories/create');
    Route::post('stories', '\App\Http\Controllers\Admin\StoryController@store')->name('admin/stories/store');
    Route::get('stories/{story}/edit', '\App\Http\Controllers\Admin\StoryController@edit')->name('admin/stories/edit');
    Route::post('stories/{story}', '\App\Http\Controllers\Admin\StoryController@update')->name('admin/stories/update');
    Route::post('stories/{story}/delete', '\App\Http\Controllers\Admin\StoryController@destroy')->name('admin/stories/delete');

    Route::get('plans', '\App\Http\Controllers\Admin\PlanController@index')->name('admin/plans');
    Route::get('plans/create', '\App\Http\Controllers\Admin\PlanController@create')->name('admin/plans/create');
    Route::post('plans', '\App\Http\Controllers\Admin\PlanController@store')->name('admin/plans/store');
    Route::post('plans/settings', '\App\Http\Controllers\Admin\PlanController@saveSettings')->name('admin/plans/settings');
    Route::get('plans/{plan}/view', '\App\Http\Controllers\Admin\PlanController@view')->name('admin/plans/view');
    Route::get('plans/{plan}/edit', '\App\Http\Controllers\Admin\PlanController@edit')->name('admin/plans/edit');
    Route::post('plans/{plan}', '\App\Http\Controllers\Admin\PlanController@update')->name('admin/plans/update');
    Route::post('plans/{plan}/toggle', '\App\Http\Controllers\Admin\PlanController@toggle')->name('admin/plans/toggle');
    Route::post('plans/{plan}/delete', '\App\Http\Controllers\Admin\PlanController@destroy')->name('admin/plans/delete');

    Route::get('reels', '\App\Http\Controllers\Admin\ReelsController@index')->name('admin/reels');
    Route::get('reels/create', '\App\Http\Controllers\Admin\ReelsController@create')->name('admin/reels/create');
    Route::post('reels/save', '\App\Http\Controllers\Admin\ReelsController@store')->name('admin/reels/save');
    Route::get('reels/{reel}', '\App\Http\Controllers\Admin\ReelsController@view')->name('admin/reels/view');
    Route::post('reels/{reel}/approve', '\App\Http\Controllers\Admin\ReelsController@approve')->name('admin/reels/approve');
    Route::post('reels/{reel}/reject', '\App\Http\Controllers\Admin\ReelsController@reject')->name('admin/reels/reject');
    Route::get('reels/{reel}/edit', '\App\Http\Controllers\Admin\ReelsController@edit')->name('admin/reels/edit');
    Route::post('reels/{reel}/save', '\App\Http\Controllers\Admin\ReelsController@update')->name('admin/reels/update');
    Route::post('reels/{reel}/delete', '\App\Http\Controllers\Admin\ReelsController@destroy')->name('admin/reels/delete');
});
