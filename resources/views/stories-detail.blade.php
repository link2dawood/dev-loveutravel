@extends('layouts.front')
@section('content')
<style>
    .header-main {
        background-image: url({{ isset($stories['featured_img']) ? asset('storage/upload/' . $stories['featured_img']) : asset('images/default-bg.jpg') }});
        background-size: cover;
        background-position: center;
    }
    .ellipsis{
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        line-clamp: 3;
        -webkit-box-orient: vertical;
    }
    .nameeclips {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        line-clamp: 1;
        -webkit-box-orient: vertical;
    }
    .breadcrumb{
        background-color: transparent !important;
    }
</style>
<div class="section">
    <div class="col-md-12 px-0">
        <div class="header-main">
            <div class="container contents">
                <div>
                    <h1 class="text-light main-heading text-center" style="font-size: 80px; padding-top: 150px; margin-left: 107px;">
                        
                        {!! app()->getLocale() === 'zh' ? @$stories['title_zh'] :  @$stories['title'] !!}
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>
<section>
    <div class="container">
    <nav aria-label="breadcrumb" class="no-bg">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{url('/stories')}}">Stories</a></li>
            <li class="breadcrumb-item active" aria-current="page"> {!! app()->getLocale() === 'zh' ? @$stories['title_zh'] :  @@$stories['title'] !!}</li>
        </ol>
    </nav>
</div>
</section>
<section class="story-detail py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <!-- Title -->
                <h1 class="display-4 text-dark font-weight-bold mb-4">
                {!! app()->getLocale() === 'zh' ? @$stories['title_zh'] :  @@$stories['title'] !!}
                </h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <!-- Description -->
                <div class="story-description p-4 rounded shadow-sm" style="line-height: 1.8;">
                    {!! app()->getLocale() === 'zh' ? @$stories['description_zh'] :  @$stories['description'] ?? '<p class="text-muted">Description not available.</p>' !!}
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 px-3 ma-top" style="margin-top: 120px;">
                <h1 class="text-center main-heading" style="font-size: 60px; font-weight: 900;">{{ __('messages.explore') }}</h1>
            </div>
            <div class="col-md-12 px-5 py-4">
                <div class="full-slider" style="width: 100%;">
                    <div class="slider">
                        @foreach ($blogs as $val)
                        <div class="slick-slide">
                            <div class="card h-100">
                                <img class="card-img-top-main" src="{{ asset('storage/upload/' . $val->featured_img) }}"
                                alt="Card image cap" style="max-width: 100%; max-height: 100%; object-fit: cover;">
                                <div class="card-body">
                                    <h3 class="card-title font-weight-bold text-dark nameeclips">{!! app()->getLocale() === 'zh' ? @$val->title_zh :  @$val->title !!}
                                    </h3>
                                    <p class="card-text text-dark ellipsis">
                                       
                                        {!! app()->getLocale() === 'zh' ? strip_tags($val->description_zh) :  strip_tags($val->description) !!}
                                    </p>
                                    <a href="{{ url('stories-detail/' . $val->id) }}" class="btns">{{ __('messages.view_details') }}</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection