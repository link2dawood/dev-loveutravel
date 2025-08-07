@extends('layouts.front')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css" media="screen">
    .search-input,
    select:focus-visible {
        border: 1px solid !important;
    }
    
    .truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        /* number of lines to show */
        line-clamp: 2;
        -webkit-box-orient: vertical;
        text-transform: lowercase;
    }
    
    ul#ui-id-1 {
        height: 150px;
    }
    
    .ui-autocomplete {
        background-color: white !important;
        width: 100px;
        color: black !important;
        border-bottom: 1px;
    }
    
    li {
        text-decoration: none;
        border-bottom: 1px;
    }
    
    a {
        text-decoration: none;
        color: black;
        border-bottom: 1px;
    }
    
    a:hover {
        text-decoration: none;
        color: #7469B6;
    }
    
    <meta name="csrf-token" content="{{ csrf_token() }}"><style type="text/css" media="screen">.search-input,
        select:focus-visible {
            border: 1px solid !important;
        }
        
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            /* number of lines to show */
            line-clamp: 2;
            -webkit-box-orient: vertical;
            text-transform: lowercase;
        }
        
        ul#ui-id-1 {
            height: 500px;
            overflow-x: scroll;
        }
        
        .ui-autocomplete {
            background-color: white !important;
            width: 100px;
            color: black !important;
            border-bottom: 1px;
        }
        
        li {
            text-decoration: none;
            border-bottom: 1px;
        }
        
        a {
            text-decoration: none;
            color: black;
            border-bottom: 1px;
        }
        
        a:hover {
            text-decoration: none;
            color: #7469B6;
        }
        
        /** SPINNER CREATION **/
        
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
        
        
        /** MODAL STYLING **/
        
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
        
        #loader {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
            display: none;
        }
        
        #output {
            padding: 25px 15px;
            background: #222;
            border: 1px solid #222;
            max-width: 350px;
            margin: 35px auto;
            font-family: 'Roboto', sans-serif !important;
            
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
        
        .#loader {
            position: relative;
            width: 100%;
            height: 100%;
        }
        
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: black;
            opacity: 0.5;
            z-index: 1;
        }
        
        .custom_preloader {
            position: relative;
            z-index: 2;
            height: 230px;
            width: 230px;
            border-radius: 100%;
            margin: 0px auto;
            margin-top: 20%;
        }
        
        .pl {
            height: 230px;
            width: 230px;
            border-radius: 100%;
        }
        
        .polio {
            position: absolute;
            top: 2px;
            left: -10px;
            border-radius: 100%;
            height: 230px;
            width: 230px;
            border-top: 7px solid #f3734f;
            border-right: 7px solid #fff;
            border-bottom: 7px solid #355870;
            border-left: 7px solid #fff;
            transform: 0.5;
            box-sizing: content-box;
            -webkit-animation-name: Rotate;
            -webkit-animation-duration: 2s;
            -webkit-animation-iteration-count: infinite;
            -webkit-animation-timing-function: linear;
            -moz-animation-name: Rotate;
            -moz-animation-duration: 2s;
            -moz-animation-iteration-count: infinite;
            -moz-animation-timing-function: linear;
            -ms-animation-name: Rotate;
            -ms-animation-duration: 2s;
            -ms-animation-iteration-count: infinite;
            -ms-animation-timing-function: linear;
        }
        
        .play {
            padding: 20px 30px;
            font-size: 56px;
        }
        
        
        @-webkit-keyframes Rotate {
            from {
                -webkit-transform: rotate(0deg);
            }
            
            to {
                -webkit-transform: rotate(360deg);
            }
        }
        
        @-moz-keyframes Rotate {
            from {
                -moz-transform: rotate(0deg);
            }
            
            to {
                -moz-transform: rotate(360deg);
            }
        }
        
        @-ms-keyframes Rotate {
            from {
                -ms-transform: rotate(0deg);
            }
            
            to {
                -ms-transform: rotate(360deg);
            }
        }
        
        nav.flex.items-center.justify-between {
            padding-top: 50px !important;
        }
        
        span.relative.z-0.inline-flex.shadow-sm.rounded-md {
            display: none !important;
        }
        
        .hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between {
            padding-top: 30px;
        }
        
        .mt-2.d-flex.justify-content-center {
            justify-content: end !important;
        }
</style>
     @php use Illuminate\Support\Arr; @endphp
    <div class="container-fluid">
        <form method="POST" id="search_hotels_form">
            @csrf
            <div class="d-flex">
                {{-- @dd($currency) --}}
                <input id="hotel-destination" type="text" class="search-input search-input1-1 pl-3" style="width: 525px;"
                placeholder="Destination" name="search_input" value="{{ old('search_input', @$search_input) }}">
                <input id="hotel-daterange" type="text" class="search-input search-input1-2 search-input1"
                name="daterange" value="{{ old('daterange', @$daterange) }}" placeholder="Checkin - Checkout"
                value=""
                style="width: 350px; text-align: center; margin-left: -4px; border-left: 1px solid !important;">
                <input type="hidden" id="currency" name="currency" value="{{ old('currency', @$currency) }}">
                <input type="hidden" id="GetDestinationid" value="" >
                <div>
                    <button type="button" id="addRoomButton" class="search-btn ml-2 mr-2"
                    style="border-radius: 0px !important;" onclick="addRoom()">{{ __('messages.add_room') }}</button>
                    <input type="hidden" name="rooms" value="{{ old('rooms', @$rooms) }}">
                    @foreach (json_decode($adults) as $key => $adult)
                    <input type="hidden" name="adults[]" value="{{ $adult }}"
                    id="form-adults-{{ $key }}">
                    @endforeach
                    @foreach (json_decode($children) as $key => $child)
                    <input type="hidden" name="children[]" value="{{ $child }}"
                    id="form-children-{{ $key }}">
                    @endforeach
                    
                </div>
                <button type="submit" name="search_button" id="search_button" class="search-btn"
                style="border-radius: 0px !important;">{{ __('messages.search') }}</button>
            </div>
        </form>
    </div>
    
    <!-- <div class="container-fluid mt-2">
        <div class="row">
            <div class="col-md-12 d-flex justify-content-end">
                <div class="tabs" style=" display: flex;">
                    <ul class="tabs-navs">
                        <li class="tab7" id="list-btn" style="padding: 3px 10px !important;">
                            <span><i class="fa-solid fa-list"></i></span>
                        </li>
                        <li class="tab8" id="grid-btn" style="padding: 3px 10px !important;">
                            <span><i class="fa-solid fa-table-list"></i></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div> -->
    
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-md-3  mt-1">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __('messages.rooms') }}</h5>
                    </div>
                    <div class="card-body">
                        @foreach (json_decode($adults) as $key => $adult)
                        <div class="d-flex" id="heading-{{ $key }}">
                            <button type="button" onclick="removeRoom('{{ $key }}')"
                            class="mr-2">x</button>
                            <h5>{{ __('messages.room') }} # {{ $key + 1 }}</h5>
                        </div>
                        <div class="d-flex pr-3 row" id="room-{{ $key }}">
                            <div class="col-md-12 d-flex align-items-center mt-3">
                                <label class="mr-2" style="padding-right: 16px;">{{ __('messages.adults') }}:</label>
                                <button type="button"
                                onclick="decrementValue('adults-{{ $key }}')">-</button>
                                <input class="text-center" type="number"
                                style="width: inherit;   margin: 0px !important; border-radius: 0px !important;"
                                name="adults[]" id="adults-{{ $key }}" value="{{ $adult }}"
                                min="0" class="mx-2">
                                <button type="button"
                                onclick="incrementValue('adults-{{ $key }}')">+</button>
                            </div>
                            <div class="col-md-12 d-flex align-items-center mt-3">
                                <label class="mr-2">{{ __('messages.children') }}:</label>
                                <button type="button"
                                onclick="decrementValue('children-{{ $key }}')">-</button>
                                <input class="text-center" type="number" name="children[]"
                                style="width: inherit;   margin: 0px !important; border-radius: 0px !important;"
                                id="children-{{ $key }}" value="{{ json_decode($children)[$key] }}"
                                min="0" class="mx-2">
                                <button type="button"
                                onclick="incrementValue('children-{{ $key }}')">+</button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <form id="hotelFilterForm">
                        <input type="hidden" name="search_input" value="{{ @$search_input }}">
                        <input type="hidden" name="dates" value="{{ @$daterange }}">
                        <input type="hidden" name="rooms" value="{{ @$rooms }}">
                        @foreach (json_decode($adults) as $key => $adult)
                        <input type="hidden" name="adults[]" value="{{ $adult }}">
                        @endforeach
                        @foreach (json_decode($children) as $key => $child)
                        <input type="hidden" name="children[]" value="{{ $child }}">
                        @endforeach
                        <div class="card-header">
                            <h5>{{ __('messages.filter_by') }}</h5>
                        </div>
                        {{-- <div class="card-body">
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomBasis" value="BB" class="mr-2"> BED AND
                                        BREAKFAST
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomBasis" value="CB" class="mr-2">
                                        CONTINENTAL BREAKFAST
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomBasis" value="AI" class="mr-2">
                                        ALL-INCLUSIVE
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomBasis" value="FB" class="mr-2">
                                        FULL-BOARD
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomBasis" value="HB" class="mr-2">
                                        HALF-BOARD
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomBasis" value="RO" class="mr-2"> ROOM ONLY
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomBasis" value="BD" class="mr-2"> BED AND
                                        DINNER
                                    </label>
                                </div>
                            </div>
                        </div> --}}
                        <hr class="m-0">
                        <div class="card-body">
                            <h6>{{ __('messages.your_budget') }}</h6>
                            <div class="price-wrap" style="color: black;">
                                <div class="price-wrap-1" style="color: black;">
                                    <input id="one" style="color: black;">
                                </div>
                                <div class="price-wrap_line" style="color: black;">-</div>
                                <div class="price-wrap-2" style="color: black;">
                                    <input id="two" style="color: black;">
                                </div>
                            </div>
                            {{-- <p>PKR 1,000 - PKR 30,000+</p> --}}
                            <div>
                                <div class="wrapper">
                                    <fieldset class="filter-price">
                                        
                                        <div class="price-field">
                                            <input type="range" name="min_price" min="0" max="3000"
                                            value="0" id="lower">
                                            <input type="range" name="max_price" min="0" max="3000"
                                            value="3000" id="upper">
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                        </div>
                        <hr class="m-0">
                        <div class="card-body">
                            <h6>{{ __('messages.rating_filters') }}</h6>
                            {{-- <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" id="cat1-check5" class="mr-2" name="category"
                                        value="11"> 6 Stars
                                    </label>
                                </div>
                            </div> --}}
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" id="cat1-check5" class="mr-2" name="category"
                                        value="9"> 5 {{ __('messages.stars') }}
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" id="cat1-check4" class="mr-2" name="category"
                                        value="7"> 4 {{ __('messages.stars') }}
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" id="cat1-check3" class="mr-2" name="category"
                                        value="5"> 3 {{ __('messages.stars') }}
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" id="cat1-check2" class="mr-2" name="category"
                                        value="3"> 2 {{ __('messages.stars') }}
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" id="cat1-check1" class="mr-2" name="category"
                                        value="1"> 1 {{ __('messages.stars') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        {{-- <hr class="m-0">
                        <div class="card-body">
                            <h6>Discount</h6>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="Specialoffer" value="Exclusive discount"
                                        class="mr-2"> Exclusive discount
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="Specialoffer" value="Special discount"
                                        class="mr-2"> Special discount
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="Specialoffer" value="Early Booking discount"
                                        class="mr-2"> Early Booking discount
                                    </label>
                                </div>
                            </div>
                        </div> --}}
                        {{-- <hr class="m-0">
                        <div class="card-body">
                            <h6>Preferred</h6>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="Preferred" value="true" class="mr-2"> Best Buy
                                    </label>
                                </div>
                            </div>
                        </div> --}}
                        {{-- <hr class="m-0">
                        <div class="card-body">
                            <h6>Room Type</h6>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="DOUBLE STANDARD" class="mr-2">
                                        DOUBLE STANDARD
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="DOUBLE WITH SHARED BATHROOM"
                                        class="mr-2"> DOUBLE WITH SHARED BATHROOM
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="TWIN ECONOMY" class="mr-2"> TWIN
                                        ECONOMY
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Private Twin Room" class="mr-2">
                                        Private Twin Room
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="SINGLE BASIC" class="mr-2">
                                        SINGLE BASIC
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Twin Standard" class="mr-2">
                                        Twin Standard
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Standard Room" class="mr-2">
                                        Standard Room
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="TWIN WITH SHARED BATHROOM"
                                        class="mr-2"> TWIN WITH SHARED BATHROOM
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType"
                                        value="DOUBLE STANDARD WITH PRIVATE BATHROOM OUTSIDE" class="mr-2"> DOUBLE
                                        STANDARD WITH PRIVATE BATHROOM OUTSIDE
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Bed in dormitory WITH DOUBLE BED"
                                        class="mr-2"> Bed in dormitory WITH DOUBLE BED
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="DOUBLE ECONOMY" class="mr-2">
                                        DOUBLE ECONOMY
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="SINGLE STANDARD" class="mr-2">
                                        SINGLE STANDARD
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="QUEEN GUEST ROOM" class="mr-2">
                                        QUEEN GUEST ROOM
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Double Queen Room" class="mr-2">
                                        Double Queen Room
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Twin Accessible Room"
                                        class="mr-2"> Twin Accessible Room
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType"
                                        value=" Accessible Room with 2 single beds" class="mr-2"> Accessible Room
                                        with 2 single beds
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Snug Double Room" class="mr-2">
                                        Snug Double Room
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Double room with 1 double bed"
                                        class="mr-2"> Double room with 1 double bed
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="DOUBLE QUEEN SIZE BED"
                                        class="mr-2"> DOUBLE QUEEN SIZE BED
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Room king size bed"
                                        class="mr-2"> Room king size bed
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType"
                                        value="Double Classic - Room with a double bed" class="mr-2"> Double Classic
                                        - Room with a double bed
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="DOUBLE INNER" class="mr-2">
                                        DOUBLE INNER
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Superior Double" class="mr-2">
                                        Superior Double
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Superior Room-1 King"
                                        class="mr-2"> Superior Room-1 King
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Double Deluxe" class="mr-2">
                                        Double Deluxe
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Luma Double" class="mr-2"> Luma
                                        Double
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="DOUBLE CLASSIC" class="mr-2">
                                        DOUBLE CLASSIC
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="1 Double Bed" class="mr-2"> 1
                                        Double Bed
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Standard Twin Room"
                                        class="mr-2"> Standard Twin Room
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType" value="Twin Room" class="mr-2"> Twin
                                        Room
                                    </label>
                                </div>
                            </div>
                            <div class="checkbox d-flex justify-content-between">
                                <div>
                                    <label style="font-size: 13px; display: flex; align-items: center;">
                                        <input type="checkbox" name="RoomType"
                                        value="Double or Twin BUNK BED WITH SHARED BATHROOM" class="mr-2"> Double or
                                        Twin BUNK BED WITH SHARED BATHROOM
                                    </label>
                                </div>
                            </div>
                        </div> --}}
                    </form>
                </div>
            </div>
            <div class="col-md-12" id="loader" style="display:none; height:100%; width: 100%;">
                <div class="overlay"></div>
                <div class="text-center custom_preloader">
                    <img src="{{ asset('user/images/polio.jpg') }}" class="pl my-2">
                    <div class="polio"></div>
                </div>
            </div>
            
            <div class="col-md-9 q" id="tabs1">
                <!-- Display Hotel Listings -->
                @if (!empty($hotel_pagination))
                <h4> {{ count($hotels) }} Records found</h4>
                @foreach ($hotels as $index => $hotel)
                    <div class="row hotel_list bg-white mb-3 vv" style="box-shadow: 0px 0px 1px 0px; position: relative;">
                        <!-- Left side - Image column -->
                        <div class="col-md-3 p-0">
                            <div class="hotel-image-container position-relative" style="height: 200px; overflow: hidden;">
                                @if (!empty($hotel['Thumbnail']))
                                    <img 
                                        src="{{ $hotel['Thumbnail'] }}" 
                                        class="w-100 h-100"
                                        style="object-fit: cover;"
                                        onerror="this.onerror=null; this.src='{{ asset('user/images/3.jpg') }}'"
                                        alt="{{ @$hotel['hotelName'] ?? 'Hotel Image' }}"
                                    >
                                @else
                                    <img 
                                        src="{{ asset('user/images/3.jpg') }}" 
                                        class="w-100 h-100"
                                        style="object-fit: cover;"
                                        alt="Default Thumbnail"
                                    >
                                @endif
                                
                                <!-- Star rating on image -->
                                <div class="position-absolute" style="bottom: 10px; left: 10px; background-color: rgba(0,0,0,0.6); color: white; padding: 3px 8px; border-radius: 4px;">
                                    {{ $hotel['Category'] }} <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Middle column - Hotel details -->
                        <div class="col-md-6 py-2">
                            <h2 class="h4 font-weight-bold mb-1">{{$index + 1}}{{ $hotel['name'] }}</h2>
                            
                            <div class="mb-2">
                                <a href="#" style="color: #3e6bca; text-decoration: none;">
                                    <i class="fa fa-map-marker mr-1" aria-hidden="true"></i>
                                    {{ $hotel['Location'] }} {{ $hotel['LocationCode'] }}
                                </a>
                            </div>
                            
                            <!-- Rating and reviews section -->
                            <div class="d-flex align-items-center mb-2">
                                @php
                                $category = floatval($hotel['Category']);
                                $fullStars = floor($category);
                                $hasHalfStar = $category - $fullStars >= 0.5;
                                @endphp
                                
                                @for ($i = 0; $i < $fullStars; $i++)
                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                @endfor
                                
                                @if ($hasHalfStar)
                                <i class="fa-solid fa-star-half-alt" style="color: #FFD43B;"></i>
                                @endif
                                
                                <div class="ml-2 px-2 py-1 text-white font-weight-bold" style="background-color: #4CAF50; border-radius: 4px;">
                                    8.5 Very Good
                                </div>
                                <span class="ml-2 text-muted">(134 reviews)</span>
                            </div>
                            
                            <!-- Badges row -->
                            <div class="d-flex flex-wrap mb-2">
                                <span class="badge badge-primary mr-1 mb-1 p-2">Double Room</span>
                                <span class="badge badge-warning mr-1 mb-1 p-2">{{ $hotel['CxlDeadline'] }} Cancellation</span>
                                <!-- <span class="badge badge-secondary mr-1 mb-1 p-2">RO</span> -->
                                
                                @if ($hotel['Preferred'] == '0')
                                <span class="badge mr-1 mb-1 p-2" style="background: #5D855D; color: white;">
                                    <i class="fa fa-check-circle mr-1"></i> Best Buy
                                </span>
                                @endif
                            </div>
                            
                            <!-- Amenities row -->
                            <!-- <div class="d-flex flex-wrap mb-2">
                                <div class="mr-3"><i class="fa fa-wifi mr-1" style="color: #7469B6;"></i> Free WiFi</div>
                                <div class="mr-3"><i class="fa fa-utensils mr-1" style="color: #7469B6;"></i> Restaurant</div>
                                <div class="mr-3"><i class="fa fa-swimming-pool mr-1" style="color: #7469B6;"></i> Pool</div>
                            </div> -->
                        </div>
                
                <!-- Right column - Price and button -->
                   <div class="col-md-3 py-3 d-flex flex-column justify-content-center align-items-end ">
                    <div class="text-right">
                        @php
                        $currency = session('currency', @$hotel['Currency']);
                        
                        $exchangeRate = session('exchange_rate', 1);
                        $convertedPrice = @$hotel['TotalPrice'] * $exchangeRate;
                        $originalPrice = $convertedPrice / (1 - $home->discount / 100);
                        @endphp
                        <div class="mb-1">
                            <span class="badge badge-warning p-2">{{ $home->discount }}% OFF</span>
                        </div>

                        <div class="text-muted">
                            <del>{{ $currency }} {{ number_format($originalPrice, 2) }}</del>
                        </div>
                        <!-- <div class="mb-1">
                            <span class="badge badge-warning p-2">{{$home->discount}}% OFF</span>
                        </div>
                        
                        <div class="text-muted">
                            <del>{{ $currency }} {{ number_format($convertedPrice * 2, 2) }}</del>
                        </div> -->
                        
                        <div class="mb-1">
                            <span class="h3 font-weight-bold" style="color: #7469B6;">{{ $currency }} {{ number_format($convertedPrice, 2) }}</span>
                        </div>
                        
                        <div class="text-muted small mb-3">
                            per night
                        </div>
                    </div>
                    
                    <form action="{{ url('/hotel-detail/' . $hotel['HotelCode']) }}" method="GET">
                        <input type="hidden" name="searchcode" value="{{ @$hotel['HotelSearchCode'] }}">
                        <input type="hidden" name="date" value="{{ @$daterange }}">
                        <input type="hidden" name="Remarks" value="{{ @$hotel['Remark'] }}">
                        <input type="hidden" name="rooms" value="{{ @$rooms }}">
                        <input type="hidden" name="adults" value="{{ @$adults }}">
                        <input type="hidden" name="children" value="{{ @$children }}">
                        
                        <button type="submit" class="btn text-white px-4 py-2" style="background-color: #7469B6; border-radius: 4px;">
                            View Details <i class="fa fa-arrow-right ml-1"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
                        @if(is_array($hotelData) && !empty($hotelData))
                     
                        @foreach ($hotelData as $index => $hotel)
                        @php
                        $hotel_id = $hotel['hotelID'] ?? null;
                        $photoRecord = \DB::table('vetrius_images')
                        ->where('HotelID', $hotel['hotelID'])
                        ->where('Type', 'Hotel')
                        ->first();
                        $photo_url = $photoRecord ? $photoRecord->URLPhoto : null;
                        $room = $hotel['Accommodations']['Room'][0] ?? [];
                        // $datos = $room['Board']['DATOS'] ?? null;
                        $price = $room['Board']['Price'] ?? 'Price Not Available';
                        $currency = $room['Board']['Currency'] ?? 'Currency Not Available';
                        // Check if hotel_id is not null before querying the database
                        if ($hotel_id) {
                            // Fetch the hotel name from the vatrious_hotels table where the HotelID matches
                            $hotelRecord = \DB::table('vatrious_hotels')->where('HotelID', $hotel_id)->first();
                            $City = $hotelRecord ? $hotelRecord->City : 'City Not Found';
                            $hotel_name = $hotelRecord ? $hotelRecord->Name : 'Hotel Name Not Found';
                            $hotel_address = $hotelRecord ? $hotelRecord->Address : 'Hotel Address Not Found';
                            $hotel_zipcde = $hotelRecord ? $hotelRecord->ZipCode : 'Hotel ZipCode Not Found';
                        } else {
                            $hotel_name = 'Hotel ID Not Available';
                        }
                        @endphp
                        <div class="row d-flex justify-content-center hotel_list mb-3 zs" style="box-shadow: 0px 0px 1px 0px; margin-top: 5px !important;">
                            <div class="col-md-3 pl-0">
                                @if (!empty($photo_url))
                                <img style="width: 100%; height: -webkit-fill-available;" src="{{ @$photo_url }}">
                                @else
                                <img style="width: 100%; height: -webkit-fill-available;" src="{{ asset('user/images/3.jpg') }}" alt="Default Thumbnail">
                                @endif
                            </div>
                            <div class="col-md-6 mt-2">
                                <h2>{{ @$hotel_name }} </h2>
                                <a style="color: #3e6bca;">
                                    <i class="fa fa-map-marker" aria-hidden="true"></i>
                                    {{ @$City ?? 'Address Not Available' }}
                                    {{ @$hotel['Longitud'] ?? 'Longitde Not Available'}} - {{@$hotel['Latitud'] ?? 'Latitude Not Available'}}
                                </a>
                                {{-- @dd($hotel['rooms']) --}}
                                
                                <p>
  <span class="badge badge-primary">
    {{
      !empty($hotel['hotel_rooms'][0]['roomTypeName'])
        ? $hotel['hotel_rooms'][0]['roomTypeName']
        : 'Room Type Not Available'
    }}
  </span>
</p>

                                    <span class="badge badge-success">@if(@$hotel['rooms'][0]['refundable'] == 'N') Not Refundable @else Refundable @endif</span>
                                </p>
                                <div class="ratings mb-2">
                                    <!-- @php
                                    $category = floatval(@$hotel['CategoryID'] ?? 0);
                                    $fullStars = floor($category);
                                    $hasHalfStar = $category - $fullStars >= 0.5;
                                    @endphp
                                    
                                    @for ($i = 0; $i < $fullStars; $i++)
                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                    @endfor
                                    
                                    @if ($hasHalfStar)
                                    <i class="fa-solid fa-star-half-alt" style="color: #FFD43B;"></i>
                                    @endif -->
                                    @php
    $category = floatval(@$hotel['CategoryID'] ?? 0) / 2;
    $fullStars = floor($category);
    $hasHalfStar = $category - $fullStars >= 0.5;
@endphp

@for ($i = 0; $i < $fullStars; $i++)
    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
@endfor

@if ($hasHalfStar)
    <i class="fa-solid fa-star-half-alt" style="color: #FFD43B;"></i>
@endif

                                    
                                   

<span class="text-dark ml-3" style="font-size: 13px;">

  Star Hotel
</span>

                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="">
                                    <div class="d-flex justify-content-center">
                                        <div>
                                            <div class="d-flex">
                                                {{-- {{@$hotel['hotel_rooms'][0]['currency']}} {{@$hotel['hotel_rooms'][0]['price']}} --}}
                                                @php
                                                $currency =  @$hotel['hotel_rooms'][0]['currency'] ?? 'EUR';
                                                $exchangeRate = session('exchange_rate', 1);
                                                $convertedPrice = @$hotel['hotel_rooms'][0]['price'] * $exchangeRate;
                                                @endphp
                                                <h5><del>{{ $currency }} {{ number_format($convertedPrice * 2, 2) }}</del></h5>
                                                <h1 class=" ml-3 price" style="font-size: 25px; color: #7469B6;">
                                                    {{ $currency }} {{ number_format($convertedPrice, 2) }}</h1>
                                                </div>
                                                <div>
                                                    <span class="badge badge-warning">Saving 50%</span>
                                                    <span>(/per night)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <form action="{{ url('/vetrious-detail/' . @$hotel['hotelID']) }}" method="post">
                                                @csrf
                                                <input type="hidden" name="hotelID" value="{{ @$hotel['hotelID']}}">
                                                <input type="hidden" name="obj" value="{{ $obj ?? ''}}">
                                                <input type="hidden" name="SessionID" value="{{ @$SessionID ?? ''}}">
                                                <input type="hidden" name="datos" value="{{@$hotel['hotel_rooms'][0]['DATOS']}}">
                                                <input type="hidden" name="date" value="{{ @$req['daterange'] }}">
                                                <input type="hidden" name="rooms" value="{{ @$req['hotel_rooms'] }}">
                                                <input type="hidden" name="adults" value="{{ is_array(@$req['adults']) ? implode(',', @$req['adults']) : @$req['adults'] }}">
                                                <input type="hidden" name="children" value="{{ is_array(@$req['children']) ? implode(',', @$req['children']) : @$req['children'] }}">
                                                <input type="hidden" name="rooms_data" value="{{ json_encode(@$hotel['hotel_rooms']) }}">
                                                <button type="submit" class="btns mt-4">View Details</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @endif
                            <!-- <div class="mt-2 d-flex justify-content-center">
                                {{ $hotel_pagination->appends(request()->query())->links() }}
                            </div> -->
                            @else
                            @endif
                            @if (!empty($errorMessage))
                            <p>{{ $errorMessage }}</p>
                            @endif
                        </div>
                        <div class="col-md-9" id="tabs2" style="display: none;">
                            {{--  @if (!empty($hotel_pagination))
                                <div class="row">
                                    @foreach ($hotel_pagination as $hotel)
                                    <div class="col-lg-4 col-md-6 mt-3">
                                        <div class="card" style="">
                                            @if (!empty($hotel['Thumbnail']))
                                            <img class="card-img-top" style="width: 100%;" src="{{ $hotel['Thumbnail'] }}"
                                            alt="{{ $hotel['name'] }} Thumbnail">
                                            @else
                                            <img class="card-img-top" style="width: 100%;"
                                            src="{{ asset('user/images/3.jpg') }}" alt="Default Thumbnail">
                                            @endif
                                            <div class="card-body">
                                                <h5 style="height: 48px" class="card-title line-clamp font-weight-bold text-dark">
                                                    {{ $hotel['name'] }}
                                                </h5>
                                                <p class="card-text text-dark truncate">
                                                    {{ $hotel['Remark'] }}
                                                </p>
                                                <div class="ratings mb-2">
                                                    @php
                                                    $fullStars = floor($hotel['Category']);
                                                    $hasHalfStar = ($hotel['Category'] - $fullStars) >= 0.5;
                                                    @endphp
                                                    
                                                    @for ($i = 0; $i < $fullStars; $i++)
                                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                                    @endfor
                                                    
                                                    @if ($hasHalfStar)
                                                    <i class="fa-solid fa-star-half-alt" style="color: #FFD43B;"></i>
                                                    @endif
                                                    
                                                    <span class="text-dark ml-3" style="font-size: 13px;">{{ $hotel['Category'] }} Star Hotel</span>
                                                </div>
                                                <div class="reviews mb-4 d-flex">
                                                    <span class="dots ml-0"></span>
                                                    <span class="dots"></span>
                                                    <span class="dots"></span>
                                                    <span class="dots"></span>
                                                    <span class="dots"></span>
                                                    <span class="text-dark" style="font-size: 13px; margin-left: 28px;">8,5 Very
                                                        Good 134 reviews</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <div class="d-flex align-items-center">
                                                            <a href="{{ url('/hotel-detail/' . $hotel['HotelCode'] . '?searchcode=' . $hotel['HotelSearchCode']) }}"
                                                            class="btns">View Details</a>
                                                        </div>
                                                        <div>
                                                            <div class="d-flex ">
                                                                <h5><del>₹ {{ @$hotel['TotalPrice'] * 2 }}</del></h5>
                                                                <h1 class="ml-3" style="font-size: 25px;color: #7469B6;">
                                                                    {{ @$hotel['TotalPrice'] }}</h1>
                                                                </div>
                                                                <div>
                                                                    <span class="badge badge-warning">Saving 50%</span>
                                                                    <span>(/per night)</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="mt-2 d-flex justify-content-center">
                                        </div>
                                        @else
                                        @endif
                                        @if (!empty($errorMessage))
                                        <p>{{ $errorMessage }}</p>
                                        @endif --}}
                                    </div>
                                </div>
                            </div>
                            @endsection
                            @section('script')
                            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
                            <script>
                                let roomCount = @json(count(json_decode($adults)));
                                
                                function addRoom() {
                                    roomCount++;
                                    
                                    // Append new room fields inside the form
                                    const form = document.getElementById('search_hotels_form');
                                    const roomFields = `
            <input type="hidden" name="adults[]" id="form-adults-${roomCount}" value="0">
            <input type="hidden" name="children[]" id="form-children-${roomCount}" value="0">
            `;
                                    form.insertAdjacentHTML('beforeend', roomFields);
                                    
                                    // Append new room inputs outside the form
                                    const outsideContainer = document.querySelector('.card-body');
                                    const newRoomHtml = `
            <div class="d-flex" id="heading-${roomCount}">
            <button type="button" onclick="removeRoom('${roomCount}')"
            class="mr-2">x</button>
            <h5>Room # ${roomCount}</h5>
            </div>
            <div class="d-flex pr-3 row" id="room-${roomCount}">
            <div class="col-md-12 d-flex align-items-center mt-3">
            <label class="mr-2" style="padding-right: 16px;">Adults:</label>
            <button type="button"
            onclick="decrementValue('adults-${roomCount}')">-</button>
            <input class="text-center" type="number"
            style="width: inherit;   margin: 0px !important; border-radius: 0px !important;"
            name="adults[]" id="adults-${roomCount}" value="0"
            min="0" class="mx-2">
            <button type="button"
            onclick="incrementValue('adults-${roomCount}')">+</button>
            </div>
            <div class="col-md-12 d-flex align-items-center mt-3">
            <label class="mr-2">Children:</label>
            <button type="button"
            onclick="decrementValue('children-${roomCount}')">-</button>
            <input class="text-center" type="number" name="children[]"
            style="width: inherit;   margin: 0px !important; border-radius: 0px !important;"
            id="children-${roomCount}" value="0"
            min="0" class="mx-2">
            <button type="button"
            onclick="incrementValue('children-${roomCount}')">+</button>
            </div>
            </div>
            `;
                                    outsideContainer.insertAdjacentHTML('beforeend', newRoomHtml);
                                }
                                
                                // Function to remove a room
                                function removeRoom(roomNum) {
                                    document.getElementById(`room-${roomNum}`).remove();
                                    document.getElementById(`heading-${roomNum}`).remove();
                                    
                                    // Remove the corresponding hidden inputs in the form
                                    document.getElementById(`form-adults-${roomNum}`).remove();
                                    document.getElementById(`form-children-${roomNum}`).remove();
                                }
                                
                                // Increment and decrement functions
                                function incrementValue(id) {
                                    const input = document.getElementById(id);
                                    input.value = parseInt(input.value) + 1;
                                    updateFormValues(id);
                                }
                                
                                function decrementValue(id) {
                                    const input = document.getElementById(id);
                                    if (parseInt(input.value) > 0) {
                                        input.value = parseInt(input.value) - 1;
                                        updateFormValues(id);
                                    }
                                }
                                
                                // Function to sync the values with the hidden inputs in the form
                                function updateFormValues(id) {
                                    const roomNum = id.split('-')[1];
                                    const input = document.getElementById(id);
                                    const formInput = document.getElementById(`form-${id}`);
                                    formInput.value = input.value;
                                }
                            </script>
                            
                            <script type="text/javascript">
                                $(document).ready(function() {
                                    var lastSubmittedTime = localStorage.getItem('lastSubmittedTime');
                                    var currentTime = new Date().getTime();
                                    
                                    if (!lastSubmittedTime || (currentTime - lastSubmittedTime) >= 0.8 * 60 * 1000) {
                                        $('#loader').show();
                                        $("#search_hotels_form").submit();
                                        localStorage.setItem('lastSubmittedTime', currentTime);
                                    }
                                    $("#hotel-destination").autocomplete({
                                        source: function(request, response) {
                                            $.ajax({
                                                url: "{{ url('get_destination') }}",
                                                dataType: "json",
                                                data: {
                                                    term: request.term
                                                },
                                                success: function(data) {
                                                    response(data ,'Oye');
                                                },
                                                error: function(xhr, status, error) {
                                                    console.error("Error fetching autocomplete data:", error);
                                                    response([]);
                                                }
                                            });
                                        },
                                        minLength: 2,
                                        select: function(event, ui) {
                                            $(this).val(ui.item.name); // Set the selected value to the input field
                                            return false;
                                        }
                                    }).data("ui-autocomplete")._renderItem = function(ul, item) {
                                        return $("<li class='listss'>")
                                            .data("ui-autocomplete-item", item)
                                            .append("<a>" + item.name + ", " + item.country_name + "<br></a><hr>")
                                            .appendTo(ul);
                                        };
                                    });




                                </script>
                                <script>
                                    $(function() {
                                        $('input[name="daterange"]').daterangepicker({
                                            opens: 'left'
                                        }, function(start, end, label) {
                                            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end
                                            .format('YYYY-MM-DD'));
                                        });
                                    });
                                </script>
                                
                                <script type="text/javascript">
                                    $(document).ready(function() {
                                        $(document).ready(function () {
                                            // Set the initial value of the currency input to the selected option
                                            $('#currency').val($('#currency-selector').val());
                                            
                                            // When the currency is changed, update the hidden input value
                                            $('#currency-selector').on('change', function () {
                                                var selectedCurrency = $(this).val();
                                                $('#currency').val(selectedCurrency);
                                            });
                                        });
                                        function fetchHotels(params) {
                                            $.ajax({
                                                url: '{{ url('hotels/filter') }}',
                                                method: 'GET',
                                                data: params,
                                                success: function(data) {
                                                    $('#loader').hide();
                                                    console.log(data);
                                                    if (data.data.hotel_pagination.data && data.data.hotel_pagination.data.length >
                                                    0) {
                                                        let hotels = data.data.hotel_pagination.data
                                                        let home = data.data.home
                                                        $('#tabs1').html('');
                                                        $('#tabs1').html('<p>' + data.data.hotel_pagination.data.length +
                                                            ' hotels found.</p>');
                                                            displayHotels(data.data.hotel_pagination.data);
                                                            setupPagination(data.data.hotel_pagination);
                                                        } else {
                                                            $('#tabs1').html('<p>No hotels found.</p>');
                                                        }
                                                    },
                                                    error: function(xhr) {
                                                        console.error("Error filtering hotels:", xhr.responseText);
                                                    }
                                                });
                                            }
                                            function displayHotels(hotels) {
                                                console.log(hotels);
                                                let html = '';
                                                hotels.forEach(hotel => {
                                                    html += `
<div class="row hotel_list bg-white mb-3 vv" style="box-shadow: 0px 0px 1px 0px; position: relative;">
    <!-- Left side - Image column -->
    <div class="col-md-3 p-0">
        <div class="hotel-image-container position-relative" style="height: 200px; overflow: hidden;">
            <img 
                src="${hotel.Thumbnail || 'user/images/3.jpg'}" 
                class="w-100 h-100"
                style="object-fit: cover;"
                onerror="this.onerror=null; this.src='user/images/3.jpg';"
                alt="${hotel.name || 'Hotel Image'}"
            >
            <div class="position-absolute" style="bottom: 10px; left: 10px; background-color: rgba(0,0,0,0.6); color: white; padding: 3px 8px; border-radius: 4px;">
                ${hotel.Category} <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
            </div>
        </div>
    </div>

    <!-- Middle column - Hotel details -->
    <div class="col-md-6 py-2">
        <h2 class="h4 font-weight-bold mb-1">${hotel.name}</h2>
        <div class="mb-2">
            <a href="#" style="color: #3e6bca; text-decoration: none;">
                <i class="fa fa-map-marker mr-1" aria-hidden="true"></i>
                ${hotel.Location} ${hotel.LocationCode || ''}
            </a>
        </div>
        <div class="d-flex align-items-center mb-2">
            ${getStarsHtml(hotel.Category)}
            <div class="ml-2 px-2 py-1 text-white font-weight-bold" style="background-color: #4CAF50; border-radius: 4px;">
                8.5 Very Good
            </div>
            <span class="ml-2 text-muted">(134 reviews)</span>
        </div>
        <div class="d-flex flex-wrap mb-2">
            <span class="badge badge-primary mr-1 mb-1 p-2">${hotel.RoomType || 'Double Room'}</span>
            <span class="badge badge-warning mr-1 mb-1 p-2">${hotel.CxlDeadline} Cancellation</span>
            ${hotel.Preferred === '0' ? `
                <span class="badge mr-1 mb-1 p-2" style="background: #5D855D; color: white;">
                    <i class="fa fa-check-circle mr-1"></i> Best Buy
                </span>` : ''}
        </div>
    </div>

    <!-- Right column - Price and button -->
    <div class="col-md-3 py-3 d-flex flex-column justify-content-center align-items-end">
        <div class="text-right">
            <div class="mb-1">
                <span class="badge badge-warning p-2">0% OFF</span>
            </div>
            <div class="text-muted">
                <del>0</del>
            </div>
            <div class="mb-1">
                <span class="h3 font-weight-bold" style="color: #7469B6;">${hotel.Currency} ${hotel.TotalPrice}</span>
            </div>
            <div class="text-muted small mb-3">
                per night
            </div>
        </div>
        <form action="/hotel-detail/${hotel.HotelCode}" method="GET">
            <input type="hidden" name="searchcode" value="${hotel.HotelSearchCode}">
            <input type="hidden" name="date" value="{{ @$daterange }}">
            <input type="hidden" name="Remarks" value="${hotel.Remark || ''}">
            <input type="hidden" name="rooms" value="{{ @$rooms }}">
            <input type="hidden" name="adults" value="{{ @$adults }}">
            <input type="hidden" name="children" value="{{ @$children }}">
            <button type="submit" class="btn text-white px-4 py-2" style="background-color: #7469B6; border-radius: 4px;">
                View Details <i class="fa fa-arrow-right ml-1"></i>
            </button>
        </form>
    </div>
</div>
`;

                                                });
                                                
                                                $('#tabs1').html(html);
                                            }
                                            function getStarsHtml(category) {
                                                let fullStars = Math.floor(category);
                                                let hasHalfStar = (category - fullStars) >= 0.5;
                                                let starsHtml = '';
                                                
                                                for (let i = 0; i < fullStars; i++) {
                                                    starsHtml += '<i class="fa-solid fa-star" style="color: #FFD43B;"></i>';
                                                }
                                                
                                                if (hasHalfStar) {
                                                    starsHtml += '<i class="fa-solid fa-star-half-alt" style="color: #FFD43B;"></i>';
                                                }
                                                
                                                return starsHtml;
                                            }
                                            function setupPagination(paginationData) {
                                                let paginationHtml = '';
                                                if (paginationData.last_page > 1) {
                                                    for (let page = 1; page <= paginationData.last_page; page++) {
                                                        paginationHtml +=
                                                        `<a href="${paginationData.path}?page=${page}" class="page-link">${page}</a>`;
                                                    }
                                                }
                                                
                                                $('.pagination').html(paginationHtml);
                                            }
                                            $('#hotelFilterForm input[type="checkbox"]').on('change', function(e) {
                                                e.preventDefault();
                                                let formData = $('#hotelFilterForm').serialize();
                                                console.log("Form data:", formData);
                                                fetchHotels(formData);
                                                $('#loader').show();
                                            });
                                            $('#hotelFilterForm input[type="range"]').on('change', function(e) {
                                                e.preventDefault();
                                                let formData = $('#hotelFilterForm').serialize();
                                                console.log("Form data:", formData);
                                                fetchHotels(formData);
                                                $('#loader').show();
                                            });
                                            
                                            $(document).on('click', '.pagination a', function(e) {
                                                e.preventDefault();
                                                let url = $(this).attr('href');
                                                let formData = $('#hotelFilterForm').serialize();
                                                console.log("Pagination clicked. URL:", url);
                                                fetchHotels(formData + '&page=' + url.split('page=')[1]);
                                                $('#loader').show();
                                            });
                                        });
                                        
                                        // $(document).ready(function() {
                                        // $('#hotelFilterForm').on('change', function(e) {
                                        //     e.preventDefault();
                                        //     let formData = $(this).serialize();
                                        
                                        //     $.ajax({
                                        //         url: '{{ url('hotels/filter') }}', // Add the appropriate route
                                        //         method: 'GET',
                                        //         data: formData,
                                        //         success: function(data) {
                                        //             $('#tab1').html('');
                                        //             let hotels = data.hotel_pagination.data;
                                        //             $(hotels).each(function(index, val) {
                                        //                 `<div class="row d-flex justify-content-center hotel_list"
                                        //                     style="box-shadow: 0px 0px 1px 0px;margin-top: 5px !important;">
                                        //                     <div class="col-md-3 pl-0">
                                            //                     <img style="width: 100%; height: -webkit-fill-available;" src="${val.Thumbnail}" alt="${val.name} Thumbnail">
                                            //                     </div>
                                            //                     <div class="col-md-6 mt-2">
                                                //                         <h2>${val.name}</h2>
                                                //                         <a style="color: #3e6bca;"><i class="fa fa-map-marker" aria-hidden="true"></i> ${val.Location}
                                                    //                             ${val.LocationCode}</a>`;
                                                    //             }
                                                    //         },
                                                    //         error: function(xhr) {
                                                    //             console.error("Error filtering hotels:", xhr.responseText);
                                                    //         }
                                                    //     });
                                                    // });
                                                    // });
                                                    
                                                    // $(document).ready(function() {
                                                    //     $("#myModal").modal('show');
                                                    //     $("#hotel-destination").autocomplete({
                                                    //         source: function(request, response) {
                                                    //             $.ajax({
                                                    //                 url: "{{ url('get_destination') }}",
                                                    //                 dataType: "json",
                                                    //                 data: {
                                                    //                     term: request.term
                                                    //                 },
                                                    //                 success: function(data) {
                                                    //                     response(data);
                                                    //                 },
                                                    //                 error: function(xhr, status, error) {
                                                    //                     console.error("Error fetching autocomplete data:", error);
                                                    //                     response([]);
                                                    //                 }
                                                    //             });
                                                    //         },
                                                    //         minLength: 2,
                                                    //         select: function(event, ui) {
                                                    //             $(this).val(ui.item.name);
                                                    //             return false;
                                                    //         }
                                                    //     }).data("ui-autocomplete")._renderItem = function(ul, item) {
                                                    //         return $("<li class='listss'>")
                                                        //             .data("ui-autocomplete-item", item)
                                                        //             .append("<a> " + item.name + "<br></a><hr>")
                                                        //             .appendTo(ul);
                                                        //     };
                                                        // });
                                                    </script>
                                                    {{--  <script>
                                                        $(function() {
                                                            $('input[name="daterange"]').daterangepicker({
                                                                opens: 'left'
                                                            }, function(start, end, label) {
                                                                console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end
                                                                .format('YYYY-MM-DD'));
                                                            });
                                                        });
                                                    </script> --}}
                                                    <script>
                                                        // $(document).ready(function() {
                                                        // // Get the value from the search input on the home page and set it to the search input on the search page
                                                        // var searchQuery = localStorage.getItem('searchQuery');
                                                        // if (searchQuery) {
                                                        //     $('#hotel-destination').val(searchQuery);
                                                        //     localStorage.removeItem('searchQuery'); // Clean up after use
                                                        // }
                                                        
                                                        // // Submit the form automatically if necessary
                                                        // var lastSubmittedTime = localStorage.getItem('lastSubmittedTime');
                                                        // var currentTime = new Date().getTime();
                                                        // var timeDifference = currentTime - lastSubmittedTime;
                                                        
                                                        // if (!lastSubmittedTime || timeDifference >= 2 * 60 * 1000) {
                                                        //     $('#loader').show(); // Show loader
                                                        
                                                        //     var formData = new FormData(document.getElementById('search_hotels_form'));
                                                        //     var requestOptions = {
                                                        //         method: 'POST',
                                                        //         body: formData,
                                                        //         headers: {
                                                        //             "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                                                        //         },
                                                        //         redirect: 'follow'
                                                        //     };
                                                        
                                                        // fetch("{{ url('/search/hotels') }}", requestOptions)
                                                        //     .then(response => response.text())
                                                        //     .then(result => {
                                                        //         $('#loader').hide();
                                                        //         // $('#result-container').html(result); // Append the result to the container
                                                        //         console.log(result);
                                                        //         $('#result-container').html('');
                                                        //         let hotels = result
                                                        //         console.log(hotels);
                                                        //         localStorage.setItem('lastSubmittedTime', currentTime);
                                                        //     })
                                                        //     .catch(error => {
                                                        //         console.log('error', error);
                                                        //         $('#loader').hide(); // Hide loader on error
                                                        //     });
                                                        // }
                                                        // });
                                                    </script>
                                                    @endsection
                                                    