<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'zh'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
});






Route::get('/', [App\Http\Controllers\HomeController::class, 'welcome'])->name('welcome');
Route::get('/vetrious', [App\Http\Controllers\HomeController::class, 'test'])->name('test');
Route::get('/about', [App\Http\Controllers\HomeController::class, 'about'])->name('about');
Route::get('/privacy-policy', [App\Http\Controllers\HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms-condition', [App\Http\Controllers\HomeController::class, 'terms'])->name('terms');
Route::get('/faqs', [App\Http\Controllers\HomeController::class, 'faqs'])->name('faqs');
Route::get('/reviews', [App\Http\Controllers\HomeController::class, 'reviews'])->name('reviews');
Route::get('/tours', [App\Http\Controllers\HomeController::class, 'tours'])->name('tours');
Route::get('/stories', [App\Http\Controllers\HomeController::class, 'stories'])->name('stories');
Route::get('/stories-detail/{id}', [App\Http\Controllers\HomeController::class, 'stories_detail'])->name('stories_detail');
Route::get('/tours-detail/{id}', [App\Http\Controllers\HomeController::class, 'tours_detail'])->name('tours_detail');
Route::get('/contact', [App\Http\Controllers\HomeController::class, 'contact'])->name('contact');
Route::post('/contactus', [App\Http\Controllers\ContactController::class, 'contact'])->name('contact');
Route::get('/search', [App\Http\Controllers\HomeController::class, 'search'])->name('search');
Route::get('/search/hotels', [App\Http\Controllers\HomeController::class, 'search'])->name('search');
Route::post('/search/hotels', [App\Http\Controllers\HomeController::class, 'search_hotel'])->name('search_hotel');
Route::get('hotels/filter', [App\Http\Controllers\HomeController::class, 'filterHotels'])->name('filterHotels');
Route::get('/change-currency/{currency}', [App\Http\Controllers\HomeController::class,'changeCurrency']);
Route::match(['get', 'post'], 'search-hotels', [App\Http\Controllers\HotelController::class, 'searchHotels'])->name('search.hotels');


Route::post('/download-csv', [App\Http\Controllers\HomeController::class,'downloadcsv']);
Route::get('/download-csv', [App\Http\Controllers\HomeController::class,'csvtest']);


// Vetrius Test start
Route::get('/import', [App\Http\Controllers\HotelVetriousController::class,'view']);
Route::post('/import', [App\Http\Controllers\HotelVetriousController::class,'import']);
Route::get('/search/vetrius', [App\Http\Controllers\AmenitieController::class, 'search'])->name('search');
Route::post('/search/vetrius', [App\Http\Controllers\AmenitieController::class, 'search_hotel'])->name('search_hotel');
Route::get('/vetrious-detail/{id?}', [App\Http\Controllers\AmenitieController::class, 'detail'])->name('detail');
Route::post('/vetrious-detail/{id?}', [App\Http\Controllers\AmenitieController::class, 'detail'])->name('detail');
Route::get('/booking-vetrious/', [App\Http\Controllers\AmenitieController::class, 'booking'])->name('booking');
Route::post('/booking-vetrious/', [App\Http\Controllers\AmenitieController::class, 'booking'])->name('booking');
Route::post('/paymentintent', [App\Http\Controllers\AmenitieController::class, 'intent'])->name('intent');
Route::post('/bookingdata', [App\Http\Controllers\AmenitieController::class, 'bookingdata'])->name('bookingdata');
// Vetrius Test End

// Route::post('/search/hotels', [App\Http\Controllers\HomeController::class, 'search_hotel'])->name('search_hotel');
Route::get('/hotel-detail/{id?}', [App\Http\Controllers\HomeController::class, 'detail'])->name('detail');
Route::get('/hotel-detail/{id?}', [App\Http\Controllers\HomeController::class, 'detail'])->name('detail');
Route::get('/filter', [App\Http\Controllers\HomeController::class, 'filter'])->name('filter');
Route::get('get_cities', [App\Http\Controllers\HomeController::class, 'get_cities'])->name('get_cities');
Route::get('get_destination', [App\Http\Controllers\BookingController::class, 'get_destination'])->name('get_destination');
Route::get('vetrious_destination', [App\Http\Controllers\BookingController::class, 'vetrious_destination'])->name('vetrious_destination');
Route::get('booking/{id?}', [App\Http\Controllers\BookingController::class, 'valuation'])->name('valuation');
Route::post('booking/{id?}', [App\Http\Controllers\BookingController::class, 'valuation'])->name('valuation');
Route::post('submit-detail/{id?}', [App\Http\Controllers\BookingController::class, 'submitdata'])->name('submitdata');
Route::post('/create-booking/{id}', [App\Http\Controllers\BookingController::class, 'booking'])->name('booking');
Route::get('/create-booking/{id}', [App\Http\Controllers\BookingController::class, 'booking'])->name('booking');
Route::view('thankyou', 'thankyou');
Route::view('sam', 'sam');
Route::get('thankyou-vetrious', [App\Http\Controllers\AmenitieController::class,'thankyou_vetrious'])->name('thankyou_vetrious');
Route::get('/thank-you', [App\Http\Controllers\HomeController::class, 'thankYou'])->name('thankYou');

Route::post('/create/paymentintent', [App\Http\Controllers\BookingController::class, 'intent'])->name('intent');
Route::post('/store/bookingdata', [App\Http\Controllers\BookingController::class, 'bookingdata'])->name('bookingdata');

Route::post('/create/intent', [App\Http\Controllers\HotelController::class, 'createIntent'])->name('createIntent');
Route::post('/store/paymentdata', [App\Http\Controllers\HotelController::class, 'paymentdata'])->name('paymentdata');


Route::get('/hotels', [App\Http\Controllers\HotelController::class, 'hotel'])->name('hotel');
Route::get('/hotels/detail/{id?}', [App\Http\Controllers\HotelController::class, 'hotel_detail'])->name('hotel_detail');
Route::get('hotel-booking/{id?}', [App\Http\Controllers\HotelController::class, 'hotel_booking'])->name('hotel_booking');
Route::post('hotel-booking/{id?}', [App\Http\Controllers\HotelController::class, 'hotel_booking'])->name('hotel_booking');
Route::post('/book', [App\Http\Controllers\HotelController::class, 'hotel_booking'])->name('hotel_booking');
Route::get('/book', [App\Http\Controllers\HotelController::class, 'thankyou'])->name('thankyou');

// Route::get('pay', [App\Http\Controllers\BookingController::class, 'valuation'])->name('valuation');
// Route::view('booking/{id?}', [App\Http\Controllers\HomeController::class, 'booking'])->name('booking');

// routes/web.php
Route::get('/admin/destination/import', [App\Http\Controllers\DestinationController::class, 'import']);
Route::post('/admin/destination/import', [App\Http\Controllers\DestinationController::class, 'import']);
Auth::routes();
Route::get('/admin/home', [App\Http\Controllers\AdminController::class, 'home']);
Route::post('/admin/home', [App\Http\Controllers\AdminController::class, 'home']);
Route::get('/admin/about', [App\Http\Controllers\AdminController::class, 'about']);
Route::post('/admin/about', [App\Http\Controllers\AdminController::class, 'about']);
Route::get('/admin/contact', [App\Http\Controllers\AdminController::class, 'contact']);
Route::post('/admin/contact', [App\Http\Controllers\AdminController::class, 'contact']);
Route::get('/admin/terms', [App\Http\Controllers\AdminController::class, 'terms']);
Route::post('/admin/terms', [App\Http\Controllers\AdminController::class, 'terms']);
Route::get('/admin/privacy', [App\Http\Controllers\AdminController::class, 'privacy']);
Route::post('/admin/privacy', [App\Http\Controllers\AdminController::class, 'privacy']);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::group(['prefix'=>'/admin','middleware'=>'auth'],function(){
    Route::post('/booking_status/{id?}', [App\Http\Controllers\Admin\BookingStatusController::class, 'index']);
    Route::get('/booking_status/{id?}', [App\Http\Controllers\Admin\BookingStatusController::class, 'index']);
    
    Route::get('/detail_booking/{id?}', [App\Http\Controllers\Admin\BookingDetailController::class, 'index']);
    Route::get('/send_voucher/{id?}', [App\Http\Controllers\Admin\VoucherController::class, 'send']);
    Route::get('/cancel_booking/{id?}', [App\Http\Controllers\Admin\CancelBookingController::class, 'index']);
    
    //Vetrious
    Route::get('/booking-detail/{id?}', [App\Http\Controllers\AdminController::class, 'detail']);
    Route::get('/voucher-send/{id?}', [App\Http\Controllers\AdminController::class, 'voucher']);
    Route::post('/booking-cancel/{id?}', [App\Http\Controllers\AmenitieController::class, 'cancel']);
    /*
    Users
    */
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index']);
    Route::get('/bookings', [App\Http\Controllers\AdminController::class, 'bookings']);
    
    Route::get('user', [App\Http\Controllers\Admin\UserController::class, 'index']);
    Route::get('profile', [App\Http\Controllers\Admin\UserController::class, 'profile']);
    Route::post('profile', [App\Http\Controllers\Admin\UserController::class, 'profile']);
    Route::get('user/edit/{id?}', [App\Http\Controllers\Admin\UserController::class, 'edit']);
    Route::post('user/edit/{id?}', [App\Http\Controllers\Admin\UserController::class, 'edit']);
    Route::get('user/create', [App\Http\Controllers\Admin\UserController::class, 'create']);
    Route::post('user/create', [App\Http\Controllers\Admin\UserController::class, 'create']);
    Route::get('user/delete/{id}', [App\Http\Controllers\Admin\UserController::class, 'delete']);
    /*
    Hotels
    */
    Route::get('hotels', [App\Http\Controllers\Admin\HotelsController::class, 'index']);
    Route::get('hotels/edit/{id?}', [App\Http\Controllers\Admin\HotelsController::class, 'edit']);
    Route::post('hotels/edit/{id?}', [App\Http\Controllers\Admin\HotelsController::class, 'edit']);
    Route::get('hotels/create', [App\Http\Controllers\Admin\HotelsController::class, 'create']);
    Route::post('hotels/create', [App\Http\Controllers\Admin\HotelsController::class, 'create']);
    Route::get('hotels/delete/{id}', [App\Http\Controllers\Admin\HotelsController::class, 'delete']);
    /*
    HotelRoom
    */
    Route::get('hotelsRoom', [App\Http\Controllers\Admin\HotelRoomsController::class, 'index']);
    Route::get('hotelsRoom/edit/{id?}', [App\Http\Controllers\Admin\HotelRoomsController::class, 'edit']);
    Route::post('hotelsRoom/edit/{id?}', [App\Http\Controllers\Admin\HotelRoomsController::class, 'edit']);
    Route::get('hotelsRoom/create', [App\Http\Controllers\Admin\HotelRoomsController::class, 'create']);
    Route::post('hotelsRoom/create', [App\Http\Controllers\Admin\HotelRoomsController::class, 'create']);
    Route::get('hotelsRoom/delete/{id}', [App\Http\Controllers\Admin\HotelRoomsController::class, 'delete']);
    /*
    commission
    */
    Route::get('commission', [App\Http\Controllers\Admin\CommissionController::class, 'index']);
    Route::get('commission/edit/{id?}', [App\Http\Controllers\Admin\CommissionController::class, 'edit']);
    Route::post('commission/edit/{id?}', [App\Http\Controllers\Admin\CommissionController::class, 'edit']);
    Route::get('commission/create', [App\Http\Controllers\Admin\CommissionController::class, 'create']);
    Route::post('commission/create', [App\Http\Controllers\Admin\CommissionController::class, 'create']);
    Route::get('commission/delete/{id}', [App\Http\Controllers\Admin\CommissionController::class, 'delete']);

    // Coupon
    Route::get('coupons', [App\Http\Controllers\CouponController::class, 'index']);
    Route::get('coupon/create', [App\Http\Controllers\CouponController::class, 'create']);
    Route::post('coupon/store', [App\Http\Controllers\CouponController::class, 'store']);
    Route::get('coupon/edit/{id}', [App\Http\Controllers\CouponController::class, 'edit']);
    Route::post('coupon/edit/{id}', [App\Http\Controllers\CouponController::class, 'update']);
    Route::get('coupon/delete/{id}', [App\Http\Controllers\CouponController::class, 'delete']);

    Route::post('apply_coupon', [App\Http\Controllers\CouponController::class, 'apply_coupon']);
    
    Route::post('/remove_coupon', function () {
        session()->forget('applied_coupon');
    
        return response()->json([
            'success' => true,
            'message' => 'Coupon removed from session'
        ]);
    });

    Route::post('page/image_store', [App\Http\Controllers\AdminController::class, 'ImageStore']);




    
    /*
    season
    */
    Route::get('season', [App\Http\Controllers\Admin\SeasonController::class, 'index']);
    Route::get('season/edit/{id?}', [App\Http\Controllers\Admin\SeasonController::class, 'edit']);
    Route::post('season/edit/{id?}', [App\Http\Controllers\Admin\SeasonController::class, 'edit']);
    Route::get('season/create', [App\Http\Controllers\Admin\SeasonController::class, 'create']);
    Route::post('season/create', [App\Http\Controllers\Admin\SeasonController::class, 'create']);
    Route::get('season/delete/{id}', [App\Http\Controllers\Admin\SeasonController::class, 'delete']);
    
    /*
    Reviews
    */
    Route::get('reviews', [App\Http\Controllers\ReviewController::class, 'index']);
    Route::get('review/edit/{id?}', [App\Http\Controllers\ReviewController::class, 'edit']);
    Route::post('review/edit/{id?}', [App\Http\Controllers\ReviewController::class, 'edit']);
    Route::get('review/create', [App\Http\Controllers\ReviewController::class, 'create']);
    Route::post('review/create', [App\Http\Controllers\ReviewController::class, 'create']);
    Route::get('review/delete/{id}', [App\Http\Controllers\ReviewController::class, 'delete']);

    //Save Page Image

    /*
    Blogs
    */
    Route::get('stories', [App\Http\Controllers\Admin\BlogController::class, 'index']);
    Route::get('story/edit/{id?}', [App\Http\Controllers\Admin\BlogController::class, 'edit']);
    Route::post('story/edit/{id?}', [App\Http\Controllers\Admin\BlogController::class, 'edit']);
    Route::get('story/create', [App\Http\Controllers\Admin\BlogController::class, 'create']);
    Route::post('story/create', [App\Http\Controllers\Admin\BlogController::class, 'create']);
    Route::get('story/delete/{id}', [App\Http\Controllers\Admin\BlogController::class, 'delete']);
    /*
    Tour
    */
    Route::get('tours', [App\Http\Controllers\TourController::class, 'index']);
    Route::get('tour/edit/{id?}', [App\Http\Controllers\TourController::class, 'edit']);
    Route::post('tour/edit/{id?}', [App\Http\Controllers\TourController::class, 'edit']);
    Route::get('tour/create', [App\Http\Controllers\TourController::class, 'create']);
    Route::post('tour/create', [App\Http\Controllers\TourController::class, 'create']);
    Route::get('tour/delete/{id}', [App\Http\Controllers\TourController::class, 'delete']);
});
