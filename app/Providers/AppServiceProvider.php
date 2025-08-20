<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        //

        Validator::extend('recaptcha', function ($attribute, $value, $parameters, $validator) {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => settings('recaptcha_secret_key'),
                'response' => $value,
            ]);

            if (!$response->object()->success) {
                $validator->addReplacer('recaptcha', function ($message, $attribute, $rule, $parameters) {
                    return str_replace(':message', ___('alert.recaptcha_verification_failed'), $message);
                });
            }

            return $response->object()->success;
        }, ":message");
    }

}
