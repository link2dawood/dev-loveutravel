@extends('layouts.front') 
@section('content')
<style>
  .about-section {
    /* background-color: #f8f9fa; */
    /* padding: 60px 0; */
  }
  .about-section h2 {
    color: #333;
  }
  .about-section p {
    color: #666;
  }
  .text-light{
/*    color: black !important;*/
  }
</style>
<section>
  <div class="col-md-12 px-0">
  <div class="header-main" style="background-image: url('{{ url("storage/Files/" . @$about->image) }}');">
      <div class="container contents">
        <div>
          <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.about_us') }}</h1>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="about-section mt-5">
  <div class="container">
    <div class="row">
      <div class="col-md-12 mb-0">
        <!-- <h2 class="text-center pt-5">About Us</h2> -->
    
        {!! app()->getLocale() === 'zh' ? @$about->value_zh :  @$about->value !!}
        <!-- <p class="text-center">
          Welcome to Loveutravel, where your travel dreams come true. We are dedicated to providing exceptional hospitality experiences in the most beautiful destinations around the globe.
        </p>
        <p class="text-center">
          At Loveutravel, we believe in creating memories that last a lifetime. Whether you're planning a romantic getaway, a family vacation, or a business trip, our expert team is here to ensure every detail of your stay is perfect.
        </p>
        <p class="text-center">
          Our luxurious accommodations range from cozy boutique hotels to expansive resorts, all designed to cater to your comfort and style. Immerse yourself in our world-class amenities, from relaxing spas and fine dining restaurants to adventurous outdoor activities.
        </p>
        <p class="text-center">
          Explore our website to discover exclusive deals and packages tailored to make your travel experience unforgettable. Join us at Loveutravel and let us be your partner in discovering new destinations and creating cherished memories.
        </p> -->
      </div>
    </div>
  </div>
</section>
@endsection