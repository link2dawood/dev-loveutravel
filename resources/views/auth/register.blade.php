@extends('layouts.front')

@section('content')
<style>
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
          <h1 class="px-5 pt-5" style="font-size: 75px;color: white;">Discover the exciting World of outside</h1>
        </div>
      </div>
      <div class="col-md-6 px-5 pt-5" style="">
        <h1 class="text-center mt-3" style="font-size: 50px;">Sign Up</h1>
        <div>
        <form method="POST" action="{{ route('register') }}">
                        @csrf
          <label for="basic-url">Name</label>
          <div class="input-group mb-3">
          <input type="text" class="form-control form-control-user @error('name') is-invalid @enderror" id="exampleFirstName" placeholder="Enter Name" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                        @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
          </div>
          <label for="basic-url">Email</label>
          <div class="input-group mb-3">
          <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

@error('email')
<span class="invalid-feedback" role="alert">
    <strong>{{ $message }}</strong>
</span>
@enderror
          </div>
          <label for="basic-url">Password</label>
          <div class="input-group mb-3">
          <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

@error('password')
<span class="invalid-feedback" role="alert">
    <strong>{{ $message }}</strong>
</span>
@enderror
          </div>
          <label for="basic-url">Confirm Password</label>
          <div class="input-group mb-3">
          <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
          </div>
          <div class="input-group my-3">
            <input type="checkbox" name="" class="mr-2"> I agree with the booking and cancellation policy
          </div>
          <div class="input-group mb-3">
            <button class="btns border-0">Sign Up</button>
          </div>
        </form>
          Already have an account? <a href="{{url('login')}}" class="sign-ups">Sign in</a>
          <div class="input-group mb-3 mt-5">
            <a href="" class="text-center font-weight-bold text-dark border-0 w-100">SIGN UP FOR HOTELS</a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
