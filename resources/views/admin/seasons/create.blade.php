@extends('layouts.header')
@section('content')
<style> 
    .form{
      border-radius: 10px;
      box-shadow:  20px 20px 60px #bebebe,
             -20px -20px 60px #ffffff;
    }
</style>  
<div class="container">
  <form method="post" action="{{$action}}" class="form border p-5" enctype="multipart/form-data" data-action="make_ajax_file" data-action-after="reload">
    @csrf
    <div class="form-row">
      <div class="form-group col-md-12">
        <h2>Create New Season</h2>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="name">Name</label>
        <div class="input-group">
        <input type="text" class="form-control" placeholder="Name" id="name" name="name" required="">
      </div>
      </div>
      <div class="form-group col-md-6">
        <label for="price">Price (EUR)</label>
        <div class="input-group">
        <input type="number" class="form-control" placeholder="0" id="price" name="price" required="">
      </div>
      </div>
      <div class="form-group col-md-12">
        <label for="room">Room</label>
        <div class="input-group">
         <select name="room_id" id="room_id" class="form-control" required="">
            <option>Select Room</option>
            {{-- @foreach($row as $val)
                <optgroup label="{{ $val['HotelName'] }}">
                    @foreach($rooms as $room)
                        @if($room['hotel_id'] == $val['id'])
                            <option value="{{ $room['id'] }}">{{ $room['Name'] }}</option>
                        @endif
                    @endforeach
                </optgroup>
            @endforeach --}}
            @foreach($rooms as $room)
              @php
                  // Find the corresponding hotel for the room
                  $hotel = $row->firstWhere('id', $room['Hotel_id']);
              @endphp
              <option value="{{ $room['id'] }}">{{ $room['Name'] }} - {{ @$hotel['HotelName'] }}</option>
          @endforeach
        </select>

        {{-- <input type="text" class="form-control" placeholder="room" id="room" name="room_id"> --}}
      </div>
      </div>
      <div class="form-group col-md-6">
        <label for="start_date">Start Date</label>
        <div class="input-group">
        <input type="date" class="form-control" placeholder="start_date" id="start_date" name="start_date" required="">
      </div>
      </div>
      <div class="form-group col-md-6">
        <label for="end_date">End Date</label>
        <div class="input-group">
        <input type="date" class="form-control" placeholder="end_date" id="end_date" name="end_date" required="">
      </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Create</button>
  </form>
</div>
@endsection