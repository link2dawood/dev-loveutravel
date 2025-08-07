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
        <form method="post" action="{{ url('admin/hotels/create') }}" class="form border p-5" enctype="multipart/form-data"
            data-action="make_ajax_file" data-action-after="reload">
            @csrf
            <div class="form-row ">
                <div class="form-group col-md-12">
                    <h2>{{ @$page_title }}</h2>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="profile">Hotel Name</label>
                    <input type="text" class="form-control" id="profile" name="HotelName" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="HotelCode">Hotel Code</label>
                    <input type="text" class="form-control" id="HotelCode" name="HotelCode" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Location">Location</label>
                    <input type="text" class="form-control" id="Location" name="Location" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="LocationCode">Location Code</label>
                    <input type="text" class="form-control" id="LocationCode" name="LocationCode" style="height: 43px;">
                </div>
                <div class="form-group col-md-6">
                    <label for="Preferred">Preferred</label>
                    <input type="text" class="form-control" id="Preferred" name="Preferred" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Category">Category</label>
                    <select name="Category" id="Category" class="form-control" required="">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="RoomType">RoomType</label>
                    <input type="text" class="form-control" id="RoomType" name="RoomType" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="CountryId">Country Id</label>
                    <input type="text" class="form-control" id="CountryId" name="CountryId" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="RoomBasis">Room Basis</label>
                    <input type="text" class="form-control" id="RoomBasis" name="RoomBasis" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="SpecialOffer">Special Offer</label>
                    <input type="text" class="form-control" id="SpecialOffer" name="SpecialOffer" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Availability">Availability</label>
                    <select name="Availability" id="" class="form-control" required="">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="TotalPrice">Total Price</label>
                    <input type="text" class="form-control" id="TotalPrice" name="TotalPrice" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Currency">Currency</label>
                    <input type="text" class="form-control" id="Currency" name="Currency" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="HotelSearchCode">Hotel Search Code</label>
                    <input type="text" class="form-control" id="HotelSearchCode" name="HotelSearchCode"
                        style="height: 43px;">
                </div>
                <div class="form-group col-md-6">
                    <label for="Remark">Remark</label>
                    <input type="text" class="form-control" id="Remark" name="Remark" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Remark">Rating</label>
                    <input type="text" class="form-control" id="Remark" name="Rating" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Reviews">Reviews</label>
                    <input type="text" class="form-control" id="Reviews" name="Reviews" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-12">
                    <label for="editor">Description</label>
                    <textarea class="form-control" id="editor" name="Description" required=""></textarea>
                </div>
                <div class="form-group col-md-12">
            <label for="editor">Description ZH</label>
            <textarea class="form-control" id="" name="description_zh" rows="10" ></textarea>
        </div>
                <div class="form-group col-md-12">
                    <label for="HotelFacilities">Hotel Facilities</label>
                    <textarea class="form-control" id="HotelFacilities" name="HotelFacilities" required=""></textarea>
                </div>
                <div class="form-group col-md-12">
                    <label for="RoomFacilities">Room Facilities</label>
                    <textarea class="form-control" id="RoomFacilities" name="RoomFacilities" required=""></textarea>
                </div>
                <div class="form-group col-md-6">
                    <label for="HotelImage">Hotel Images</label>
                    <input type="file" class="form-control" id="HotelImage" multiple name="HotelImage[]" style="height: 43px;" required="">
                </div>
                <div class="form-group col-md-6">
                    <label for="Thumbnail">Thumbnail</label>
                    <input type="file" class="form-control" id="Thumbnail" name="Thumbnail" style="height: 43px;" required="">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>
    </div>
@endsection
