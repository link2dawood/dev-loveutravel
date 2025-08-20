<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Mtownsend\XmlToArray\XmlToArray;
use App\Models\VatriousHotel;
use Illuminate\Support\Facades\Http;

use DB;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use App\Models\Coupon;
use GuzzleHttp\Exception\RequestException;
class AmenitieController extends Controller
{
    public function search(Request $request)
    {
        $req = $request->all();
        $search_input = $request->get('search_input');
        $IDDestino = $request->get('IDDestino');
        $currency = $request->get('currency');
        $rooms = $request->get('rooms');
        $adults = json_encode($request->get('adults'));
        $children = json_encode($request->get('children'));
        $daterange = $request->get('daterange');

        if ($rooms < 1) {
            return redirect()->back()->with('error', 'Please add least one room');
        }
        $hotelData = VatriousHotel::where('DestinationID', $IDDestino)->take(99)->get();
        $hotelIDs = $hotelData->pluck('HotelID')->implode('/');
        $data = [
            'req' => $req,
            'hotelData' => $hotelData,
            'hotelIDs' => $hotelIDs,
            'search_input' => $search_input,
            'IDDestino' => $IDDestino,
            'rooms' => $rooms,
            'adults' => $adults,
            'children' => $children,
            'daterange' => $daterange,
            'currency' => $currency,
        ];
        return view('search_test', $data);
    }
    public function search_hotel(Request $request)
    {
       // Get all request data
        $data['req'] = $request->all();
        $data['IDDestino'] = $request->get('IDDestino');
        $data['search_input'] = $request->get('search_input');
        $data['daterange'] = $request->get('daterange');
        $data['rooms'] = $request->get('rooms');
        $data['currency'] = $request->get('currency');
        $data['adults'] = json_encode($request->get('adults'));
        $data['children'] = json_encode($request->get('children'));
        $hotelIDs = $request->input('HotelID');
        // dd($hotelIDs);
        // Parse the date range
        $daterange = $request->get('daterange');
        list($checkin, $checkout) = explode(' - ', $daterange);
        $checkinDate = \DateTime::createFromFormat('m/d/Y', $checkin)->format('Y-m-d');
        $checkoutDate = \DateTime::createFromFormat('m/d/Y', $checkout)->format('Y-m-d');
        $nights = (new \DateTime($checkoutDate))->diff(new \DateTime($checkinDate))->format('%a');
        // Get room and occupancy details
        $rooms = $request->get('rooms', 1); // Default to 1 room if not provided
        $adultsArray = $request->get('adults', []); // Get the 'adults' array from the request
        // Sum all the values in the adults array
        $totalAdults = array_sum($adultsArray);
        
        // Ensure total adults are between 1 and 8 (validation)
        if ($totalAdults < 1 || $totalAdults > 8) {
            return response()->json(['error' => 'The total number of adults must be between 1 and 8.'], 400);
        }
        // Get the children details
        $childrenArray = $request->get('children', []);
        $totalChildren = array_sum($childrenArray);

        // Create the XML request string
        $xmlRQ = '<?xml version="1.0" encoding="UTF-8"?>
        <SearchAvailabilityRQ version="2.0" language="ENG">
        <Request>
        <HotelList>'. $hotelIDs .'</HotelList>
        <Check_in_date>' . $checkinDate . '</Check_in_date>
        <Check_out_date>' . $checkoutDate . '</Check_out_date>
        <HotelInformation>Y</HotelInformation>
        <Occupancy>
        <Rooms>' . $rooms . '</Rooms>
        <Adults>' . $totalAdults . '</Adults>
        <Children>' . $totalChildren . '</Children>
        </Occupancy>
        </Request>
        </SearchAvailabilityRQ>';

        // Prepare post data for the API request
        $post_data = [
            'xmlRQ' => $xmlRQ,
            'user' => 'TestVeturisXML',
            'password' => 'xmltestveturis',
            'agencyUser' => 'XMLtestEuropeExpress',
            'agencyPassword' => 'i0pYr6xG'
        ];
        // dd($post_data);
        $URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
        $ch = curl_init($URL);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $output = curl_exec($ch);
        curl_close($ch);

        if ($output === false) {
            return response()->json(['error' => 'Request failed'], 500);
        }

        // Check if output is a valid XML
        $xmlResponse = simplexml_load_string($output);
        // dd($xmlResponse);
        // Process the response
        $hotels_array = $xmlResponse->Response ?? null;
        $data['obj'] = (string) $xmlResponse->Response->obj ?? null;
        $data['SessionID'] = (string) $xmlResponse->Response->SessionID;
        if (isset($xmlResponse->Response->Hotels->Hotel) && count($xmlResponse->Response->Hotels->Hotel) > 0) {
        foreach ($xmlResponse->Response->Hotels->Hotel as $hotel) {
            // Extract and assign hotel details as before
            $hotelID = (string) $hotel->HotelDetails->ID;
            $hotelName = (string) $hotel->HotelDetails->Name;
            $hotelNameOriginal = (string) $hotel->HotelDetails->NameOriginal;
            $Category = (string) $hotel->HotelDetails->Category->Name;
            $City = (string) $hotel->HotelDetails->City;
            $Latitud = (string) $hotel->HotelDetails->Latitud;
            $Longitud = (string) $hotel->HotelDetails->Longitud;
            $Photo = (string) $hotel->HotelDetails->Photo->URL;
            $Width = (string) $hotel->HotelDetails->Photo->Width;
            $Height = (string) $hotel->HotelDetails->Photo->Height;
            
            $rooms = [];
            if (isset($hotel->Accommodations->Room)) {
                foreach ($hotel->Accommodations->Room as $room) {
                    $roomTypeID = (string) $room->RoomType->ID;
                    $roomTypeName = (string) $room->RoomType->Name;
                    $numberRooms = (int) $room->RoomType->NumberRooms;
                    
                    $amenity_id = isset($room->RoomType->Amenities->Amenity) ? (int) $room->RoomType->Amenities->Amenity->ID : null;
                    $amenity_name = isset($room->RoomType->Amenities->Amenity) ? (string) $room->RoomType->Amenities->Amenity->Name : null;
                    
                    $currency = (string) $room->Board->Currency;
                    $price = (float) $room->Board->Price;
                    $priceAgency = (float) $room->Board->PriceAgency;
                    $DATOS = (string) $room->Board->DATOS;
                    $directPayment = (string) $room->Board->DirectPayment;
                    $refundable = (string) $room->Board->Refundable;
                    $Offer = (string) $room->Board->Offer;
                    
                    $rooms[] = [
                        'roomTypeID' => $roomTypeID,
                        'roomTypeName' => $roomTypeName,
                        'numberRooms' => $numberRooms,
                        'currency' => $currency,
                        'price' => $price,
                        'priceAgency' => $priceAgency,
                        'directPayment' => $directPayment,
                        'refundable' => $refundable,
                        'DATOS' => $DATOS,
                        'Offer' => $Offer,
                        'amenity_id' => $amenity_id,
                        'amenity_name' => $amenity_name,
                    ];
                }
            }
            
            $data['hotelData'][] = [
                'hotelID' => $hotelID,
                'hotelName' => $hotelName,
                'hotelNameOriginal' => $hotelNameOriginal,
                'Category' => $Category,
                'City' => $City,
                'Latitud' => $Latitud,
                'Longitud' => $Longitud,
                'Photo' => $Photo,
                'Height' => $Height,
                'Width' => $Width,
                'rooms' => $rooms,
            ];
        }
    }
    else{
        return view('search_test', $data);
    }
    return view('search_test', $data);
    }

    public function detail(Request $request)
    {
     if ($request->isMethod('post')) {
        $req = $request->all();
        $dates = $request->date;
        $fromdate = '';
        $enddate = '';
        
        if (!empty($dates)) {
            $dateParts = explode(' - ', $dates); 
        
            if (count($dateParts) === 2) {
                $fromdate = trim($dateParts[0]); 
                $enddate = trim($dateParts[1]);   
            }
        }
        
        
        $obj = $request->get('obj');
        $datos = $request->get('datos');
        $roomsData = json_decode($request->get('rooms_data'), true);
        $xmlRQ = '<?xml version="1.0" encoding="UTF-8"?>
        <AdditionalInformationRQ version="3.8" language="ENG">
        <Request>
        <obj>' . $obj . '</obj>
        <DATOS>' . $datos . '</DATOS>
        <ShowMoreRates>Y</ShowMoreRates>
        </Request>
        </AdditionalInformationRQ>';

        $post_data = [
            'xmlRQ' => $xmlRQ,
            'user' => 'TestVeturisXML',
            'password' => 'xmltestveturis',
            'agencyUser' => 'XMLtestEuropeExpress',
            'agencyPassword' => 'i0pYr6xG'
        ];

        $URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
        $ch = curl_init($URL);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $output = curl_exec($ch);
        curl_close($ch);

        if ($output === false) {
            return response()->json(['error' => 'Request failed'], 500);
        }
        // dd($output);
        // Parse XML response
        $xmlResponse = simplexml_load_string($output);
        if ($xmlResponse === false) {
            return response()->json(['error' => 'Failed to parse XML'], 500);
        }
        $json = json_encode($xmlResponse); 
        $array = json_decode($json, true);
 


        // dd($xmlResponse,$xmlResponse->HotelDetails,$req,$array, $json);
        // Handle the parsed XML data here
        $data['hotelDetails'] = $xmlResponse->HotelDetails ?? null;
        $data['additionalInfo'] = $xmlResponse->AdditionalInformation ?? null;
        $data['EssentialInformation'] = $xmlResponse->AdditionalInformation->EssentialInformation ?? null;
        $data['Description'] = $data['EssentialInformation']->Information->Description ?? null;
        $rooms = isset($data['additionalInfo']->Rooms->Room) ? $data['additionalInfo']->Rooms->Room : null;
 
        $hotal_id = $data['hotelDetails']->ID;
        $hotelData = VatriousHotel::where('HotelID', $hotal_id)->first();
        $photoRecord = DB::table('vetrius_images')
        ->where('HotelID', $hotal_id)
        ->where('Type', 'Hotel')
        ->first();
        $all_images = DB::table('vetrius_images')
        ->where('HotelID', $hotal_id)->get();

        if(isset($photoRecord)){
            if(isset($photoRecord->URLPhoto)){
                $thumbnail = $photoRecord->URLPhoto;
            }else{
                $thumbnail = $data['hotelDetails']->Photo->URL; 
            }

        }else{
            $thumbnail = $data['hotelDetails']->Photo->URL;
        }


      
        // Extract details to be passed to the view
        $data = [
            'id' => (string) $data['hotelDetails']->ID,
            'name' => (string) $hotelData->Name,
            'pic' =>  $thumbnail,
            'all_images' => $all_images,
            'category' => (string) $data['hotelDetails']->Category->Name,
            'address' => (string) $data['hotelDetails']->Address,
            'city' => (string) $data['hotelDetails']->City,
            'country' => (string) $data['hotelDetails']->Location->Country->Name,
            'thumbnail' => (string) $data['hotelDetails']->Photo->URL,
            'Height' => (string) $data['hotelDetails']->Photo->Height,
            'Width' => (string) $data['hotelDetails']->Photo->Width,
            'Latitude' => (string) $data['hotelDetails']->Latitude,
            'Longitude' => (string) $data['hotelDetails']->Longitude,
            'Description' => (string) $data['Description'],
            'RoomName ' => (string) $data['hotelDetails']->RoomName,
            'rooms' => [],
            'check_in' => (string) $xmlResponse->SearchAvailabilityDetails->Check_in_date,
            'check_out' => (string) $xmlResponse->SearchAvailabilityDetails->Check_out_date,
            'total_days' => (string) $xmlResponse->SearchAvailabilityDetails->Days,
            'roomsdata' => $roomsData,
            'fromdate' => $fromdate ?? null,
            'enddate' => $enddate ?? null,
            'req' => $req,
        ];
           
            // Iterate through rooms if available
        if (!empty($rooms)) {
            foreach ($rooms as $room) {
                $data['rooms'][] = [
                    'room_name' => (string) $room->RoomName ?? 'N/A',
                    'price' => (string) $room->Price ?? 'N/A',
                    'adults' => (string) $room->Adults ?? 'N/A',
                    'children' => (string) $room->Children ?? 'N/A',
                ];
            }
        } else {
            $data['rooms'][] = [
                'room_name' => 'N/A',
                'price' => 'N/A',
                'adults' => 'N/A',
                'children' => 'N/A',
            ];
        }
           
        return view('vetrious-detail', $data);
    }
}
public function booking(Request $request){
    $req = $request->all();
    // dd($req);
    $currency = $request->currency;
    $room_price = $request->new_price;
    $room_price = $request->new_price;
    $room_price = round((float)$room_price, 2); 
    Session::forget(['currency_name', 'room_price']);
    Session::put('currency_name', $currency);
    Session::put('room_price', $room_price);



    if (!empty($req['date'])) {
        $dates = explode(' - ', $req['date']);

        if (count($dates) === 2) {
            $from = Carbon::createFromFormat('m/d/Y', trim($dates[0]));
            $to = Carbon::createFromFormat('m/d/Y', trim($dates[1]));

            // Calculate total nights
            $total_nights = $from->diffInDays($to);

            // Add total_nights to the request data
            $req['nights'] = $total_nights;
        }
    }
   
    return view('booking-vetrious', $req);
}
public function bookingconfirmation(Request $request){
   
    $req = $request->all();
    Log::info('Request data:', $req);
    $obj = $request->input('obj');
    $DATOS = $request->input('DATOS');
    $adults = $request->input('adults');
    $date = $request->input('date');
    $rooms = $request->input('rooms');
    $firstname = $request->input('firstname');
    $lastname = $request->input('lastname');
    $country = $request->input('country');
    $email = $request->input('email');
    $postcode = $request->input('postcode');
    $phone = $request->input('phone');
    $currency = $request->input('currency');
    $room_price = $request->input('room_price');
    $xmlRQ = '
    <?xml version="1.0" encoding="UTF-8"?>
    <BookingConfirmationRQ version="2.0" language="ENG">
    <Request>
    <obj>33590.AMUBAP-ESPA3dfd6offL</obj>
    <DATOS>14742H42_H3Hk5q54</DATOS>
    <client>
    <name>MrTest</name>
    <surnames>Testing</surnames>
    <documentNumber>11111111H</documentNumber>
    <country>15</country>
    <region>test</region>
    <EMail>xmlsupport@traveltech.es</EMail>
    <PostCode>29010</PostCode>
    <Phone>112233445</Phone>
    </client>
    <paxes >
    <pax>
    <name>Pasajera</name>
    <surname>Uno</surname>
    </pax>
    <pax>
    <name>Pasajero</name>
    <surname>Dos</surname>
    </paxes>
    <company>
    <nameCompany>test</nameCompany>
    <cifCompany>test</cifCompany>
    <addressCompany>test test</addressCompany>
    <postalCodeCompany>11111111h</postalCodeCompany>
    <provinceCompany>test</provinceCompany>
    <regionCompany>test</regionCompany>
    </company>
    <payment>
    <Type>SL</Type> <!-- The code SL is mandatory -->
    </payment>
    <comment><text>a test comment for the hotel</text></comment>
    <Reference>a test reference</Reference>
    <PriceChange>100.0</PriceChange>
    </Request>
    </BookingConfirmationRQ';
    $post_data = array('xmlRQ' => $xmlRQ, 'user'=>'TestVeturisXML', 
        'password'=>'xmltestveturis','agencyUser'=> 'XMLtestEuropeExpress', 
        'agencyPassword'=>'i0pYr6xG');
    $URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
    $ch = curl_init($URL);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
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

        $amount = session('room_price', 0); // Default to 0 if not set
        $currency = session('currency_name', 'EUR'); // Default to EUR if not set
    $paymentIntentResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $bearerToken,
        'Content-Type' => 'application/json',
        // 'x-on-behalf-of' => 'acct_aky1pO7SN2ij2yeMhg_tMQ',
    ])->post('https://pci-api-demo.airwallex.com/api/v1/pa/payment_intents/create', [
        "amount" => $amount,
        "currency" => $currency,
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
    $data['req'] = $request->all();
    $intent_id = $request->input('intent_id');
    $status = $request->input('status');
    $DATOS = $request->input('DATOS');
    $obj = $request->input('obj');
    $first_name = $request->input('first_name');
    $email = $request->input('email');
    $last_name = $request->input('last_name');
    $phone = $request->input('phone');
    $country = $request->input('country');
    $postcode = $request->input('postcode');
    $hotel_name = $request->input('hotel_name');
    $address = $request->input('address');
    $rooms = $request->input('rooms');
    $adults = $request->get('adults');
    $price = $request->input('price');
    $currency = $request->input('currency');
    $roomtype = $request->input('roomtype');
    $date = $request->input('date');
    $dates = explode(' - ', $date);
    if (count($dates) !== 2) {
        return response()->json(['error' => 'Invalid date format'], 400);
    }
    $startDate = Carbon::parse($dates[0])->format('Y-m-d');
            // Corrected XML structure
    $xmlRQ = '
    <?xml version="1.0" encoding="UTF-8"?>
    <BookingConfirmationRQ version="2.0" language="ENG">
    <Request>
    <obj>'. $obj .'</obj>
    <DATOS>'. $DATOS .'</DATOS>
    <client>
    <name>'. $first_name .'</name>
    <surnames>'. $last_name .'</surnames>
    <documentNumber>542311189745</documentNumber>
    <country>15</country>
    <region>test</region>
    <EMail>'. $email .'</EMail>
    <PostCode>'. $postcode .'</PostCode>
    <Phone>'. $phone .'</Phone>
    </client>
    <paxes>
    <pax>
    <name>'. $first_name .'</name>
    <surname>'. $last_name .'</surname>
    <documentNumber>542311189745</documentNumber>
    <expirationDocumentDate>2028-10-28</expirationDocumentDate>
    <dateOfBirth>2002-10-01</dateOfBirth>
    <countryID>15</countryID>
    </pax>
    <pax>
    <name>Pasajero</name>
    <surname>Dos</surname>
    <documentNumber>542311189745</documentNumber>
    <expirationDocumentDate>2028-10-28</expirationDocumentDate>
    <dateOfBirth>2002-10-01</dateOfBirth>
    <countryID>15</countryID>
    </pax>
    </paxes>
    <company>
    <nameCompany>Europe Express Travel Service Int’l Co.,Ltd</nameCompany>
    <cifCompany>test</cifCompany>
    <addressCompany>Austria</addressCompany>
    <postalCodeCompany>11111111h</postalCodeCompany>
    <provinceCompany>test</provinceCompany>
    <regionCompany>test</regionCompany>
    </company>
    <payment>
    <Type>SL</Type>
    </payment>
    <comment><text>a test comment for the hotel</text></comment>
    <Reference>a test reference</Reference>
    <PriceChange>100.0</PriceChange>
    </Request>
    </BookingConfirmationRQ>';
        // cURL request setup with enhanced logging
    $post_data = array('xmlRQ' => $xmlRQ, 'user'=>'TestVeturisXML', 
        'password'=>'xmltestveturis', 'agencyUser'=> 'XMLtestEuropeExpress', 
        'agencyPassword'=>'i0pYr6xG');
    $URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
    $ch = curl_init($URL);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    
    // Verbose cURL output
    $verbose = fopen('curl_verbose_log.txt', 'w+');
    curl_setopt($ch, CURLOPT_VERBOSE, 1);
    curl_setopt($ch, CURLOPT_STDERR, $verbose);

    // Execute cURL and capture response
    $output = curl_exec($ch);
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        file_put_contents('curl_error_log.txt', $error_msg);
        return response()->json(['error' => 'Request error: ' . $error_msg], 500);
    }
    curl_close($ch);

    fclose($verbose); // Close verbose log file

    // Log response for debugging
    file_put_contents('booking_response_log.txt', $output);

    // Handle and parse response
    $xmlResponse = @simplexml_load_string($output);
    if ($xmlResponse === false) {
        file_put_contents('xml_parsing_error_log.txt', 'Failed to parse XML response');
        return response()->json(['error' => 'Invalid XML response'], 500);
    }

    // Check for errors in the response
    // if (strpos($output, '<ERROR>1</ERROR>') !== false) {
    //     file_put_contents('booking_error_log.txt', $output); // Log XML error response
    //     return response()->json(['error' => 'Booking failed'], 400);
    // }
        // Log booking details extraction
    try {
        $bookingData = [
            'ReservationStatus' => (string) $xmlResponse->ReservationStatus,
            'PaymentStatus' => (string) $xmlResponse->PaymentStatus,
            'ConfirmationStatus' => (string) $xmlResponse->ConfirmationStatus,
            'BookingID' => (string) $xmlResponse->BookingID,
            'SecurityCode' => (string) $xmlResponse->SecurityCode,
            'Locator' => (string) $xmlResponse->Locator,
        ];

        file_put_contents('booking_data_log.txt', json_encode($bookingData)); // Log parsed booking data

        // Insert into the database
        try {
            Booking::create([
                'intent_id' => $intent_id,
                'status' => $status,
                'BookingID' => $bookingData['BookingID'],
                'SecurityCode' => $bookingData['SecurityCode'],
                'Locator' => $bookingData['Locator'],
                'ReservationStatus' => $bookingData['ReservationStatus'],
                'PaymentStatus' => $bookingData['PaymentStatus'],
                'ConfirmationStatus' => $bookingData['ConfirmationStatus'],
                'first_name' => $first_name,
                'last_name' => $last_name,
                'phone' => $phone,
                'email' => $email,
                'hotel_name' => $hotel_name,
                'rooms' => $rooms,
                'TotalPrice' => $price,
                'Currency' => $currency,
                'roomtype' => $roomtype,
                'ArrivalDate' => $startDate,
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
        } catch (\Exception $e) {
            file_put_contents('db_error_log.txt', $e->getMessage()); // Log DB error
            return response()->json(['error' => 'Database insertion failed: ' . $e->getMessage()], 500);
        }

        // Pass booking data to the thank-you page
        return view('thankyou-vetrious', [
            'bookingData' => $bookingData,
        ]);
    } catch (\Exception $e) {
        file_put_contents('general_error_log.txt', $e->getMessage()); // Log any general errors
        return response()->json(['error' => 'General error: ' . $e->getMessage()], 500);
    }
}
public function thankyou_vetrious(Request $request){
    $data['req'] = $request->all();
    // dd($req);
    return view('thankyou-vetrious', $data);
}
public function voucher(Request $request){
    $req = $request->all();
    $BookingID = $request->input('BookingID');
    $Seg = $request->input('Seg');
    $xmlRQ = '<?xml version="1.0" encoding="UTF-8"?>
    <VoucherRQ>
    <Request>
    <BookingID>10848254</BookingID>
    <Seg>c0a27390ff155db73b27edfe2cf6a041</Seg>
    </Request>
    </VoucherRQ>';
    $post_data = array('xmlRQ' => $xmlRQ, 'user'=>'TestVeturisXML', 
        'password'=>'xmltestveturis','agencyUser'=> 'XMLtestEuropeExpress', 
        'agencyPassword'=>'i0pYr6xG');
    $URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
    $ch = curl_init($URL);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);

}
    public function cancel(Request $request){
         $req = $request->all();
        $BookingID = $request->input('BookingID');
        $Seg = $request->input('Seg');
        $xmlRQ = '<?xml version="1.0" encoding="UTF-8"?>
        <BookingCancellationRQ>
        <Request>
        <BookingID>'. $BookingID .'</BookingID>
        <SecurityCode>'. $Seg .'</SecurityCode>
        <CancelConfirm>1</CancelConfirm>
        </Request>
        </BookingCancellationRQ>';
        $post_data = array('xmlRQ' => $xmlRQ, 'user'=>'TestVeturisXML', 
            'password'=>'xmltestveturis','agencyUser'=> 'XMLtestEuropeExpress', 
            'agencyPassword'=>'i0pYr6xG');
        $URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
        $ch = curl_init($URL);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch); 
        // Parse the XML response
        $response = simplexml_load_string($output);

        // Assuming the booking status is returned as <BookingStatus>
        $bookingStatus = (string)$response->BookingStatus;
        // dd($bookingStatus);
        // Handle different booking statuses and set Toastr notifications
        if ($bookingStatus === 'A') {
            // Booking successfully cancelled
            return redirect()->back()->with('success', 'Booking has been successfully cancelled.');
        } elseif ($bookingStatus === 'PC') {
            // Pending confirmation
            return redirect()->back()->with('warning', 'Booking cancellation is pending confirmation.');
        } elseif ($bookingStatus === 'N') {
            // Booking does not exist
            return redirect()->back()->with('error', 'Booking does not exist.');
        } elseif ($bookingStatus === 'PA') {
            // Pending cancellation
            return redirect()->back()->with('info', 'Booking cancellation is pending.');
        } else {
            // Some other unexpected status
            return redirect()->back()->with('error', 'An unexpected error occurred. Please try again.');
        } 
    }
}
