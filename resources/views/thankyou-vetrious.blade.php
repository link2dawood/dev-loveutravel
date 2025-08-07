@extends('layouts.front')
@section('content')
    @php
    // Get intent_id from the request
    $intent = @@$req['intent_id'];

    // Fetch the booking record where the intent_id matches
    $booking = \App\Models\Booking::where('intent_id', $intent)->first();

    // Check if the booking record exists and retrieve the BookingID
    if ($booking) {
        $bookingID = $booking->BookingID;
    } else {
        $bookingID = 'No booking found for this intent_id';
    }
@endphp
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5>Thank you. Your booking is now complete!</h5>
                        <div class="">
                            <div class="d-flex">
                                <div><i style="color: #7469B6;" class="fa-solid fa-check"></i></div>
                                <div class="ml-2" style="font-size: 13px;">You chose to pay the property directly. We will not charge your credit card.</div>
                            </div>
                            <div class="d-flex mt-1">
                                <div><i style="color: #7469B6;" class="fa-solid fa-check"></i></div>
                                <div class="ml-2" style="font-size: 13px;">In the next 10 minutes you’ll receive an email containing your booking details and Hotel voucher/s.</div>
                            </div>
                            <div class="d-flex mt-1">
                                <div><i style="color: #7469B6;" class="fa-solid fa-check"></i></div>
                                <div class="ml-2" style="font-size: 13px;">In the next 10 minutes you’ll receive an email containing your booking details and Hotel voucher/s.</div>
                            </div>
                            <div class="d-flex mt-1">
                                <div><i style="color: #7469B6;" class="fa-solid fa-check"></i></div>
                                <div class="ml-2" style="font-size: 13px;">Your Booking ID is <b
                                        class="" style="color:#7469B6";>{{@$bookingID}}</b>
                                </div>
                            </div>
                            <div class="d-flex mt-1">
                                <div><i style="color: #7469B6;" class="fa-solid fa-check"></i></div>
                                <div class="ml-2" style="font-size: 13px;">In the next 10 minutes you will receive a
                                    booking confirmation with booking details in your inbox.
                                </div>
                            </div>
                            <div class="d-flex mt-1">
                                <div><i style="color: #7469B6;" class="fa-solid fa-check"></i></div>
                                <div class="ml-2" style="font-size: 13px;">Please present this confirmation at check-in.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Hotel information</h5>
                    </div>
                    <div class="card-body">
                        <div>
                            <h5>{{@$req['hotel_name']}}</h5>
                            <p style="font-size: 14px;">{{@$req['address']}}</p>
                        </div>
                        <div class="d-flex">
                            <p>Dates:</p>
                            <b class="ml-3">{{@$req['date']}}</b>
                        </div>
                        <div class="d-flex">
                            <p>Stay:</p>
                            <b class="ml-3">{{@$req['rooms']}} room, {{@$req['adults']}} adults</b>
                        </div>
                        <div class="d-flex">
                            <p>Max occupancy:</p>
                            <b class="ml-3">{{@$req['adults']}} adults</b>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h6>{{@$req['rooms']}} x {{@$req['roomtype']}} Room ({{@$req['adults']}} Adults )</h6>
                        <div class="d-flex">
                            <div>
                                <img style="width: 150px;height: 88px;" src="{{ asset('user/images/375687765.jpg') }}"
                                    alt="">
                            </div>
                            <div class="ml-3">
                                <h5 style="font-size: 14px;">{{@$req['rooms']}} room, {{@$req['adults']}} adults</h5>
                                <h5 style="font-size: 14px;">Max: {{@$req['adults']}} adults</h5>
                                <h5 style="font-size: 14px;">Parking</h5>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <h6>Tax receipt available for this booking</h6>
                            <h6>Domestic rate</h6>
                        </div>
                    </div>
                </div>
                <div class="card mt-3">

                    <div class="card-body">
                        <p class="badge badge-danger">3% OFF TODAY</p>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Original price ({{@$req['rooms']}} room )</p>
                            <p style="font-size: 13px;">{{@$req['currency']}} {{@$req['price']}}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Our price </p>
                            <p style="font-size: 13px;">{{@$req['currency']}} {{@$req['price']}}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Instant discount </p>
                            <p style="font-size: 13px;">{{@$req['currency']}} {{@$req['price']}}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Room price ({{@$req['rooms']}} room )</p>
                            <p style="font-size: 13px;">{{@$req['currency']}} {{@$req['price']}}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Booking fees</p>
                            <p style="font-size: 13px;">Free</p>
                        </div>
                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p style="font-size: 14px;"><b>Price</b></p>
                            </div>
                            <div>
                                <p style="font-size: 14px;"><b>{{@$req['currency']}} {{@$req['price']}}</b></p>
                            </div>
                        </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
