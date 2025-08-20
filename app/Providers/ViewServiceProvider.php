<?php

namespace App\Providers;

use App\Models\CustomerInquiry;
use App\Enums\CustomerInquiryStatus;
// use App\View\Composers\CartComposer;
use App\View\Composers\LangComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;
use App\View\Composers\SocialLinkComposer;
use App\View\Composers\NotificationComposer;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('backend.partials.sidebar', fn($view) => $view->with('newCustomerInquiriesCount', CustomerInquiry::where('status', CustomerInquiryStatus::New)->count()));

        View::composer('backend.partials.navbar', LangComposer::class);
        View::composer('backend.partials.navbar', NotificationComposer::class);

        // View::composer('frontend.include.mobile-bottom-navigation', CartComposer::class);
        // View::composer('frontend.include.view-cart-sidebar', CartComposer::class);
        // View::composer('frontend.include.middlebar', CartComposer::class);
        // View::composer('frontend.include.header', CartComposer::class);


        View::composer('frontend.include.topbar', SocialLinkComposer::class);
        View::composer('frontend.include.footer', SocialLinkComposer::class);
        View::composer('emails.master', SocialLinkComposer::class);
    }
}
