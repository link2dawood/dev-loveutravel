<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\StripeClient;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface;
use Mtownsend\XmlToArray\XmlToArray;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use App\Models\AllApiCityMaster;
use App\Models\Destination;
use DB;
use App\Models\Coupon;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
class BookingController extends Controller
{
    private $stripeSecretKey = 'sk_test_51OISrCDixQVrLQrU53DjkUJ3f1uNzxKhjHCjtZQgSyeG5WJFSRErJy9mNaohhePU2NyVykDn31NLZw4jAZdGtGPx00Vp8Zcd1k';

    // public function get_destination(Request $request)
    // {
    // $term = $request->input('term');
    // $term = strtolower(trim($term));
    // $destinations = Destination::whereRaw('LOWER(city) LIKE ?', ['%' . $term . '%'])
    //                             ->orWhereRaw('LOWER(country) LIKE ?', ['%' . $term . '%'])
    //                             ->get(['cityid', 'city', 'country']);
    // $uniqueDestinations = $destinations->unique(function ($item) {
    //     return strtolower(trim($item['city'])) . strtolower(trim($item['country']));
    // });
    // $filteredDestinations = $uniqueDestinations->sortBy(function ($item) use ($term) {
    //     return strtolower(trim($item['city'])) === $term ? 0 : 1;
    // })->unique('country');
    // $response = $filteredDestinations->map(function ($city) {
    //     return [
    //         'id' => $city->cityid,
    //         'name' => "{$city->city}, {$city->country}"
    //     ];
    // });
    // return response()->json($response);
    // }
    // public function get_destination(Request $request)
    // {
    //     $term = $request->input('term');
    //     $term = strtolower(trim($term));

    //     // Fetch records from the "Destination" table
    //     $destinations = Destination::whereRaw('LOWER(city) LIKE ?', ['%' . $term . '%'])
    //                                 ->orWhereRaw('LOWER(country) LIKE ?', ['%' . $term . '%'])
    //                                 ->get(['cityid', 'city', 'country']);

    //     // Fetch records from the "vetrious_destination" table
    //     $vetrious_destinations = DB::table('vetrious_destination')
    //                                 ->where('Name', 'LIKE', '%' . $term . '%')
    //                                 ->get();

    //     // Merge the results from both tables
    //     $mergedResults = $destinations->map(function ($destination) {
    //         return [
    //             'id' => $destination->cityid,
    //             'name' => "{$destination->city}, {$destination->country}"
    //         ];
    //     })->merge(
    //         $vetrious_destinations->map(function ($vetrious) {
    //             return [
    //                 'id' => $vetrious->id,
    //                 'name' => $vetrious->Name
    //             ];
    //         })
    //     );

    //     // Remove duplicates
    //     $uniqueResults = $mergedResults->unique(function ($item) {
    //         return strtolower(trim($item['name']));
    //     });

    //     // Sort results
    //     $sortedResults = $uniqueResults->sortBy(function ($item) use ($term) {
    //         return strtolower(trim($item['name'])) === $term ? 0 : 1;
    //     });

    //     return response()->json($sortedResults->values());
    // }


    // public function get_destination(Request $request)
    // {
    //     // Get the search term from the request
    //     $term = $request->input('term');

    //     // Fetch matching records from the "vetrious_destination" table
    //     // $destinations = DB::table('vetrious_destination')
    //     //                     ->where('Name', 'LIKE', '%' . $term . '%')
    //     //                     ->get();

    //         $destinations = DB::table('vetrious_destination')
    //     ->join('veturis_countries', 'vetrious_destination.IDPais', '=', 'veturis_countries.IDPais')
    //     ->select(
    //         'vetrious_destination.id',
    //         'vetrious_destination.Name as city_name',
    //         'vetrious_destination.IDDestino',
    //         'vetrious_destination.IDPais',
    //         'veturis_countries.Name as country_name'
    //     )
    //     ->where('vetrious_destination.Name', 'LIKE', '%' . $term . '%')
    //     ->get();

    //     // Remove duplicates by lowercase name and trim
    //     $uniqueDestinations = $destinations->unique(function ($item) {
    //         return strtolower(trim($item->Name));
    //     });

    //     // Sort results, prioritize exact matches
    //     $filteredDestinations = $uniqueDestinations->sortBy(function ($item) use ($term) {
    //         return strtolower(trim($item->Name)) === strtolower($term) ? 0 : 1;
    //     });

    //     // Map the response into the format required by the autocomplete
    //     $response = $filteredDestinations->map(function ($city) {
    //         return [
    //             'id' => $city->id,
    //             'name' => $city->Name,  // Returning 'name' for consistency with JS
    //             'IDDestino' => $city->IDDestino,
    //             'IDPais' => $city->IDPais,
    //         ];
    //     });

      
    //     return response()->json($response);
    // }

    public function get_destination(Request $request)
{
    // Get the search term from the request
    $term = $request->input('term');
    $destinations = DB::table('vetrious_destination')
        ->join('veturis_countries', 'vetrious_destination.IDPais', '=', 'veturis_countries.IDPais')
        ->select(
            'vetrious_destination.id',
            'vetrious_destination.Name as city_name',
            'vetrious_destination.IDDestino',
            'vetrious_destination.IDPais',
            'veturis_countries.Name as country_name'
        )
        ->where('vetrious_destination.Name', 'LIKE', '%' . $term . '%')
        ->get();
    $uniqueDestinations = $destinations->unique(function ($item) {
        return strtolower(trim($item->city_name));
    });

    $filteredDestinations = $uniqueDestinations->sortBy(function ($item) use ($term) {
        return strtolower(trim($item->city_name)) === strtolower($term) ? 0 : 1;
    });

    $response = $filteredDestinations->map(function ($destination) {
        return [
            'id' => $destination->id,
            'name' => $destination->city_name, 
            'IDDestino' => $destination->IDDestino,
            'IDPais' => $destination->IDPais,
            'country_name' => $destination->country_name, 
        ];
    });

    return response()->json($response);
}



// public function get_destination(Request $request)
// {
//     $term = $request->input('term');

//     // Get new destination data from joined tables
//     $destinations = DB::table('vetrious_destination')
//         ->join('veturis_countries', 'vetrious_destination.IDPais', '=', 'veturis_countries.IDPais')
//         ->select(
//             'vetrious_destination.id',
//             'vetrious_destination.Name as city_name',
//             'vetrious_destination.IDDestino',
//             'vetrious_destination.IDPais',
//             'veturis_countries.Name as country_name'
//         )
//         ->where('vetrious_destination.Name', 'LIKE', '%' . $term . '%')
//         ->get();

//     // Format and deduplicate the new destination results
//     $uniqueDestinations = $destinations->unique(function ($item) {
//         return strtolower(trim($item->city_name));
//     });

//     $filteredDestinations = $uniqueDestinations->sortBy(function ($item) use ($term) {
//         return strtolower(trim($item->city_name)) === strtolower($term) ? 0 : 1;
//     });

//     $formattedNew = $filteredDestinations->map(function ($destination) {
//         return [
//             'id' => $destination->id,
//             'name' => $destination->city_name,
//             'IDDestino' => $destination->IDDestino,
//             'IDPais' => $destination->IDPais,
//             'country_name' => $destination->country_name,
//         ];
//     });

//     // Get old destination data from Destination model
//     $destinations_old = Destination::whereRaw('LOWER(City) LIKE ?', ['%' . strtolower($term) . '%'])
//         ->orWhereRaw('LOWER(Country) LIKE ?', ['%' . strtolower($term) . '%'])
//         ->get(['Cityid', 'City', 'Country']);

//     $formattedOld = $destinations_old->map(function ($item) {
//         return [
//             'id' => $item->Cityid,
//             'name' => $item->City,
//             'IDDestino' => null,
//             'IDPais' => null,
//             'country_name' => $item->Country,
//         ];
//     });

//     // Merge both collections
//     $combined = $formattedNew->merge($formattedOld);

//     // Optionally, remove duplicates again by lowercase city name
//     $final = $combined->unique(function ($item) {
//         return strtolower(trim($item['name']));
//     })->values();


//         $finalnew = $combined
//         ->filter(function ($item) use ($term) {
//             return str_contains(strtolower($item['name']), strtolower($term));
//         })
//         ->unique(function ($item) {
//             return strtolower(trim($item['country_name']));
//         })
//         ->values();


//     return response()->json($finalnew);
// }


// public function get_destination(Request $request)
// {
//     $term = $request->input('term');

//     // Get new destination data from joined tables
//     $destinations = DB::table('vetrious_destination')
//         ->join('veturis_countries', 'vetrious_destination.IDPais', '=', 'veturis_countries.IDPais')
//         ->select(
//             'vetrious_destination.id',
//             'vetrious_destination.Name as city_name',
//             'vetrious_destination.IDDestino',
//             'vetrious_destination.IDPais',
//             'veturis_countries.Name as country_name'
//         )
//         ->where('vetrious_destination.Name', 'LIKE', '%' . $term . '%')
//         ->get();

//     $formattedNew = $destinations->map(function ($destination) {
//         return [
//             'id' => $destination->id,
//             'name' => $destination->city_name,
//             'IDDestino' => $destination->IDDestino,
//             'IDPais' => $destination->IDPais,
//             'country_name' => $destination->country_name,
//         ];
//     });

//     // Get old destination data from Destination model
//     $destinations_old = Destination::whereRaw('LOWER(City) LIKE ?', ['%' . strtolower($term) . '%'])
//         ->orWhereRaw('LOWER(Country) LIKE ?', ['%' . strtolower($term) . '%'])
//         ->get(['Cityid', 'City', 'Country']);

//     $formattedOld = $destinations_old->map(function ($item) {
//         return [
//             'id' => $item->Cityid,
//             'name' => $item->City,
//             'IDDestino' => null,
//             'IDPais' => null,
//             'country_name' => $item->Country,
//         ];
//     });

//     // Merge both collections
//     $combined = $formattedNew->merge($formattedOld);

//     // Final: only one per country if it contains the search term in the name

//     return response()->json($final);
// }




   public function vetrious_destination(Request $request)
    {
        // Get the search term from the request
        $term = $request->input('term');

        // Fetch matching records from the "vetrious_destination" table
        $destinations = DB::table('vetrious_destination')
                            ->where('Name', 'LIKE', '%' . $term . '%')
                            ->get();

        // Remove duplicates by lowercase name and trim
        $uniqueDestinations = $destinations->unique(function ($item) {
            return strtolower(trim($item->Name));
        });

        // Sort results, prioritize exact matches
        $filteredDestinations = $uniqueDestinations->sortBy(function ($item) use ($term) {
            return strtolower(trim($item->Name)) === strtolower($term) ? 0 : 1;
        });

        // Map the response into the format required by the autocomplete
        $response = $filteredDestinations->map(function ($city) {
            return [
                'id' => $city->id,
                'name' => $city->Name,  // Returning 'name' for consistency with JS
                'IDDestino' => $city->IDDestino,
                'IDPais' => $city->IDPais,
            ];
        });

        // Return the filtered results as JSON
        return response()->json($response);
    }


    public function booking(Request $request)
{
    if ($request->isMethod('POST')) {
        $hotel_name = $request->input('hotel');
        $rooms = $request->input('rooms');
        $nights = $request->input('nights');
        $adults = $request->input('adults');
        $price = $request->input('price');
        $currency = $request->input('currency');
        $roomtype = $request->input('roomtype');
        $date = $request->input('date');
        
        // Extract the date range and validate it
        $dates = explode(' - ', $date);
        if (count($dates) !== 2) {
            return response()->json(['error' => 'Invalid date format'], 400);
        }
        $startDate = Carbon::parse($dates[0]);

        $stripeSecret = env('STRIPE_SECRET');
        \Stripe\Stripe::setApiKey($stripeSecret);
        $stripe = new \Stripe\StripeClient($stripeSecret);
        try {
            $jsonStr = file_get_contents('php://input');
            $jsonObj = json_decode($jsonStr, true);
            
            // Override the POST data if available
            $nights = $jsonObj['nights'] ?? $nights;
            $rooms = $jsonObj['rooms'] ?? $rooms;
            $roomtype = $jsonObj['roomtype'] ?? $roomtype;
            $adults = $jsonObj['adults'] ?? $adults;
            $searchcode = $jsonObj['searchcode'] ?? null;
            
            $paymentIntent = $stripe->paymentIntents->create([
                'amount' => $price * 100,
                'currency' => $currency,
                'payment_method_types' => ['card'],
            ]);

            $output = [
                'clientSecret' => $paymentIntent->client_secret,
            ];
            return response()->json($output);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    $paymentIntentId = $request->query('payment_intent');
    if ($paymentIntentId) {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        try {
            $paymentIntent = $stripe->paymentIntents->retrieve($paymentIntentId);
            if ($paymentIntent->status === 'succeeded') {
                $data['req'] = $request->all();
                $data['hotelcode'] = $request->get('searchcode');
                // dd($data);
                $soapRequest = [
                    'AgencyId' => '150335',
                    'UserName' => 'EETSXMLTEST',
                    'PassWord' => 'CSP3WLZ7PD38',
                    'headers' => [
                        'Content-Type' => 'application/soap+xml',
                    ],
                    'body' => <<<XML
                    <?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                        <soap12:Body>
                            <MakeRequest xmlns="http://www.goglobal.travel/">
                                <requestType>2</requestType>
                                <xmlRequest><![CDATA[
                                    <Root>
                                        <Header>
                                            <Agency>150335</Agency>
                                            <User>EETSXMLTEST</User>
                                            <Password>CSP3WLZ7PD38</Password>
                                            <Operation>BOOKING_INSERT_REQUEST</Operation>
                                            <OperationType>Request</OperationType>
                                        </Header>
                                        <Main Version="2.3" ReturnTaxData="true" IncludeCommission="true" IncludePayments="true">
                                            <AgentReference>Reference</AgentReference>
                                            <HotelSearchCode>{$data['hotelcode']}</HotelSearchCode>
                                            <ArrivalDate>2024-07-08</ArrivalDate>
                                            <Nights>3</Nights>
                                            <NoAlternativeHotel>1</NoAlternativeHotel>
                                            <Leader LeaderPersonID="1"/>
                                            <Rooms>
                                                <RoomType Adults="2">
                                                    <Room RoomID="1">
                                                        <PersonName PersonID="1" Title="MR." FirstName="JONY" LastName="MAAN"/>
                                                        <PersonName PersonID="2" Title="MRS." FirstName="ELISA" LastName="MAAN"/>
                                                    </Room>
                                                </RoomType>
                                            </Rooms>
                                            <CardHolderName>Test</CardHolderName>
                                            <CardName>Visa</CardName>
                                            <CardNumber>4242424242424242</CardNumber>
                                            <ExpirationMonth>12</ExpirationMonth>
                                            <ExpirationYear>2028</ExpirationYear>
                                            <SecurityCode>123</SecurityCode>
                                            <Email>test@exmple.com</Email>
                                        </Main>
                                    </Root>
                                ]]></xmlRequest>
                            </MakeRequest>
                        </soap12:Body>
                    </soap12:Envelope>
                    XML,
                ];

                try {
                    $client = new Client();
                    $response = $client->request('POST', 'https://eets.xml.goglobal.travel/xmlwebservice.asmx', $soapRequest);
                    $xmlContent = $response->getBody()->getContents();
                    Log::info('XML Response: ' . $xmlContent);
                    if ($response->getStatusCode() === 200) {
                        $xmlResponse = XmlToArray::convert($xmlContent);
                        if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                            $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                            $innerXml = simplexml_load_string($xmlResult);
                            if ($innerXml !== false) {
                                // dd($innerXml);
                                $data = [
                                    'HotelSearchCode' => (string) $innerXml->Main->HotelSearchCode,
                                    'GoBookingCode' => (string) $innerXml->Main->GoBookingCode,
                                    'GoReference' => (string) $innerXml->Main->GoReference,
                                    'ClientBookingCode' => (string) $innerXml->Main->ClientBookingCode,
                                    'BookingStatus' => (string) $innerXml->Main->BookingStatus,
                                    'TotalPrice' => (string) $innerXml->Main->TotalPrice,
                                    'Currency' => (string) $innerXml->Main->Currency,
                                    'ArrivalDate' => (string) $innerXml->Main->ArrivalDate,
                                    'CancellationDeadline' => (string) $innerXml->Main->CancellationDeadline,
                                    'Nights' => (string) $innerXml->Main->Nights,
                                    'NoAlternativeHotel' => (string) $innerXml->Main->NoAlternativeHotel,
                                    'Commission' => (string) $innerXml->Main->Commission,
                                ];
                                $arrayData = json_decode(json_encode($data), true);
                                Booking::create([
                                    'payment_intent_id' => $paymentIntentId,
                                    'status' => 'confirmed',
                                    'HotelSearchCode' => $data['HotelSearchCode'],
                                    'GoBookingCode' => $data['GoBookingCode'],
                                    'GoReference' => $data['GoReference'],
                                    'ClientBookingCode' => $data['ClientBookingCode'],
                                    'BookingStatus' => $data['BookingStatus'],
                                    'TotalPrice' => $data['TotalPrice'],
                                    'Currency' => $data['Currency'],
                                    'ArrivalDate' => $data['ArrivalDate'],
                                    'CancellationDeadline' => $data['CancellationDeadline'],
                                    'Nights' => $data['Nights'],
                                    'NoAlternativeHotel' => $data['NoAlternativeHotel'],
                                ]);

                                $response = [
                                    'flag' => true,
                                    'msg' => 'Booking is added successfully.',
                                    'action' => 'reload',
                                ];
                                return view('thankyou', $arrayData);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    return response()->json(['error' => $e->getMessage()], 500);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
    public function valuation(Request $request, $id){
        $data['id'] = $id;
        $data['req'] = $request->all();
        $data['price'] = $request->input('price');
        $data['rooms'] = $request->input('rooms');
        $data['daterange'] = $request->get('date');
        $data['currency'] = $request->get('currency');
        $data['roomtype'] = $request->get('roomtype');
        $data['hotel'] = $request->get('hotel_name');
        $data['adults'] = $request->get('adults');
        $data['nights'] = $request->get('nights');
        $data['TotalPrice'] = $data['price'] * $data['nights'] * $data['rooms'];
        $data['hotelcode'] = $request['searchcode'];
        $soapRequest = [
            'AgencyId' => '150335',
            'UserName' => 'EETSXMLTEST',
            'PassWord' => 'CSP3WLZ7PD38',
            'headers' => [
                'Content-Type' => 'application/soap+xml',
            ],
            'body' => <<<XML
                <?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <MakeRequest xmlns="http://www.goglobal.travel/">
                            <requestType>9</requestType>
                            <xmlRequest><![CDATA[
                                <Root>
                                    <Header>
                                        <Agency>150335</Agency>
                                        <User>EETSXMLTEST</User>
                                        <Password>CSP3WLZ7PD38</Password>
                                        <Operation>BOOKING_VALUATION_REQUEST</Operation>
                                        <OperationType>Request</OperationType>
                                    </Header>
                                    <Main Version="2.0">
                                        <HotelSearchCode>{$data['hotelcode']}</HotelSearchCode>
                                        <ArrivalDate>2024-09-06</ArrivalDate>
                                    </Main>
                                </Root>
                            ]]></xmlRequest>
                        </MakeRequest>
                    </soap12:Body>
                </soap12:Envelope>
                XML,
            ];
             try {
                $client = new Client();
                $response = $client->request('POST', 'https://eets.xml.goglobal.travel/xmlwebservice.asmx', $soapRequest);
                $xmlContent = $response->getBody()->getContents();
                Log::info('Hotel Detail SOAP Response:', ['content' => $xmlContent]);
                if ($response->getStatusCode() === 200) {
                    $xmlResponse = XmlToArray::convert($xmlContent);

                    if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {

                        $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];

                        $innerXml = simplexml_load_string($xmlResult);
                        if ($innerXml !== false) {
                            if (isset($innerXml->Main)) {
                                 $hotel = [
                                    'HotelSearchCode' => (string) $innerXml->Main->HotelSearchCode,
                                    'ArrivalDate' => (string) $innerXml->Main->ArrivalDate,
                                    'CancellationDeadline' => (string) $innerXml->Main->CancellationDeadline,
                                    'Remarks' => (string) $innerXml->Main->Remarks,
                                    'Rates' => (string) $innerXml->Main->Rates,
                                ];
                                return view('booking',  $data, ['hotel' => $hotel]);
                            }
                        }
                    }
                }

            }
            catch (\Exception $e) {
                dd($e->getMessage());
            }
    }
    public function intent(Request $request){
        $apiKey = env('AIRWALLEX_API_KEY');
        $clientId = env('AIRWALLEX_CLIENT_ID');
        // Step 1: Get the Bearer token
        $authResponse = Http::withHeaders([
            'x-api-key' => $apiKey,
            'x-client-id' => $clientId,
        ])->post('https://api-demo.airwallex.com/api/v1/authentication/login');

        if ($authResponse->failed()) {
            $errorDetails = $authResponse->body();
            return response()->json(['error' => 'Authentication failed', 'details' => $errorDetails], 500);
        }

        $bearerToken = $authResponse->json()['token'];
        $merchantOrderId = Str::uuid();
        $requestId = Str::uuid();
        // Step 2: Create Payment Intent
        $paymentIntentResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $bearerToken,
            'Content-Type' => 'application/json',
        // 'x-on-behalf-of' => 'acct_aky1pO7SN2ij2yeMhg_tMQ',
        ])->post('https://pci-api-demo.airwallex.com/api/v1/pa/payment_intents/create', [
            "amount" => 100.01,
            "currency" => "USD",
            "merchant_order_id" => $merchantOrderId->toString(),
            "request_id" => $requestId->toString(),
        ]);
        // dd($paymentIntentResponse);

        if ($paymentIntentResponse->failed()) {
            $errorDetails = $paymentIntentResponse->body();
            return response()->json(['error' => 'Payment Intent creation failed', 'details' => $errorDetails], 500);
        }
        $paymentIntentData = $paymentIntentResponse->json();
        return response()->json(['paymentIntent' => $paymentIntentData]);
    }
    public function bookingdata(Request $request){
        if ($request->isMethod('POST')) {
            $data['req'] = $request->all();
            $intent_id = $request->input('intent_id');
            $status = $request->input('status');
            $first_name = $request->input('first_name');
            $last_name = $request->input('last_name');
            $phone = $request->input('phone');
            $hotel_name = $request->input('hotel');
            $rooms = $request->input('rooms');
            $nights = $request->input('nights');
            $adults = $request->get('adults');
            $price = $request->input('price');
            $currency = $request->input('currency');
            $roomtype = $request->input('roomtype');
            $date = $request->input('date');
            $hotelcode = $request->input('searchcode');
            $data['address'] = $request->input('address');
            $dates = explode(' - ', $date);
            if (count($dates) !== 2) {
                return response()->json(['error' => 'Invalid date format'], 400);
            }
            $startDate = Carbon::parse($dates[0])->format('Y-m-d');
                $soapRequest = [
                    'AgencyId' => '150335',
                    'UserName' => 'EETSXMLTEST',
                    'PassWord' => 'CSP3WLZ7PD38',
                    'headers' => [
                        'Content-Type' => 'application/soap+xml',
                    ],
                    'body' => <<<XML
                    <?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                        <soap12:Body>
                            <MakeRequest xmlns="http://www.goglobal.travel/">
                                <requestType>2</requestType>
                                <xmlRequest><![CDATA[
                                    <Root>
                                        <Header>
                                            <Agency>150335</Agency>
                                            <User>EETSXMLTEST</User>
                                            <Password>CSP3WLZ7PD38</Password>
                                            <Operation>BOOKING_INSERT_REQUEST</Operation>
                                            <OperationType>Request</OperationType>
                                        </Header>
                                        <Main Version="2.3" ReturnTaxData="true" IncludeCommission="true" IncludePayments="false">
                                            <AgentReference>Reference</AgentReference>
                                            <HotelSearchCode>{$hotelcode}</HotelSearchCode>
                                            <ArrivalDate>{$startDate}</ArrivalDate>
                                            <Nights>{$nights}</Nights>
                                            <NoAlternativeHotel>1</NoAlternativeHotel>
                                            <Leader LeaderPersonID="1"/>
                                            <Rooms>
                                                <RoomType Adults="2">
                                                    <Room RoomID="1">
                                                        <PersonName PersonID="1" Title="MR." FirstName="JONY" LastName="MAAN"/>
                                                        <PersonName PersonID="2" Title="MRS." FirstName="ELISA" LastName="MAAN"/>
                                                    </Room>
                                                </RoomType>
                                            </Rooms>
                                        </Main>
                                    </Root>
                                ]]></xmlRequest>
                            </MakeRequest>
                        </soap12:Body>
                    </soap12:Envelope>
                    XML,
                ];
                 try {
                    $client = new Client();
                    $response = $client->request('POST', 'https://eets.xml.goglobal.travel/xmlwebservice.asmx', $soapRequest);
                    $xmlContent = $response->getBody()->getContents();
                    Log::info('XML Response: ' . $xmlContent);

                    if ($response->getStatusCode() === 200) {
                        $xmlResponse = XmlToArray::convert($xmlContent);
                        if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                            $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                            $innerXml = simplexml_load_string($xmlResult);
                            if ($innerXml !== false) {
                                // dd($innerXml);
                                $data = [
                                    'HotelSearchCode' => (string) $innerXml->Main->HotelSearchCode,
                                    'GoBookingCode' => (string) $innerXml->Main->GoBookingCode,
                                    'GoReference' => (string) $innerXml->Main->GoReference,
                                    'ClientBookingCode' => (string) $innerXml->Main->ClientBookingCode,
                                    'BookingStatus' => (string) $innerXml->Main->BookingStatus,
                                    'TotalPrice' => (string) $innerXml->Main->TotalPrice,
                                    'Currency' => (string) $innerXml->Main->Currency,
                                    'ArrivalDate' => (string) $innerXml->Main->ArrivalDate,
                                    'CancellationDeadline' => (string) $innerXml->Main->CancellationDeadline,
                                    'Nights' => (string) $innerXml->Main->Nights,
                                    'NoAlternativeHotel' => (string) $innerXml->Main->NoAlternativeHotel,
                                    'Commission' => (string) $innerXml->Main->Commission,
                                ];
                                $arrayData = json_decode(json_encode($data), true);
                                Booking::create([
                                    'intent_id' => $intent_id,
                                    'status' => $status,
                                    'HotelSearchCode' => $data['HotelSearchCode'],
                                    'GoBookingCode' => $data['GoBookingCode'],
                                    'GoReference' => $data['GoReference'],
                                    'ClientBookingCode' => $data['ClientBookingCode'],
                                    'BookingStatus' => $data['BookingStatus'],
                                    'TotalPrice' => $data['TotalPrice'],
                                    'Currency' => $data['Currency'],
                                    'ArrivalDate' => $data['ArrivalDate'],
                                    'CancellationDeadline' => $data['CancellationDeadline'],
                                    'Nights' => $data['Nights'],
                                    'NoAlternativeHotel' => $data['NoAlternativeHotel'],
                                    'first_name' => $first_name,
                                    'last_name' => $last_name,
                                    'phone' => $phone,
                                ]);
                                $couponcode = session('applied_coupon');
                                if($couponcode){
                                    $coupon = Coupon::where('code',$couponcode['code'])->get()->first();
                                     if($coupon){
                                        $coupon->quantity =  $coupon->quantity - 1;
                                        $coupon->save();
                                        Session::forget('applied_coupon');
                                     } 

                                }
            

                                $response = [
                                    'flag' => true,
                                    'msg' => 'Booking is added successfully.',
                                    'action' => 'reload',
                                ];
                                return view('thankyou', $arrayData);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    return response()->json(['error' => $e->getMessage()], 500);
                }

            }
    }

}
