<!DOCTYPE html>
<html lang="en">
<head>
  <title>Love-U-Travel</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('user/css/style.css')}}" media="screen">
  <link rel="stylesheet" type="text/css" href="{{asset('css/daterangepicker.css')}}" />
  <link rel="icon" href="{{asset('user/images/logo.png')}}" type="image/x-icon" />   
  <meta name="author" content="Syahrizaldev">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
  <style>
    .underline {
      text-decoration: underline;
      font-weight: bold;
    }
    /* Optional: Hide default Google Translate toolbar */
    .goog-te-banner-frame.skiptranslate {
      display: none !important;
    }
    
    body {
      top: 0px !important;
    }
    
    .goog-logo-link,
    .goog-te-gadget span,
    #goog-gt-tt,
    .goog-te-balloon-frame {
      display: none !important;
    }
    
    #goog-gt-tt {
      visibility: hidden !important;
    }
    
  </style>
</head>
<body>
  
  <div class="container-fluid">
    <nav class="navbar navbar-expand-lg">
      <a class="navbar-brand text-dark" href="{{url('/')}}"><img style="width: 70px;" src="{{asset('user/images/logo.png')}}" alt=""></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars"></i>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown mr-4 @if(@$active_module == 'hotels') active @endif">
            <a class="nav-link text-dark @if(@$active_module == 'hotels') underline @endif" href="{{url('hotels')}}" role="button" aria-haspopup="true" aria-expanded="false">
            {{ __('messages.hotels') }}
            </a>
          </li>
          <li class="nav-item dropdown mr-4 @if(@$active_module == 'tours') active @endif">
            <a class="nav-link text-dark @if(@$active_module == 'tours') underline @endif" href="{{url('tours')}}" role="button" aria-haspopup="true" aria-expanded="false">
            {{ __('messages.packages_and_tours') }}
            </a>
          </li>
          <!-- <li class="nav-item mr-4 @if(@$active_module == 'stories') active @endif">
            <a class="nav-link text-dark @if(@$active_module == 'stories') underline @endif" href="{{url('/stories')}}">
              Stories & Blogs
            </a>
          </li> -->
          <li class="nav-item mr-4 @if(@$active_module == 'about') active @endif">
            <a class="nav-link text-dark @if(@$active_module == 'about') underline @endif" href="{{url('/about')}}">
            {{ __('messages.about_us') }}
            </a>
          </li>
          <li class="nav-item dropdown mr-4 @if(@$active_module == 'contact') active @endif">
            <a class="nav-link text-dark @if(@$active_module == 'contact') underline @endif" href="{{url('contact')}}">
            {{ __('messages.contact_us') }} </a>
            </li>
          </ul>
          <div>
            <ul class="navbar-nav">
              <li class="nav-item">
                @if(auth()->check())
                @if(auth()->user()->role == '1')
                <a class="nav-link btn btn-gradient" href="{{url('/admin')}}" >
                {{ __('messages.dashboard') }}
                </a>
                @else
                <a class="nav-link btn btn-gradient" href="{{url('/logout')}}" >
                {{ __('messages.logout') }}
                </a>
                @endif
                @else
                <a class="nav-link btn btn-gradient" href="{{url('login')}}" >
                {{ __('messages.sign_in') }}
                </a>
                @endif
              </li>
              @php
              // Get the selected currency from the session, default to 'EUR' if none is selected
              $selectedCurrency = session('currency', 'EUR');
              @endphp
              <li class="nav-item btn-gradient ml-1">
                <select id="currency-selector" style="width: 100px; border: navajowhite; box-shadow: 0px 0px 5px 0px #ccc; height: 40px; padding: 0px 10px;">
                  <option value="EUR" {{ $selectedCurrency == 'EUR' ? 'selected' : '' }}>EUR</option>
                  <option value="USD" {{ $selectedCurrency == 'USD' ? 'selected' : '' }}>USD</option>
                  <option value="AED" {{ $selectedCurrency == 'AED' ? 'selected' : '' }}>AED</option>
                  <option value="GBP" {{ $selectedCurrency == 'GBP' ? 'selected' : '' }}>GBP</option>
                </select>
              </li> 

              <script>
                document.getElementById('currency-selector').addEventListener('change', function() {
                  var currency = this.value;
                  if(currency) {
                    fetch(`/change-currency/${currency}`)
                    .then(response => response.json())
                    .then(data => {
                      if (data.success) {
                        window.location.reload(); // Refresh the page to apply the currency change
                      } else {
                        alert('Currency conversion failed. Please try again.');
                      }
                    });
                  }
                });
              </script>
              <!-- <li class="nav-item ml-3">
                <select id="currency-selector" style="width: 100px; border: navajowhite; box-shadow: 0px 0px 5px 0px #ccc; height: 40px; padding: 0px 10px;">
                  <option>Select Currency</option>
                  <option value="EUR" {{ $selectedCurrency == 'EUR' ? 'selected' : '' }}>EUR</option>
                  <option value="USD" {{ $selectedCurrency == 'USD' ? 'selected' : '' }}>USD</option>
                  <option value="AED" {{ $selectedCurrency == 'AED' ? 'selected' : '' }}>AED</option>
                  <option value="GBP" {{ $selectedCurrency == 'GBP' ? 'selected' : '' }}>GBP</option>
                </select>
              </li> -->
              <li class="nav-item mr-4 btn-gradient ml-1">
              <select id="languageSelect" onchange="translateLanguage(this.value)" 
                    style="width: 100px; border: navajowhite; box-shadow: 0px 0px 5px 0px #ccc; height: 40px; padding: 0px 10px;">
                    <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                    <option value="zh" {{ app()->getLocale() == 'zh' ? 'selected' : '' }}>Chinese</option>
                </select>
            </li>
            
          </ul>
        </div>
      </div>
    </nav>
  </div>
  <!-- Navbar -->
  @yield('content')
  <!-- Footer -->
  <div class="footer" style="margin-top: 120px; border-top: 1px solid #ccc; background-color: #FAF9F6;">
    <div class="container mt-5">
      <div class="row">
        <div class="col-md-3">
          <div class="logo">
            <a href="{{url('/')}}">
              <img style="width: 80px;" src="{{asset('user/images/logo.png')}}">
            </a>
          </div>
          @php 
          $home = \App\Models\Home::get()->first();
          @endphp
          <div class="mt-2 d-flex align-items-center" style="cursor: pointer;" onclick="copyToClipboard('{{ @$home->email }}')">
            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="25" viewBox="0 0 256 256">
              <g transform="translate(1.4 1.4) scale(2.81 2.81)" fill="black">
                <path d="M 0 11.755 v 66.489 h 90 V 11.755 H 0 z M 45 50.49 L 7.138 15.755 h 75.724 L 45 50.49 z M 33.099 45 L 4 71.695 V 18.304 L 33.099 45 z M 36.058 47.714 L 45 55.918 l 8.943 -8.204 l 28.919 26.53 H 7.138 L 36.058 47.714 z M 56.901 45 L 86 18.304 v 53.392 L 56.901 45 z"/>
              </g>
            </svg>
            <span class="ml-3">
              {!! @$home->email !!}
            </span>
          </div>
          <div class="mt-3 d-flex align-items-center">
          <a href="tel:{!! @$home->phone !!}" class="d-flex align-items-center text-decoration-none text-dark">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="25" viewBox="0 0 256 256" xml:space="preserve">
              <g style="stroke: none; stroke-width: 0; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: none; fill-rule: nonzero; opacity: 1;" transform="translate(1.4065934065934016 1.4065934065934016) scale(2.81 2.81)" >
                <path d="M 16.639 2.864 c 0.071 0 0.142 0.001 0.215 0.003 c 0.131 0.003 0.261 0.011 0.388 0.019 c 0.171 0.011 0.342 0.024 0.513 0.044 c 0.137 0.016 0.273 0.038 0.409 0.059 c 0.162 0.026 0.323 0.051 0.487 0.086 c 0.129 0.027 0.255 0.061 0.425 0.104 l 0.056 0.015 c 0.133 0.034 0.266 0.067 0.398 0.108 c 0.123 0.038 0.244 0.084 0.366 0.128 l 0.076 0.028 l 0.124 0.045 c 0.098 0.035 0.197 0.07 0.294 0.11 c 0.122 0.051 0.242 0.11 0.362 0.168 l 0.094 0.045 l 0.165 0.078 c 0.072 0.034 0.144 0.066 0.215 0.104 c 0.125 0.067 0.246 0.143 0.368 0.217 l 0.099 0.061 l 0.192 0.115 c 0.047 0.028 0.096 0.054 0.143 0.086 c 0.153 0.102 0.3 0.217 0.447 0.33 l 0.054 0.041 c 0.067 0.051 0.135 0.101 0.203 0.15 l 0.059 0.042 c 0.257 0.21 0.499 0.429 0.72 0.649 l 8.159 8.159 c 0.221 0.221 0.439 0.463 0.641 0.709 l 0.053 0.072 c 0.049 0.068 0.098 0.135 0.149 0.202 l 0.046 0.061 c 0.111 0.145 0.223 0.288 0.324 0.44 c 0.032 0.048 0.059 0.098 0.088 0.147 l 0.112 0.188 l 0.063 0.103 c 0.074 0.12 0.149 0.24 0.215 0.365 c 0.038 0.071 0.071 0.144 0.104 0.216 l 0.077 0.163 l 0.046 0.096 c 0.057 0.119 0.116 0.238 0.167 0.36 c 0.04 0.095 0.073 0.192 0.108 0.289 l 0.046 0.127 l 0.028 0.076 c 0.045 0.122 0.09 0.244 0.129 0.37 c 0.04 0.128 0.072 0.258 0.105 0.388 l 0.024 0.095 c 0.034 0.132 0.069 0.264 0.098 0.399 c 0.034 0.159 0.059 0.319 0.084 0.48 c 0.022 0.138 0.044 0.275 0.06 0.415 c 0.02 0.17 0.032 0.34 0.043 0.509 c 0.008 0.13 0.016 0.259 0.019 0.389 c 0.004 0.179 0.003 0.358 -0.002 0.536 c -0.004 0.121 -0.009 0.242 -0.017 0.364 c -0.012 0.187 -0.03 0.373 -0.052 0.555 c -0.014 0.111 -0.03 0.222 -0.048 0.334 c -0.031 0.194 -0.065 0.386 -0.107 0.577 c -0.02 0.09 -0.043 0.178 -0.073 0.297 c -0.05 0.199 -0.104 0.398 -0.166 0.593 c -0.016 0.051 -0.035 0.101 -0.053 0.152 l -0.038 0.106 c -0.072 0.204 -0.146 0.407 -0.231 0.605 l -0.037 0.079 l -0.064 0.137 c -0.096 0.209 -0.194 0.416 -0.316 0.637 l -0.087 0.148 c -0.145 0.253 -0.259 0.439 -0.365 0.597 c -0.034 0.045 -0.067 0.09 -0.099 0.135 c -0.186 0.266 -0.343 0.474 -0.494 0.654 c -0.229 0.274 -0.408 0.473 -0.58 0.645 l -5.52 5.52 c -1.876 1.876 -1.876 4.927 0 6.803 l 23.86 23.86 c 0.909 0.909 2.117 1.409 3.402 1.409 c 1.285 0 2.493 -0.5 3.402 -1.409 l 5.52 -5.52 c 0.172 -0.172 0.371 -0.351 0.645 -0.581 c 0.181 -0.151 0.389 -0.309 0.654 -0.495 c 0.043 -0.03 0.085 -0.061 0.133 -0.097 c 0.16 -0.108 0.348 -0.223 0.604 -0.37 l 0.158 -0.095 c 0.204 -0.112 0.413 -0.21 0.624 -0.307 l 0.135 -0.063 l 0.074 -0.035 c 0.201 -0.086 0.405 -0.161 0.613 -0.234 l 0.106 -0.038 c 0.048 -0.017 0.096 -0.035 0.145 -0.051 c 0.198 -0.063 0.397 -0.117 0.629 -0.176 c 0.087 -0.022 0.174 -0.045 0.262 -0.064 c 0.193 -0.042 0.386 -0.077 0.583 -0.108 c 0.109 -0.017 0.218 -0.034 0.326 -0.047 c 0.187 -0.023 0.373 -0.04 0.565 -0.053 c 0.119 -0.008 0.239 -0.013 0.357 -0.017 c 0.108 -0.003 0.216 -0.005 0.325 -0.005 c 0.071 0 0.142 0.001 0.214 0.003 c 0.13 0.003 0.26 0.011 0.388 0.019 c 0.171 0.011 0.341 0.024 0.513 0.044 c 0.137 0.016 0.273 0.038 0.409 0.059 c 0.162 0.026 0.323 0.051 0.486 0.086 c 0.128 0.027 0.255 0.061 0.425 0.104 l 0.056 0.014 c 0.133 0.034 0.266 0.067 0.398 0.108 c 0.123 0.038 0.244 0.084 0.366 0.128 l 0.076 0.028 l 0.124 0.045 c 0.098 0.035 0.197 0.07 0.295 0.11 c 0.122 0.051 0.241 0.11 0.361 0.167 l 0.095 0.045 l 0.165 0.078 c 0.072 0.034 0.144 0.066 0.215 0.104 c 0.125 0.067 0.246 0.143 0.368 0.217 l 0.099 0.061 l 0.192 0.115 c 0.047 0.028 0.096 0.054 0.143 0.086 c 0.153 0.102 0.3 0.217 0.448 0.33 l 0.054 0.041 c 0.067 0.051 0.135 0.101 0.203 0.15 l 0.059 0.042 c 0.257 0.21 0.499 0.429 0.72 0.649 l 8.159 8.159 c 0.221 0.221 0.439 0.463 0.641 0.709 l 0.053 0.072 c 0.049 0.068 0.098 0.135 0.149 0.202 l 0.045 0.06 c 0.111 0.145 0.224 0.289 0.325 0.441 c 0.032 0.048 0.059 0.098 0.088 0.147 l 0.112 0.188 l 0.063 0.103 c 0.074 0.12 0.149 0.24 0.215 0.365 c 0.038 0.071 0.071 0.144 0.105 0.216 l 0.077 0.163 l 0.047 0.097 c 0.057 0.119 0.115 0.237 0.166 0.358 c 0.04 0.095 0.073 0.192 0.108 0.288 l 0.046 0.127 l 0.028 0.078 c 0.044 0.122 0.09 0.243 0.129 0.368 c 0.04 0.128 0.072 0.257 0.105 0.386 l 0.024 0.095 c 0.034 0.133 0.069 0.265 0.098 0.401 c 0.034 0.159 0.059 0.319 0.084 0.479 c 0.022 0.138 0.044 0.275 0.06 0.415 c 0.02 0.17 0.032 0.34 0.043 0.509 c 0.008 0.129 0.016 0.259 0.019 0.389 c 0.004 0.179 0.003 0.358 -0.002 0.535 c -0.004 0.121 -0.009 0.242 -0.017 0.364 c -0.012 0.187 -0.03 0.373 -0.052 0.555 c -0.014 0.111 -0.03 0.222 -0.048 0.334 c -0.031 0.194 -0.065 0.386 -0.107 0.577 c -0.02 0.09 -0.043 0.178 -0.073 0.297 c -0.05 0.2 -0.104 0.398 -0.166 0.593 c -0.016 0.051 -0.035 0.102 -0.053 0.152 l -0.038 0.106 c -0.072 0.204 -0.146 0.407 -0.231 0.605 l -0.037 0.079 l -0.064 0.137 c -0.096 0.209 -0.194 0.416 -0.316 0.637 l -0.087 0.148 c -0.145 0.253 -0.259 0.439 -0.365 0.597 c -0.034 0.045 -0.067 0.09 -0.099 0.135 c -0.186 0.266 -0.343 0.474 -0.494 0.653 c -0.229 0.274 -0.408 0.473 -0.58 0.645 l -0.026 0.026 l -0.026 0.027 c -3.996 4.199 -10.029 6.512 -16.988 6.512 c -12.981 0 -27.91 -7.839 -42.053 -22.089 C 10.839 50.511 3 35.464 3.138 22.403 C 3.21 15.59 5.522 9.675 9.649 5.749 l 0.027 -0.026 l 0.026 -0.026 c 0.172 -0.172 0.371 -0.351 0.645 -0.581 c 0.181 -0.151 0.389 -0.309 0.655 -0.495 c 0.043 -0.03 0.085 -0.061 0.133 -0.097 c 0.16 -0.108 0.348 -0.223 0.605 -0.37 l 0.158 -0.095 c 0.204 -0.112 0.413 -0.21 0.624 -0.307 l 0.135 -0.063 l 0.074 -0.035 c 0.201 -0.086 0.406 -0.161 0.613 -0.234 l 0.106 -0.038 c 0.049 -0.017 0.097 -0.035 0.145 -0.051 c 0.198 -0.063 0.397 -0.117 0.629 -0.176 c 0.087 -0.022 0.174 -0.045 0.262 -0.064 c 0.193 -0.042 0.386 -0.077 0.583 -0.108 c 0.109 -0.017 0.218 -0.034 0.325 -0.047 c 0.187 -0.023 0.373 -0.04 0.565 -0.053 c 0.119 -0.008 0.239 -0.013 0.357 -0.017 C 16.423 2.865 16.531 2.864 16.639 2.864 M 16.639 -0.136 c -0.138 0 -0.275 0.002 -0.413 0.006 c -0.157 0.005 -0.313 0.012 -0.469 0.022 c -0.244 0.016 -0.488 0.039 -0.731 0.069 C 14.883 -0.021 14.741 0 14.599 0.022 c -0.254 0.04 -0.506 0.086 -0.758 0.141 c -0.128 0.028 -0.255 0.061 -0.382 0.093 c -0.262 0.066 -0.522 0.137 -0.781 0.22 c -0.111 0.036 -0.221 0.077 -0.331 0.115 c -0.269 0.095 -0.536 0.194 -0.8 0.307 c -0.093 0.04 -0.184 0.085 -0.276 0.128 c -0.275 0.126 -0.548 0.257 -0.815 0.403 c -0.072 0.04 -0.142 0.084 -0.213 0.126 c -0.282 0.162 -0.56 0.329 -0.831 0.514 c -0.044 0.03 -0.086 0.065 -0.13 0.095 C 8.989 2.369 8.701 2.582 8.423 2.815 l 0 0 c -0.288 0.241 -0.572 0.49 -0.842 0.76 C -3.732 14.34 -4.744 39.272 23.096 66.904 c 16.498 16.622 32.035 22.96 44.167 22.96 c 8.188 0 14.824 -2.886 19.162 -7.444 c 0.27 -0.27 0.52 -0.554 0.76 -0.842 c 0 0 0 0 0 0 c 0.232 -0.277 0.444 -0.564 0.649 -0.855 c 0.032 -0.045 0.067 -0.088 0.098 -0.134 c 0.184 -0.27 0.35 -0.547 0.511 -0.827 c 0.042 -0.073 0.088 -0.144 0.128 -0.218 c 0.146 -0.266 0.276 -0.537 0.401 -0.811 c 0.043 -0.094 0.089 -0.186 0.13 -0.28 c 0.113 -0.262 0.211 -0.528 0.305 -0.796 c 0.039 -0.112 0.081 -0.223 0.117 -0.336 c 0.082 -0.257 0.153 -0.516 0.219 -0.777 c 0.033 -0.129 0.065 -0.257 0.094 -0.386 c 0.055 -0.25 0.1 -0.501 0.14 -0.754 c 0.023 -0.144 0.044 -0.287 0.062 -0.432 c 0.03 -0.242 0.052 -0.484 0.068 -0.727 c 0.01 -0.158 0.018 -0.315 0.022 -0.473 c 0.007 -0.233 0.008 -0.465 0.003 -0.698 c -0.004 -0.169 -0.013 -0.338 -0.024 -0.507 c -0.014 -0.222 -0.031 -0.444 -0.057 -0.665 c -0.021 -0.18 -0.049 -0.359 -0.077 -0.539 c -0.033 -0.21 -0.067 -0.419 -0.111 -0.627 c -0.04 -0.189 -0.089 -0.376 -0.137 -0.564 c -0.051 -0.197 -0.1 -0.393 -0.161 -0.587 c -0.061 -0.196 -0.133 -0.389 -0.203 -0.583 c -0.066 -0.182 -0.129 -0.365 -0.204 -0.545 c -0.084 -0.202 -0.181 -0.398 -0.276 -0.596 c -0.08 -0.167 -0.154 -0.335 -0.242 -0.498 c -0.111 -0.209 -0.238 -0.41 -0.361 -0.614 c -0.089 -0.146 -0.171 -0.296 -0.267 -0.439 c -0.15 -0.225 -0.317 -0.441 -0.483 -0.658 c -0.087 -0.114 -0.165 -0.232 -0.256 -0.343 c -0.265 -0.324 -0.548 -0.639 -0.85 -0.941 l -8.159 -8.159 c -0.302 -0.302 -0.617 -0.584 -0.941 -0.85 c -0.111 -0.091 -0.228 -0.168 -0.341 -0.255 c -0.218 -0.166 -0.434 -0.334 -0.66 -0.484 c -0.143 -0.095 -0.291 -0.176 -0.437 -0.265 c -0.204 -0.124 -0.406 -0.251 -0.615 -0.362 c -0.163 -0.087 -0.331 -0.162 -0.497 -0.241 c -0.198 -0.095 -0.396 -0.192 -0.598 -0.276 c -0.18 -0.075 -0.364 -0.138 -0.547 -0.205 c -0.193 -0.07 -0.384 -0.141 -0.58 -0.202 c -0.196 -0.061 -0.394 -0.111 -0.592 -0.162 c -0.186 -0.048 -0.372 -0.096 -0.559 -0.136 c -0.21 -0.044 -0.42 -0.079 -0.631 -0.112 c -0.178 -0.028 -0.356 -0.056 -0.535 -0.077 c -0.222 -0.026 -0.444 -0.043 -0.667 -0.057 c -0.169 -0.011 -0.337 -0.02 -0.506 -0.024 c -0.096 -0.002 -0.192 -0.003 -0.287 -0.003 c -0.138 0 -0.275 0.002 -0.413 0.006 c -0.157 0.005 -0.313 0.012 -0.469 0.022 c -0.244 0.016 -0.488 0.039 -0.731 0.069 c -0.143 0.018 -0.285 0.039 -0.428 0.061 c -0.254 0.04 -0.506 0.086 -0.758 0.141 c -0.128 0.028 -0.255 0.061 -0.382 0.093 c -0.262 0.066 -0.522 0.137 -0.781 0.22 c -0.111 0.036 -0.221 0.077 -0.331 0.115 c -0.269 0.095 -0.536 0.194 -0.8 0.307 c -0.093 0.04 -0.184 0.085 -0.276 0.128 c -0.275 0.126 -0.548 0.257 -0.815 0.403 c -0.072 0.04 -0.142 0.084 -0.213 0.126 c -0.282 0.162 -0.56 0.329 -0.831 0.514 c -0.044 0.03 -0.086 0.065 -0.13 0.095 c -0.293 0.205 -0.581 0.418 -0.859 0.651 l 0 0 c -0.288 0.241 -0.572 0.49 -0.842 0.76 l -5.52 5.52 c -0.354 0.354 -0.817 0.53 -1.28 0.53 c -0.463 0 -0.927 -0.177 -1.28 -0.53 L 28.272 37.867 c -0.707 -0.707 -0.707 -1.854 0 -2.561 l 5.52 -5.52 c 0.27 -0.27 0.52 -0.554 0.761 -0.842 c 0 0 0 0 0 0 c 0.232 -0.277 0.444 -0.564 0.649 -0.855 c 0.032 -0.045 0.067 -0.088 0.098 -0.134 c 0.184 -0.27 0.35 -0.547 0.511 -0.827 c 0.042 -0.073 0.088 -0.144 0.128 -0.218 c 0.146 -0.266 0.276 -0.537 0.401 -0.811 c 0.043 -0.094 0.089 -0.186 0.13 -0.28 c 0.113 -0.262 0.211 -0.528 0.305 -0.796 c 0.039 -0.112 0.081 -0.223 0.117 -0.336 c 0.082 -0.257 0.153 -0.516 0.219 -0.777 c 0.033 -0.129 0.065 -0.257 0.094 -0.386 c 0.055 -0.25 0.1 -0.501 0.14 -0.754 c 0.023 -0.144 0.044 -0.287 0.062 -0.432 c 0.03 -0.242 0.052 -0.484 0.068 -0.727 c 0.011 -0.158 0.018 -0.315 0.022 -0.473 c 0.007 -0.233 0.008 -0.465 0.003 -0.698 c -0.004 -0.169 -0.013 -0.338 -0.024 -0.507 c -0.014 -0.222 -0.031 -0.444 -0.057 -0.665 c -0.021 -0.18 -0.049 -0.359 -0.077 -0.539 c -0.033 -0.21 -0.068 -0.419 -0.111 -0.627 c -0.04 -0.189 -0.089 -0.376 -0.137 -0.564 c -0.051 -0.197 -0.1 -0.393 -0.161 -0.587 c -0.061 -0.196 -0.133 -0.389 -0.203 -0.583 c -0.066 -0.182 -0.129 -0.365 -0.204 -0.545 c -0.084 -0.202 -0.181 -0.398 -0.276 -0.596 c -0.08 -0.167 -0.154 -0.335 -0.242 -0.498 c -0.111 -0.209 -0.238 -0.41 -0.361 -0.614 c -0.089 -0.146 -0.171 -0.296 -0.267 -0.439 c -0.15 -0.225 -0.317 -0.441 -0.483 -0.658 c -0.087 -0.114 -0.165 -0.232 -0.256 -0.343 c -0.265 -0.324 -0.548 -0.639 -0.85 -0.941 l -8.159 -8.159 c -0.302 -0.302 -0.617 -0.584 -0.941 -0.85 c -0.111 -0.091 -0.228 -0.168 -0.342 -0.255 c -0.218 -0.166 -0.434 -0.334 -0.66 -0.484 c -0.143 -0.095 -0.291 -0.176 -0.437 -0.265 c -0.204 -0.124 -0.406 -0.251 -0.615 -0.362 c -0.163 -0.087 -0.331 -0.162 -0.497 -0.241 c -0.198 -0.095 -0.396 -0.192 -0.598 -0.276 c -0.18 -0.075 -0.364 -0.138 -0.547 -0.205 c -0.193 -0.07 -0.384 -0.141 -0.58 -0.202 c -0.196 -0.061 -0.394 -0.111 -0.592 -0.162 c -0.186 -0.048 -0.372 -0.096 -0.559 -0.136 c -0.21 -0.044 -0.42 -0.079 -0.631 -0.112 c -0.178 -0.028 -0.356 -0.056 -0.535 -0.077 c -0.222 -0.026 -0.444 -0.043 -0.667 -0.057 c -0.169 -0.011 -0.337 -0.02 -0.506 -0.024 C 16.831 -0.135 16.735 -0.136 16.639 -0.136 L 16.639 -0.136 z" style="stroke: none; stroke-width: 1; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1;" transform=" matrix(1 0 0 1 0 0) " stroke-linecap="round" />
              </g>
            </svg>
            <span class="ml-3">
              {!! @$home->phone !!}
            </span>
              </a>
          </div>
        </div>
        <div class="col-md-3">
          <h3 class="mt-3">Love U Travel</h3>
          <ul class="list-unstyled">
            <li class="mt-4"><a href="{{url('about')}}">{{ __('messages.about_us') }}</a></li>
            <li class="mt-3"><a href="{{url('contact')}}">{{ __('messages.contact_us') }}</a></li>
            <li class="mt-3"><a href="{{url('terms-condition')}}">{{ __('messages.terms_and_conditions') }}</a></li>
            <li class="mt-3"><a href="{{url('privacy-policy')}}">{{ __('messages.privacy_policy') }}</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h3 class="mt-3">{{ __('messages.discover') }}</h3>
          <ul class="list-unstyled">
            <li class="mt-4"><a href="{{url('hotels')}}">{{ __('messages.hotels') }}</a></li>
            <li class="mt-3"><a href="{{url('tours')}}">{{ __('messages.tours') }}</a></li>
            <li class="mt-3"><a href="{{url('reviews')}}">{{ __('messages.reviews') }}</a></li>
          </ul>
        </div>
        <div class="col-md-2">
          <h3 class="mt-3">{{ __('messages.more') }}</h3>
          <ul class="list-unstyled">
            <li class="mt-4"><a href="{{url('faqs')}}">{{ __('messages.faqs') }}</a></li>
            <!-- <li class="mt-3"><a href="">Help center</a></li> -->
            <!-- <li class="mt-3"><a href="">My Bookings</a></li> -->
          </ul>
        </div>
        <div class="col-md-1 mt-3">
          {{-- <div>
            <select style="width: 100px;border: navajowhite;box-shadow: 0px 0px 5px 0px #ccc;height: 40px; padding: 0px 10px;">
              <option>English</option>
              <option>Polski</option>
              <option>中文</option>
              <option>日本語</option>
              <option>Deutsch</option>
              <option>Français</option>
              <option>Español</option>
              <option>Русский</option>
              <option>Português</option>
            </select>
          </div> --}}
          {{-- <div class="mt-3">
            <select id="currency-selector" style="width: 100px;border: navajowhite;box-shadow: 0px 0px 5px 0px #ccc;height: 40px; padding: 0px 10px;">
              <option >Select Currency</option>
              <option value="EUR">EUR</option>
              <option value="USD">USD</option>
              <option value="AED">AED</option>
            </select>
          </div> --}}
        </div>
      </div>
      <div class="row mt-5 pb-5">
        <div class="col-md-12">
          © 2024 <a href="{{url('/')}}" style="color: #476ccd !important;">loveutravel</a>, {{ __('messages.all_rights_reserved') }}.
        </div>
      </div>
    </div>
  </div>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  {{-- <script>
    $(document).ready(function() {
      // Set Euro as the default currency
      var defaultCurrency = 'EUR';
      $('#currency-selector').val(defaultCurrency);
      
      // Trigger currency conversion on page load
      convertCurrency(defaultCurrency);
      
      // Bind change event to currency selector
      $('#currency-selector').change(function() {
        var selectedCurrency = $(this).val();
        // Trigger currency conversion when the user selects a different currency
        convertCurrency(selectedCurrency);
      });
      
      function convertCurrency(currency) {
        // Make an AJAX request to fetch exchange rates for the selected currency
        $.ajax({
          url: 'https://api.currencyapi.com/v3/latest?apikey=cur_live_4Im968Bt0kGakkCQ8i6mhqKyDHPz02we9nPaZEgP',
          type: 'GET',
          data: { base: 'EUR', symbols: currency },
          success: function(response) {
            var exchangeRate = response.data[currency].value;
            // Perform calculations using the exchange rate
            updatePrices(exchangeRate);
          },
          error: function(xhr) {
            console.log('Error fetching exchange rates: ' + xhr.responseText);
          }
        });
      }
      
      function updatePrices(exchangeRate) {
        // Update displayed prices based on the exchange rate for each hotel record
        $('.price').each(function() {
          var originalPriceStr = $(this).data('original-price');
          var currencyCode = originalPriceStr.split(' ')[0];
          var originalPrice = parseFloat(originalPriceStr.split(' ')[1]);
          var convertedPrice = originalPrice * exchangeRate;
          $(this).text(convertedPrice.toFixed(2));
        });
      }
    });
  </script> --}}
  <script>
  function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
    }).catch(err => {
      console.error('Failed to copy: ', err);
    });
  }
</script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
  <script>
    const phoneInputField = document.querySelector("#phone");
    const phoneInput = window.intlTelInput(phoneInputField, {
      utilsScript:
      "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });
  </script>
  <script>
    $('.full-slider .slider').slick({
      slidesToShow: 5,
      slidesToScroll: 1,
      arrows: true,
      prevArrow: '<button type="button" class="slick-prev">Previous</button>',
      nextArrow: '<button type="button" class="slick-next">Next</button>',
      responsive: [
      {
        breakpoint: 1200,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
      ]
    });
    
  </script>
  <script type="text/javascript" src="{{asset('js/moment.min.js')}}"></script>
  <script type="text/javascript" src="{{asset('js/daterangepicker.min.js')}}"></script>
  <script src="{{asset('user/js/script.js')}}"></script>
  <script src="{{asset('js/popper.min.js')}}"></script>
  <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
  <script src="https://kit.fontawesome.com/f5eb8f10bc.js"></script>
  <div id="google_translate_element" style="display: none;"></div>

  <script type="text/javascript">
    function googleTranslateElementInit() {
      new google.translate.TranslateElement({
        pageLanguage: 'en',
        autoDisplay: false
      }, 'google_translate_element');
    }
  </script>
  
  <script type="text/javascript"
  src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
</script>
<script>
    function translateLanguage(locale) {
        window.location.href = "/lang/" + locale;
    }
</script>

@yield('script')
</body>
</html>
