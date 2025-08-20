<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SSLCommerzService
{
    protected $storeId;
    protected $storePassword;
    protected $apiUrl;
    protected $validateUrl;
    protected $callback_base_url;

    public function __construct()
    {
        $this->storeId              = settings('sslcz_store_id');
        $this->storePassword        = settings('sslcz_store_password');
        $this->apiUrl               = settings('sslcz_api_url');
        $this->validateUrl          = settings('sslcz_validate_url');
        $this->callback_base_url    = settings('sslcz_callback_base_url');
    }

    public function initiatePayment(array $data, $order_code)
    {
        $payload = array_merge($data, [
            'store_id' => $this->storeId,
            'store_passwd' => $this->storePassword,
            'currency' => 'BDT',
            'tran_id' => uniqid(),
            'success_url' => "$this->callback_base_url/sslcommerz/customer/order/complete" . '?user_id=' . Auth::user()->id . '&order_code=' . $order_code,
            'fail_url' => "$this->callback_base_url/sslcommerz/failure" . '?user_id=' . Auth::user()->id . '&order_code=' . $order_code,
            'cancel_url' => "$this->callback_base_url/sslcommerz/cancel" . '?user_id=' . Auth::user()->id . '&order_code=' . $order_code,
            'emi_option' => 0,
        ]);


        // Make a POST request
        $response = Http::asForm()->post($this->apiUrl, $payload);

        // dd($response->json());

        return $response->json();
    }


    public function validatePayment($tranId)
    {
        // $url = "{$this->validateUrl}?val_id={$tranId}&store_id={$this->storeId}&store_passwd={$this->storePassword}&v=1&format=json";
        $url = "$this->validateUrl?val_id=" . urlencode($tranId) . 
                "&store_id=" . urlencode($this->storeId) . 
                "&store_passwd=" . urlencode($this->storePassword) . 
                "&v=1&format=json";


        // 🔹 Log the request URL for debugging
        Log::info("Validating SSLCommerz Payment: " . $tranId);

        $response = Http::get($url);

        if ($response->successful()) {
            $responseData = $response->json();

            // 🔹 Log the full response for debugging
            Log::info("SSLCommerz Validation Response: ", $responseData);

            // ✅ Check if payment is valid
            if (isset($responseData['status']) && $responseData['status'] === 'VALID') {
                return ['success' => true, 'data' => $responseData];
            } else {
                return ['success' => false, 'message' => 'SSLCommerz validation failed', 'data' => $responseData];
            }
        }

        // 🔴 If API request fails, log and return an error
        Log::error("SSLCommerz Validation Failed: " . $response->body());
        return ['success' => false, 'message' => 'Failed to connect to SSLCommerz API'];
    }
}