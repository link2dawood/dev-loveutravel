<?php

namespace App\Services;
use App\Models\Hotel;
use GuzzleHttp\Client;

class GoGlobalApiService
{
    protected $client;
    protected $baseUrl;
    protected $agencyId;
    protected $username;
    protected $password;

    public function __construct()
    {
        $this->baseUrl = 'https://eets.xml.goglobal.travel/xmlwebservice.asmx';
        $this->agencyId = '150335';
        $this->username = 'EETSXMLTEST';
        $this->password = 'CSP3WLZ7PD38';

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout'  => 10,
        ]);
    }

    public function searchHotels($parameters)
    {
        $headers = [
            'Content-Type' => 'text/xml',
            // Add other required HTTP headers here
        ];

        $xmlRequest = $this->buildSearchRequest($parameters);

        try {
            $response = $this->client->post('', [
                'headers' => $headers,
                'body' => $xmlRequest,
            ]);

            $hotels = $this->parseHotelResponse($response->getBody()->getContents());

            // Store hotels in database
            foreach ($hotels as $hotel) {
                Hotel::create($hotel);
            }

            return $hotels; // Return parsed hotels data
        } catch (\Exception $e) {
            // Handle API request errors
            return null;
        }
    }

    protected function buildSearchRequest($parameters)
    {
        $xml = '<?xml version="1.0" encoding="utf-8"?>';
        $xml .= '<SearchRequest>';
        $xml .= '<AgencyId>' . $this->agencyId . '</AgencyId>';
        $xml .= '<UserName>' . $this->username . '</UserName>';
        $xml .= '<Password>' . $this->password . '</Password>';
        $xml .= '</SearchRequest>';

        return $xml;
    }

    protected function parseHotelResponse($xmlResponse)
    {
        $hotels = [];
        return $hotels;
    }
}
