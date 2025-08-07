@extends('layouts.front')
@section('content')
<section>
@php
        $stories_imge = App\Models\PageImage::where('page_name','reviews')->get()->first();
        if($stories_imge == null){
           $image_url = asset('upload/landmark.jpg'); 
        }else{
            $image_url = url('/storage/Files/'. @$stories_imge->image); 

        }

        @endphp
    <div class="col-md-12 px-0">
    <div class="header-main" style="background-image: url('{{ $image_url }}');">
            <div class="container contents">
                <div>
                    <h1 class="text-light main-heading text-center" style="font-size: 80px;padding-top: 150px;margin-left: 107px;">{{ __('messages.testimonials_reviews') }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>
<section>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 px-3 ma-top" style="margin-top: 120px;">
                        <h1 class="text-center main-heading" style="font-size: 60px; font-weight: 900;">{{ __('messages.testimonials_reviews') }}</h1>
                    </div>
                    <div class="col-md-12 px-5 py-4">
                        <div class="full-slider" style="width: 100%;">
                            <div class="slider">
                                @foreach ($reviews as $val)
                                {{-- @dd($reviews) --}}
                                <div class="slick-slide">
                                    <div class="card" style="">
                                        <div style="height: 200px; display: flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 10px;">
                                            <img class="card-img-top-main" 
                                            src="{{ asset('storage/images/' . $val->image) }}" 
                                            alt="Card image cap" 
                                            style="max-width: 100%; max-height: 100%; object-fit: cover;">
                                        </div>
                                        <div class="card-body">
                                            <h3 class="card-title font-weight-bold text-dark nameeclips">{{ $val->title }}
                                            </h3>
                                            <p class="card-text text-dark ellipsis">
                                                {{ $val->hotel }}
                                            </p>
                                            <div class="reviews mb-4 d-flex">
                                                <span class="text-dark ellipsis" style="font-size: 13px; margin-left: 28px;">
                                                    {{ $val->description }}</span>
                                                </div>
                                                <div class="ratings mb-2">
                                                    @php
                                                    $rating = $val->rating;
                                                    $rating = is_numeric($rating) ? (int) $rating : 0;
                                                    $rating = min(max($rating, 0), 5); // Ensure $rating is between 0 and 5
                                                    @endphp
                                                    @for ($i = 0; $i < $rating; $i++)
                                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                                    @endfor
                                                    <span class="text-dark ml-3" style="font-size: 13px;">{{ $val->rating }} Star Rating</span>
                                                </div>
                                                <!-- <a href="{{ url('hotels/detail/' . $val->id) }}" class="btns">View Details</a> -->
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection
