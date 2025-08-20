<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\NotificationSettingsController;

//end social authentication
Route::get('localization/{language}', [SettingsController::class, 'setLocalization'])->name('setLocalization');

Route::middleware(['XSS', 'auth'])->prefix('admin/settings')->group(function () {

    // General settings
    Route::get('general-settings',              [SettingsController::class, 'generalSettings'])->name('settings.general.index')->middleware('hasPermission:general_settings_read');
    Route::put('update-settings',               [SettingsController::class, 'updateSettings'])->name('settings.update');

    // Mail Setting Routes
    Route::get('mail',                          [SettingsController::class, 'mailSettings'])->name('settings.mail')->middleware('hasPermission:mail_settings_read');
    Route::post('mail/test-send-mail',          [SettingsController::class, 'testSendMail'])->name('settings.testSendMail')->middleware('hasPermission:mail_settings_update');

    // Mail Setting Routes
    Route::get('recaptcha',                     [SettingsController::class, 'recaptcha'])->name('settings.recaptcha.index')->middleware('hasPermission:recaptcha_settings_read');

    //social login settings
    Route::get('social-login',                  [SettingsController::class, 'socialLoginSettingsIndex'])->name('settings.social.login.index')->middleware('hasPermission:social_login_settings_read');

    // database backup
    // Route::get('database/backup',               [SettingsController::class, 'databaseBackupIndex'])->name('database.backup.index')->middleware('hasPermission:database_backup_read');
    // Route::get('database/backup/download',      [SettingsController::class, 'databaseBackupDownload'])->name('database.backup.download')->middleware('hasPermission:database_backup_download');

    // SEO Settings seo.settings.update
    Route::get('/seo-setting',                  [SettingsController::class, 'seoSetting'])->name('seo.settings.index')->middleware('hasPermission:seo_setting_read');
    Route::put('/seo-settings-update',          [SettingsController::class, 'seoSettingsUpdate'])->name('seo.settings.update')->middleware('hasPermission:seo_setting_update');

    // SEO Settings seo.settings.update
    Route::get('/payment-gateway',              [SettingsController::class, 'paymentGatewaySSLCommerz'])->name('paymentgateway.settings.index')->middleware('hasPermission:payment_gateway_setting_read');

    Route::get('/sms-setting',                  [SettingsController::class, 'smsSetting'])->name('sms.settings.index')->middleware('hasPermission:sms_setting_read');


    //SiteMap in Setting of SEO 
    Route::get('/generate-sitemap',             [SitemapController::class, 'generate'])->name('generate.sitemap');
    Route::get('/setting/sitemap',              [SitemapController::class, 'viewSiteMap'])->name('view.sitemap');
    // robot in Setting of SEO 
    Route::get('/generate-robots',              [RobotsController::class, 'generate'])->name('generate.robots');
    Route::get('/robots.txt',                   [RobotsController::class, 'viewRobots'])->name('view.robots');



    Route::get('notification',                  [NotificationSettingsController::class, 'index'])->name('settings.notification-channels.index')->middleware('hasPermission:notification_channel_setting_read');
    Route::put('notification',                  [NotificationSettingsController::class, 'update'])->name('settings.notification-channels.update')->middleware('hasPermission:notification_channel_setting_update');
});
