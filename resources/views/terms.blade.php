@extends('layouts.front') 
@section('content')
<title>Terms & Conditions - Loveutravel</title>
<style>
.terms-section {
      /* background-color: #f8f9fa; */
      padding: 60px 0;
    }
    .terms-section h2 {
      color: #333;
    }
    .terms-section p {
      color: #666;
    }
</style>
<section>
    <div class="col-md-12 px-0">
    <div class="header-main" style="background-image: url('{{ url("storage/Files/" . @$terms->image) }}');">
            <div class="container contents">
                <div>
                    <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.terms_and_conditions') }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>
 <!-- Terms & Conditions Section -->
  <section class="terms-section" style="font-size: 20px; line-height: 1.6;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h2 class="text-center mb-4">{{ __('messages.terms_and_conditions') }} </h2>
    
          {!! app()->getLocale() === 'zh' ? @$terms->value_zh :  @$terms->value !!}
          <!-- <p>
            Welcome to Loveutravel. Please read these terms and conditions carefully before using our website. By accessing or using any part of the site, you agree to be bound by these terms and conditions. If you do not agree to all the terms and conditions of this agreement, then you may not access the website or use any services.
          </p>
          <h4>1. Intellectual Property</h4>
          <p>
            The Site and its original content, features, and functionality are owned by Loveutravel and are protected by international copyright, trademark, patent, trade secret, and other intellectual property or proprietary rights laws.
          </p>
          <h4>2. Use License</h4>
          <p>
            Permission is granted to temporarily download one copy of the materials (information or software) on Loveutravel's website for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not:
          </p>
          <ul>
            <li>modify or copy the materials;</li>
            <li>use the materials for any commercial purpose, or for any public display (commercial or non-commercial);</li>
            <li>attempt to decompile or reverse engineer any software contained on Loveutravel's website;</li>
            <li>remove any copyright or other proprietary notations from the materials; or</li>
            <li>transfer the materials to another person or "mirror" the materials on any other server.</li>
          </ul>
          <p>
            This license shall automatically terminate if you violate any of these restrictions and may be terminated by Loveutravel at any time. Upon terminating your viewing of these materials or upon the termination of this license, you must destroy any downloaded materials in your possession whether in electronic or printed format.
          </p>
          <h4>3. Disclaimer</h4>
          <p>
            The materials on Loveutravel's website are provided on an 'as is' basis. Loveutravel makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including, without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.
          </p>
          <h4>4. Limitations</h4>
          <p>
            In no event shall Loveutravel or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on Loveutravel's website, even if Loveutravel or a Loveutravel authorized representative has been notified orally or in writing of the possibility of such damage. Because some jurisdictions do not allow limitations on implied warranties, or limitations of liability for consequential or incidental damages, these limitations may not apply to you.
          </p>
          <h4>5. Governing Law</h4>
          <p>
            These terms and conditions are governed by and construed in accordance with the laws of [Your State] and you irrevocably submit to the exclusive jurisdiction of the courts in that State or location.
          </p>
          <h4>6. Changes to Terms & Conditions</h4>
          <p>
            Loveutravel reserves the right, at its sole discretion, to modify or replace any part of these terms and conditions. It is your responsibility to check this page periodically for changes. Your continued use of or access to the website following the posting of any changes constitutes acceptance of those changes.
          </p>
          <h4>7. Contact Us</h4>
          <p>
            If you have any questions about these Terms & Conditions, please contact us at:
            <br>
            Email: terms@loveutravel.com
          </p> -->
        </div>
      </div>
    </div>
  </section>
  @endsection