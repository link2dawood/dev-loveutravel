@extends('layouts.header')
@section('content')
<style>
.card{
    box-shadow:  20px 20px 60px #bebebe, -20px -20px 60px #ffffff;
}
</style>
<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between">
                <h4 class="font-weight-bold text-primary d-flex justify-content-between">Bookings</h4>
                <div class="card-actions card-toolbar d-flex justify-content-between">
                </div>
            </div>
            <div class="card-body">
                <!-- Tab navigation -->
                <ul class="nav nav-tabs" id="bookingsTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="current-bookings-tab" data-toggle="tab" href="#current-bookings" role="tab" aria-controls="current-bookings" aria-selected="true"> Go Global Bookings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="hotel-bookings-tab" data-toggle="tab" href="#hotel-bookings" role="tab" aria-controls="hotel-bookings" aria-selected="false">Vetrius Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="hotel-bookings-tab" data-toggle="tab" href="#onbookings" role="tab" aria-controls="hotel-bookings" aria-selected="false">User Booking</a>
                    </li>
                </ul>
                <div class="tab-content" id="bookingsTabContent">
                    <!-- Current Bookings Tab -->
                    <div class="tab-pane fade show active" id="current-bookings" role="tabpanel" aria-labelledby="current-bookings-tab">
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-vcenter table-mobile-md card-table" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Booking No</th>
                                        <th>Reference No</th>
                                        <th>Booking Status</th>
                                        <th>Cancellation Deadline</th>
                                        <th>Client Booking Code</th>
                                        <th>Total Price</th>
                                        <th>Nights</th>
                                        <th>Booking Date</th>
                                        @if(\Auth::user()->role==1)
                                        <th class="w-1">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($booking) && sizeof($booking)>0)
                                    @foreach($booking as $key => $val)
                                    <tr class="list_{{$val[@$module['db_key']]}}">
                                        <th scope="row">{{ ( @$currentPage - 1 ) * @$perPage + @$key + 1 }}</th>
                                        <td>{{$val['first_name']}} {{$val['last_name']}}</td>
                                        <td>{{$val['GoBookingCode']}}</td>
                                        <td>{{$val['GoReference']}}</td>
                                        <td>
                                            @if($val['BookingStatus'] == 'RQ') Requested
                                            @elseif($val['BookingStatus'] == 'C') Confirmed
                                            @elseif($val['BookingStatus'] == 'RX') Req. Cancellation
                                            @elseif($val['BookingStatus'] == 'X') Cancelled
                                            @elseif($val['BookingStatus'] == 'RJ') Rejected
                                            @elseif($val['BookingStatus'] == 'VCH') Voucher Issued
                                            @elseif($val['BookingStatus'] == 'VRQ') Voucher Req.
                                            @endif
                                        </td>
                                        <td>{{$val['CancellationDeadline']}}</td>
                                        <td>{{$val['ClientBookingCode']}}</td>
                                        <td>{{$val['Currency']}}({{$val['TotalPrice']}})</td>
                                        <td>{{$val['Nights']}}</td>
                                        <td>{{$val['created_at']}}</td>
                                        @if(\Auth::user()->role==1)
                                        <td>
                                            <div class="btn-group dropleft">
                                                <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    {{-- <a class="dropdown-item" href="#data_modal" data-toggle="modal" data-url="{{url('/admin/booking_status/'. $val['GoBookingCode'])}}" data-action="data_modal">Booking Status</a> --}}
                                                    <a class="dropdown-item" href="{{url('/admin/detail_booking/'. $val['GoBookingCode'])}}">Detail Booking</a>
                                                    <a class="dropdown-item" href="{{url('/admin/send_voucher/'. $val['GoBookingCode'])}}">Send Voucher</a>
                                                    <a class="dropdown-item cancel-booking" href="#" data-url="{{url('/admin/cancel_booking/'. $val['GoBookingCode'])}}">Cancel Booking</a>
                                                </div>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                    {{-- Cancel Booking Confirmation Modal --}}
                                    <div class="modal fade" id="cancelBookingModal" tabindex="-1" role="dialog" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="cancelBookingModalLabel">Confirm Cancellation</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to cancel this booking? <br>
                                                    <b>Note: </b>  If you fail to check-in for this reservation, or if you cancel or change this reservation after CXL DEADLINE, you may incur penalty charges at the discretion of the hotel of up to 100% of the booking value, unless otherwise stated.
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                                    <button type="button" class="btn btn-danger" id="confirmCancelBooking">Yes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- On Hotel Booking Tab -->
                    <div class="tab-pane fade" id="hotel-bookings" role="tabpanel" aria-labelledby="hotel-bookings-tab">
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-vcenter table-mobile-md card-table" id="hotelDataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Booking No</th>
                                        <th>Email</th>
                                        <th>Hotel</th>
                                        <th>Rooms</th>
                                        <th>Total Price</th>
                                        {{-- <th>Nights</th> --}}
                                        <th>Booking Date</th>
                                        @if(\Auth::user()->role==1)
                                        <th class="w-1">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($onbooking) && sizeof($onbooking)>0)
                                    @foreach($onbooking as $key => $val)
                                    {{-- @dd($val) --}}
                                    <tr class="list_{{$val[@$module['db_key']]}}">
                                        <th scope="row">{{ ( @$currentPage - 1 ) * @$perPage + @$key + 1 }}</th>
                                        <td>{{$val['first_name']}} {{$val['last_name']}}</td>
                                        <td>{{$val['BookingID']}}</td>
                                        <td>{{$val['email']}}</td>
                                        <td>{{$val['hotel_name']}}</td>
                                        <td>{{$val['rooms']}}</td>
                                        <td>{{$val['Currency']}}({{$val['TotalPrice']}})</td>
                                        {{-- <td>{{$val['Nights']}}</td> --}}
                                        <td>{{$val['created_at']}}</td>
                                        @if(\Auth::user()->role==1)
                                        <td>
                                            <div class="btn-group dropleft">
                                                <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    {{-- <a class="dropdown-item" href="#data_modal" data-toggle="modal" data-url="{{url('/admin/booking_status/'. $val['GoBookingCode'])}}" data-action="data_modal">Booking Status</a> --}}
                                                    <a class="dropdown-item" href="{{url('/admin/booking-detail/'. $val['id'])}}">Detail Booking</a>
                                                    <a class="dropdown-item" href="{{url('/admin/voucher-send/'. $val['id'])}}">Send Voucher</a>
                                                    <form action="{{url('/admin/booking-cancel/'. $val['GoBookingCode'])}}" method="post" id="cancelform">
                                                        @csrf
                                                        <input type="hidden" name="BookingID" value="{{$val['BookingID']}}">
                                                        <input type="hidden" name="Seg" value="{{$val['SecurityCode']}}">
                                                        <a class="dropdown-item cancel-booking" type="submit">Cancel Booking</a>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                    <!-- Cancel Booking Confirmation Modal -->
                                    <!-- Modal HTML remains the same -->
                                    <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="cancelBookingModalLabel">Confirm Cancellation</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to cancel this booking? <br>
                                                    <b>Note: </b> If you fail to check-in for this reservation, or if you cancel or change this reservation after CXL DEADLINE, you may incur penalty charges at the discretion of the hotel of up to 100% of the booking value, unless otherwise stated.
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                                    <button type="button" class="btn btn-danger" id="confirmCancelBooking">Yes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="onbookings" role="tabpanel" aria-labelledby="hotel-bookings-tab">
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-vcenter table-mobile-md card-table" id="hotelDataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Hotel</th>
                                        <th>Rooms</th>
                                        <th>Room-Type</th>
                                        <th>Total Price</th>
                                        <th>Booking Date</th>
                                        @if(\Auth::user()->role==1)
                                        <th class="w-1">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($hotelbooking) && sizeof($hotelbooking)>0)
                                    @foreach($hotelbooking as $key => $val)
                                    {{-- @dd($val) --}}
                                    <tr class="list_{{$val[@$module['db_key']]}}">
                                        <th scope="row">{{ ( @$currentPage - 1 ) * @$perPage + @$key + 1 }}</th>
                                        <td>{{$val['first_name']}} {{$val['last_name']}}</td>
                                        <td>{{$val['email']}}</td>
                                        <td>{{$val['hotel_name']}}</td>
                                        <td>{{$val['rooms']}}</td>
                                        <td>{{$val['roomtype']}}</td>
                                        <td>{{$val['Currency']}}({{$val['TotalPrice']}})</td>
                                        <td>{{$val['created_at']}}</td>
                                        @if(\Auth::user()->role==1)
                                        <td>
                                            <div class="btn-group dropleft">
                                                <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    {{-- <a class="dropdown-item" href="#data_modal" data-toggle="modal" data-url="{{url('/admin/booking_status/'. $val['GoBookingCode'])}}" data-action="data_modal">Booking Status</a> --}}
                                                    <a class="dropdown-item" href="{{url('/admin/booking-detail/'. $val['id'])}}">Detail Booking</a>
                                                    <a class="dropdown-item" href="{{url('/admin/voucher-send/'. $val['id'])}}">Send Voucher</a>
                                                    <form action="{{url('/admin/booking-cancel/'. $val['GoBookingCode'])}}" method="post" id="cancelform">
                                                        @csrf
                                                        <input type="hidden" name="BookingID" value="{{$val['BookingID']}}">
                                                        <input type="hidden" name="Seg" value="{{$val['SecurityCode']}}">
                                                        <a class="dropdown-item cancel-booking" type="submit">Cancel Booking</a>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                    <!-- Cancel Booking Confirmation Modal -->
                                    <!-- Modal HTML remains the same -->
                                    <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="cancelBookingModalLabel">Confirm Cancellation</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to cancel this booking? <br>
                                                    <b>Note: </b> If you fail to check-in for this reservation, or if you cancel or change this reservation after CXL DEADLINE, you may incur penalty charges at the discretion of the hotel of up to 100% of the booking value, unless otherwise stated.
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                                    <button type="button" class="btn btn-danger" id="confirmCancelBooking">Yes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection

@section('script')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {
        @if(session()->has('error'))
        toastr.error("{{ session('error') }}", "Failed!");
        @endif

        @if(session()->has('success'))
        toastr.success("{{ session('success') }}", "Success!");
        @endif

        @if (!empty($flag))
        toastr.error("{{ $msg }}", "Failed!");
        @endif

        var cancelUrl = '';

        $(document).on('click', '.cancel-booking', function(event) {
            event.preventDefault();
            cancelUrl = $(this).data('url');
            $('#cancelBookingModal').modal('show');
        });

        $('#confirmCancelBooking').on('click', function() {
            window.location.href = cancelUrl;
        });



        // Handle click on "Cancel Booking" button
        $(".cancel-booking").on("click", function(e) {
            e.preventDefault();
            $("#cancelModal").modal('show'); // Show the confirmation modal
        });

        var form = $("#cancelform");
        // Handle click on "Yes" button in the modal
        $("#cancelModal").on("click", function() {
            form.submit(); // Submit the form
        });


    });
</script>
@endsection
