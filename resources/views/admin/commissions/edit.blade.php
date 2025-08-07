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
        <h2>Edit Commission</h2>
      </div>
    </div>
    <div class="form-row">
    <div class="form-group col-md-12">
        <label for="commission">Commission Type</label>
         <div class="input-group">
         <select name="type" id="" class="form-control" required>
            <option value="">Select Commission Type</option>
            <option value="fixed" @if(@$row['type'] == 'fixed') selected @endif>Fixed</option>
            <option value="percentage" @if(@$row['type'] == 'percentage') selected @endif >Percentage</option>
          </select>
      </div>
        </div>
      <div class="form-group col-md-12">
        <label for="commission">Commission</label>
        <div class="input-group">
        <input type="text" class="form-control" placeholder="Commission" id="commission" name="commission" value="{{@$row['commission']}}" required="">

      </div>
    </div>
  </div>
    <button type="submit" class="btn btn-primary">Create</button>
  </form>
</div>
@endsection