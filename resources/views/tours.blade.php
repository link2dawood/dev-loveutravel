@extends('layouts.front')
@section('content')
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
<style>
    
    .slider-content {
        text-align: left;
    }
    
    .slider-content h2 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
        font-weight: bold;
    }
    
    .slider-content h3 {
        font-size: 1.25rem;
        font-weight: bold;
    }
    
    .slider-content p {
        font-size: 1rem;
        line-height: 1.6;
    }
    
    .slider-content a {
        text-decoration: none;
        font-weight: bold;
        color: black;
        border-bottom: 1px solid black;
    }
    
    .carousel-inner img {
        width: 100%;
        height: auto;
    }
    .description {
    display: -webkit-box;
    -webkit-line-clamp: 10; /* Restrict to 10 lines */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis; /* Add ellipsis for truncated content */
    max-height: calc(1.2em * 10); /* Adjust based on line height */
    line-height: 1.2em; /* Set consistent line height */
}

</style>
@php
        $stories_imge = App\Models\PageImage::where('page_name','tours')->get()->first();
        if($stories_imge == null){
           $image_url = asset('upload/landmark.jpg'); 
        }else{
            $image_url = url('/storage/Files/'. @$stories_imge->image); 

        }

        @endphp
<div class="section">
    <div class="col-md-12 px-0">
        <div class="header-main" style="background-image: url('{{$image_url}}'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 500px;">
            <div class="container contents">
                <div>
                    <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.packages_and_tours') }}</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="section mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-center pt-3">{{ __('messages.embark_adventure') }}</h2>
                <p class="text-center">{{ __('messages.embark_description') }}</p>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5">
    <h1 class="text-center">{{ __('messages.tours_from') }}</h1>
    <div id="belmondCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
            @foreach($tours as $val)
                <div class="row">
                    <div class="col-md-6 d-flex align-items-center mt-3">
                        <div class="slider-content">
                            <h2>{!! app()->getLocale() === 'zh' && !empty($val->title_zh) ? $val->title_zh : $val->title !!}</h2>
                            <h3>$ {{ $val->price }}</h3>
                            <div class="description">
                                {!! app()->getLocale() === 'zh' && !empty($val->description_zh) ? $val->description_zh : $val->description !!}
                            </div>
                            <a href="{{ url('tours-detail', $val->id)}}">{{ __('messages.learn_more') }}</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ url('tours-detail', $val->id) }}">
                            <img src="{{ asset('storage/upload/' . $val->featured_img) }}" class="d-block w-100" alt="Suite Image">
                        </a>
                    </div>
                </div>
                <hr>
            @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
