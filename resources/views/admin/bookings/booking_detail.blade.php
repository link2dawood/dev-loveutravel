@extends('layouts.header')
@section('content')
<div class="container">
    <div class="profile-form border p-3">
        <div class="form-row border-bottom">
            <div class="form-group col-md-12">
                <h2>Booking Detail</h2>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="GoBookingCode">Go Booking Code</label>
                <input type="text" class="form-control" placeholder="Name" id="GoBookingCode" name="GoBookingCode" value="{{$GoBookingCode}}" disabled>
            </div>
            <div class="form-group col-md-6">
                <label for="GoReference">Go Reference</label>
                <input type="email" class="form-control" id="GoReference" value="{{$GoReference}}" disabled="">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="ClientBookingCode">Client Booking Code</label>
                <input class="form-control" value="{{$ClientBookingCode}}" disabled="">
            </div>
            <div class="form-group col-md-6">
                <label for="BookingStatus">Booking Status</label>
                <input class="form-control" value="{{$BookingStatus}}" disabled="">
            </div>
            <div class="form-group col-md-6">
                <label for="TotalPrice">Total Price</label>
                <input class="form-control" value="{{$TotalPrice}}{{$Currency}}" disabled="">
            </div>
            <div class="form-group col-md-6">
                <label for="ArrivalDate">Arrival Date</label>
                <input class="form-control" value="{{$ArrivalDate}}" disabled="">
            </div>
            <div class="form-group col-md-6">
                <label for="CancellationDeadline">Cancellation Deadline</label>
                <input class="form-control" value="{{$CancellationDeadline}}" disabled="">
            </div>
			<div class="form-group col-md-6">
                <label for="Nights">Nights</label>
                <input class="form-control" value="{{$Nights}}" disabled="">
            </div>
			<div class="form-group col-md-6">
                <label for="NoAlternativeHotel">No Alternative Hotel</label>
                <input class="form-control" value="{{$NoAlternativeHotel}}" disabled="">
            </div>
			<div class="form-group col-md-6">
                <label for="Leader">Leader</label>
                <input class="form-control" value="{{$Leader}}" disabled="">
            </div>
			<div class="form-group col-md-6">
                <label for="Nationality">Nationality</label>
                <input class="form-control" value="{{$Nationality}}" disabled="">
            </div>
            <div class="form-group col-md-6">
                <label for="HotelName">Hotel Name</label>
                <input class="form-control" value="{{$HotelName}}" disabled="">
            </div>
            <div class="form-group col-md-6">
                <label for="RoomBasis">Room Basis</label>
                <input class="form-control" value="@if($RoomBasis == 'BB')BED AND BREAKFAST @elseif($RoomBasis == 'BB2') BED AND BREAKFAST UP TO 2 @elseif($RoomBasis == 'CB') CONTINENTAL BREAKFAST @elseif($RoomBasis == 'AI') ALL-INCLUSIVE @elseif($RoomBasis == 'FB') FULL-BOARD @elseif($RoomBasis == 'HB') HALF-BOARD @elseif($RoomBasis == 'RO') ROOM ONLY @elseif($RoomBasis == 'BD')BED AND DINNER @endif" disabled="">
            </div>
                    @foreach ($Rooms->RoomType as $roomType)
                    	@if(!empty($roomType['Type']))
                    	<div class="form-group col-md-6">
                    		<label for="Rooms">Room Type</label>
                            <input class="form-control" value="{{$roomType['Type']}}" disabled="">
                        </div>
                        @endif
                        <div class="form-group col-md-6">
                    		<label for="Rooms">Adults</label>
                            <input class="form-control" value="{{ $roomType['Adults'] }}" disabled="">
                        </div>
                            @foreach ($roomType->Room as $room)
                            <div class="form-group col-md-6">
                                <label for="Rooms">Room ID</label>
                                <input class="form-control" value="{{ $room['RoomID'] }}" disabled="">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="Rooms">Category</label>
                                <input class="form-control" value="{{ $room['Category'] }}" disabled="">
                            </div>
                                <div class="card-body">
                         			<div class="table-responsive">
	                            	 <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
	                                    <thead>
	                                        <tr>
	                                            <th>#</th>
	                                            <th>Title</th>
	                                            <th>First Name</th>
	                                            <th>Last</th>
	                                        </tr>
	                                    </thead>
	                                    <tbody>
	                                    @foreach ($room->PersonName as $person)
	                                        <tr class="list_">
	                                            <th scope="row">{{ $person['PersonID'] }}</th>
	                                            <td>{{ $person->Title }}</td>
	                                            <td>{{ $person->FirstName }}</td>
	                                            <td>{{ $person->LastName }}</td>
	                                        </tr>
	                                     @endforeach
	                                    </tbody>
                                	</table>
                                </div>
                            </div>
                            @endforeach
                    @endforeach
            </div>
            <div class="form-group col-md-12">
                <label for="Remark">Remark : {{$Remark}}</label>
            </div>
        </div>
    </div>
</div>
@endsection