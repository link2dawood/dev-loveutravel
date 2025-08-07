  @extends('layouts.front') 
@section('content')
<title>FAQs - Loveutravel</title>
<style>
  .faq-section {
      /* background-color: #f8f9fa; */
      padding: 60px 0;
    }
    .section {
      /* background-color: #f8f9fa; */
      padding: 60px 0;
    }
    .faq-section h2 {
      color: black;
    }
    .faq-section .accordion {
      margin-bottom: 20px;
    }
    .faq-section .card-header {
      /* background-color: #f8f9fa; */
      border: none;
    }
    .faq-section .card-header h5 {
      margin-bottom: 0;
    }
    .faq-section .card-body {
      border: 1px solid #ddd;
      border-top: none;
    }
</style>
<section>
    <div class="col-md-12 px-0">
    <div class="header-main" style="background-image: url('../../upload/landmark.jpg');">
            <div class="container contents">
                <div>
                    <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.faqs') }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>
  <!-- FAQs Section -->
  {{-- <section class="faq-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <h2 class="text-center mb-4">{{ __('messages.faqs_description') }}</h2>

          <!-- FAQ Accordion -->
          <div class="accordion" id="faqAccordion">
            <!-- Question 1 -->
            <div class="card">
              <div class="card-header" id="headingOne">
                <h5 class="mb-0">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" style="color:black">
                    What is Loveutravel?
                  </button>
                </h5>
              </div>

              <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#faqAccordion">
                <div class="card-body">
                  Loveutravel is a leading online platform for booking hotels, flights, and vacation packages worldwide. We strive to provide our users with the best travel experiences and deals.
                </div>
              </div>
            </div>

            <!-- Question 2 -->
            <div class="card">
              <div class="card-header" id="headingTwo">
                <h5 class="mb-0">
                  <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" style="color:black">
                    How can I contact customer support?
                  </button>
                </h5>
              </div>
              <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#faqAccordion">
                <div class="card-body">
                  You can contact our customer support team by emailing us at support@loveutravel.com or calling us at +1-800-123-4567. We are available 24/7 to assist you with any queries or issues.
                </div>
              </div>
            </div>

            <!-- Question 3 -->
            <div class="card">
              <div class="card-header" id="headingThree">
                <h5 class="mb-0">
                  <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" style="color:black">
                    Is my personal information secure on Loveutravel?
                  </button>
                </h5>
              </div>
              <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#faqAccordion">
                <div class="card-body">
                  Yes, we take the security of your personal information seriously. We use industry-standard encryption and security practices to protect your data.
                </div>
              </div>
            </div>
            
            <!-- Add more questions and answers as needed -->
          </div>
          <!-- End FAQ Accordion -->
          
        </div>
      </div>
    </div>
  </section> --}}

  <!--Section: FAQ-->
  <div class="section"> 
<section class="container">
  <h3 class="text-center mb-4 pb-2 fw-bold">{{ __('messages.faqs') }}</h3>
  <p class="text-center mb-5">
  {{ __('messages.faqs_description') }}
  </p>

  <div class="row">
  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="far fa-paper-plane pe-2"></i> {{ __('messages.what_is_loveutravel') }}</h6>
    <p>{{ __('messages.what_is_loveutravel_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="fas fa-pen-alt pe-2"></i> {{ __('messages.contact_support') }}</h6>
    <p>{{ __('messages.contact_support_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="fas fa-user pe-2"></i> {{ __('messages.security') }}</h6>
    <p>{{ __('messages.security_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="fas fa-rocket pe-2"></i> {{ __('messages.modify_booking') }}</h6>
    <p>{{ __('messages.modify_booking_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="fas fa-home pe-2"></i> {{ __('messages.payment_methods') }}</h6>
    <p>{{ __('messages.payment_methods_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="fas fa-book-open pe-2"></i> {{ __('messages.insurance') }}</h6>
    <p>{{ __('messages.insurance_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="far fa-paper-plane pe-2"></i> {{ __('messages.checkin_times') }}</h6>
    <p>{{ __('messages.checkin_times_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="fas fa-pen-alt pe-2"></i> {{ __('messages.pets') }}</h6>
    <p>{{ __('messages.pets_answer') }}</p>
  </div>

  <div class="col-md-6 col-lg-4 mb-4">
    <h6 class="mb-3" style="color:#4276d6"><i class="fas fa-user pe-2"></i> {{ __('messages.group_discounts') }}</h6>
    <p>{{ __('messages.group_discounts_answer') }}</p>
  </div>
</div>

</section>
<!--Section: FAQ-->
</div>

  @endsection