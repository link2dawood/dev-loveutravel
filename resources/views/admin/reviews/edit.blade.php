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
        <h2>Add New Review</h2>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="name">Name</label>
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Name" id="name" name="name" required="" value="{{@$row['name']}}">
        </div>
      </div>
      <div class="form-group col-md-6">
        <label for="title">Title</label>
        <div class="input-group">
          <input type="text" class="form-control" id="title" name="title" required="" value="{{@$row['title']}}">
        </div>
      </div>
      <div class="form-group col-md-6">
        <label for="title">Description</label>
        <div class="input-group">
          <textarea class="form-control" id="title" name="description" required="">{{@$row['description']}}</textarea>
        </div>
      </div>
      <div class="form-group col-md-6">
        <label for="title">Rating</label>
        <div class="input-group">
          <input type="text" name="rating" class="form-control" value="{{@$row['rating']}}"/>
        </div>
      </div>
      <div class="form-group col-md-6">
        <label for="title">Hotel Name </label>
        <div class="input-group">
          <input type="text" name="hotel" class="form-control" value="{{@$row['hotel']}}"/>
        </div>
      </div>
      <div class="form-group col-md-6">
        <label for="title">Image </label>
        <div class="input-group">
          <input type="file" name="image" class="form-control" />
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Create</button>
  </form>
</div>
@endsection