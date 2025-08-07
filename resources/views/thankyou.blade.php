@extends('layouts.front')
@section('content')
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
                                        class="" style="color:#7469B6";>1270473877</b>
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
                            <h5>Hotel 11</h5>
                            <p style="font-size: 14px;">Plot no 52 I & T Centre Behind Nadra Office G10/4 Islamabad Ground
                                Floor, Markaz, Islamabad, Islamabad Capital, Pakistan, 44100</p>
                        </div>
                        <div class="d-flex">
                            <p>Check-in:</p>
                            <b class="ml-3">Saturday, May 25, 2024</b>
                        </div>
                        <div class="d-flex">
                            <p>Check-out:</p>
                            <b class="ml-3">Friday, June 14, 2024</b>
                        </div>
                        <div class="d-flex">
                            <p>Stay:</p>
                            <b class="ml-3">20 nights, 1 room, 2 adults</b>
                        </div>
                        <div class="d-flex">
                            <p>Max occupancy:</p>
                            <b class="ml-3">2 adults</b>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h6>1 x Deluxe Double Room (2 Adults + 1 Child)</h6>
                        <div class="d-flex">
                            <div>
                                <img style="width: 150px;height: 88px;" src="{{ asset('user/images/375687765.jpg') }}"
                                    alt="">
                            </div>
                            <div class="ml-3">
                                <h5 style="font-size: 14px;">1 room, 2 adults</h5>
                                <h5 style="font-size: 14px;">Max: 2 adults</h5>
                                <h5 style="font-size: 14px;">Breakfast</h5>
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
                            <p style="font-size: 13px;">Original price (1 room x 30 nights)</p>
                            <p style="font-size: 13px;">EUR 115</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Our price </p>
                            <p style="font-size: 13px;">EUR 115</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Instant discount </p>
                            <p style="font-size: 13px;">EUR 115</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p style="font-size: 13px;">Room price (1 room x 3 nights)</p>
                            <p style="font-size: 13px;">EUR 111</p>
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
                                <p style="font-size: 14px;"><b>EUR 111</b></p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
