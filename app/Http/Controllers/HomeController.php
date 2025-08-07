<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface;
use Mtownsend\XmlToArray\XmlToArray;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use App\Models\AllApiCityMaster;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use DateTime;
use App\Models\Destination;
use App\Models\Hotels;
use App\Models\Term;
use App\Models\About;
use App\Models\ContactUs;
use App\Models\Home;
use App\Models\Privacy;
use App\Models\Review;
use App\Models\Tour;
use App\Models\Blog;
use App\Models\VatriousHotel;
use DB;
class HomeController extends Controller
{
    public function index()
    {
        $data['active_module'] = 'home';
        $data['reviews'] = Review::get();
        $data['home'] = Home::get()->first();
        return view('home', $data);
    }
    public function welcome()
    {
        $data['active_module'] = 'home';
        $data['hotels'] = Hotels::get();
        $data['home'] = Home::get()->first();
        $data['reviews'] = Review::get();
        return view('welcome', $data);
    }
     public function test()
    {
        $data['hotels'] = Hotels::get();
        $data['home'] = Home::get()->first();
        return view('test', $data);
    }
    public function about()
    {
        $data['active_module'] = 'about';
        $data['home'] = Home::get()->first();
        $data['about'] = About::get()->first();
        return view('aboutus', $data);
    }
    public function contact()
    {
        $data['active_module'] = 'contact';
        $data['home'] = Home::get()->first();
        $data['contact'] = ContactUs::get()->first();
        return view('contactus', $data);
    }
    public function reviews()
    {
        $data['active_module'] = 'reviews';
        $data['home'] = Home::get()->first();
        $data['reviews'] = Review::get();
        return view('reviews', $data);
    }
    public function tours()
    {
        $data['active_module'] = 'tours';
        $data['tours'] = Tour::get();
        $data['home'] = Home::get()->first();
        return view('tours', $data);
    }
    public function tours_detail($id){
        $Tour = Tour::find($id);
    
        if (!$Tour) {
            abort(404, 'Story not found'); // Handle case where story doesn't exist
        }
        $data['home'] = Home::get()->first();
        $data['active_module'] = 'tours';
        $data['tours'] = $Tour;
        $data['blogs'] = Tour::get();
        return view('tours-detail', $data);
    }
    public function stories()
    {
        $data['active_module'] = 'stories';
        $data['stories'] = Blog::get();
        $data['home'] = Home::get()->first();
        return view('stories', $data);
    }
    public function stories_detail($id)
    {
        $story = Blog::find($id);
    
        if (!$story) {
            abort(404, 'Story not found'); // Handle case where story doesn't exist
        }
        $data['home'] = Home::get()->first();
        $data['active_module'] = 'stories';
        $data['stories'] = $story;
        $data['blogs'] = Blog::get();
        return view('stories-detail', $data);
    }
    
    public function privacy()
    {
        $data['home'] = Home::get()->first();
        $data['active_module'] = 'privacy';
        $data['privacy'] = Privacy::get()->first();
        return view('privacy-policy', $data);
    }
    public function terms()
    {
        $data['home'] = Home::get()->first();
        $data['active_module'] = 'terms';
        $data['terms'] = Term::get()->first();
        return view('terms', $data);
    }
    public function faqs()
    {
        $data['home'] = Home::get()->first();
        $data['active_module'] = 'faqs';
        return view('faqs', $data);
    }
    public function thankYou(Request $request)
    {
        $data['req'] = $request->all();
        // dd($data);
        $data['home'] = Home::get()->first();
        return view('thank-you', $data);
    }
    public function downloadCSV(Request $request)
    {
        // API credentials
        $user = 'TestVeturisXML';
        $password = 'xmltestveturis';
        $file = 'SD_HC';  // Replace with your desired file code from the documentation
        $language = 'ENG'; // Optional, default is SPA (Spanish)

        // cURL setup
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://testxmlservices.veturis.com/getStaticData.php");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response as a string
        curl_setopt($ch, CURLOPT_TIMEOUT, 5040);
        curl_setopt($ch, CURLOPT_POST, 1);

        // Set POST fields
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'user' => $user,
            'password' => $password,
            'file' => $file,
            'language' => $language,
        ]));

        // Set headers (including User-Agent and Accept headers)
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'User-Agent: Laravel/8.x (PHP cURL)',
            'Accept: */*',
        ]);
        // Follow redirects
        $curls = curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        // Execute the request
        $response = curl_exec($ch);
        // Check for errors
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return response()->json(['error' => 'Request Error: ' . $error_msg], 500);
        }

        // Handle HTTP errors
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($httpCode == 403) {
            curl_close($ch);
            return response()->json(['error' => 'Forbidden: You do not have permission to access this resource.'], 403);
        }

        // Get the content type
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

        // Close the cURL session
        curl_close($ch);

        // Determine file extension based on content type
        $extension = 'csv'; // Default to CSV
        if (strpos($contentType, 'zip') !== false) {
            $extension = 'zip';
        }

        // Save the file
        $filePath = storage_path("app/public/destination.$extension");
        file_put_contents($filePath, $response);

        // Return the file as a download
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    public function csvtest()
    {
        return view('downloadcsv');
    }
    public function changeCurrency($currency)
    {
        
        try {
            $apiKey = 'a0da7ff912ba6cf12872c45c';
            $response = Http::get("https://v6.exchangerate-api.com/v6/{$apiKey}/latest/USD");
            $rates = $response->json()['conversion_rates'];
        //    dd($rates[$currency],$currency);

            if (isset($rates[$currency])) {
                session(['currency' => $currency, 'exchange_rate' => $rates[$currency]]);
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false]);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false]);
        }
    }
    public function detail(Request $request, $id)
    {
        $data['rooms'] = $request->get('rooms');
        $data['searchcode'] = $request->get('searchcode');
        $data['daterange'] = $request->get('date');
        $data['adults'] = $request->get('adults');
        $data['children'] = $request->get('children');
        $data['Remarks'] = $request->get('Remarks');
        // dd($data);
        $dateRange = $data['daterange'];
        $dates = explode(' - ', $dateRange);
        $startDate = Carbon::parse($dates[0]);
        $endDate = Carbon::parse($dates[1]);
        // Calculate the difference in days
        $data['nights'] = $startDate->diffInDays($endDate);
        // dd($nights);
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
                            <requestType>6</requestType>
                            <xmlRequest><![CDATA[
                                <Root>
                                    <Header>
                                        <Agency>150335</Agency>
                                        <User>EETSXMLTEST</User>
                                        <Password>CSP3WLZ7PD38</Password>
                                        <Operation>HOTEL_INFO_REQUEST</Operation>
                                        <OperationType>Request</OperationType>
                                    </Header>
                                    <Main Version="2.2">
                                        <InfoHotelId>{$id}</InfoHotelId>
                                        <InfoLanguage>en</InfoLanguage>
                                    </Main>
                                </Root>
                            ]]></xmlRequest>
                        </MakeRequest>
                    </soap12:Body>
                </soap12:Envelope>
                XML,
        ];
        $soapRequestBody = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                <soap12:Body>
                    <MakeRequest xmlns="http://www.goglobal.travel/">
                        <requestType>14</requestType>
                        <xmlRequest><![CDATA[
                            <Root>
                                <Header>
                                    <Agency>150335</Agency>
                                    <User>EETSXMLTEST</User>
                                    <Password>CSP3WLZ7PD38</Password>
                                    <Operation>PRICE_BREAKDOWN_REQUEST</Operation>
                                    <OperationType>Request</OperationType>
                                </Header>
                                <Main Version="2.0">
                                    <HotelSearchCode>{$data['searchcode']}</HotelSearchCode>
                                </Main>
                            </Root>
                        ]]></xmlRequest>
                    </MakeRequest>
                </soap12:Body>
            </soap12:Envelope>
            XML;
        try {
            $client = new Client();
            $response = $client->request('POST', 'https://eets.xml.goglobal.travel/xmlwebservice.asmx', $soapRequest);
            $xmlContent = $response->getBody()->getContents();
            Log::info('Hotel Detail SOAP Response:', ['content' => $xmlContent]);
            $responseroom = $client->request('POST', 'https://eets.xml.goglobal.travel/xmlwebservice.asmx', [
                'headers' => [
                    'Content-Type' => 'application/soap+xml',
                ],
                'body' => $soapRequestBody,
            ]);
            $xmlContentroom = $responseroom->getBody()->getContents();
            if ($response->getStatusCode() === 200 && $responseroom->getStatusCode() === 200) {
                $xmlResponse = XmlToArray::convert($xmlContent);
                $xmlResponseRoom = XmlToArray::convert($xmlContentroom);
                if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult']) && isset($xmlResponseRoom['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                    $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                    $xmlResultRoom = $xmlResponseRoom['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                    $innerXml = simplexml_load_string($xmlResult);
                    $innerXmlRoom = simplexml_load_string($xmlResultRoom);
                    if ($innerXml !== false && $innerXmlRoom) {
                        if (isset($innerXml->Main) && isset($innerXmlRoom->Main)) {
                            // dd($innerXml->Main);
                            $hotel = [
                                'name' => (string) $innerXml->Main->HotelName,
                                'HotelSearchCode' => (string) $innerXml->Main->HotelSearchCode,
                                'address' => (string) $innerXml->Main->Address,
                                'cityCode' => (string) $innerXml->Main->CityCode,
                                'HotelId' => (string) $innerXml->Main->HotelId,
                                'Address' => (string) $innerXml->Main->Address,
                                'Phone' => (string) $innerXml->Main->Phone,
                                'Fax' => (string) $innerXml->Main->Fax,
                                'Category' => (string) $innerXml->Main->Category,
                                'Description' => (string) $innerXml->Main->Description,
                                'HotelFacilities' => (string) $innerXml->Main->HotelFacilities,
                                'RoomFacilities' => (string) $innerXml->Main->RoomFacilities,
                                'RoomCount' => $innerXml->Main->RoomCount,
                            ];
                            $pictures = [];
                            if (isset($innerXml->Main->Pictures) && !empty($innerXml->Main->Pictures)) {
                                $pictureElements = $innerXml->Main->Pictures->children();
                                foreach ($pictureElements as $pictureElement) {
                                    $description = (string) $pictureElement->attributes()['Description'];
                                    $url = (string) $pictureElement;
                                    $pictures[] = [
                                        'description' => $description,
                                        'url' => $url,
                                    ];
                                }
                            }
                            $hotel['pictures'] = $pictures;
                            $data['rooms'] = [
                                'name' => (string) $innerXmlRoom->Main->HotelName,
                            ];
                            $roomOptions = [];
                            foreach ($innerXmlRoom->Main->Room as $room) {
                                $roomType = (string) $room->RoomType;
                                $children = (int) $room->Children;
                                $cots = (int) $room->Cots;
                                $priceBreakdown = [];
                                foreach ($room->PriceBreakdown as $price) {
                                    $priceBreakdown[] = [
                                        'fromDate' => (string) $price->FromDate,
                                        'toDate' => (string) $price->ToDate,
                                        'price' => (float) $price->Price,
                                        'currency' => (string) $price->Currency,
                                    ];
                                }
                                $roomOptions[] = [
                                    'roomType' => $roomType,
                                    'children' => $children,
                                    'cots' => $cots,
                                    'priceBreakdown' => $priceBreakdown,
                                ];
                            }
                            $data['roomdetail'] = $roomOptions;
                            $data['home'] = Home::get()->first();
                            // dd($data);
                            return view('details', $data, ['hotel' => $hotel]);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
    public function get_cities(Request $request)
    {
        $term = $request->input('term');
        // Query database for cities matching the term
        $cities = AllApiCityMaster::where('city_name', 'like', "%$term%")
            ->orWhere('country_name', 'like', "%$term%")
            ->get(['city_code', 'city_name', 'country_name']);

        $response = $cities->map(function ($city) {
            return [
                'id' => $city->city_code,
                'name' => "$city->city_name, $city->country_name ($city->city_code)"
            ];
        });
        return response()->json($response);
    }
    public function filterHotels(Request $request)
    {
        $data['req'] = $request->all();
        $RoomBasis = $request->input('RoomBasis');
        $min_price = $request->input('min_price');
        $max_price = $request->input('max_price');
        $category = $request->input('category');
        $RoomType = $request->input('RoomType');
        $Specialoffer = $request->input('Specialoffer');
        $Preferred = $request->input('Preferred');
        $search_input = $request->input('search_input');
        $dates = $request->dates;
        $rooms = $request->input('rooms');
        $adults = $request->adults;
        $children = $request->children;
        $cityName = explode(',', $search_input)[0];
        $city = Destination::where('City', 'LIKE', '%' . trim($cityName) . '%')->first();
        if (!$city) {
            return back()->withErrors(['search_input' => 'City not found']);
        }
        $cityCode = $city->CityId;
        list($checkin, $checkout) = explode(' - ', $dates);
        $checkinDate = \DateTime::createFromFormat('m/d/Y', $checkin);
        $checkoutDate = \DateTime::createFromFormat('m/d/Y', $checkout);
        $nights = $checkoutDate->diff($checkinDate)->format('%a');
        $roomsXML = '';
        for ($i = 0; $i < count($adults); $i++) {
            $roomsXML .= '<Room Adults="' . $adults[$i] . '" RoomCount="1" ChildCount="' . ($children[$i] ?? 0) . '">';
            for ($j = 0; $j < ($children[$i] ?? 0); $j++) {
                $roomsXML .= '<ChildAge>' . rand(2, 10) . '</ChildAge>';
            }
            $roomsXML .= '</Room>';
        }
        $arrivalDate = $checkinDate->format('Y-m-d');

        $roomBasisFilters = '';
        if (is_array($RoomBasis)) {
            foreach ($RoomBasis as $basis) {
                $roomBasisFilters .= "<FilterRoomBasis>{$basis}</FilterRoomBasis>";
            }
        } else {
            $roomBasisFilters = "<FilterRoomBasis>{$RoomBasis}</FilterRoomBasis>";
        }
        //start vetrious
        $inDate = \DateTime::createFromFormat('m/d/Y', $checkin)->format('Y-m-d');
        $outDate = \DateTime::createFromFormat('m/d/Y', $checkout)->format('Y-m-d');
        $hotelData = VatriousHotel::where('City', $cityName)->take(99)->get();
        $hotelIDs = $hotelData->pluck('HotelID')->implode('/');
        $adult_vet = json_encode($request->get('adults'));
        $children_vet = json_encode($request->get('children'));

        // Convert 'adults' and 'children' to arrays if they aren't already
        $adultsArray_vet = $request->get('adults', []);
        $totalAdults = array_sum($adultsArray_vet);

        $childrenArray = $request->get('children', []);
        $totalChildren = array_sum($childrenArray); // Fix: use childrenArray instead of children_vet

        $xmlRQ = '<?xml version="1.0" encoding="UTF-8"?>
                        <SearchAvailabilityRQ version="2.0" language="SPA">
                        <Request>
                            <HotelList>'.$hotelIDs.'</HotelList>
                            <Check_in_date>'.$inDate.'</Check_in_date>
                            <Check_out_date>'.$outDate.'</Check_out_date>
                            <Occupancy>
                                <Rooms>'.$rooms.'</Rooms>
                                <Adults>'.$totalAdults.'</Adults>
                                <Children>'.$totalChildren.'</Children>
                                <Ages>
                                    <Age>1</Age>
                                </Ages>
                            </Occupancy>
                            <Filters>
                                <Prices>
                                    <PriceTo>'.$max_price.'</PriceTo>
                                </Prices>
                                <Boards>
                                    <Board>2</Board>
                                </Boards>
                                <Refundable>Y</Refundable>
                            </Filters>
                        </Request>
                        </SearchAvailabilityRQ>';

        $post_data = array(
            'xmlRQ' => $xmlRQ,
            'user' => 'TestVeturisXML',
            'password' => 'xmltestveturis',
            'agencyUser' => 'XMLtestEuropeExpress',
            'agencyPassword' => 'i0pYr6xG'
        );
        $URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
        $ch = curl_init($URL);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch);

        // dd($output); 
        //end vetrious
        $soapRequest = [
            'AgencyId' => '150335',
            'UserName' => 'EETSXMLTEST',
            'PassWord' => 'CSP3WLZ7PD38',
            'SearchText' => $search_input,
            'headers' => [
                'Content-Type' => 'application/soap+xml',
            ],
            'body' => <<<XML
                <?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <MakeRequest xmlns="http://www.goglobal.travel/">
                            <requestType>11</requestType>
                            <xmlRequest><![CDATA[
                                <Root>
                                    <Header>
                                        <Agency>150335</Agency>
                                        <User>EETSXMLTEST</User>
                                        <Password>CSP3WLZ7PD38</Password>
                                        <Operation>HOTEL_SEARCH_REQUEST</Operation>
                                        <OperationType>Request</OperationType>
                                    </Header>
                                    <Main IncludeGeo="false" Currency="USD">
                                        <SortOrder>1</SortOrder>
                                        <FilterPriceMin>{$min_price}</FilterPriceMin>
                                        <FilterPriceMax>{$max_price}</FilterPriceMax>
                                        <MaximumWaitTime>15</MaximumWaitTime>
                                        <MaxResponses>500</MaxResponses>
                                        <FilterRoomBasises>
                                            {$roomBasisFilters}
                                        </FilterRoomBasises>
                                        <Nationality>GB</Nationality>
                                        <CityCode>{$cityCode}</CityCode>
                                        <ArrivalDate>{$arrivalDate}</ArrivalDate>
                                        <Nights>{$nights}</Nights>
                                        <Stars>{$category}</Stars>
                                        <Rooms>
                                            {$roomsXML}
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
            if ($response->getStatusCode() === 200) {
                $xmlResponse = XmlToArray::convert($xmlContent);
                if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                    $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                    $innerXml = simplexml_load_string($xmlResult);
                    if ($innerXml !== false) {
                        if (isset($innerXml->Main->Hotel)) {
                            $hotels = [];
                            foreach ($innerXml->Main->Hotel as $hotel) {
                                foreach ($innerXml->Main->Hotel->GeoCodes as $geo) {
                                    $locat[] = [
                                        'Longitude' => (string) $geo->Longitude,
                                        'Latitude' => (string) $geo->Latitude,
                                    ];
                                }
                                foreach ($innerXml->Main->Hotel->TripAdvisor as $trip) {
                                    $ratting[] = [
                                        'Rating' => (string) $trip->Rating,
                                        'RatingImage' => (string) $trip->RatingImage,
                                        'ReviewCount' => (string) $trip->ReviewCount,
                                        'Reviews' => (string) $trip->Reviews,
                                    ];
                                }
                                $hotels[] = [
                                    'name' => (string) $hotel->HotelName,
                                    'HotelCode' => (string) $hotel->HotelCode,
                                    'Location' => (string) $hotel->Location,
                                    'LocationCode' => (string) $hotel->LocationCode,
                                    'Preferred' => (string) $hotel->Preferred,
                                    'Category' => (string) $hotel->Category,
                                    'RoomType' => (string) $hotel->RoomType,
                                    'CountryId' => (string) $hotel->CountryId,
                                    'CxlDeadline' => $hotel->CxlDeadline,
                                    'RoomBasis' => (string) $hotel->RoomBasis,
                                    'SpecialOffer' => (string) $hotel->SpecialOffer,
                                    'Availability' => (string) $hotel->Availability,
                                    'RoomBasis' => (string) $hotel->RoomBasis,
                                    'TotalPrice' => (string) $hotel->TotalPrice,
                                    'Currency' => (string) $hotel->Currency,
                                    'HotelSearchCode' => (string) $hotel->HotelSearchCode,
                                    'GoBookingCode' => (string) $hotel->GoBookingCode,
                                    'Thumbnail' => (string) $hotel->Thumbnail,
                                    'HotelImage' => (string) $hotel->HotelImage,
                                    'Remark' => (string) $hotel->Remark,
                                    'Rating' => (string) $hotel->TripAdvisor->Rating,
                                    'description' => (string) $hotel->Description ?? '',
                                    'rating' => isset($ratting->Reviews) ? (float) $hotel->TripAdvisor->Rating : '',
                                    'RoomFacilities' => (string) $hotel->RoomFacilities ?? '',
                                ];
                            }

                            // dd($hotels);
                            $matchedHotels = [];
                            $uniqueHotelNames = [];
                            foreach ($hotels as $hotel) {
                                if (!in_array($hotel['HotelCode'], $uniqueHotelNames)) {
                                    $matchedHotels[] = $hotel;
                                    array_push($uniqueHotelNames, $hotel['HotelCode']);
                                }
                                $hotel['SpecialOffer'] = strip_tags($hotel['SpecialOffer']);
                            }
                            $uniqueHotels = collect($hotels)->unique('HotelCode')->values()->all();
                            $currentPage = LengthAwarePaginator::resolveCurrentPage();
                            $perPage = 20;
                            $currentPageItems = array_slice($uniqueHotels, ($currentPage - 1) * $perPage, $perPage);
                            $hotelsPaginated = new LengthAwarePaginator($currentPageItems, count($uniqueHotels), $perPage, $currentPage, [
                                'path' => url()->current(),
                            ]);
                            $data = [
                                'hotels' => $matchedHotels,
                                'hotel_pagination' => $hotelsPaginated,
                                'location' => $locat,
                                'errorMessage' => null,
                                'search_input' => $search_input,
                                'rooms' => $rooms,
                                'daterange' => $dates,
                                'adults' => $adults,
                            ];
                            // dd($data);
                            return response()->json(['data' => $data]);
                        }
                    }
                }
            }
        } catch (RequestException $e) {
            $errorMessage = 'Error fetching hotels. Exception: ' . $e->getMessage();
            return view('search', ['hotels' => [], 'errorMessage' => $errorMessage]);
        }
    }

    public function search(Request $request)
    {
        $req = $request->all();
        $search_input = $request->get('search_input');
        $currency = $request->get('currency');
        $rooms = $request->get('rooms');
        $adults = json_encode($request->get('adults')); // Convert array to JSON string
        $children = json_encode($request->get('children')); // Convert array to JSON string
        $daterange = $request->get('daterange');
        if ($rooms < 1) {
            return redirect()->back()->with('error', 'Please add least one room');
        }
        $data = [
            'req' => $req,
            'search_input' => $search_input,
            'rooms' => $rooms,
            'adults' => $adults,
            'children' => $children,
            'daterange' => $daterange,
            'currency' => $currency,
        ];
        $data['home'] = Home::get()->first();
        return view('search', $data);
    }
    public function search_hotel(Request $request)
    {
      $destination_id = $request->destination_id;
      if($destination_id == null){
        $errorMessage = 'Destination Not Found';
    return redirect(url('/'))->with('errorMessage', $errorMessage);
}

 
      
        
        try {
            $apiKey = 'a0da7ff912ba6cf12872c45c';
            $response = Http::get("https://v6.exchangerate-api.com/v6/{$apiKey}/latest/USD"); 
    
            $rates = $response->json()['conversion_rates'];
    
            // Check if currency is already in session
            if (!session()->has('currency')) {
                $defaultCurrency = 'EUR';
    
                if (isset($rates[$defaultCurrency])) {
                    session([
                        'currency' => $defaultCurrency,
                        'exchange_rate' => $rates[$defaultCurrency]
                    ]);
                } else {
                    // Fallback if EUR is somehow not in the API response
                    session([
                        'currency' => 'USD',
                        'exchange_rate' => 1
                    ]);
                }
            }
    
            // Continue your logic here...
    
        } catch (\Exception $e) {
            // Handle the error (e.g., log it or return a fallback)
            \Log::error("Exchange rate API error: " . $e->getMessage());
        }


        ini_set('max_execution_time', 600);
        ini_set('memory_limit', '512M');
        if ($request->isMethod('post')) {
            // dd($request);
            $req = $request->all();
            // $search_input = $request->get('search_input');
            $search_input = $request->input('search_input');
            $daterange = $req['daterange'];
            // dd($req);
            $rooms = $request->get('rooms');
            $adults = $request->adults;
            $children = $request->children;
            $currency = $request->get('currency');
            // dd($currency);
            $cityName = explode(',', $search_input)[0];
            $city = Destination::where('City', 'LIKE', '%' . trim($cityName) . '%')->first();
            if (!$city) {
                return back()->withErrors(['search_input' => 'City not found']);
            }
            $cityCode = $city->CityId;
            
            list($checkin, $checkout) = explode(' - ', $daterange);
            $checkinDate = \DateTime::createFromFormat('m/d/Y', $checkin);
            $checkoutDate = \DateTime::createFromFormat('m/d/Y', $checkout);
            $nights = $checkoutDate->diff($checkinDate)->format('%a');
            $roomsXML = '';
            for ($i = 0; $i < count($adults); $i++) {
                $roomsXML .= '<Room Adults="' . $adults[$i] . '" RoomCount="1" ChildCount="' . ($children[$i] ?? 0) . '">';
                for ($j = 0; $j < ($children[$i] ?? 0); $j++) {
                    $roomsXML .= '<ChildAge>' . rand(2, 10) . '</ChildAge>';
                }
                $roomsXML .= '</Room>';
            }
            // dd($cityCode);
            $arrivalDate = $checkinDate->format('Y-m-d');
            //FOR VETRIOUS
            $inDate = \DateTime::createFromFormat('m/d/Y', $checkin)->format('Y-m-d');
            $outDate = \DateTime::createFromFormat('m/d/Y', $checkout)->format('Y-m-d');
            // $hotelData = VatriousHotel::where('City', $cityName)->take(99)->get();
            // $hotelData = VatriousHotel::where('City', $cityName)->select('HotelID')->take(99)->get();

            // $hotelData = VatriousHotel::where('City', 'LIKE', '%' . $cityName . '%')
            // ->select('HotelID')
            // ->take(99)
            // ->get();

            $vetrious_destination = DB::table('vetrious_destination')->where('id',$destination_id)->get()->first();
            $IDDestino = $vetrious_destination->IDDestino;
            $IDPais =  $vetrious_destination->IDPais;

            

            $baseCity = trim(preg_replace('/\s*\(.*?\)/', '', $cityName));
    //        $hotelData = VatriousHotel::where(function ($query) use ($baseCity) {
    //     $query->where('City', '=', $baseCity)
    //           ->orWhere('City', 'LIKE', $baseCity . ' (%')  // LONDON (KY)
    //           ->orWhere('City', 'LIKE', $baseCity . ' ')    // LONDON [space]...
    //           ->orWhere('City', 'LIKE', $baseCity);         
    // })
    // ->select('HotelID', 'City')
    // ->take(99)
    // ->get();

            $hotelData = VatriousHotel::where('DestinationID', $IDDestino)
            ->select('HotelID')
            ->take(99)
            ->get();
            


            
//     $cityList = VatriousHotel::where('City', 'LIKE', '%' . $cityName . '%')
//     ->pluck('City') // Get only the City column
//     ->take(99)
//     ->toArray();

// dd($cityList);

            $hotelIDs = $hotelData->pluck('HotelID')->implode('/');
            $data['adults'] = json_encode($request->get('adults'));
            $data['children'] = json_encode($request->get('children'));
            $adultsArray = $request->get('adults', []); // Get the 'adults' array from the request
            // dd($hotelData);
            // Sum all the values in the adults array
            $totalAdults = array_sum($adultsArray);
            // Get the children details
            $childrenArray = $request->get('children', []);
            $totalChildren = array_sum($childrenArray);

// dd($cityName,$hotelData);
// dd($hotelIDs,$inDate,$outDate,$rooms,$totalAdults,$totalChildren);
            
            // Create the XML request string
// Replace the cURL section with this updated version
$URL = 'https://testxmlservices.veturis.com/xmlWebServices.php';
$ch = curl_init($URL);

// Create properly formatted XML request
$xmlRQ = sprintf('<?xml version="1.0" encoding="UTF-8"?>
<SearchAvailabilityRQ version="2.0" language="ENG">
    <Request>
        <HotelList>%s</HotelList>
        <Check_in_date>%s</Check_in_date>
        <Check_out_date>%s</Check_out_date>
        <HotelInformation>Y</HotelInformation>
        <Occupancy>
            <Rooms>%d</Rooms>
            <Adults>%d</Adults>
            <Children>%d</Children>
        </Occupancy>
    </Request>
</SearchAvailabilityRQ>', 
    $hotelIDs, 
    $inDate, 
    $outDate, 
    $rooms, 
    $totalAdults, 
    $totalChildren
);

// Format post data
$postData = [
    'xmlRQ' => $xmlRQ,
    'user' => 'TestVeturisXML',
    'password' => 'xmltestveturis',
    'agencyUser' => 'XMLtestEuropeExpress',
    'agencyPassword' => 'i0pYr6xG'
];

// Set cURL options
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $postData, // Send as array, not http_build_query
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 300,
    CURLOPT_HTTPHEADER => [
        'Content-Type: multipart/form-data',
        'Accept: application/xml',
        'User-Agent: TravelAPI/1.0',
    ],
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_VERBOSE => true
]);

// Enable verbose debugging
$verbose = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_STDERR, $verbose);

// Execute request
$output = curl_exec($ch);

// Get response info
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

// Log the actual request being sent
// rewind($verbose);
// $verboseLog = stream_get_contents($verbose);
// Log::debug('Request Details:', [
//     'url' => $URL,
//     'post_data' => $postData,
//     'headers' => curl_getinfo($ch, CURLINFO_HEADER_OUT),
//     'verbose_log' => $verboseLog
// ]);

rewind($verbose);
$verboseLog = stream_get_contents($verbose);

$logData = [
    'url' => $URL,
    'post_data' => $postData,
    'headers' => curl_getinfo($ch, CURLINFO_HEADER_OUT),
    'verbose_log' => $verboseLog,
];

// Convert to JSON
$jsonLog = json_encode($logData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

// Send JSON to log
Log::debug('Request DetailsHaiDer (JSON): ' . $jsonLog);



// Check for cURL errors
if (curl_errno($ch)) {
    Log::error('cURL Error:', [
        'error' => curl_error($ch),
        'error_no' => curl_errno($ch)
    ]);
    curl_close($ch);
    return back()->withErrors(['error' => 'Connection error occurred. Please try again later.']);
}

// curl_close($ch);
// fclose($verbose);

// // Log response
// Log::debug('API Response:', [
//     'status_code' => $httpCode,
//     'content_type' => $contentType,
//     'response' => $output
// ]);

curl_close($ch);
fclose($verbose);

// Try to convert XML response to array
libxml_use_internal_errors(true); // suppress XML parsing warnings
$xml = simplexml_load_string($output);

if ($xml !== false) {
    // Convert XML to array
    $responseData = json_decode(json_encode($xml), true);
} else {
    // Fallback to raw response
    $responseData = ['raw_response' => $output];
}

$responseLog = [
    'status_code' => $httpCode,
    'content_type' => $contentType,
    'response' => $responseData,
];

// Convert everything to JSON
$jsonResponseLog = json_encode($responseLog, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

//     dd($jsonResponseLog,$responseLog['response']);
    
// dd($jsonResponseLog,'HaiDerrrrr');


// Log it
Log::debug('API Response (Parsed XML to JSON): ' . $jsonResponseLog);


// Continue with the rest of your processing...
            // Process the response
            $data['hotels_array'] = $responseLog['response'] ?? null;
            $data['obj'] =  @$data['hotels_array']['Response']['obj'];
            $data['SessionID'] =  @$data['hotels_array']['Response']['SessionID'];
            //  dd($data['hotels_array']['Response']['Hotels']['Hotel']);
            // dd($data['hotels_array']);
            if (isset($data['hotels_array']['Response']['Hotels']['Hotel'])) {
                foreach ($data['hotels_array']['Response']['Hotels']['Hotel'] as $hotel) {
                    
                    $hotelID =  $hotel['HotelDetails']['ID'];
                    $hotelName = $hotel['HotelDetails']['Name'];
                    $hotelNameOriginal = $hotel['HotelDetails']['NameOriginal'];
                    $Category = $hotel['HotelDetails']['Category']['Name'];
                    $CategoryID = $hotel['HotelDetails']['Category']['ID'];
                    $City =  $hotel['HotelDetails']['City'];
                    $Latitud =  $hotel['HotelDetails']['Latitud'];
                    $Longitud =  $hotel['HotelDetails']['Longitud'];
                    $Photo =  $hotel['HotelDetails']['Photo']['URL'];
                    $Width =  $hotel['HotelDetails']['Photo']['Width'];
                    $Height =  $hotel['HotelDetails']['Photo']['Height'];
                    $hotel_rooms = [];
                    if (isset($hotel['Accommodations']['Room'])) {
                        foreach ($hotel['Accommodations']['Room'] as $room) {

                            if(isset($room['RoomType'])){

                                $roomTypeID =  $room['RoomType']['ID'];
                                $roomTypeName =  $room['RoomType']['Name'];
                                $numberRooms = (int) $room['RoomType']['NumberRooms'];
                                // dd($room->RoomType->Amenities->Amenity->ID);
                                if (isset($room['RoomType']['Amenities']['Amenity'])) {
                                    
                                    if(isset($room['RoomType']['Amenities']['Amenity']['ID'] )){
                                        $amanity_id = (int) $room['RoomType']['Amenities']['Amenity']['ID'];
                                    }else{
                                        $amanity_id = null;  
                                    }

                                    if(isset($room['RoomType']['Amenities']['Amenity']['Name'])){

                                        $amanity_name =  $room['RoomType']['Amenities']['Amenity']['Name'];
                                    }else{
                                        $amanity_name = null;
                                    }

                                } else {
                                    $amanity_id = null;  // or set to a default value, if necessary
                                    $amanity_name = null;  // or set to a default value, if necessary
                                }

                            }else{

                                $roomTypeID = [];
                                $numberRooms = [];

                            }
                            

                            // Extract board and pricing information
                            // if(isset($room['Board'])){
                            //     $currency =  $room['Board'][0]['Currency'];
                            //     $price = (float) $room['Board'][0]['Price'];
                            //     $priceAgency = (float) $room['Board'][0]['PriceAgency'];
                            //     $DATOS =  $room['Board'][0]['DATOS'];
                            //     $directPayment =  $room['Board'][0]['DirectPayment'];
                            //     $refundable =  $room['Board'][0]['Refundable'];
                            //     $Offer =  $room['Board'][0]['Offer'];

                            // }
                            if (isset($room['Board'])) {
                                $raw = $room['Board'];
                                $first = isset($raw[0]) && is_array($raw) ? $raw[0] : $raw;
                            
                                $currency     = $first['Currency']  ?? '';
                                $price        = isset($first['Price']) ? (float) $first['Price'] : 0.0;
                                $priceAgency  = isset($first['PriceAgency']) ? (float) $first['PriceAgency'] : 0.0;
                                $DATOS        = $first['DATOS']     ?? '';
                                $directPayment= $first['DirectPayment'] ?? '';
                                $refundable   = $first['Refundable']    ?? '';
                                $Offer        = $first['Offer']         ?? '';
                            
                            }


                            $hotel_rooms[] = [
                                'roomTypeID' => @$roomTypeID ?? null,
                                'roomTypeName' => @$roomTypeName ?? null,
                                'numberRooms' => @$numberRooms ?? null,
                                'currency' => @$currency ?? null,
                                'price' => @$price ?? null,
                                'priceAgency' => @$priceAgency ?? null,
                                'directPayment' => @$directPayment ?? null,
                                'refundable' => @$refundable ?? null,
                                'DATOS' => @$DATOS ?? null,
                                'Offer' => @$Offer ?? null,
                                'amanity_id' => @$amanity_id ?? null,
                                'amanity_name' => @$amanity_name ?? null,
                            ];
                        }
                    }
                    $data['hotelData'][] = [
                        'hotelID' => $hotelID,
                        'hotelName' => $hotelName,
                        'hotelNameOriginal' => $hotelNameOriginal,
                        'Category' => $Category,
                        'CategoryID' => $CategoryID,
                        'City' => $City,
                        'Latitud' => $Latitud,
                        'Longitud' => $Longitud,
                        'Photo' => $Photo,
                        'Height' => $Height,
                        'Width' => $Width,
                        'hotel_rooms' => $hotel_rooms,
                    ];
                   
                }
            }

        }
    
        // dd($roomsXML);
        $soapRequest = [
            'AgencyId' => '150335',
            'UserName' => 'EETSXMLTEST',
            'PassWord' => 'CSP3WLZ7PD38',
            'SearchText' => $search_input,
            'headers' => [
                'Content-Type' => 'application/soap+xml',
            ],
            'body' => <<<XML
                    <?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                        <soap12:Body>
                            <MakeRequest xmlns="http://www.goglobal.travel/">
                                <requestType>11</requestType>
                                <xmlRequest><![CDATA[
                                    <Root>
                                        <Header>
                                            <Agency>150335</Agency>
                                            <User>EETSXMLTEST</User>
                                            <Password>CSP3WLZ7PD38</Password>
                                            <Operation>HOTEL_SEARCH_REQUEST</Operation>
                                            <OperationType>Request</OperationType>
                                        </Header>
                                        <Main IncludeGeo="false" Currency="{$currency}">
                                            <SortOrder>1</SortOrder>
                                            <FilterPriceMin>0</FilterPriceMin>
                                            <FilterPriceMax>10000</FilterPriceMax>
                                            <MaximumWaitTime>15</MaximumWaitTime>
                                            <MaxResponses>500</MaxResponses>
                                            <FilterRoomBasises>
                                                <FilterRoomBasis>HB</FilterRoomBasis>
                                                <FilterRoomBasis>BB</FilterRoomBasis>
                                                <FilterRoomBasis>RO</FilterRoomBasis>
                                                <FilterRoomBasis>BB2</FilterRoomBasis>
                                                <FilterRoomBasis>CB</FilterRoomBasis>
                                                <FilterRoomBasis>AI</FilterRoomBasis>
                                                <FilterRoomBasis>FB</FilterRoomBasis>
                                                <FilterRoomBasis>BD</FilterRoomBasis>
                                            </FilterRoomBasises>
                                            <CityCode>{$cityCode}</CityCode>
                                            <ArrivalDate>{$arrivalDate}</ArrivalDate>
                                            <Nights>{$nights}</Nights>
                                            <MinStar>1</MinStar>
                                            <MaxStar>11</MaxStar>
                                            <Rooms>
                                                {$roomsXML}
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
            // $client = new Client();
            $client = new Client([
                'timeout' => 600, // Increase timeout to 120 seconds
            ]);
            // dd($soapRequest);
            $response = $client->request('POST', 'https://eets.xml.goglobal.travel/xmlwebservice.asmx', $soapRequest);
            $xmlContent = $response->getBody()->getContents();
            // Log::info('XML Response: ' . $xmlContent);
            // dd($xmlContent);
            if ($response->getStatusCode() === 200) {
                $xmlResponse = XmlToArray::convert($xmlContent);
                // dd($xmlResponse);
                if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                    $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                    $innerXml = simplexml_load_string($xmlResult);
                    // dd($innerXml);
                    if ($innerXml !== false) {
                        if (isset($innerXml->Main->Hotel)) {
                            $hotels = [];
                            foreach ($innerXml->Main->Hotel as $hotel) {
                                foreach ($innerXml->Main->Hotel->GeoCodes as $geo) {
                                    $locat[] = [
                                        'Longitude' => (string) $geo->Longitude,
                                        'Latitude' => (string) $geo->Latitude,
                                    ];
                                }
                                foreach ($innerXml->Main->Hotel->TripAdvisor as $trip) {
                                    $ratting[] = [
                                        'Rating' => (string) $trip->Rating,
                                        'RatingImage' => (string) $trip->RatingImage,
                                        'ReviewCount' => (string) $trip->ReviewCount,
                                        'Reviews' => (string) $trip->Reviews,
                                    ];
                                }
                                $hotels[] = [
                                    'name' => (string) $hotel->HotelName,
                                    'HotelCode' => (string) $hotel->HotelCode,
                                    'Location' => (string) $hotel->Location,
                                    'LocationCode' => (string) $hotel->LocationCode,
                                    'Preferred' => (string) $hotel->Preferred,
                                    'Category' => (string) $hotel->Category,
                                    'RoomType' => (string) $hotel->RoomType,
                                    'CountryId' => (string) $hotel->CountryId,
                                    'CxlDeadline' => $hotel->CxlDeadline,
                                    'RoomBasis' => (string) $hotel->RoomBasis,
                                    'SpecialOffer' => (string) $hotel->SpecialOffer,
                                    'Availability' => (string) $hotel->Availability,
                                    'RoomBasis' => (string) $hotel->RoomBasis,
                                    'TotalPrice' => (string) $hotel->TotalPrice,
                                    'Currency' => (string) $hotel->Currency,
                                    'HotelSearchCode' => (string) $hotel->HotelSearchCode,
                                    'GoBookingCode' => (string) $hotel->GoBookingCode,
                                    'Thumbnail' => (string) $hotel->Thumbnail,
                                    'HotelImage' => (string) $hotel->HotelImage,
                                    'Remark' => (string) $hotel->Remark,
                                    'Rating' => (string) $hotel->TripAdvisor->Rating,
                                    'description' => (string) $hotel->Description ?? '',
                                    'rating' => isset($ratting->Reviews) ? (float) $hotel->TripAdvisor->Rating : '',
                                    'RoomFacilities' => (string) $hotel->RoomFacilities ?? '',
                                ];
                            }
                            // dd($hotels);
                            $requestData = $request->all();
                            $matchedHotels = [];
                            $uniqueHotelNames = [];
                            foreach ($hotels as $hotel) {
                                if (!in_array($hotel['HotelCode'], $uniqueHotelNames)) {
                                    $matchedHotels[] = $hotel;
                                    array_push($uniqueHotelNames, $hotel['HotelCode']);
                                }
                                $hotel['SpecialOffer'] = strip_tags($hotel['SpecialOffer']);
                            }
                            $uniqueHotels = collect($hotels)->unique('HotelCode')->values()->all();
                            $currentPage = LengthAwarePaginator::resolveCurrentPage();
                            $perPage = 20;
                            $currentPageItems = array_slice($uniqueHotels, ($currentPage - 1) * $perPage, $perPage);
                            $hotelsPaginated = new LengthAwarePaginator($currentPageItems, count($uniqueHotels), $perPage, $currentPage, [
                                'path' => url()->current(),
                            ]);
                            $data = [
                                'hotels' => $matchedHotels,
                                'hotel_pagination' => $hotelsPaginated,
                                'hotelData' => @$data['hotelData'],
                                'obj' => $data['obj'],
                                'SessionID' => $data['SessionID'],
                                'hotel_rooms' => @$hotel_rooms,
                                'location' => @$locat,
                                'errorMessage' => null,
                                'req' => $req,
                                'search_input' => $search_input,
                                'rooms' => $rooms,
                                'daterange' => $daterange,
                                'currency' => $currency,
                                'adults' => json_encode($adults),
                                'children' => json_encode($children),
                            ];
                            $data['home'] = Home::get()->first();

                                        $jsonLogData = [
    'matched_hotels' => array_slice($matchedHotels, 0, 5), // log only first 5 for brevity
    'location' => $locat ?? [],
    'session_id' => $data['SessionID'] ?? '',
    'currency' => $currency,
    'adults' => $adults,
    'children' => $children,
    'search_input' => $search_input,
    'rooms' => $rooms,
    'daterange' => $daterange,
];

// Convert to JSON
$logJson = json_encode($jsonLogData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

// Log it
Log::debug('Hotel Search Global JSON Response:', ['response' => $logJson]);
                        
                            return view('search', $data);
                        } else {
                            $errorMessage = 'No hotels found in the response.';
                            return view('search', [
                                'hotels' => [],
                                'adults' => json_encode($adults),
                                'children' => json_encode($children),
                                'search_input' => $search_input,
                                'daterange' => $daterange,
                                'currency' => $currency,
                                'errorMessage' => $errorMessage
                            ]);
                        }
                    } else {
                        $errorMessage = 'Error parsing inner XML from MakeRequestResult.';
                        return view('search', ['hotels' => [], 'errorMessage' => $errorMessage]);
                    }
                } else {
                    $errorMessage = 'Invalid XML response structure.';
                    return view('search', [
                        'hotels' => [],
                        'adults' => json_encode($adults),
                        'children' => json_encode($children),
                        'currency' => json_encode($currency),
                        'errorMessage' => $errorMessage
                    ]);
                }
            } else {
                $errorMessage = 'Error fetching hotels. HTTP status: ' . $response->getStatusCode();
                return view('search', [
                    'hotels' => [],
                    'adults' => json_encode($adults),
                    'children' => json_encode($children),
                    'currency' => json_encode($currency),
                    'errorMessage' => $errorMessage
                ]);
            }





        } catch (RequestException $e) {
           
            $errorMessage = 'Error fetching hotels. Exception: ' . $e->getMessage();
            Log::error('API Request Error: ' . $e->getMessage());
            return view('search', [
                'hotels' => [],
                'adults' => json_encode($adults),
                'children' => json_encode($children),
                'currency' => json_encode($currency),
                'errorMessage' => $errorMessage
            ]);
        }
    }
}
