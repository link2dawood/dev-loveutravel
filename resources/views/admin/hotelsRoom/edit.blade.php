@extends('layouts.header')
@section('content')
    <style>
        .form {
            border-radius: 10px;
            box-shadow: 20px 20px 60px #bebebe,
                -20px -20px 60px #ffffff;
        }
    </style>
    <div class="container">
        <form method="post" action="{{ $action }}" class="form border p-5" enctype="multipart/form-data"
            data-action="make_ajax_file" data-action-after="reload">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-12">
                    <h2>Edit Room</h2>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="profile">Room Name</label>
                    <input type="text" class="form-control" value="{{ $row['Name'] }}" id="profile" name="Name" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="profile">Location</label>
                    <input type="text" class="form-control" id="profile" value="{{ $row['Location'] }}" name="Location" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="profile">From Date</label>
                    <input type="date" class="form-control" id="profile" name="{{@$row['Fromdate']}}" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="profile">To Date</label>
                    <input type="date" class="form-control" id="profile" value="{{ @$row['Todate']}}" name="Todate" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Category">Select Hotel</label>
                    <select name="Hotel_id" id="Category" class="form-control" required="">
                        @foreach ($hotels as $val)
                            <option value="{{ $val->id }}" @if($row['Hotel_id'] == $val->id) selected @endif>{{ $val->HotelName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="HotelImage">Room Images</label>
                    <input type="file" class="form-control" id="HotelImage" multiple name="RoomImage[]"
                        style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Thumbnail">Thumbnail</label>
                    <input type="file" class="form-control" id="Thumbnail" name="Thumbnail" style="height: 43px;" required="">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
