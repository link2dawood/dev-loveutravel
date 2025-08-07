<?php
namespace App\Services;

use GuzzleHttp\Client;

class AirwallexService
{
    protected $client;
    protected $apiUrl;
    protected $clientId;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiUrl = 'https://api-demo.airwallex.com/api/v1/';
        $this->clientId = env('AIRWALLEX_CLIENT_ID');
        $this->apiKey = env('AIRWALLEX_API_KEY');

    }

    public function createPaymentIntent($amount, $currency, $paymentMethod)
    {
        $response = $this->client->post("{$this->apiUrl}/payment_intents/create", [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ],
                'json' => [
                    'amount' => $amount,
                    'currency' => $currency,
                    'payment_method' => $paymentMethod,
                    'client_id' => $this->clientId,
                ],
            ]);

        dd($response);
        return json_decode($response->getBody(), true);
    }
}
