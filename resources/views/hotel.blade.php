@extends('layouts.front')
@section('content')

<style>
    .truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        text-transform: lowercase;
    }
    .search-input, select:focus-visible {
        border: 1px solid !important;
    }
    .hotel_card:hover {
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1) !important;
}

.object-fit-cover {
    object-fit: cover;
}

.text-purple {
    color: #7469B6 !important;
}

</style>

<div class="container-fluid">
    <form method="GET" id="search_hotels_form">
        @csrf
        <div class="d-flex">
            <input id="hotel-destination" type="text" class="search-input pl-3" value="{{request()->search_input}}" style="width: 1000px;" placeholder="{{ __('messages.search') }}" name="search_input">
            <input type="hidden" id="currency" name="currency">
            <button type="submit" id="search_button" class="search-btn" style="border-radius: 0px !important;">{{ __('messages.search') }}</button>
        </div>
    </form>
</div>

<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-end">
            <div class="tabs" style="display: flex;">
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
    
    <!-- Filters -->
    <div class="row">
        <div class="col-md-3">
            <form id="hotelFilterForm">
                <div class="card-header">
                    <h5>{{ __('messages.filter_by') }}</h5>
                </div>
                <hr class="m-0">
                <div class="card-body">
                    <h6> {{ __('messages.your_budget') }}</h6>
                    <div class="price-wrap">
                        <input id="one" name="min_price" type="text">
                        <span class="price-wrap_line">-</span>
                        <input id="two" name="max_price" type="text">
                    </div>
                    <div class="wrapper">
                        <fieldset class="filter-price">
                            <div class="price-field">
                                <input type="range" name="min_price" min="0" max="3000" value="0" id="lower">
                                <input type="range" name="max_price" min="0" max="3000" value="3000" id="upper">
                            </div>
                        </fieldset>
                    </div>
                </div>
                
                <hr class="m-0">
                <div class="card-body">
                    <h6>{{ __('messages.rating_filters') }}</h6>
                    @for ($i = 5; $i >= 1; $i--)
                    <div class="checkbox d-flex justify-content-between">
                        <label style="font-size: 13px; display: flex; align-items: center;">
                            <input type="checkbox" class="mr-2" name="category" value="{{ $i * 2 - 1 }}"> {{ $i }} {{ __('messages.stars') }}
                        </label>
                    </div>
                    @endfor
                </div>
            </form>
        </div>
        
        <!-- Hotel Listings -->
        <div class="col-md-8" id="tabs1">
            <div id="filteredResults">
                @foreach ($hotels as $val)
                    @php
                        $sessioncurrency = session('currency') ?? $val->Currency;
                        $new_total = session()->has('exchange_rate') && session('currency') !== 'EUR'
                            ? $val->TotalPrice * session('exchange_rate')
                            : $val->TotalPrice;
                    @endphp
        
                    <div class="card mb-4 shadow-sm border-0 rounded-4 overflow-hidden hotel_card">
                        <div class="row g-0">
                            <!-- Hotel Thumbnail -->
                            <div class="col-md-4">
                                <img src="{{ asset('storage/images/' . $val->Thumbnail) }}"
                                     alt="{{ $val->HotelName }}"
                                     class="img-fluid h-100 object-fit-cover"
                                     style="min-height: 220px; border-radius: .5rem 0 0 .5rem;">
                            </div>
        
                            <!-- Hotel Details -->
                            <div class="col-md-5 p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="fw-bold mb-2">
                                        <a href="{{ url('hotels/detail/' . $val->id) }}" class="text-dark text-decoration-none">
                                            {{ $val->HotelName }}
                                        </a>
                                    </h5>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-1 text-secondary"></i> {{ $val->Location }}
                                    </p>
                                    <div class="mb-2">
                                        <span class="badge me-1" style="background-color: #7469B6; color:white">{{ $val->RoomType }}</span>
                                        <span class="badge bg-warning text-dark">{{ $val->Rating }} Star Hotel</span>
                                    </div>
                                </div>
                            </div>
        
                            <!-- Price and Action -->
                            <div class="col-md-3 p-4 d-flex flex-column justify-content-between align-items-end text-end">
                                <div>
                                    <p class="mb-2 text-muted small">{{ __('messages.starting_from') }} </p>
                                    <h4 class="text-purple fw-bold" style="color: #7469B6;">
                                        {{ $sessioncurrency }} {{ number_format($new_total, 2) }}
                                    </h4>
                                </div>
                                <a href="{{ url('hotels/detail/' . $val->id) }}" class="btn w-100 mt-3" style="background-color: #7469B6; color:white ">
                                  
                                    {{ __('messages.view_details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        $('#search_hotels_form').submit(function(e) {
            e.preventDefault();
            let searchInput = $('#hotel-destination').val();
            
            $.ajax({
                url: "{{ url('search-hotels') }}",
                method: "GET", // Change POST to GET
                data: { search_input: searchInput },
                success: function(response) {
                    let hotelsHtml = "";
                    if (response.hotels.length > 0) {
                        response.hotels.forEach(function(hotel) {
                            hotelsHtml += `
                            <div class="row d-flex justify-content-center hotel_list">
                                <div class="col-md-3 pl-0">
                                    <img style="width: 100%;" src="{{ asset('storage/images/') }}/${hotel.Thumbnail}" alt="${hotel.HotelName}">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <h2><a href="{{ url('hotels/detail/') }}/${hotel.id}">${hotel.HotelName}</a></h2>
                                    <a style="color: #3e6bca;"><i class="fa fa-map-marker"></i> ${hotel.Location}</a>
                                    <p>
                                        <span class="badge badge-primary">${hotel.RoomType}</span><br>
                                        <span class="badge badge-info">${hotel.Rating} Star Hotel</span>
                                    </p>
                                </div>
                                <div class="col-md-3 d-flex align-items-center">
                                    <div>
                                        <h1 class="ml-3 price" style="font-size: 25px; color: #7469B6;">
                                            {{ session('currency') }} ${parseFloat(hotel.TotalPrice).toFixed(2)}
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ url('hotels/detail/') }}/${hotel.id}" class="btns mt-4">View Details</a>
                                    </div>
                                </div>
                            </div>
                            `;
                        });
                    } else {
                        hotelsHtml = "<p>No hotels found.</p>";
                    }
                    $("#filteredResults").html(hotelsHtml);
                }
            });
        });
    });
</script>

@endsection
