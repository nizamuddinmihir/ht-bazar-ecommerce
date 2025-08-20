<?php

namespace App\Services;

use GuzzleHttp\Client;
use App\Enums\AppEvent;
use App\Models\NotificationChannelSetting;


class AlphaSMSService
{
    protected $client, $apiUrl, $apiKey;

    public function __construct(Client $client)
    {
        $this->client = $client;
        $this->apiUrl = settings('alpha_api_url'); // Replace with actual Alpha SMS API URL
        $this->apiKey = settings('alpha_api_key'); // Your Alpha SMS API key
    }

    public function sendSMS($phone, $message, ?AppEvent $event = null)
    {
        if (settings('alpha_api_status') != 1)  return null;                        // Skip if SMS API is disabled

        if ($event && !$event?->isChannelOpen(NotificationChannelSetting::SMS)) return null;   // Only send if channel is open

        try {
            // Prepare the API request URL with parameters
            $url = $this->apiUrl . '?api_key=' . $this->apiKey . '&msg=' . urlencode($message) . '&to=' . $phone;

            // Send the GET request
            $response = $this->client->get($url);

            // Handle the response
            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody()->getContents();

            // You can parse $responseBody for success/failure, depending on the API response format
            if ($statusCode == 200) {
                // Optionally, handle success
                return true;
            } else {
                // Handle failure (e.g., log the error, etc.)
                return false;
            }
        } catch (\Exception $e) {
            // Handle exceptions (e.g., network issues)
            return false;
        }
    }
}
