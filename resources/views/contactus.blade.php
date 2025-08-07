@extends('layouts.front')
@section('content')

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
    .contact-section {
        padding: 60px 0;
    }

    .contact-header {
        font-size: 35px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .contact-description {
        font-size: 20px;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .icon-box {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .icon-box i {
        font-size: 24px;
        margin-right: 15px;
        color: #3575d3;
    }

    .social-icons a {
        font-size: 24px;
        color: #333;
        margin-right: 15px;
        transition: color 0.3s;
    }

    .social-icons a:hover {
        color: #3575d3;
    }

    .form-control {
        margin-bottom: 15px;
        padding: 10px;
        font-size: 16px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .btn-sub {
        background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        text-transform: uppercase;
        border-radius: 5px;
        transition: background 0.3s;
    }

    .btn-sub:hover {
        background: linear-gradient(to left, #7469B6 0%, #3e6bca 100%);
        color: white;
    }
</style>
<section>
  <div class="col-md-12 px-0">
  <div class="header-main" style="background-image: url('{{ url("storage/Files/" . @$contact->image) }}');">
      <div class="container contents">
        <div>
          <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.contact_us') }}</h1>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="contact-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="text-uppercase mb-2" style="color:#3575d3">{{ __('messages.get_in_touch') }}</h4>
                <h1 class="font-weight-bold mb-4">{{ __('messages.contact_us_title') }}</h1>
                <p>{{ __('messages.contact_us_description') }}</p>
                <form id="contactForm" action="{{ url('/contactus') }}" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-12">
            <input type="text" class="form-control" name="name" placeholder="{{ __('messages.full_name') }}" required>
        </div>
    </div>
    <input type="email" class="form-control" name="email" placeholder="{{ __('messages.your_email') }}" required>
    <input type="number" class="form-control" name="phone_number" placeholder="{{ __('messages.your_phone_number') }}" required>
    <textarea class="form-control" name="message" rows="5" placeholder="{{ __('messages.your_message') }}" required></textarea>
    <button type="submit" class="btn btn-sub">{{ __('messages.submit_message') }}</button>
</form>

            </div>
            <div class="col-lg-6">
            
            {!! app()->getLocale() === 'zh' ? @$contact->value_zh :  @$contact->value !!}
                <!-- <h1 class="contact-header">Need help ?? <br> Feel free to contact us!</h1>
                <p class="contact-description">
                    "It is a short and inviting message that encourages individuals to reach out for assistance. It conveys a willingness to provide support and assistance to anyone who may require it."
                </p>
                <div class="icon-box">
                    <i class="bi bi-geo-alt"></i>
                    <div>
                        <strong>Location Address</strong><br>
                        Love U Tarvel, Halleiner Landesstrasse 57, 5061 Elsbethen
                    </div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-envelope"></i>
                    <div>
                        <strong>Email Address</strong><br>
                        reservation@loveutravel.com
                    </div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-telephone"></i>
                    <div>
                        <strong>Phone Number</strong><br>
                        +78955 55654 4666
                    </div>
                </div> -->
                <!-- <div class="text-center mt-4">
                    <h5>Follow us on social media..</h5>
                    <div class="social-icons">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                        <a href="#"><i class="fa fa-linkedin"></i></a>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>
@endsection
