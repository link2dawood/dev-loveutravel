@extends('layouts.header')
@section('content')
<div class="container my-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h3>Booking Detail</h3>
        </div>
        <div class="card-body">
            <!-- Row 1: Name and Email -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Name</label>
                        <input type="text" class="form-control" value="{{@$booking['first_name']}} {{@$booking['last_name']}}" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="text" class="form-control" value="{{@$booking['email']}}" disabled>
                    </div>
                </div>
            </div>

            <!-- Row 2: Phone and Payment Intent -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Phone</label>
                        <input type="text" class="form-control" value="{{@$booking['phone']}}" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-credit-card"></i> Payment Intent</label>
                        <input type="text" class="form-control" value="{{@$booking['intent_id']}}" disabled>
                    </div>
                </div>
            </div>

            <!-- Row 3: Status and Booking Code -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-info-circle"></i> Status</label>
                        <input type="text" class="form-control" value="{{@$booking['status']}}" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-barcode"></i> Booking Code</label>
                        <input type="text" class="form-control" value="{{@$booking['BookingID']}}" disabled>
                    </div>
                </div>
            </div>

            <!-- Row 4: Security Code and Locator -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-shield-alt"></i> Security Code</label>
                        <input type="text" class="form-control" value="{{@$booking['SecurityCode']}}" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Locator</label>
                        <input type="text" class="form-control" value="{{@$booking['Locator']}}" disabled>
                    </div>
                </div>
            </div>

            <!-- Row 5: Total Price and Arrival Date -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-dollar-sign"></i> Total Price</label>
                        <input type="text" class="form-control" value="{{@$booking['TotalPrice']}}{{@$booking['Currency']}}" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt"></i> Arrival Date</label>
                        <input type="text" class="form-control" value="{{@$booking['ArrivalDate']}}" disabled>
                    </div>
                </div>
            </div>

            <!-- Row 6: Hotel Name and Rooms -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-hotel"></i> Hotel Name</label>
                        <input type="text" class="form-control" value="{{@$booking['hotel_name']}}" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-door-open"></i> Rooms</label>
                        <input type="text" class="form-control" value="{{@$booking['rooms']}}" disabled>
                    </div>
                </div>
            </div>

            <!-- Row 7: Room Type -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-bed"></i> Room Type</label>
                        <input type="text" class="form-control" value="{{@$booking['roomtype']}}" disabled>
                    </div>
                </div>
            </div>

            <!-- Back to Bookings Button -->
            <div class="text-center mt-4">
                <a href="{{ url('admin') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back to Bookings</a>
            </div>
        </div>
    </div>
</div>
@endsection
