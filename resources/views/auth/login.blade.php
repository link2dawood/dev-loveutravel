@extends('layouts.front')
@section('content')
<style>
    .btn-user: hover{
        background-image: linear-gradient(180deg, #313331 10%, #224abe 100%) !important;
    }
    .sign-ups{
      color: #3e6bca;
    }
    .sign-ups: hover{
      color: #7469B6;
    }
</style>
<div class="container">
    <div class="row" style="box-shadow: 0px 0px 13px -6px;">
      <div class="col-md-6 pl-0">
        <div class="sign-up">
          <h1 class="px-5 pt-5" style="font-size: 75px;color: white;">{{ __('messages.discover_outside') }}</h1>
        </div>
      </div>
      <div class="col-md-6 px-5 pt-5" style="">
        <h1 class="text-center mt-3" style="font-size: 50px;">{{ __('messages.sign_in') }}</h1>
        <div>

        <form method="POST" action="{{ route('login') }}">
        @csrf
          <label for="basic-url">{{ __('messages.email') }}</label>
          <div class="input-group mb-3">
          <input type="email" class="form-control form-control-user @error('email') is-invalid @enderror" id="exampleInputEmail" aria-describedby="emailHelp"
            placeholder="Enter Email Address..." name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
          </div>
          <label for="basic-url">{{ __('messages.password') }}</label>
          <div class="input-group mb-3">
          <input type="password" class="form-control form-control-user @error('password') is-invalid @enderror"
            id="exampleInputPassword" name="password" placeholder="Password" required autocomplete="current-password">
            @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="text-right mt-5 sign-up-forgot">
          <a href="{{ url('password/reset') }}" class="font-weight-bold">{{ __('messages.forgot_password') }}</a>
          </div>
          <div class="input-group my-3">
            <input type="checkbox" name="" class="mr-2"> {{ __('messages.agree_policy') }}
          </div>
          <div class="input-group mb-3">
            <button class="btns border-0">{{ __('messages.sign_in') }}</button>
          </div>
        </form>
          <!-- Do not have an account? <a href="{{url('register')}}" class="sign-ups">Sign Up</a> -->
          <div class="input-group mb-3 mt-5">
            <a href="" class="text-center font-weight-bold text-dark border-0 w-100">{{ __('messages.sign_in_hotels') }}</a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
