<?php

namespace Database\Seeders;

use App\Models\Upload;
use App\Enums\Status;
use App\Models\Backend\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Repositories\Upload\UploadInterface;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    private $uploadRepo;

    public function __construct(UploadInterface $uploadRepo)
    {
        $this->uploadRepo = $uploadRepo;
    }


    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = collect($this->settings());
        $settings->each(fn($setting) => Setting::create($setting));
    }

    private function settings(): array
    {
        return [

            ['key' => 'name',                           'value' => 'HT Bazar'],
            ['key' => 'phone',                          'value' => '+8801863643251'],
            ['key' => 'email',                          'value' => 'info@mihir.com'],
            ['key' => 'address',                        'value' => '4517 Washington Ave. Manchester,Kentucky 39495'],
            ['key' => 'footer_about',                   'value' => 'All kinds of online items are sold wholesale and retail here'],


            ['key' => 'copyright',                      'value' =>  'All rights reserved. Development by Mihir.'],


            ['key' => 'light_logo',                     'value' => $this->uploadRepo->uploadByPath("backend/images/logo.png")],
            ['key' => 'dark_logo',                      'value' => $this->uploadRepo->uploadByPath("backend/images/logo.png")],
            ['key' => 'favicon',                        'value' => $this->uploadRepo->uploadByPath("backend/images/favicon.webp")],

            ['key' => 'default_language',               'value' => 'en'],
            ['key' => 'paginate_value',                 'value' => 10],
            ['key' => 'date_format',                    'value' => 'M j, Y'],
            ['key' => 'time_format',                    'value' => 'g:i a'],
            ['key' => 'currency_code',                  'value' => 'BDT'],
            ['key' => 'currency_symbol',                'value' => '৳'],


            // ['key' => 'sendmail_path',                  'value' => '/usr/sbin/sendmail -bs -i'],
            // ['key' => 'mail_driver',                    'value' => env('MAIL_MAILER', 'smtp')],
            // ['key' => 'mail_host',                      'value' => env('MAIL_HOST', 'smtp.titan.email')],
            // ['key' => 'mail_port',                      'value' => env('MAIL_PORT', 465)],
            // ['key' => 'mail_username',                  'value' => env('MAIL_USERNAME', 'admin@subscriptionsbd.net')],
            // ['key' => 'mail_password',                  'value' => encrypt(env('MAIL_PASSWORD', '@Mso2024'))],
            // ['key' => 'mail_encryption',                'value' => env('MAIL_ENCRYPTION', 'ssl')],
            // ['key' => 'mail_address',                   'value' => env('MAIL_FROM_ADDRESS', 'admin@subscriptionsbd.net')],
            // ['key' => 'mail_name',                      'value' => env('MAIL_FROM_NAME', 'Subscriptions BD')],
            // ['key' => 'signature',                      'value' => '<span>with regards,</span><br><br><h6>mihir lab</h6><small>support@mihir.com</small>'],

            // // Captcha settings
            // ['key' => 'recaptcha_site_key',             'value' => env('RECAPTCHA_SITE_KEY', '6Lcf3yAhAAAAACWKvubI45IoCx8bXgLpcNAHENQV')],
            // ['key' => 'recaptcha_secret_key',           'value' => env('RECAPTCHA_SECRET_KEY', '6Lcf3yAhAAAAABaGgYpPwBSKVSXcfXvamu-G07Y9')],
            // ['key' => 'recaptcha_status',               'value' => Status::INACTIVE],


            // ['key' => 'facebook_client_id',          'value' => '456479846546456456'],
            // ['key' => 'facebook_client_secret',      'value' => '45d4fsd454dgd465g4'],
            // ['key' => 'facebook_status',             'value' => Status::ACTIVE],

            // ['key' => 'google_client_id',            'value' => '73uou5.dg54df.google-user-content.com'],
            // ['key' => 'google_client_secret',        'value' => 'gdg4d5g4fg5d4g6d4g546'],
            // ['key' => 'google_status',               'value' => Status::ACTIVE],



            // SEO Settings

            ['key' => 'seo_title', 'value' => 'HT Bazar Ecommerce - Online Shopping in Bangladesh | Best Deals on Groceries, Electronics & Fashion'],
            ['key' => 'seo_keywords', 'value' => 'HT Bazar, online shopping Bangladesh, ecommerce, groceries, electronics, fashion, best deals, buy online'],
            ['key' => 'seo_meta_description', 'value' => 'Shop online at HT Bazar Ecommerce in Bangladesh. Discover the best deals on groceries, electronics, fashion, and more with fast delivery and secure payment options.'],
            ['key' => 'author_name', 'value' => 'HT Bazar Team'],
            ['key' => 'google_analytics_id', 'value' => 'UA-XXXXXXXXX-X'], // apnar real GA ID bosaben
            ['key' => 'og_title', 'value' => 'HT Bazar Ecommerce - Best Online Shopping in Bangladesh'],
            ['key' => 'og_description', 'value' => 'Buy groceries, electronics, fashion, and more online at HT Bazar Ecommerce. Enjoy fast delivery, affordable prices, and secure shopping in Bangladesh.'],
            ['key' => 'og_image', 'value' => $this->uploadRepo->uploadByPath("backend/images/og.png")],




            // ['key' => 'bkash_checkout_app_key',                 'value' => env('BKASH_APP_KEY', '4f6o0cjiki2rfm34kfdadl1eqq')],
            // ['key' => 'bkash_checkout_secret_key',              'value' => env('BKASH_APP_SECRET', '2is7hdktrekvrbljjh44ll3d9l1dtjo4pasmjvs5vl5qr3fug4b')],
            // ['key' => 'bkash_checkout_user_name',               'value' => env('BKASH_USERNAME', 'sandboxTokenizedUser02')],
            // ['key' => 'bkash_checkout_password',                'value' => env('BKASH_PASSWORD', 'sandboxTokenizedUser02@12345')],
            // ['key' => 'bkash_checkout_base_url',                'value' => env('BKASH_BASE_URL', 'https://tokenized.sandbox.bka.sh/v1.2.0-beta')],
            // ['key' => 'bkash_checkout_callback_url',            'value' => env('BKASH_CALLBACK_URL', 'https://subscriptionsbd.net')],
            // ['key' => 'bkash_checkout_status',                  'value' => true],

            // ['key' => 'sslcz_store_id',                         'value' => env('SSLCOMMERZ_STORE_ID', 'bugbu6751de63bba80')],
            // ['key' => 'sslcz_store_password',                   'value' => env('SSLCOMMERZ_STORE_PASSWORD', 'bugbu6751de63bba80@ssl')],
            // ['key' => 'sslcz_api_url',                          'value' => env('SSLCOMMERZ_API_URL', 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php')],
            // ['key' => 'sslcz_validate_url',                     'value' => env('SSLCOMMERZ_VALIDATE_URL', 'https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php')],
            // ['key' => 'sslcz_callback_base_url',                'value' => env('SSLCOMMERZ_CALLBACK_BASE_URL', 'https://subscriptionsbd.net')],
            // ['key' => 'sslcz_checkout_status',                  'value' => true],

            ['key' => 'bkash_send_money_number',                'value' => '01863643251'],
            ['key' => 'bkash_send_money_status',                'value' => true],

            ['key' => 'nagad_send_money_number',               'value' => '01863643251'],
            ['key' => 'nagad_send_money_status',               'value' => true],

            // // alpha sms
            // ['key' => 'alpha_api_url',                          'value' => 'https://api.sms.net.bd/sendsms'],
            // ['key' => 'alpha_api_key',                          'value' => 'NGqpnDAGOAl7cJhH1sjriMQjrVnXU38Xr0kEGtuJ'],
            // ['key' => 'alpha_api_status',                       'value' => '1'],

            // // whatsapp
            // ['key' => 'whatsapp_app_url',                       'value' => 'https://crm.watheta.com/api/meta/v19.0'],
            // ['key' => 'whatsapp_phone_number_id',               'value' => '499843526556737'],
            // ['key' => 'whatsapp_bearer_token',                  'value' => 'cVjh5fq378MDVJAwLXh6NlSTQLM7SfUVU5ERVJTQ09SRQQMRt1zDfMxrryUxXFVU5ERVJTQ09SRQwREFTSA2JionwyLc76bjPv3GNQKrDpadb8txwvT1XAcTa9MXcbiOjnBVNREFTSAIO5XxpVU5ERVJTQ09SRQGHTi4MhEtNRw0'],
            // ['key' => 'whatsapp_api_status',                    'value' => '1'],

        ];
    }
}
