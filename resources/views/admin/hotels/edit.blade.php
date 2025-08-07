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
  <form method="post" action="{{url('/admin/hotels/edit/'. $row['id'])}}" class="form border p-5" enctype="multipart/form-data" data-action="make_ajax_file" data-action-after="reload">
    @csrf
    <div class="form-row">
      <div class="form-group col-md-12">
        <h2>Edit Hotel</h2>
      </div>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            <label for="profile">Hotel Name</label>
            <input type="text" class="form-control" value="{{$row['HotelName']}}" id="profile" name="HotelName" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="HotelCode">Hotel Code</label>
            <input type="text" class="form-control" value="{{$row['HotelCode']}}" id="HotelCode" name="HotelCode" style="height: 43px;" >
        </div>
        <div class="form-group col-md-6">
            <label for="Location">Location</label>
            <input type="text" class="form-control" value="{{$row['Location']}}" id="Location" name="Location" style="height: 43px;">
        </div>
        <div class="form-group col-md-6">
            <label for="LocationCode">Location Code</label>
            <input type="text" class="form-control" value="{{$row['LocationCode']}}" id="LocationCode" name="LocationCode" style="height: 43px;">
        </div>
        <div class="form-group col-md-6">
            <label for="Preferred">Preferred</label>
            <input type="text" class="form-control" value="{{$row['Preferred']}}" id="Preferred" name="Preferred" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="Category">Category</label>
            <select name="Category" id="Category" class="form-control" required="">
                <option value="1" @if ($row['Category'] == '1') selected @endif>1</option>
                <option value="2" @if ($row['Category'] == '2') selected @endif>2</option>
                <option value="3" @if ($row['Category'] == '3') selected @endif>3</option>
                <option value="4" @if ($row['Category'] == '4') selected @endif>4</option>
                <option value="5" @if ($row['Category'] == '5') selected @endif>5</option>
                <option value="6" @if ($row['Category'] == '6') selected @endif>6</option>
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="RoomType">RoomType</label>
            <input type="text" class="form-control" value="{{$row['RoomType']}}" id="RoomType" name="RoomType" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="CountryId">Country Id</label>
            <input type="text" class="form-control" value="{{$row['CountryId']}}" id="CountryId" name="CountryId" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="RoomBasis">Room Basis</label>
            <input type="text" class="form-control" value="{{$row['RoomBasis']}}" id="RoomBasis" name="RoomBasis" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="SpecialOffer">Special Offer</label>
            <input type="text" class="form-control" value="{{$row['SpecialOffer']}}" id="SpecialOffer" name="SpecialOffer" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="Availability">Availability</label>
            <select name="Availability" id="" class="form-control" required="">
                <option value="Yes" @if ($row['Availability'] == 'Yes') selected @endif>Yes</option>
                <option value="No" @if ($row['Availability'] == 'No') selected @endif>No</option>
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="TotalPrice">Total Price</label>
            <input type="number" class="form-control" value="{{$row['TotalPrice']}}" id="TotalPrice" name="TotalPrice" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="Currency">Currency</label>
            <input type="text" class="form-control" value="{{$row['Currency']}}" id="Currency" name="Currency" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="HotelSearchCode">Hotel Search Code</label>
            <input type="text" class="form-control" value="{{$row['HotelSearchCode']}}" id="HotelSearchCode" name="HotelSearchCode" style="height: 43px;">
        </div>
        <div class="form-group col-md-6">
            <label for="Remark">Remark</label>
            <input type="text" class="form-control" value="{{$row['Remark']}}" id="Remark" name="Remark" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="Remark">Rating</label>
            <input type="text" class="form-control" value="{{$row['Rating']}}" id="Remark" name="Rating" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-6">
            <label for="Reviews">Reviews</label>
            <input type="text" class="form-control" value="{{$row['Reviews']}}" id="Reviews" name="Reviews" style="height: 43px;" required="">
        </div>
        <div class="form-group col-md-12">
            <label for="editor">Description</label>
            <textarea class="form-control" id="DesCription" name="Description" rows="10" required="">{{$row['Description']}}</textarea>
        </div>
        <div class="form-group col-md-12">
            <label for="editor">Description ZH</label>
            <textarea class="form-control" id="" name="description_zh" rows="10" required="">{{$row['description_zh']}}</textarea>
        </div>
        <div class="form-group col-md-12">
            <label for="HotelFacilities">Hotel Facilities</label>
            <textarea class="form-control" id="" name="HotelFacilities" >{{$row['HotelFacilities']}}</textarea>
        </div>
        <div class="form-group col-md-12">
            <label for="RoomFacilities">Room Facilities</label>
            <textarea class="form-control" id="RoomFacilities" name="RoomFacilities" rows="10" required="">{{$row['RoomFacilities']}}</textarea>
        </div>
        <div class="form-group col-md-6">
            <label for="HotelImage">Hotel Images</label>
            <input type="file" class="form-control" value="{{$row['HotelImage']}}" id="HotelImage" name="HotelImage" style="height: 43px;" >
        </div>
        <div class="form-group col-md-6">
            <label for="Thumbnail">Thumbnail</label>
            <input type="file" class="form-control" value="{{$row['HotelName']}}" id="Thumbnail" name="Thumbnail" style="height: 43px;" >
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
  </form>
</div>
@endsection
