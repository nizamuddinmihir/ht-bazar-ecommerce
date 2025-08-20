<?php

namespace App\Services;

use GuzzleHttp\Client;
use App\Enums\AppEvent;
use App\Models\NotificationChannelSetting;
use GuzzleHttp\Exception\RequestException;

class WhatsAppService
{
    protected $client;
    protected $apiUrl;
    protected $phoneNumberId;
    protected $bearerToken;

    public function __construct()
    {
        $this->client        = new Client();
        $this->apiUrl        = settings('whatsapp_app_url');
        $this->phoneNumberId = settings('whatsapp_phone_number_id');
        $this->bearerToken   = settings('whatsapp_bearer_token');
    }

    public function sendMessage($to, $templateName, $parameters, array $btnParams = [], ?AppEvent $event = null)
    {
        if (settings('whatsapp_api_status') != 1) return null;  // Skip if WhatsApp API is disabled

        if ($event && !$event?->isChannelOpen(NotificationChannelSetting::WP)) return null;   // Only send if channel is open

        $url = "{$this->apiUrl}/{$this->phoneNumberId}/messages";

        $headers = [
            'Authorization' => "Bearer {$this->bearerToken}",
            'Content-Type' => 'application/json',
        ];

        // 1. Base components
        $components = [
            ["type" => "body", "parameters" => $parameters,]
        ];

        // 2. Optional button component
        if (!empty($btnParams)) {
            $components[] = [
                "type"          => "button",
                "sub_type"      => "url",
                "index"         => 0,
                "parameters"    => $btnParams
            ];
        }

        $body = [
            "to"              => $to,
            "recipient_type"  => "individual",
            "type"            => "template",
            "template"        => [
                "language"  => [
                    "policy" => "deterministic",
                    "code"   => "en",
                ],
                "name"      => $templateName,
                "components" => $components,
            ]
        ];


        try {
            $response = $this->client->post($url, [
                'headers' => $headers,
                'json' => $body,
                // 'verify' => false, // Disable SSL verification
            ]);

            $responseData = json_decode($response->getBody(), true);

            // Log response 
            logger()->channel('whatsapp')->info('WhatsApp message sent', [
                'to'       => $to,
                'template' => $templateName,
                'body'     => $parameters,
                'response' => $responseData,
            ]);

            return $responseData;
        } catch (RequestException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage(),
            ];
        }
    }
}
