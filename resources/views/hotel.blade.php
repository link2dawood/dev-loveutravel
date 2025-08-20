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
        border: 1px solid #7469B6 !important;
        border-radius: 12px 0 0 12px;
        padding: 15px 20px;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        box-shadow: 0 0 0 3px rgba(116, 105, 182, 0.1);
        outline: none;
    }
    
    .search-btn {
        background: linear-gradient(135deg, #7469B6, #9B59B6);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 0 12px 12px 0;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .search-btn:hover {
        background: linear-gradient(135deg, #5d4e9a, #8e44ad);
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(116, 105, 182, 0.3);
    }
    
    .hotel_card {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: none;
        background: linear-gradient(135deg, rgba(116, 105, 182, 0.05), rgba(155, 89, 182, 0.05));
        overflow: hidden;
    }
    
    .hotel_card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
    }
    
    .object-fit-cover {
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .hotel_card:hover .object-fit-cover {
        transform: scale(1.05);
    }
    
    .text-purple {
        color: #7469B6 !important;
    }
    
    .bg-purple {
        background: linear-gradient(135deg, #7469B6, #9B59B6);
    }
    
    .filter-section {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid #f0f0f0;
        position: sticky;
        top: 20px;
    }
    
    .price-input-wrapper {
        position: relative;
    }
    
    .currency-symbol {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #7469B6;
        font-weight: 600;
        z-index: 2;
    }
    
    .price-input {
        padding-left: 30px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .price-input:focus {
        border-color: #7469B6;
        box-shadow: 0 0 0 3px rgba(116, 105, 182, 0.1);
        outline: none;
    }
    
    .price-slider-container {
        position: relative;
        margin: 30px 10px 20px 10px;
        height: 6px;
    }
    
    .slider-track {
        position: absolute;
        width: 100%;
        height: 6px;
        background: #e9ecef;
        border-radius: 3px;
    }
    
    .slider-range {
        position: absolute;
        height: 6px;
        background: linear-gradient(135deg, #7469B6, #9B59B6);
        border-radius: 3px;
        transition: all 0.3s ease;
    }
    
    .slider {
        position: absolute;
        width: 100%;
        height: 6px;
        background: transparent;
        outline: none;
        -webkit-appearance: none;
        appearance: none;
        cursor: pointer;
    }
    
    .slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 20px;
        height: 20px;
        background: white;
        border: 3px solid #7469B6;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    
    .slider::-webkit-slider-thumb:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(116, 105, 182, 0.4);
    }
    
    .slider::-moz-range-thumb {
        width: 20px;
        height: 20px;
        background: white;
        border: 3px solid #7469B6;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    
    .slider-upper {
        top: 0;
    }
    
    .slider-lower {
        top: 0;
    }
    
    .tabs-navs {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 4px;
    }
    
    .tabs-navs li {
        border-radius: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .tabs-navs li:hover, .tabs-navs li.active {
        background: linear-gradient(135deg, #7469B6, #9B59B6);
        color: white;
    }
    
    .hotel-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge-primary-custom {
        background: linear-gradient(135deg, #7469B6, #9B59B6);
        color: white;
    }
    
    .badge-rating {
        background: linear-gradient(135deg, #f39c12, #e67e22);
        color: white;
    }
    
    .price-highlight {
        background: linear-gradient(135deg, #7469B6, #9B59B6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 700;
    }
    
    .btn-view-details {
        background: linear-gradient(135deg, #7469B6, #9B59B6);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    
    .btn-view-details:hover {
        background: linear-gradient(135deg, #5d4e9a, #8e44ad);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(116, 105, 182, 0.3);
        color: white;
    }
    
    .location-text {
        color: #666;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .location-icon {
        color: #7469B6;
        font-size: 14px;
    }
    
    .hotel-title {
        color: #2c3e50;
        font-weight: 700;
        font-size: 22px;
        margin-bottom: 8px;
        transition: color 0.3s ease;
    }
    
    .hotel-title:hover {
        color: #7469B6;
    }
    
    .price-section {
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    
    .starting-from {
        font-size: 12px;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    
    .price-amount {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 15px;
    }
    
    .filter-title {
        color: #2c3e50;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #7469B6;
        display: inline-block;
    }
    
    .filter-section h6 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .checkbox label {
        font-weight: 500;
        color: #495057;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    
    .checkbox label:hover {
        color: #7469B6;
    }
    
    .checkbox input[type="checkbox"] {
        accent-color: #7469B6;
    }
    
    .search-container {
        background: linear-gradient(135deg, rgba(116, 105, 182, 0.05), rgba(155, 89, 182, 0.05));
        padding: 30px 0;
        border-radius: 20px;
        margin-bottom: 30px;
    }
    
    .page-title {
        text-align: center;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 30px;
    }
    
    .results-count {
        color: #666;
        font-size: 16px;
        margin-bottom: 20px;
    }
    
    .grid-view {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
    }
    
    .grid-view .hotel_card {
        height: 100%;
    }
    
    .grid-view .hotel_card .row {
        flex-direction: column;
        height: 100%;
    }
    
    .grid-view .hotel_card .col-md-4,
    .grid-view .hotel_card .col-md-5,
    .grid-view .hotel_card .col-md-3 {
        width: 100%;
        max-width: 100%;
        flex: none;
    }
    
    .grid-view .image-container {
        height: 200px;
    }
    
    .grid-view .hotel_card .p-4 {
        padding: 1rem !important;
    }
    
    .image-container {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
    }
    
    .hotel-amenities {
        display: flex;
        gap: 8px;
        margin-top: 10px;
        flex-wrap: wrap;
    }
    
    .form-range::-webkit-slider-thumb {
        appearance: none;
        height: 20px;
        width: 20px;
        border-radius: 50%;
        background: #7469B6;
        cursor: pointer;
        border: 2px solid white;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    
    .form-range::-moz-range-thumb {
        height: 20px;
        width: 20px;
        border-radius: 50%;
        background: #7469B6;
        cursor: pointer;
        border: 2px solid white;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    
    .form-range {
        background: transparent;
    }
    
    .form-range::-webkit-slider-track {
        background: #e9ecef;
        height: 6px;
        border-radius: 3px;
    }
    
    .form-range::-moz-range-track {
        background: #e9ecef;
        height: 6px;
        border-radius: 3px;
    }
    
    .price-field {
        position: relative;
        height: 6px;
        background: #e9ecef;
        border-radius: 3px;
        margin: 20px 0;
    }
    
    .price-field::before {
        content: '';
        position: absolute;
        height: 6px;
        background: linear-gradient(135deg, #7469B6, #9B59B6);
        border-radius: 3px;
        left: 0;
        right: 0;
    }
</style>

<div class="container-fluid">
    <div class="search-container">
        <div class="container">
            <h2 class="page-title">Find Your Perfect Stay</h2>
            <form method="GET" id="search_hotels_form">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="d-flex">
                            <input id="hotel-destination" 
                                   type="text" 
                                   class="form-control search-input" 
                                   value="{{request()->search_input}}" 
                                   placeholder="{{ __('messages.search') }} destinations, hotels..." 
                                   name="search_input">
                            <input type="hidden" id="currency" name="currency">
                            <button type="submit" id="search_button" class="search-btn">
                                <i class="fas fa-search me-2"></i>{{ __('messages.search') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="results-count">
                <strong>{{ count($hotels) }}</strong> hotels found
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="filter-section p-4">
                <form id="hotelFilterForm">
                    <h5 class="filter-title">{{ __('messages.filter_by') }}</h5>
                    
                    <!-- Budget Filter -->
                    <div class="mb-4">
                        <h6>{{ __('messages.your_budget') }} (per night)</h6>
                        <div class="price-inputs mb-3">
                            <div class="row">
                                <div class="col-5">
                                    <div class="price-input-wrapper">
                                        <span class="currency-symbol">$</span>
                                        <input id="one" name="min_price" type="number" class="form-control price-input" placeholder="0" value="0" min="0" max="3000">
                                    </div>
                                </div>
                                <div class="col-2 d-flex align-items-center justify-content-center">
                                    <span class="text-muted">to</span>
                                </div>
                                <div class="col-5">
                                    <div class="price-input-wrapper">
                                        <span class="currency-symbol">$</span>
                                        <input id="two" name="max_price" type="number" class="form-control price-input" placeholder="3000" value="3000" min="0" max="3000">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="price-slider-container">
                            <div class="slider-track">
                                <div class="slider-range" id="slider-range"></div>
                            </div>
                            <input type="range" id="lower" class="slider slider-lower" min="0" max="3000" value="0">
                            <input type="range" id="upper" class="slider slider-upper" min="0" max="3000" value="3000">
                        </div>
                        <div class="d-flex justify-content-between mt-2 small text-muted">
                            <span>$0</span>
                            <span>$3000+</span>
                        </div>
                    </div>
                    
                    <!-- Rating Filter -->
                    <div class="mb-4">
                        <h6>{{ __('messages.rating_filters') }}</h6>
                        @for ($i = 5; $i >= 1; $i--)
                        <div class="checkbox d-flex justify-content-between align-items-center mb-2">
                            <label class="d-flex align-items-center">
                                <input type="checkbox" class="me-2" name="category" value="{{ $i * 2 - 1 }}">
                                <span class="d-flex align-items-center">
                                    @for ($j = 1; $j <= $i; $j++)
                                        <i class="fas fa-star text-warning" style="font-size: 12px;"></i>
                                    @endfor
                                    <span class="ms-2">{{ $i }} {{ __('messages.stars') }}</span>
                                </span>
                            </label>
                        </div>
                        @endfor
                    </div>
                    
                    <button type="button" class="btn btn-outline-secondary w-100 mb-2">Reset Filters</button>
                    <button type="submit" class="btn-view-details w-100">Apply Filters</button>
                </form>
            </div>
        </div>
        
        <!-- Hotel Listings -->
        <div class="col-md-9" id="tabs1">
            <div id="filteredResults">
                @foreach ($hotels as $val)
                    @php
                        $sessioncurrency = session('currency') ?? $val->Currency;
                        $new_total = session()->has('exchange_rate') && session('currency') !== 'EUR'
                            ? $val->TotalPrice * session('exchange_rate')
                            : $val->TotalPrice;
                    @endphp
        
                    <div class="card mb-4 hotel_card" style="border-radius: 20px;">
                        <div class="row g-0">
                            <!-- Hotel Image -->
                            <div class="col-md-4">
                                <div class="image-container h-100">
                                    <img src="{{ asset('storage/images/' . $val->Thumbnail) }}"
                                         alt="{{ $val->HotelName }}"
                                         class="img-fluid h-100 object-fit-cover w-100"
                                         style="min-height: 280px;">
                                </div>
                            </div>
        
                            <!-- Hotel Details -->
                            <div class="col-md-5 p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="hotel-title">
                                        <a href="{{ url('hotels/detail/' . $val->id) }}" class="text-decoration-none hotel-title">
                                            {{ $val->HotelName }}
                                        </a>
                                    </h5>
                                    
                                    <div class="location-text mb-3">
                                        <i class="fas fa-map-marker-alt location-icon"></i>
                                        <span>{{ $val->Location }}</span>
                                    </div>
                                    
                                    <div class="hotel-amenities mb-3">
                                        <span class="badge hotel-badge badge-primary-custom">{{ $val->RoomType }}</span>
                                        <span class="badge hotel-badge badge-rating">
                                            <i class="fas fa-star me-1"></i>{{ $val->Rating }} Star
                                        </span>
                                    </div>
                                    
                                    <!-- Add some amenities icons -->
                                    <div class="d-flex gap-3 text-muted" style="font-size: 14px;">
                                        <span><i class="fas fa-wifi text-purple me-1"></i> Free WiFi</span>
                                        <span><i class="fas fa-swimming-pool text-purple me-1"></i> Pool</span>
                                        <span><i class="fas fa-parking text-purple me-1"></i> Parking</span>
                                    </div>
                                </div>
                            </div>
        
                            <!-- Price Section -->
                            <div class="col-md-3 p-4 d-flex flex-column justify-content-between">
                                <div class="price-section">
                                    <div class="starting-from">{{ __('messages.starting_from') }}</div>
                                    <div class="price-amount price-highlight">
                                        {{ $sessioncurrency }} {{ number_format($new_total, 2) }}
                                    </div>
                                    <div class="text-muted small mb-3">per night</div>
                                </div>
                                
                                <a href="{{ url('hotels/detail/' . $val->id) }}" class="btn btn-view-details w-100">
                                    <i class="fas fa-eye me-2"></i>{{ __('messages.view_details') }}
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
        // Enhanced search functionality
        $('#search_hotels_form').submit(function(e) {
            e.preventDefault();
            let searchInput = $('#hotel-destination').val();
            
            // Show loading state
            $('#search_button').html('<i class="fas fa-spinner fa-spin me-2"></i>Searching...');
            
            $.ajax({
                url: "{{ url('search-hotels') }}",
                method: "GET",
                data: { search_input: searchInput },
                success: function(response) {
                    let hotelsHtml = "";
                    if (response.hotels.length > 0) {
                        response.hotels.forEach(function(hotel) {
                            hotelsHtml += `
                            <div class="card mb-4 hotel_card" style="border-radius: 20px;">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <div class="image-container h-100">
                                            <img src="{{ asset('storage/images/') }}/${hotel.Thumbnail}" 
                                                 alt="${hotel.HotelName}"
                                                 class="img-fluid h-100 object-fit-cover w-100"
                                                 style="min-height: 280px;">
                                        </div>
                                    </div>
                                    <div class="col-md-5 p-4 d-flex flex-column justify-content-between">
                                        <div>
                                            <h5 class="hotel-title">
                                                <a href="{{ url('hotels/detail/') }}/${hotel.id}" class="text-decoration-none hotel-title">
                                                    ${hotel.HotelName}
                                                </a>
                                            </h5>
                                            <div class="location-text mb-3">
                                                <i class="fas fa-map-marker-alt location-icon"></i>
                                                <span>${hotel.Location}</span>
                                            </div>
                                            <div class="hotel-amenities mb-3">
                                                <span class="badge hotel-badge badge-primary-custom">${hotel.RoomType}</span>
                                                <span class="badge hotel-badge badge-rating">
                                                    <i class="fas fa-star me-1"></i>${hotel.Rating} Star
                                                </span>
                                            </div>
                                            <div class="d-flex gap-3 text-muted" style="font-size: 14px;">
                                                <span><i class="fas fa-wifi text-purple me-1"></i> Free WiFi</span>
                                                <span><i class="fas fa-swimming-pool text-purple me-1"></i> Pool</span>
                                                <span><i class="fas fa-parking text-purple me-1"></i> Parking</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 p-4 d-flex flex-column justify-content-between">
                                        <div class="price-section">
                                            <div class="starting-from">Starting From</div>
                                            <div class="price-amount price-highlight">
                                                {{ session('currency') }} ${parseFloat(hotel.TotalPrice).toFixed(2)}
                                            </div>
                                            <div class="text-muted small mb-3">per night</div>
                                        </div>
                                        <a href="{{ url('hotels/detail/') }}/${hotel.id}" class="btn btn-view-details w-100">
                                            <i class="fas fa-eye me-2"></i>View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                            `;
                        });
                    } else {
                        hotelsHtml = `
                            <div class="text-center py-5">
                                <i class="fas fa-search" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                                <h4 class="text-muted">No hotels found</h4>
                                <p class="text-muted">Try adjusting your search criteria</p>
                            </div>
                        `;
                    }
                    $("#filteredResults").html(hotelsHtml);
                },
                complete: function() {
                    // Restore button state
                    $('#search_button').html('<i class="fas fa-search me-2"></i>{{ __("messages.search") }}');
                }
            });
        });

        // View toggle functionality
        $('#list-btn').click(function() {
            $(this).addClass('active');
            $('#grid-btn').removeClass('active');
            $('#filteredResults').removeClass('grid-view');
        });

        $('#grid-btn').click(function() {
            $(this).addClass('active');
            $('#list-btn').removeClass('active');
            $('#filteredResults').addClass('grid-view');
        });

        // Price range slider functionality
        const lowerSlider = document.querySelector('#lower');
        const upperSlider = document.querySelector('#upper');
        const lowerVal = document.querySelector('#one');
        const upperVal = document.querySelector('#two');
        const sliderRange = document.querySelector('#slider-range');

        function updateSliders() {
            let lowerValue = parseInt(lowerSlider.value);
            let upperValue = parseInt(upperSlider.value);

            if (lowerValue > upperValue) {
                [lowerSlider.value, upperSlider.value] = [upperSlider.value, lowerSlider.value];
                [lowerValue, upperValue] = [upperValue, lowerValue];
            }

            lowerVal.value = lowerValue;
            upperVal.value = upperValue;

            // Update the visual range
            const lowerPercent = (lowerValue / 3000) * 100;
            const upperPercent = (upperValue / 3000) * 100;
            
            if (sliderRange) {
                sliderRange.style.left = lowerPercent + '%';
                sliderRange.style.width = (upperPercent - lowerPercent) + '%';
            }
        }

        if (lowerSlider && upperSlider) {
            lowerSlider.addEventListener('input', updateSliders);
            upperSlider.addEventListener('input', updateSliders);
            
            lowerVal.addEventListener('input', function() {
                lowerSlider.value = this.value;
                updateSliders();
            });
            
            upperVal.addEventListener('input', function() {
                upperSlider.value = this.value;
                updateSliders();
            });

            // Initialize the range
            updateSliders();
        }

        // Filter functionality
        $('#hotelFilterForm').on('change', 'input', function() {
            applyFilters();
        });

        function applyFilters() {
            const minPrice = parseInt($('#one').val()) || 0;
            const maxPrice = parseInt($('#two').val()) || 3000;
            const selectedRatings = [];
            
            $('input[name="category"]:checked').each(function() {
                selectedRatings.push(parseInt($(this).val()));
            });

            $('.hotel_card').each(function() {
                const card = $(this);
                const priceText = card.find('.price-amount').text();
                const price = parseFloat(priceText.replace(/[^\d.]/g, ''));
                const ratingText = card.find('.badge-rating').text();
                const rating = parseInt(ratingText.match(/\d+/)[0]);
                
                let showCard = true;
                
                // Price filter
                if (price < minPrice || price > maxPrice) {
                    showCard = false;
                }
                
                // Rating filter
                if (selectedRatings.length > 0 && !selectedRatings.includes(rating * 2 - 1)) {
                    showCard = false;
                }
                
                if (showCard) {
                    card.show();
                } else {
                    card.hide();
                }
            });
        }

        // Reset filters
        $('.btn-outline-secondary').click(function() {
            $('#hotelFilterForm')[0].reset();
            $('#lower').val(0);
            $('#upper').val(3000);
            $('#one').val(0);
            $('#two').val(3000);
            $('.hotel_card').show();
        });

        // Smooth scrolling for better UX
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if( target.length ) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top
                }, 1000);
            }
        });
    });
</script>

@endsection