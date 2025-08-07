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
  <form id="coupon-form" method="post" action="{{url('admin/coupon/store')}}" class="form border p-5" enctype="multipart/form-data" data-action="make_ajax_file" data-action-after="reload">
    @csrf
    <div class="form-row">
      <div class="form-group col-md-12">
        <h2>Create Coupon</h2>
      </div>
    </div>
    <div class="form-row">

      <div class="form-group col-md-12">
        <label for="commission">Coupon Code</label>
         <div class="input-group">
          <input type="text" class="form-control" placeholder="Enter Code" id="commission" name="code" required="">

          </div>
      </div>

     <div class="form-group col-md-12">
        <label for="commission">Coupon Type</label>
         <div class="input-group">
         <select name="type" id="" class="form-control" required>
            <option value="">Select Coupon Type</option>
            <option value="fixed">Fixed</option>
            <option value="percentage">Percentage</option>
          </select>
      </div>
        </div>
        
        <div class="form-group col-md-12">
        <label for="commission">Coupon Used Time</label>
         <div class="input-group">
          <input type="number" min="1" class="form-control" placeholder="Enter Quantity" id="qty" name="quantity" required="">

          </div>
      </div>

           <div class="form-group col-md-12">
               <label for="commission">Amount</label>
               <div class="input-group">
                     <input type="number" class="form-control" placeholder="Enter Amount/Percentage" id="commission" name="amount" required="">
                </div>
           </div>

           <div class="form-group col-md-12">
               <label for="commission">Expirey Date</label>
               <div class="input-group">
                     <input type="date" class="form-control" placeholder="Enter Amount/Percentage" id="commission" name="expire_date" required="">
                </div>
           </div>


    </div>
    <button type="submit" class="btn btn-primary">Create</button>
  </form>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
  $.ajax({
    url: '/admin/coupons/store',
    method: 'POST',
    data: $('#coupon-form').serialize(),
    success: function(response) {
        if (response.flag) {
            window.location.href = response.redirect;
        }
    }
});

</script>
@endsection