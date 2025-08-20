<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotels;
use App\Models\HotelRooms;
use App\Models\Season;
use App\Models\Home;

use App\Models\Booking;
use App\Models\Coupon;
use App\Services\AirwallexService;
use GuzzleHttp\Client;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
class HotelController extends Controller
{
    protected $airwallexService;

    public function __construct(AirwallexService $airwallexService)
    {
        $this->airwallexService = $airwallexService;
    }
    // private $stripeSecretKey = 'sk_test_51OISrCDixQVrLQrU53DjkUJ3f1uNzxKhjHCjtZQgSyeG5WJFSRErJy9mNaohhePU2NyVykDn31NLZw4jAZdGtGPx00Vp8Zcd1k';
    function hotel(Request $request) {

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
                        'currency' => 'EUR',
                        'exchange_rate' => 1
                    ]);
                }
            }
    
            // Continue your logic here...
    
        } catch (\Exception $e) {
            // Handle the error (e.g., log it or return a fallback)
            \Log::error("Exchange rate API error: " . $e->getMessage());
        }
        
        $data['active_module'] = 'hotels';
      
        if($request->search_input){
            $data['hotels'] = Hotels::where('HotelName', 'like', '%' . $request->search_input . '%')->get();
        }else{
            $data['hotels'] = Hotels::get();
        }
   
        return view('hotel', $data);
    }
    function hotel_detail(Request $request, $id){
        $data['hotels'] = Hotels::where('id', $id)->first();
        $data['Hotelrooms'] = HotelRooms::where('Hotel_id', $id)->get();
        $data['seasons'] = Season::whereIn('room_id', $data['Hotelrooms']->pluck('id'))->get()->keyBy('room_id');
        $data['home'] = Home::get()->first();
        return view('hotel-detail', $data);
    }
 
    public function searchHotels(Request $request)
    {
        $searchTerm = $request->input('search_input');
        $hotels = Hotels::where(function ($query) use ($searchTerm) {
            $query->where('HotelName', 'LIKE', "%{$searchTerm}%")
                ->orWhere('Location', 'LIKE', "%{$searchTerm}%")
                ->orWhere('LocationCode', 'LIKE', "%{$searchTerm}%");
        })->get();
        return response()->json(['hotels' => $hotels]);
    }


    public function thankyou(Request $request){
        // dd($request);
        $TotalPrice = $request->get('price');
        $rooms = $request->get('rooms');
        $currency = $request->get('currency');
        $paymentIntentId = $request->query('payment_intent');
        if ($paymentIntentId) {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $stripe = new StripeClient(env('STRIPE_SECRET'));

            try {
                $paymentIntent = $stripe->paymentIntents->retrieve($paymentIntentId);
                if ($paymentIntent->status === 'succeeded') {
                    $booking = [
                        'payment_intent_id' => $paymentIntentId,
                        'status' => 'confirmed',
                        'TotalPrice' => $TotalPrice,
                        'rooms' => $rooms,
                        'Currency' => $currency,

                    ];
                    $data['Booking'] = Booking::create($booking);
                    $response = [
                        'flag' => true,
                        'msg' => 'Booking is added successfully.',
                        'action' => 'reload',
                    ];
                    return redirect(url('/thank-you'));
                }
            } catch (ApiErrorException $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }

    public function hotel_booking(Request $request) {
    // Get the data from the request
        $data['req'] = $request->all();
        $price = $request->input('price');
        $rooms = $request->input('rooms');
        $nights = $request->input('nights');
        $guests = $request->input('guests');
        $hotel_name = $request->input('hotel_name');
        $type = $request->input('type');
        $id = $request->input('id');
        $address = $request->input('address');
        $currency = $request->input('currency');
        $searchcode = $request->input('searchcode');
    
        if ($request->isMethod('POST')) {
        // dd($request);
            $stripeSecret = env('STRIPE_SECRET');
            Stripe::setApiKey($stripeSecret);
            $stripe = new StripeClient($stripeSecret);

        // Convert price to integer (in cents)
            $amount = intval($price * 100);

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => 100 * 100,
                'currency' => 'usd',
            ]);
            try {
                $paymentIntent = $stripe->paymentIntents->create([
                    'amount' => 100 * 100,
                    'currency' => 'usd',
                    'payment_method_types' => ['card'],
                ]);

                $output = [
                    'clientSecret' => $paymentIntent->client_secret,
                ];

                return response()->json($output);
            } catch (ApiErrorException $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

    // Handle the payment response
        return view('hotel-booking', $data);
    }


// public function handlePayment(Request $request)
// {
//     $amount = $request->input('price');
//     $currency = $request->input('currency');

//     try {
//         // Create the payment intent with Airwallex
//         $paymentIntent = $this->createPaymentIntent($request);

//         if ($paymentIntent['status'] == 'succeeded') {
//             // Handle successful payment
//             return view('hotel-booking')->with('success', 'Payment successful!');
//         } else {
//             // Handle payment failure
//             return view('hotel-booking')->withErrors(['error' => 'Payment failed.']);
//         }
//     } catch (\Exception $e) {
//         // Handle errors during payment intent creation
//         return view('hotel-booking')->withErrors(['error' => $e->getMessage()]);
//     }
// }

// public function createPaymentIntent(Request $request)
// {
//     $response = Http::withHeaders([
//         'Authorization' => 'Bearer 978ed57057427e43d513acd541a09a4fc721cf4548ed4aec4d22c6755a43bb730072299c7c96a4512022efc8452f414f',
//     ])->post('https://api-demo.airwallex.com/api/v1/pa/payment_intents/create', [
//         'amount' => $request->input('amount') * 100, // Convert to cents
//         'currency' => $request->input('currency'),
//         'merchant_order_id' => uniqid(), // Unique order ID
//         'return_url' => url('payment/result'), // Your return URL
//     ]);

//     if ($response->failed()) {
//         return response()->json(['error' => 'Failed to create PaymentIntent'], 500);
//     }

//     return $response->json(); // Return the JSON response from Airwallex
// }
    public function createIntent(Request $request)
    {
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
    public function paymentdata(Request $request){
     
        if ($request->isMethod('POST')) {
            $data['req'] = $request->all();
            // dd($data);
            $intent_id = $request->get('intent_id');
            $currency = $request->get('currency');
            $amount = $request->get('amount');
            $status = $request->get('status');
            $nights = $request->get('nights');
            $rooms = $request->get('rooms');
            $price = $request->get('price');
            $hotel_name = $request->get('hotel_name');
            $first_name = $request->get('first_name');
            $last_name = $request->get('last_name');
            $email = $request->get('email');
            $phone = $request->get('phone');
            $country = $request->get('country');
            $final_amount =$request->get('final_amount');
            Booking::create([
                'intent_id' => $intent_id,
                'currency' => $currency,
                'amount' => $amount,
                'status' => $status,
                'country' => $country,
                'phone' => $phone,
                'email' => $email,
                'last_name' => $last_name,
                'first_name' => $first_name,
                'hotel_name' => $hotel_name,
                'TotalPrice' => $price,
                'rooms' => $rooms,
                'nights' => $nights,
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
            return view('thank-you', $data);
        }
    }

}
