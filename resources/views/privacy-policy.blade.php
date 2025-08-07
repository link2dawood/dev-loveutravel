@extends('layouts.front') 
@section('content')
<style>
	 .privacy-section {
      /* background-color: #f8f9fa; */
      padding: 60px 0;
    }
    .privacy-section h2 {
      color: #333;
    }
    .privacy-section p {
      color: #666;
    }
</style>
<title>Privacy-Policy LoveUTravel</title>
 <!-- Privacy Policy Section -->
 <section>
    <div class="col-md-12 px-0">
    <div class="header-main" style="background-image: url('{{ url("storage/Files/" . @$privacy->image) }}');">
            <div class="container contents">
                <div>
                    <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.privacy_policy') }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>
  <section class="privacy-section" style="font-size: 20px; line-height: 1.6;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h2 class="text-center mb-4" style="font-size: 28px;">{{ __('messages.privacy_policy') }}</h2>
       
          {!! app()->getLocale() === 'zh' ? @$privacy->value_zh :  @$privacy->value !!}
        </div>
      </div>
    </div>
  </section>
@endsection