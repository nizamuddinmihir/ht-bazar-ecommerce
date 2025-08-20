<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Status;
use App\Models\Currency;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use App\Http\Requests\MailTestRequest;
use Illuminate\Support\Facades\Session;
use App\Repositories\Language\LanguageInterface;
use App\Repositories\Settings\SettingsInterface;
use App\Http\Requests\Settings\SeoSettingsRequest;

class SettingsController extends Controller
{
    protected $repo;
    protected $repoLang;

    public function __construct(SettingsInterface $repo, LanguageInterface $repoLang)
    {
        $this->repo         = $repo;
        $this->repoLang     = $repoLang;
    }

    public function generalSettings()
    {
        $currencies = Currency::all();
        $languages  = $this->repoLang->all(status: Status::ACTIVE);
        return view('backend.settings.general', compact('currencies', 'languages'));
    }

    public function updateSettings(Request $request)
    {
 
        if  
        (
            hasPermission('general_settings_update') == false && hasPermission('general_settings_read') == false && hasPermission('recaptcha_settings_update') == false && 
            hasPermission('database_backup_download') == false && hasPermission('seo_setting_update') == false && hasPermission('payment_gateway_setting_update') == false && 
            hasPermission('sms_setting_update')== false 
        )
        {
            return abort(403);
        }

        // return $request->all();
        $result = $this->repo->UpdateSettings($request);

        if ($result['status']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('danger', $result['message'])->withInput();
    }

    public function mailSettings()
    {
        return view('backend.settings.mail');
    }

    public function testSendMail(MailTestRequest $request)
    {
        $result = $this->repo->mailSendTest($request);

        if ($result['status']) {
            return  redirect()->route('settings.mail')->with('success', $result['message']);
        }
        return  redirect()->back()->with('danger', $result['message'])->withInput();
    }


    public function recaptcha()
    {
        return view('backend.settings.recaptcha');
    }

    // Database Backup
    public function databaseBackupIndex()
    {
        return view('backend.settings.backup.index');
    }

    public function databaseBackupDownload()
    {
        if ($this->repo->dbBackupDownload()) {
            return redirect()->route('backup.index');
        }
        return redirect()->back();
    }

    public function setLocalization($language)
    {
        App::setLocale($language);
        Session::put('locale', $language);
        return redirect()->back();
    }

    public function seoSetting()
    {

        // $result = $this->repo->seoSetting($request);

        return view('backend.settings.seo');
    }

    public function seoSettingsUpdate(SeoSettingsRequest $request)
    {
        $result = $this->repo->UpdateSettings($request);

        if ($result['status']) {
            return  redirect()->route('seo.settings.index')->with('success', $result['message']);
        }
        return  redirect()->back()->with('danger', $result['message'])->withInput();
    }


    public function paymentGatewaySSLCommerz()
    {

        // $result = $this->repo->seoSetting($request);

        return view('backend.settings.payment');
    }

    public function smsSetting()
    {

        return view('backend.settings.sms');
    }
}
