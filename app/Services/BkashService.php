<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class BkashService
{
    protected $baseUrl, $username, $password, $app_key, $app_secret, $bkash_callback_URL;

    public function __construct()
    {
        $this->baseUrl              = settings('bkash_checkout_base_url');
        $this->username             = settings('bkash_checkout_user_name');
        $this->password             = settings('bkash_checkout_password');
        $this->app_key              = settings('bkash_checkout_app_key');
        $this->app_secret           = settings('bkash_checkout_secret_key');
        $this->bkash_callback_URL   = settings('bkash_checkout_callback_url');
    }

    // Generate bKash token
    public function generateToken()
    {

        // Set the API endpoint URL
        $url = $this->baseUrl . "/tokenized/checkout/token/grant";

        // Request headers and body data
        $headers = [
            'Content-Type' => 'application/json',
            'username' => $this->username, // Your shared username
            'password' => $this->password, // Your shared password
        ];

        $data = [
            'app_key' => $this->app_key,
            'app_secret' => $this->app_secret,
        ];



        // Make the POST request
        $response = Http::withHeaders($headers)->post($url, $data);


        if ($response->successful()) {
            $responseData = $response->json();
            return $responseData['id_token'] ?? null;
        }

        return null;
    }

    public function createPayment($amount, $payerReference, $order_code)
    {
        $requestBody = [
            'mode' => '0011',
            'amount' => $amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'payerReference' => $payerReference,
            'merchantInvoiceNumber' => $order_code,
            'callbackURL' => $this->bkash_callback_URL . '/customer/order/complete?user_id=' . Auth::user()->id . '&order_code=' . $order_code,
        ];

        // Send the request to create the payment
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => $this->generateToken(),
            'X-APP-Key' => $this->app_key,
        ])->post("{$this->baseUrl}/tokenized/checkout/create", $requestBody);

        return $response->json(); // Returns the response data
    }


    public function executePayment($paymentID)
    {
        $url = $this->baseUrl . "/tokenized/checkout/execute";

        // 🔹 Get authentication token
        $token = $this->generateToken();

        // 🔹 Prepare request data
        $requestBody = [
            'paymentID' => $paymentID
        ];

        // 🔹 Make API request
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => $token,
            'X-APP-Key'     => $this->app_key,
        ])->post($url, $requestBody);

        if ($response->successful()) {
            $responseData = $response->json();

            // 🔹 Log the response for debugging
            Log::info("bKash Execute Payment Response:", $responseData);

            // ✅ Check if payment is executed successfully
            if (isset($responseData['transactionStatus']) && $responseData['transactionStatus'] === 'Completed') {
                return ['success' => true, 'data' => $responseData];
            } else {
                return ['success' => false, 'message' => 'Payment execution failed', 'data' => $responseData];
            }
        }

        // 🔴 If API request fails, log and return error
        Log::error("bKash Execute Payment Failed: " . $response->body());
        return ['success' => false, 'message' => 'Failed to execute payment'];
    }

    public function validateBkashPayment($paymentID)
    {
        $url = $this->baseUrl . "/tokenized/checkout/transaction/status?trxID=" . $paymentID;

        // 🔹 Get authentication token
        $token = $this->generateToken();
        
        // 🔹 Make API request
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => $token,
            'X-APP-Key'     => $this->app_key,
        ])->get($url);

        if ($response->successful()) {
            $responseData = $response->json();

            // 🔹 Log response for debugging
            Log::info("bKash Transaction Validation Response:", $responseData);

            // ✅ If payment is completed, return success
            if (isset($responseData['transactionStatus']) && $responseData['transactionStatus'] === 'Completed') {
                return ['success' => true, 'data' => $responseData];
            } else {
                return ['success' => false, 'message' => 'bKash validation failed', 'data' => $responseData];
            }
        }

        // 🔴 If API request fails, log and return error
        Log::error("bKash Validation Failed: " . $response->body());
        return ['success' => false, 'message' => 'Failed to connect to bKash API'];
    }


}
