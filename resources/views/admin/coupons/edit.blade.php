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
  <form method="post" action="" class="form border p-5" enctype="multipart/form-data" data-action="make_ajax_file" data-action-after="reload">
    @csrf
    <div class="form-row">
      <div class="form-group col-md-12">
        <h2>Edit Coupon</h2>
      </div>
    </div>
    <div class="form-row">

    <div class="form-group col-md-12">
        <label for="commission">Coupon Code</label>
         <div class="input-group">
          <input type="text" class="form-control" value="{{$coupon->code}}" placeholder="Enter Code" id="commission" name="code" required="">

      </div>
      </div>

     <div class="form-group col-md-12">
        <label for="commission">Coupon Type</label>
         <div class="input-group">
         <select name="type" id="" class="form-control" required>
            <option value="">Select Coupon Type</option>
            <option value="fixed" @if($coupon->type == 'fixed')  selected @endif >Fixed</option>
            <option value="percentage" @if($coupon->type == 'percentage')  selected @endif >Percentage</option>
          </select>
      </div>
        </div>

        <div class="form-group col-md-12">
        <label for="commission">Coupon Used Time</label>
         <div class="input-group">
          <input type="number" min="1" class="form-control" value="{{$coupon->quantity}}" placeholder="Enter Quantity" id="qty" name="quantity" required="">

          </div>
      </div>


           <div class="form-group col-md-12">
               <label for="commission">Amount</label>
               <div class="input-group">
                     <input type="number" value="{{$coupon->amount}}" class="form-control" placeholder="Enter Amount/Percentage" id="commission" name="amount" required="">
                </div>
           </div>

           <div class="form-group col-md-12">
               <label for="commission">Expirey Date</label>
               <div class="input-group">
                     <input type="date" value="{{$coupon->expire_date}}" class="form-control" placeholder="Enter Amount/Percentage" id="commission" name="expire_date" required="">
                </div>
           </div>


    </div>
    <button type="submit" class="btn btn-primary">Create</button>
  </form>
</div>
@endsection