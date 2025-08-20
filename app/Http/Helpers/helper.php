<?php

use Carbon\Carbon;
use App\Models\Upload;
use Illuminate\Support\Str;
use App\Models\Backend\Order;
use App\Models\Backend\Setting;
use Modules\Section\Enums\Type;
use App\Models\Backend\Language;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Modules\Section\Entities\Section;
use Illuminate\Support\Facades\Session;

// Global Settings
if (!function_exists('settings')) {
    function settings($key = "")
    {
        $all_settings = Cache::rememberForever('all_settings', function () {

            $all_settings = Setting::pluck('value', 'key')->toArray();

            return $all_settings;
        });

        return data_get($all_settings, $key);
    }
}

if (!function_exists('getImage')) {
    function getImage(Upload|string|int|null $upload, string $version = 'original', string $default_image = "default-image.webp")
    {
        if (!($upload instanceof Upload) && !is_null($upload)) {
            $uploadId   = $upload; // keep original ID
            $cacheKey   = "upload_{$uploadId}";
            $upload     = Cache::get($cacheKey);

            if (!$upload || !File::exists(public_path($upload?->{$version}))) {
                Cache::forget($cacheKey);
                $upload = Cache::remember($cacheKey, now()->addDays(7), fn() => Upload::select(['id', 'original', 'image_one', 'image_two', 'image_three'])->find($uploadId)); // Upload::find($uploadId));
            }
        }

        $path = $upload?->{$version} ?? $upload?->original;

        return match (true) {
            is_file(public_path($path))             => asset($path),
            is_file(public_path($default_image))    => asset($default_image),

            default => "https://placehold.co/200x200?text=No+Image",
        };
    }
}


//logo
if (!function_exists('logo')) {
    function logo($upload_id = null, string $version = 'original')
    {
        $cacheKey = "logo-{$upload_id}";

        $logo   = Cache::get($cacheKey);

        if ($logo == null || !File::exists(public_path($logo->{$version}))) {
            Cache::forget($cacheKey);
            $logo = Cache::rememberForever($cacheKey, fn() => Upload::find($upload_id));
        }

        return getImage($logo, $version);
    }
}

// favicon
if (!function_exists('favicon')) {
    function favicon($upload_id = null)
    {
        $id = $upload_id ?? settings('favicon');

        $cacheKey = "favicon";

        $favicon = Cache::get($cacheKey);

        if ($favicon == null || !File::exists(public_path($favicon->original))) {
            Cache::forget($cacheKey);
            $favicon = Cache::rememberForever($cacheKey, fn() => Upload::find($id));
        }

        return getImage($favicon, 'original');
    }
}

// favicon
if (!function_exists('settingImage')) {
    function settingImage($upload_id = null)
    {

        $upload = Upload::find($upload_id);


        return getImage($upload, 'original');
    }
}

//hasPermission
if (!function_exists('hasPermission')) {
    function hasPermission($permission = null)
    {
        if (in_array($permission, auth()->user()->permissions)) {
            return true;
        }
        return false;
    }
}

// date format 
if (!function_exists('dateFormat')) {
    function dateFormat($newDate = null, $format = null)
    {
        if ($newDate == null) return null;

        $format = $format ?: settings('date_format');

        return date($format, strtotime($newDate));
    }
}

if (!function_exists('timeFormat')) {
    function timeFormat($newDate = null, $format = null)
    {
        if ($newDate == null) return null;

        $format = $format ?: settings('time_format');

        return date($format, strtotime($newDate));
    }
}

if (!function_exists('dateTimeFormat')) {
    function dateTimeFormat($datetime = null)
    {
        return date(settings('date_format') . ' ' . settings('time_format'), strtotime($datetime));
    }
}
//end date format

function ___($key = null, $replace = [], $locale = null)
{
    try {
        $input       = explode('.', $key);
        $file        = $input[0];
        $term        = $input[1];

        $app_local   = defaultLanguage()->code ?? 'en';

        $jsonString  = file_get_contents(base_path('lang/' . $app_local . '/' . $file . '.json'));

        $data        = json_decode($jsonString, true);

        if (@$data[$term]) {
            return strtr($data[$term], $replace);
        }

        $data[$term] = ucfirst(strtolower(str_replace(['_', '-'], ' ', $term)));

        if (config('app.env') == 'local' && env('LANG_FILE_EDIT', false)) {
            $updatedJsonString = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            file_put_contents(base_path('lang/' . $app_local . '/' . $file . '.json'), $updatedJsonString);
        }

        return $data[$term] ?? $term;
    } catch (\Exception $e) {
        return $key;
    }
}


if (!function_exists('defaultLanguage')) {
    function defaultLanguage()
    {
        $app_local  = session('locale', settings('language')) ?? 'en';

        $cacheKey = "defaultLanguage-{$app_local}";

        if (Cache::has($cacheKey)) {

            $language = Cache::get($cacheKey);

            Cache::put($cacheKey, $language,  Carbon::now()->addMinutes(5));  // Extend the cache expiration time by 5 minutes

            return  $language;
        }

        return Cache::remember($cacheKey, Carbon::now()->addMinutes(10), fn() => Language::where('code', $app_local)->first());
    }
}


if (!function_exists('setEmailConfigurations')) {
    function setEmailConfigurations(): void
    {
        if (settings('mail_driver') == 'sendmail') config(['mail.mailers.sendmail.path' => settings('sendmail_path')]);

        config([
            'mail.default'                 => settings('mail_driver'),
            'mail.mailers.smtp.host'       => settings('mail_host'),
            'mail.mailers.smtp.port'       => settings('mail_port'),
            'mail.mailers.smtp.encryption' => settings('mail_encryption'),
            'mail.mailers.smtp.username'   => settings('mail_username'),
            'mail.mailers.smtp.password'   => decrypt(settings('mail_password')),
            'mail.from.address'            => settings('mail_address'),
            'mail.from.name'               => settings('mail_name')
        ]);
    }
}


if (!function_exists('productPrice')) {
    function productPrice($product, $purpose = '')
    {

        if (Auth::check() && Auth::user()->role_id == 3) {

            $price = $purpose == 'min' ? $product->variants->min('reseller_price') : $product->variants->max('reseller_price');
        } else {


            if ($product->discount_time_upto != "" && Carbon::create($product->discount_time_upto) >= Carbon::now()) {

                $price = $purpose == 'min' ? $product->variants->min('discount_price') : $product->variants->max('discount_price');
            } else {
                $price = $purpose == 'min' ? $product->variants->min('selling_price') : $product->variants->max('selling_price');
            }
        }

        return $price;
    }
}



if (!function_exists('customSection')) {
    function customSection(Type $type, $key)
    {
        $sections = Cache::rememberForever('sections', function () {

            $all_sections = Section::with('upload')->select('type', 'key', 'value')->get();

            $sections     = [];

            foreach ($all_sections as $section) {
                // if (str_contains($section->key, 'image')) {
                //     $sections[$section->type][$section->key] = $section->image;
                // } else {
                $sections[$section->type][$section->key] = $section->value;
                // }
            }

            return $sections;
        });

        return data_get($sections, $type->value . '.' . $key, '');
    }
}

if (!function_exists('priceFormat')) {
    function priceFormat($price)
    {
        return number_format($price, 2);
    }
}

if (!function_exists('getUserIP')) {
    function getUserIP()
    {
        return request()->header('CF-Connecting-IP') ?? request()->header('X-Forwarded-For') ?? request()->ip();
    }
}

// Helper function to get user location
if (!function_exists('getUserLocation')) {
    function getUserLocation($ip)
    {
        // Use a location API like ip-api.com to detect country
        try {
            return Cache::remember("ip-country-{$ip}", now()->addMinutes(2), function () use ($ip) {
                // $locationData = file_get_contents("http://ip-api.com/json/151.80.56.102"); // french
                // $locationData = file_get_contents("http://ip-api.com/json/118.179.72.65"); // bd
                $locationData   = file_get_contents("http://ip-api.com/json/{$ip}");
                $location       = json_decode($locationData, true);
                return $location['country'] ?? 'Bangladesh';
            });
        } catch (\Exception $e) {
            return 'Bangladesh';
        }
    }
}

if (!function_exists('generateUniqueOrderCode')) {
    function generateUniqueOrderCode($length = 10)
    {
        do {
            // Generate a random 5-character alphanumeric string
            $randomPart = str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT); // Ensures 5 digits

            // Prepend '3' to the generated string
            $code = '3' . $randomPart;


            // Check if the code already exists in the database
            $exists = Order::where('order_code', $code)->exists();
        } while ($exists); // Repeat until a unique code is generated

        return $code;
    }
}

if (!function_exists('storeViewProduct')) {
    function storeViewProduct($product_id)
    {
        if (request()->route()->getName() === 'product.details') {

            $sessionId = Session::getId();
            $currentTimestamp = now();

            // Update or create product view for this session
            DB::table('product_views')->updateOrInsert(
                ['product_id' => $product_id, 'session_id' => $sessionId],
                ['viewed_at' => $currentTimestamp]
            );

            // Clean up old views (e.g., older than 10 minutes)
            DB::table('product_views')->where('viewed_at', '<', now()->subMinutes(10))->delete();
        }
    }
}

if (!function_exists('showViewProduct')) {
    function showViewProduct($product_id)
    {
        // Count active views for the product (within last 10 minutes)
        return DB::table('product_views')
            ->where('product_id', $product_id)
            ->where('viewed_at', '>=', now()->subMinutes(10))
            ->count();
    }
}

if (!function_exists('getIconClass')) {
    function getIconClass($url)
    {
        $iconsClasses = config('site.social_icons');

        if (!Str::startsWith($url, ['http://', 'https://'])) {
            $url = 'https://' . $url; // Prepend "https://" if the URL doesn't start with it
        }

        $host = parse_url($url, PHP_URL_HOST); // Extract the domain from the URL

        $host = str_replace('www.', '', $host); // Remove "www." if present

        return $iconsClasses[$host] ?? 'fa fa-question-circle'; // Return the corresponding icon or a default one
    }
}

function roundDownToHalf(float $value): float
{
    return floor($value * 2) / 2;
}


if (!function_exists('isBD')) {
    /**
     * Check if a phone number is a valid Bangladeshi mobile number.
     */
    function isBD(?string $phone): bool
    {
        if (!$phone) return false;

        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($cleaned, '01')) $cleaned = '880' . substr($cleaned, 1); // Normalize local format

        if (strlen($cleaned) !== 13) return false; // Ensure length is 13

        $validPrefixes = ['88013', '88014', '88015', '88016', '88017', '88018', '88019']; // Must start with known BD mobile operator prefixes

        foreach ($validPrefixes as $prefix) {
            if (str_starts_with($cleaned, $prefix)) return true;
        }

        return false;
    }
}
