	@extends('layouts.front')
    @section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style type="text/css" media="screen">
        
        .hotel-facilities {
            column-count: 3;
            column-gap: 20px; /* Adjust the gap between columns as needed */
        }
        
        
        
        .reserves :hover{
            color: white;
        }
        .dropdown-toggle::after{
            content: unset !important;
        }
        .search-input, select:focus-visible{
            border: 1px solid !important;
        }
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            text-transform: lowercase ;
        }
        
        .ui-autocomplete{
            background-color: white !important;
            width: 100px;
            color: black !important;
            border-bottom: 1px;
        }
        li{
            text-decoration: none;
            border-bottom: 1px;
        }
        a{
            text-decoration: none;
            color: black;
            border-bottom: 1px;
        }
        a:hover{
            text-decoration: none;
            color: white;
        }
        
        .loader {
            position: relative;
            text-align: center;
            margin: 15px auto 35px auto;
            z-index: 9999;
            display: block;
            width: 80px;
            height: 80px;
            border: 10px solid rgba(0, 0, 0, .3);
            border-radius: 50%;
            border-top-color: #000;
            animation: spin 1s ease-in-out infinite;
            -webkit-animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to {
                -webkit-transform: rotate(360deg);
            }
        }
        
        @-webkit-keyframes spin {
            to {
                -webkit-transform: rotate(360deg);
            }
        }
        
        .modal-content {
            border-radius: 0px;
            box-shadow: 0 0 20px 8px rgba(0, 0, 0, 0.7);
        }
        
        .modal-backdrop.show {
            opacity: 0.75;
        }
        
        .loader-txt {
            p {
                font-size: 13px;
                color: #666;
                small {
                    font-size: 11.5px;
                    color: #999;
                }
            }
        }
        
        #output {
            padding: 25px 15px;
            background: #222;
            border: 1px solid #222;
            max-width: 350px;
            margin: 35px auto;
            p.subtle {
                color: #555;
                font-style: italic;
                font-family: 'Roboto', sans-serif !important;
            }
            h4 {
                font-weight: 300 !important;
                font-size: 1.1em;
                font-family: 'Roboto', sans-serif !important;
            }
            p {
                font-family: 'Roboto', sans-serif !important;
                font-size: 0.9em;
                b {
                    text-transform: uppercase;
                    text-decoration: underline;
                }
            }
        }
        a{
            text-decoration: none;
            color: black;
            border-bottom: 1px;
        }
        a:hover{
            text-decoration: none;
            /*color: #7469B6;*/
        }
    </style>
    <div class="container px-0 mt-2">
        <div class="row">
            <div class="col-md-9">
                <div class="tabs1">
                    <div id="tabs-nav" class="tabs-navs1">
                        <a href="#tab1">
                            <div class="tabss1">
                                <span>{{ __('messages.overview') }}</span>
                            </div>
                        </a>
                        <a href="#tab2">
                            <div class="tabss1">
                                <span>{{ __('messages.info_prices') }}</span>
                            </div>
                        </a>
                        <a href="#tab3">
                            <div class="tabss1">
                            <span>{{ __('messages.facilities') }}</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-3 px-0">
        <div id="tab1" class="row">
            <div class="col-md-6">
                {{-- @dd($hotels[0]) --}}
                <h4 class="font-weight-bold">{{$hotels->HotelName}}
                    @if($hotels->Category >= 1)
                    -  {{$hotels->Category}} STAR HOTEL
                    @endif
                </h4>
                {{-- <h6 class="font-weight-bold">{{$hotels->Category}} HOTEL</h6> --}}
                <p><i class="fa-solid fa-location-dot"></i> {{$hotels->Location}}</p>
            </div>
            <div class="col-md-6 d-flex justify-content-end align-items-center">
                <i class="fa-regular fa-heart" style="font-size: 30px;"></i>
                <a href="#reserves" class="reserves search-btn ml-4 d-flex justify-content-center align-items-center" style="width: 153px;height: 60px;">{{ __('messages.available_rooms') }}</a>
            </div>
            <div class="col-md-8">
                <div class="full-slider" style="width: 100%;">
                    <div class="simple-slider">
                        <img style="width: 100%;height: 500px;" id="displayedImage" src="{{ asset('storage/images/'. $hotels->Thumbnail) }}">
                    </div>
                    
                    <div class="slider">
                        
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body d-flex justify-content-end align-items-center">
                        <div>
                            <h6 class="p-0 m-0">{{ __('messages.rated_excellent') }} </h6>
                            <p class="p-0 m-0" style="font-size: 13px;text-align: right;">15 {{ __('messages.reviews') }}
                            </p>
                        </div>
                        <div class="ml-3 d-flex align-items-center text-white px-2" style="background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);border-radius: 5px;">
                            4.5
                        </div>
                    </div>
                    <hr class="m-0">
                    <div class="card-body d-flex justify-content-end align-items-center">
                        <div>
                            <h6 class="p-0 m-0">{{ __('messages.location_rating') }}
                            </h6>
                        </div>
                        <div class="ml-3 d-flex align-items-center text-white px-2" style="background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);border-radius: 5px;">
                            8.6
                        </div>
                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-body d-flex justify-content-end align-items-center">
                        <div style="width: 100%">
                            <iframe width="100%" height="450" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q={{$hotels->Location}}&output=embed"></iframe>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-9 px-5">
                    <h4 style=" font-weight: 600;">{{ __('messages.description') }}    </h4>
                    <p>
                     
                        {!! app()->getLocale() === 'zh' ? @$hotels->description_zh :  @$hotels->Description !!}
                    </p>
                    
                    
                    <div class="hotel-facilities">
                        {!! $hotels->HotelFacilities !!}
                    </div>
                </div>
                <!-- <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <div>
                                <h4>Property highlights</h4>
                                <p><i class="fa-solid fa-square-parking"></i> <small>Free private parking available at the hotel</small></p>
                                
                                <a href="#reserves" class="search-btn btn-lg btn-block" style="height: 50px;">Reserve</a>
                                <button class="btn-gradient  btn-lg btn-block mt-3" style="height: 50px;font-size: medium;"><i class="fa-regular fa-heart"></i> Saved the property</button>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
        <div id="tab2">
            <div class="row">
                <div class="col-md-12 pl-5" id="reserves">
                    <h4 class="mt-5" style=" font-weight: 600;">{{ __('messages.available_rooms') }}
                    </h4>
                    <div class="d-flex">
                        {{-- <form action="{{url('')}}" method="GET">
                            <input type="text" class="search-input search-input1-2 search-input1" name="daterange" value="" placeholder="Checkin - Checkout" value="" style="height: 60px !important; width: 350px; text-align: center; margin-left: -4px; border-left: 1px solid !important;" value="{{@$req['search_input']}}">
                            <div>
                                <input type="text" id="selectedValue" class="search-input search-input1 head-search-3 search-input2-3" name="rooms" style="height: 60px !important;width: 330px;position: relative;border-left: 1px solid !important;text-align: center !important;" placeholder="0 Rooms, 0 Adults, 0 Children" onclick="toggleDropdown(event)">
                                <div class="dropdown" style=" text-align: center;">
                                    <div class="dropdown-content">
                                        <div class="dec-inc">
                                            <i class="decrease" data-type="rooms">-</i>
                                            <span>Rooms</span>
                                            <i class="increase" data-type="rooms">+</i>
                                        </div>
                                        <div class="dec-inc">
                                            <i class="decrease" data-type="adults">-</i>
                                            <span>Adults</span>
                                            <i class="increase" data-type="adults">+</i>
                                        </div>
                                        <div class="dec-inc">
                                            <i class="decrease" data-type="children">-</i>
                                            <span>Children</span>
                                            <i class="increase" data-type="children">+</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="search_button" id="search_button" class="search-btn" style="border-radius: 0px !important;height: 60px !important;">Search</button>
                        </form> --}}
                    </div>
                    {{-- @dd($Hotelrooms) --}}
                    @if(!empty($Hotelrooms))
                    @foreach($Hotelrooms as $val)
                    <form action="{{url('hotel-booking/'.$hotels->id)}}" method="GET">
                        <div class="mt-4 row d-flex justify-content-center" style="box-shadow: 0px 0px 1px 0px;">
                            <div class="col-md-3 pl-0">
                                <img style="width: 100%;height: 100%;" src="{{asset('storage/images/'. $val['Thumbnail'])}}" alt="">
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <div class="">
                                    <h2><a href=""></a></h2>
                                    <h4><strong>{{$val['Name']}}</strong></h4>
                                    <div class="d-flex">
                                        <input type="number" name="rooms" placeholder="{{ __('messages.rooms') }}" class="form-control" min="0">
                                        <input type="number" name="nights" placeholder="{{ __('messages.nights') }}" class="form-control ml-2" min="0">
                                        <input type="number" name="guests" placeholder="{{ __('messages.guests') }}" class="form-control ml-2" min="0">
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="">
                                    <div class="d-flex justify-content-center">
                                        <div>
                                            <div class="d-flex ">
                                                @php
                                                $currency = session('currency', @$val['Currency']);
                                                $exchangeRate = session('exchange_rate', 1);
                                                $convertedPrice = @$seasons[$val['id']]['price'] * $exchangeRate;
                                                @endphp
                                                {{-- <h5><del>₹ 500</del></h5> --}}
                                                @if(isset($seasons[$val['id']]))
                                                {{-- <h1 class="ml-3" style="font-size: 25px;color: #7469B6;">{{$val['Currency']}}{{$seasons[$val['id']]['price']}}</h1> --}}
                                                <h1 class="ml-3" style="font-size: 25px;color: #7469B6;">{{ $currency }} {{ number_format($convertedPrice, 2) }}</h1>
                                                @else
                                                <h1 class="ml-3" style="font-size: 25px;color: #7469B6;">Price Not Available</h1>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="badge badge-warning">{{ $home->discount }}% OFF</span>
                                                <span>(/{{ __('messages.per_night') }}
                                                )</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        {{-- <form action="{{url('hotel-booking/'.$hotels->id)}}" method="GET"> --}}
                                            <input type="hidden" name="id" value="{{$hotels->id}}">
                                            <input type="hidden" name="type" value="{{$val['Name']}}">
                                            <input type="hidden" name="hotel_name" value="{{$hotels->HotelName}}">
                                            <input type="hidden" name="address" value="{{$hotels->Location}}">
                                            <input type="hidden" name="price" value="{{$seasons[$val['id']]['price']}}">
                                            <input type="hidden" name="currency" value="{{$val['Currency']}}">
                                            <input type="hidden" name="searchcode" value="{{$hotels->HotelSearchCode}}">
                                            <!-- Include the new input value -->
                                            {{-- <input type="hidden" name="guests" value="{{$req->guests}}"> --}}
                                            <button type="submit" class="search-btn mt-4 d-flex justify-content-center align-items-center" style="width: 153px;height: 50px;">{{ __('messages.book_now') }}
                                            </button>
                                            {{-- </form> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        @endforeach
                        @else
                        <div class="mt-4 row d-flex justify-content-center" style="box-shadow: 0px 0px 1px 0px;">
                            <div class="col-md-6 d-flex align-items-center">
                                <div>
                                    <h4>No Rooms Found!</h4>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        {{-- <div class="mt-4 row d-flex justify-content-center" style="box-shadow: 0px 0px 1px 0px;">
                            <div class="col-md-3 pl-0">
                                <img style="width: 100%;height: 100%;" src="https://source.unsplash.com/1280x720/?hotel" alt="">
                            </div>
                            <div class="col-md-6">
                                <h2><a href="{{url('booking/'. $hotels->HotelId.'?search_input='.$req['search_input)}}">The Ritch Sucches</a></h2>
                                <p>50 central park south</p>
                                <div class="ratings mb-2">
                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                    <span class="text-dark ml-3" style="font-size: 13px;">4.0 Star Hotel</span>
                                </div>
                                <div class="reviews mb-4 d-flex">
                                    <span class="dots ml-0"></span>
                                    <span class="dots"></span>
                                    <span class="dots"></span>
                                    <span class="dots"></span>
                                    <span class="dots"></span>
                                    <span class="text-dark" style="font-size: 13px; margin-left: 28px;">8,5 Very Good 134 reviews</span>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="">
                                    <div class="d-flex justify-content-center">
                                        <div>
                                            <div class="d-flex ">
                                                <h5><del>₹ 500</del></h5>
                                                <h1 class="ml-3" style="font-size: 25px;color: #7469B6;">$260</h1>
                                            </div>
                                            <div>
                                                <span class="badge badge-warning">Saving 50%</span>
                                                <span>(/per night)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <a href="{{url('booking/'. $hotels->HotelId.'?search_input='.$req['search_input)}}" class="btns mt-4">Book Now</a>
                                        
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
            <div id="tab3" class=" pl-3 mt-4">
              
                <div class="justify-content-center hotel-facilities" id="room_facilities">
                    {!! $hotels->RoomFacilities !!}
                </div>
            </div>
            <hr>
            {{-- <div id="tab4" class="container pl-3 mt-4">
                <div class="row">
                    <div class="col-md-12">
                        <div>
                            <h4>House rules</h4>
                            <small>Hotel Day In Lahore takes special requests - add in the next step!</small>
                        </div>
                        <div class="card pr-0 mt-3">
                            <div class="card-body row">
                                <div class="col-md-3">
                                    <p class="font-weight-bold"><i class="fa-regular fa-clock"></i> Check-in</p>
                                    <p class="font-weight-bold"><i class="fa-regular fa-clock"></i> Check-out</p>
                                </div>
                                <div class="col-md-9" style="font-size: 13px;">
                                    <p>From 14:00 to 18:00</p>
                                    <p>From 11:00 to 12:00</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="font-weight-bold">Cancellation/prepayment</p>
                                </div>
                                <div class="col-md-9" style="font-size: 13px;">
                                    <p>Cancellation and prepayment policies vary according to accommodation type. Please check what conditions may apply to each option when making your selection.</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="font-weight-bold">Children and beds</p>
                                </div>
                                <div class="col-md-9" style="font-size: 13px;">
                                    <p class="font-weight-bold">Child policies</p>
                                    <p>
                                        Children of any age are welcome.
                                    </p>
                                    <p>
                                        Children 18 years and above will be charged as adults at this property.
                                    </p>
                                    <p>
                                        To see correct prices and occupancy information, please add the number of children in your group and their ages to your search.</p>
                                        <p class="font-weight-bold">Cot and extra bed policies</p>
                                        <p>
                                            Prices for extra beds are not included in the total price, and will have to be paid for separately during your stay.
                                        </p>
                                        <p>
                                            The number of extra beds allowed is dependent on the option you choose. Please check your selected option for more information.
                                        </p>
                                        <p>
                                            
                                            There are no cots available at this property.
                                        </p>
                                        <p>
                                            
                                            All extra beds are subject to availability.
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="font-weight-bold">No age restriction</p>
                                    </div>
                                    <div class="col-md-9" style="font-size: 13px;">
                                        <p>There is no age requirement for check-in</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="font-weight-bold">Pets</p>
                                    </div>
                                    <div class="col-md-9" style="font-size: 13px;">
                                        <p>Pets are not allowed.</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="font-weight-bold">Cash only</p>
                                    </div>
                                    <div class="col-md-9" style="font-size: 13px;">
                                        <p>This property only accepts cash payments.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="tab5" class="container pl-3">
                    <div class="card pr-0 mt-3">
                        <div class="card-header">
                            <h4>Guest reviews</h4>
                        </div>
                        <div class="card-body">
                            <div class="row pr-0">
                                <div class="col-md-4">
                                    <div class="d-flex">
                                        <div>
                                            <img style="width: 25px;" src="{{asset('user/images/dummy.png')}}" alt="M">
                                        </div>
                                        <div class="ml-2"><h4>User</h4></div>
                                    </div>
                                    <ul class="list-unstyled">
                                        <li class="mt-2"><i class="fa-solid fa-bed"></i> Deluxe Double Room</li>
                                        <li class="mt-2"><i class="fa-solid fa-calendar-days"></i> 1 night · April 2024</li>
                                        <li class="mt-2"><i class="fa-solid fa-people-roof"></i> Family</li>
                                    </ul>
                                </div>
                                <div class="col-md-8">
                                    <p style="font-size: 13px;" class="text-secondary">Reviewed: 26 April 2023</p>
                                    <strong>Disappointing</strong>
                                    
                                    <div class="clearfix"></div>
                                    <p style="font-size: 13px;">After completing my Reservation the AMOUNT was 2079 but they charged me 2411 why there is a huge difference?
                                        it is Clearly over charging which consider as a bad hotel policy.
                                        Over charging which is very bad policy of the hotel</p>
                                        <p>
                                            <a class="float-right ml-3" style="cursor: pointer;"> <i class="fa-regular fa-thumbs-down"></i> Not helpful</a>
                                            <a class="float-right " style="cursor: pointer;"> <i class="fa-regular fa-thumbs-up"></i> Helpful</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
            
        </div>
        @endsection
        @section('script')
        @endsection
        