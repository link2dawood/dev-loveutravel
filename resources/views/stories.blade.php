@extends('layouts.front')
@section('content')
<style>
    /* General Styling */
    .hotel-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hotel-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .hotel-title a:hover {
        color: #007bff;
        text-decoration: underline;
    }
    
    .hotel-description {
        font-size: 0.95rem;
        line-height: 1.6;
    }
    
    /* Button Styling */
    /* .col-md-3 {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%; /* Ensures the button column fills the entire height of the row */
    } */
    
    .btn {
        min-width: 120px;
        text-align: center;
    }
    
    Responsive Adjustments
    @media (max-width: 768px) {
        .hotel-card {
            flex-direction: column;
        }
        
        .hotel-card img {
            border-bottom: 1px solid #ddd;
        }
        
        .col-md-3 {
            height: auto; /* Adjust height for smaller screens */
            margin-top: 10px;
        }
    }
    
</style>
<div class="main">
    <div class="section">
        @php
        $stories_imge = App\Models\PageImage::where('page_name','stories')->get()->first();
        if($stories_imge == null){
           $image_url = asset('upload/landmark.jpg'); 
        }else{
            $image_url = url('/storage/Files/'. @$stories_imge->image); 

        }
    
        @endphp
        <div class="col-md-12 px-0" style="background-image: url('{{ $image_url }}'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 500px;">
            <div class="header-main">
                <div class="container contents" >
                    <div>
                        <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.stories_blogs') }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="mt-5">
        <div class="container my-5">
            @foreach($stories as $val)
            <div class="row justify-content-center align-items-center hotel-card shadow-sm p-3 bg-white rounded">
                <!-- Image Column -->
                <div class="col-md-3 p-0">
                    <a href="{{url('stories-detail', $val->id)}}">
                    <img 
                    class="img-fluid h-100 rounded-start" 
                    src="{{asset('storage/upload'.'/'.$val->featured_img)}}" 
                    alt="{{$val->title}}">
                </a>
                </div>
                <!-- Content Column -->
                <div class="col-md-7 mt-2">
                    <h2 class="hotel-title">
                        <a href="{{url('stories-detail', $val->id)}}" class="text-dark text-decoration-none">
                        
                            {!! app()->getLocale() === 'zh' ? @$val->title_zh :  @$val->title !!}
                        </a>
                    </h2>
                    <p class="hotel-description text-muted">
                        
                        {!! \Illuminate\Support\Str::limit(app()->getLocale() === 'zh' ? @$val->description_zh : @$val->description, 400) !!}

                    </p>
                </div>
                <!-- Button Column -->
                <div class="col-md-2 d-flex align-items-center justify-content-center">
                    <a href="{{url('stories-detail', $val->id)}}" class="btn btns btn-lg text-center">{{ __('messages.view_details') }}</a>
                </div>
            </div>
            <hr>
            @endforeach
        </div>
    </section>
</div>

@endsection