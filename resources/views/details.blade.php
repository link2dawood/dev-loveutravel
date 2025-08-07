	@extends('layouts.front') 
	@section('content')
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<style type="text/css" media="screen">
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
							<span>Overview</span>
						</div>
					</a>
					<a href="#tab2">
						<div class="tabss1">
							<span>Info & prices</span>
						</div>
					</a>
					<a href="#tab3">
						<div class="tabss1">
							<span>Facilities</span>
						</div>
					</a>
					{{-- <a href="#tab4">
						<div class="tabss1">
							<span>House rules</span>
						</div>
					</a>
					<a href="#tab5" title="">
						<div class="tabss1">
							<span>Guest reviews (111)</span>
						</div>
					</a> --}}
				</div> 
			</div>
		</div>
	</div>
</div>
<div class="container mt-3 px-0">
	<div id="tab1" class="row">
		<div class="col-md-6">
			{{-- @dd($hotel) --}}
			<h4 class="font-weight-bold">{{$hotel['name']}} 
				@if($hotel['Category'] >= 1)
				-  {{$hotel['Category']}} STAR HOTEL 
				@endif
			</h4>
			{{-- <h6 class="font-weight-bold">{{$hotel['Category']}} HOTEL</h6> --}}
			<p><i class="fa-solid fa-location-dot"></i> {{$hotel['Address']}}</p>
		</div>
		<div class="col-md-6 d-flex justify-content-end align-items-center">
			<i class="fa-regular fa-heart" style="font-size: 30px;"></i>
			<a href="#reserves" class="reserves search-btn ml-4 d-flex justify-content-center align-items-center" style="width: 153px;height: 60px;">Book Now</a>
		</div>
		<div class="col-md-8">
			<div class="full-slider" style="width: 100%;">
				<div class="simple-slider">
					<img style="width: 100%;height: 500px;" id="displayedImage" src="{{ $hotel['pictures'][0]['url'] }}" alt="{{ $hotel['pictures'][0]['description'] }}">
				</div>

				<div class="slider">
					@foreach ($hotel['pictures'] as $index => $picture)
					<img style="height: 150px" src="{{ $picture['url'] }}" alt="{{ $picture['description'] }}" onclick="showImage('{{ $picture['url'] }}', '{{ $picture['description'] }}', {{ $index }})">
					@endforeach
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card">
				<div class="card-body d-flex justify-content-end align-items-center">
					<div>
						<h6 class="p-0 m-0">Rated Excellent </h6>
						<p class="p-0 m-0" style="font-size: 13px;text-align: right;">15 reviews</p>
					</div>
					<div class="ml-3 d-flex align-items-center text-white px-2" style="background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);border-radius: 5px;">
						4.5
					</div>
				</div>
				<hr class="m-0">
				<div class="card-body d-flex justify-content-end align-items-center">
					<div>
						<h6 class="p-0 m-0">Location Rating</h6>
					</div>
					<div class="ml-3 d-flex align-items-center text-white px-2" style="background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);border-radius: 5px;">
						8.6
					</div>
				</div>
			</div>
			<div class="card mt-3">
				<div class="card-body d-flex justify-content-end align-items-center">
					<div style="width: 100%"><iframe width="100%" height="450" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q={{$hotel['Address']}}&output=embed"></iframe></div>
				</div>
			</div>
		</div>
		<div class="row mt-4">
			<div class="col-md-12 px-5">
				<h4 style=" font-weight: 600;">Description</h4>
				<p>
					{!! $hotel['Description'] !!}
				</p>

				<h4 class="mt-5" style=" font-weight: 600;">Most Popular Hotel Facilities</h4>

				<div class="">
					@php
					$new = $hotel['HotelFacilities'];
					$listItems = explode("<BR />", $new);
					    // Remove any empty items
					$listItems = array_filter($listItems);
					    // Calculate the number of items per column (divide by 2 for two columns)
					$itemsPerColumn = ceil(count($listItems) / 2);
					    // Split items into two arrays
					$firstColumn = array_slice($listItems, 0, $itemsPerColumn);
					$secondColumn = array_slice($listItems, $itemsPerColumn);
					@endphp

					<div class="row">
						<div class="col-md-6">
							<ul>
								@foreach($firstColumn as $item)
									<li>{{ $item }}</li>
								@endforeach
							</ul>
						</div>
						<div class="col-md-6">
							<ul>
								@foreach($secondColumn as $item)
									<li>{{ $item }}</li>
								@endforeach
							</ul>
						</div>
					</div>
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
					<h4 class="mt-5" style=" font-weight: 600;">Available Rooms</h4>
					<div class="d-flex">
						{{-- <form action="{{url('')}}" method="GET"> --}}
							<!-- <input type="text" class="search-input search-input1-2 search-input1" name="" value="" placeholder="Checkin - Checkout" value="" style="height: 60px !important; width: 350px; text-align: center; margin-left: -4px; border-left: 1px solid !important;" value="{{@$req['search_input']}}">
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
							<button type="submit" name="search_button" id="search_button" class="search-btn" style="border-radius: 0px !important;height: 60px !important;">Search</button> -->
						{{-- </form> --}}
					</div>
					{{-- @dd($roomdetail) --}}
					@if(!empty($roomdetail))
					@foreach($roomdetail[0]['priceBreakdown'] as $room)
					<div class="mt-4 row d-flex justify-content-center" style="box-shadow: 0px 0px 1px 0px;">
						<div class="col-md-3 pl-0">
							<img style="width: 100%;height: 100%;" src="{{@$hotel['pictures'][9]['url']}}" alt="{{@$hotel['pictures'][9]['description']}}">
						</div>
						<div class="col-md-6 d-flex align-items-center">
							<div>
								<h2><a href="{{url('booking/'. $hotel['HotelId'].'?searchcode=')}}"></a></h2>
								<h4><strong>{{$roomdetail[0]['roomType']}}</strong></h4>
								<p>From Date: <b>{{@$room['fromDate']}}</b> </p>
								<p>To Date: <b>{{@$room['toDate']}}</b></p>
							</div>
						</div>
						<div class="col-md-3 d-flex align-items-center">
							<div class="">
								<div class="d-flex justify-content-center">
									<div>
										<div class="d-flex ">
											@php
											    $currency = session('currency', @$room['currency']);
											    $exchangeRate = session('exchange_rate', 1);
											    $convertedPrice = @$room['price'] * $exchangeRate;
												$originalPrice = $convertedPrice / (1 - $home->discount / 100);
											@endphp
											<h5><del>{{ $currency }} {{ number_format($originalPrice, 2) }}</del></h5>
											{{-- <h1 class="ml-3" style="font-size: 25px;color: #7469B6;">{{$room['currency']}} {{$room['price']}}</h1> --}}
											<h1 class="ml-3" style="font-size: 25px;color: #7469B6;">{{ $currency }} {{ number_format($convertedPrice, 2) }}</h1>
										</div>
										<div>
											<span class="badge badge-warning">{{ $home->discount }}% OFF</span>
											<span>(/per night)</span>
										</div>
									</div>
								</div>
								<div class="d-flex justify-content-center">
									{{-- @dd($req) --}}
									<form action="{{url('booking/'. $hotel['HotelId'])}}" method="GET">
										<input type="hidden" name="hotel_name" value="{{$hotel['name']}}">
										<input type="hidden" name="address" value="{{$hotel['Address']}}">
										<input type="hidden" name="price" value="{{$room['price']}}">
										<input type="hidden" name="currency" value="{{$room['currency']}}">
										<input type="hidden" name="searchcode" value="{{@$searchcode}}">
										<input type="hidden" name="date" value="{{$daterange}}">
										<input type="hidden" name="roomtype" value="{{$roomdetail[0]['roomType']}}">
										<input type="hidden" name="rooms" value="{{is_array($rooms)}}">
										<input type="hidden" name="nights" value="{{$nights}}">
										<input type="hidden" name="adults" value="{{$adults}}">
										<button type="submit" class="btns mt-4 border-0">Book Now</button>
									</form>
								</div>
							</div>
						</div>
					</div>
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
						<h2><a href="{{url('booking/'. $hotel['HotelId'].'?search_input='.$req['search_input'])}}">The Ritch Sucches</a></h2>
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
								<a href="{{url('booking/'. $hotel['HotelId'].'?search_input='.$req['search_input'])}}" class="btns mt-4">Book Now</a>

							</div>
						</div>
					</div>
				</div> --}}
			</div>
		</div>
	</div>
	<div id="tab3" class=" pl-3 mt-4">
		<h4 class="mt-5" style=" font-weight: 600;">Most Popular Room Facilities</h4>
		<div class="justify-content-center" id="room_facilities">
			{{-- @dd($hotel['RoomFacilities']) --}}
			@php
			$new = $hotel['RoomFacilities'];
			$listItems = explode("<BR />", $new);
			$listItems = array_filter($listItems);
			    // Calculate the number of items per column
			$itemsPerColumn = ceil(count($listItems) / 4);
			@endphp

			<div class="row">
				@for ($i = 0; $i < 4; $i++)
				<div class="col">
					<ul>
						@for ($j = $i * $itemsPerColumn; $j < min(($i + 1) * $itemsPerColumn, count($listItems)); $j++)
						@if (strpos($listItems[$j], '<b>') !== false)
							{!! $listItems[$j] !!}
							@else
							<li>{{ $listItems[$j] }}</li>
							@endif
							@endfor
						</ul>
					</div>
					@endfor
				</div>

				{{-- {!! $hotel['RoomFacilities'] !!} --}}
			</div>
			<div class="row">	
				<div class="col-md-12">
					<h5>Cancellation Policy : </h5>
					@php
					$remarks = strip_tags(@$Remarks);
					$remarks = strtolower($remarks);
					@endphp

					<p>{{ $remarks }}</p>
				</div>
			</div>
		{{-- <hr>
		<div class="row">
			<div class="col-md-4">
				<h6 class="font-weight-bold">Relevant for your trip</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Restaurant</li>
					<li><i class="fa-solid fa-check"></i> Balcony</li>
					<li><i class="fa-solid fa-check"></i> Parking</li>
					<li><i class="fa-solid fa-check"></i> Private bathroom</li>
					<li><i class="fa-solid fa-check"></i> Air conditioning</li>
				</ul>
				<h6 class="font-weight-bold">Bathroom</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Toilet paper</li>
					<li><i class="fa-solid fa-check"></i> Towels</li>
					<li><i class="fa-solid fa-check"></i> Towels/sheets (extra fee)</li>
					<li><i class="fa-solid fa-check"></i> Additional toilet</li>
					<li><i class="fa-solid fa-check"></i> Bath or shower</li>
					<li><i class="fa-solid fa-check"></i> Slippers</li>
					<li><i class="fa-solid fa-check"></i> Shared toilet</li>
					<li><i class="fa-solid fa-check"></i> Private bathroom</li>
					<li><i class="fa-solid fa-check"></i> Free toiletries</li>
					<li><i class="fa-solid fa-check"></i> Bathrobe</li>
					<li><i class="fa-solid fa-check"></i> Bath</li>
					<li><i class="fa-solid fa-check"></i> Shower</li>
				</ul>

				<h6 class="font-weight-bold">Bedroom</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Wardrobe or closet</li>
				</ul>
				<h6 class="font-weight-bold">View</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> View</li>
				</ul>
				<h6 class="font-weight-bold">Outdoors</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Outdoor fireplace</li>
					<li><i class="fa-solid fa-check"></i> Outdoor furniture</li>
					<li><i class="fa-solid fa-check"></i> Outdoor dining area</li>
					<li><i class="fa-solid fa-check"></i> BBQ facilities</li>
					<li><i class="fa-solid fa-check"></i> Patio</li>
					<li><i class="fa-solid fa-check"></i> Balcony</li>
					<li><i class="fa-solid fa-check"></i> Terrace</li>
					<li><i class="fa-solid fa-check"></i> Garden</li>
				</ul>
				<h6 class="font-weight-bold">Kitchen</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Shared kitchen</li>
					<li><i class="fa-solid fa-check"></i> Cleaning products</li>
					<li><i class="fa-solid fa-check"></i> Tumble dryer</li>
					<li><i class="fa-solid fa-check"></i> Kitchen</li>
					<li><i class="fa-solid fa-check"></i> Washing machine</li>
					<li><i class="fa-solid fa-check"></i> Microwave</li>
					<li><i class="fa-solid fa-check"></i> Refrigerator</li>
				</ul>
				<h6 class="font-weight-bold">Room Amenities</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Socket near the bed</li>
					<li><i class="fa-solid fa-check"></i> Drying rack for clothing</li>
					<li><i class="fa-solid fa-check"></i> Clothes rack</li>
				</ul>
				<h6 class="font-weight-bold">Activities</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Bicycle rental</li>
					<li><i class="fa-solid fa-check"></i> Live sport events (broadcast)</li>
					<li><i class="fa-solid fa-check"></i> Live music/performance</li>
					<li><i class="fa-solid fa-check"></i> Cooking class</li>
					<li><i class="fa-solid fa-check"></i> Tour or class about local culture</li>
					<li><i class="fa-solid fa-check"></i> Happy hour</li>
					<li><i class="fa-solid fa-check"></i> Themed dinner nights</li>
					<li><i class="fa-solid fa-check"></i> Bike tours</li>
					<li><i class="fa-solid fa-check"></i> Walking tours</li>
					<li><i class="fa-solid fa-check"></i> Cycling</li>
					<li><i class="fa-solid fa-check"></i> Billiards</li>
					<li><i class="fa-solid fa-check"></i> Tennis court</li>

				</ul>
			</div>
			<div class="col-md-4">
				<h6 class="font-weight-bold">Living Area</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Dining area</li>
					<li><i class="fa-solid fa-check"></i> Sofa</li>
					<li><i class="fa-solid fa-check"></i> Seating Area</li>
					<li><i class="fa-solid fa-check"></i> Desk</li>
				</ul>
				<h6 class="font-weight-bold">Media & Technology</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Flat-screen TV</li>
					<li><i class="fa-solid fa-check"></i> Cable channels</li>
					<li><i class="fa-solid fa-check"></i> Satellite channels</li>
					<li><i class="fa-solid fa-check"></i> Video</li>
					<li><i class="fa-solid fa-check"></i> Telephone</li>
					<li><i class="fa-solid fa-check"></i> TV</li>
				</ul>
				<h6 class="font-weight-bold">Food & Drink</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Coffee house on site</li>
					<li><i class="fa-solid fa-check"></i> Fruits</li>
					<li><i class="fa-solid fa-check"></i> Kid-friendly buffet</li>
					<li><i class="fa-solid fa-check"></i> Kid meals</li>
					<li><i class="fa-solid fa-check"></i> Special diet menus (on request)</li>
					<li><i class="fa-solid fa-check"></i> Snack bar</li>
					<li><i class="fa-solid fa-check"></i> Breakfast in the room</li>
					<li><i class="fa-solid fa-check"></i> Bar</li>
					<li><i class="fa-solid fa-check"></i> Restaurant</li>
				</ul>
				<h6 class="font-weight-bold">Internet</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Internet</li>
				</ul>
				<h6 class="font-weight-bold">Parking</h6>
				<small>Free private parking is possible on site (reservation is not needed).</small>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Parking garage</li>
					<li><i class="fa-solid fa-check"></i> Electric vehicle charging station</li>
					<li><i class="fa-solid fa-check"></i> Accessible parking</li>
				</ul>
				<h6 class="font-weight-bold">Transport</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Public transport tickets</li>
				</ul>
				<h6 class="font-weight-bold">Reception services</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Private check-in/check-out</li>
					<li><i class="fa-solid fa-check"></i> ATM/cash machine on site</li>
					<li><i class="fa-solid fa-check"></i> Luggage storage</li>
					<li><i class="fa-solid fa-check"></i> Express check-in/check-out</li>
					<li><i class="fa-solid fa-check"></i> 24-hour front desk</li>
				</ul>
				<h6 class="font-weight-bold">Cleaning services</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Daily housekeeping</li>
					<li><i class="fa-solid fa-check"></i> Trouser press</li>
					<li><i class="fa-solid fa-check"></i> Ironing service</li>
					<li><i class="fa-solid fa-check"></i> Dry cleaning</li>
					<li><i class="fa-solid fa-check"></i> Laundry</li>
				</ul>
				<h6 class="font-weight-bold">Business facilities</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Fax/photocopying</li>
					<li><i class="fa-solid fa-check"></i> Meeting/banquet facilities</li>
				</ul>
				<h6 class="font-weight-bold">Safety & security</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> CCTV outside property</li>
					<li><i class="fa-solid fa-check"></i> CCTV in common areas</li>
					<li><i class="fa-solid fa-check"></i> Key access</li>
					<li><i class="fa-solid fa-check"></i> 24-hour security</li>
				</ul>
			</div>
			<div class="col-md-4">
				<h6 class="font-weight-bold">General</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Shuttle service</li>
					<li><i class="fa-solid fa-check"></i> Grocery deliveries</li>
					<li><i class="fa-solid fa-check"></i> Minimarket on site</li>
					<li><i class="fa-solid fa-check"></i> Shared lounge/TV area</li>
					<li><i class="fa-solid fa-check"></i> Designated smoking area</li>
					<li><i class="fa-solid fa-check"></i> Air conditioning</li>
					<li><i class="fa-solid fa-check"></i> Allergy-free room</li>
					<li><i class="fa-solid fa-check"></i> Wake-up service</li>
					<li><i class="fa-solid fa-check"></i> Tile/marble floor</li>
					<li><i class="fa-solid fa-check"></i> Heating</li>
					<li><i class="fa-solid fa-check"></i> Private entrance</li>
					<li><i class="fa-solid fa-check"></i> Car hire</li>
					<li><i class="fa-solid fa-check"></i> Laptop safe</li>
					<li><i class="fa-solid fa-check"></i> Packed lunches</li>
					<li><i class="fa-solid fa-check"></i> Fan</li>
					<li><i class="fa-solid fa-check"></i> Family rooms</li>
					<li><i class="fa-solid fa-check"></i> Barber/beauty shop</li>
					<li><i class="fa-solid fa-check"></i> Ironing facilities</li>
					<li><i class="fa-solid fa-check"></i> Facilities for disabled guests</li>
					<li><i class="fa-solid fa-check"></i> Pants press</li>
					<li><i class="fa-solid fa-check"></i> Airport shuttle</li>
					<li><i class="fa-solid fa-check"></i> Non-smoking rooms</li>
					<li><i class="fa-solid fa-check"></i> Iron</li>
					<li><i class="fa-solid fa-check"></i> Room service</li>
				</ul>
				<h6 class="font-weight-bold">Accessibility</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Wheelchair accessible</li>
					<li><i class="fa-solid fa-check"></i> Upper floors accessible by stairs only</li>
				</ul>
				<h6 class="font-weight-bold">Wellness</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Foot bath</li>
					<li><i class="fa-solid fa-check"></i> Body scrub</li>
					<li><i class="fa-solid fa-check"></i> Body treatments</li>
					<li><i class="fa-solid fa-check"></i> Hair styling</li>
					<li><i class="fa-solid fa-check"></i> Hair colouring</li>
					<li><i class="fa-solid fa-check"></i> Hair cut</li>
					<li><i class="fa-solid fa-check"></i> Pedicure</li>
					<li><i class="fa-solid fa-check"></i> Manicure</li>
					<li><i class="fa-solid fa-check"></i> Hair treatments</li>
					<li><i class="fa-solid fa-check"></i> Make up services</li>
					<li><i class="fa-solid fa-check"></i> Waxing services</li>
					<li><i class="fa-solid fa-check"></i> Facial treatments</li>
					<li><i class="fa-solid fa-check"></i> Beauty Services</li>
					<li><i class="fa-solid fa-check"></i> Public Bath</li>
				</ul>
				<h6 class="font-weight-bold">Languages spoken</h6>
				<ul class="list-unstyled">
					<li><i class="fa-solid fa-check"></i> Arabic</li>
					<li><i class="fa-solid fa-check"></i> English</li>
					<li><i class="fa-solid fa-check"></i> Punjabi</li>
					<li><i class="fa-solid fa-check"></i> Russian</li>
					<li><i class="fa-solid fa-check"></i> Urdu</li>
				</ul>
			</div>
		</div> --}}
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
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
	function showImage(imagePath) {
		var displayedImage = document.getElementById('displayedImage');
		displayedImage.src = imagePath;
	}

	$(document).ready(function () {
		let counts = {
			rooms: 1,
			adults: 2,
			children: 0
		};

		updateInputValue();

		$('.increase').click(function () {
			const type = $(this).data('type');
			counts[type]++;
			updateInputValue();
		});

		$('.decrease').click(function () {
			const type = $(this).data('type');
			if (counts[type] > 0) {
				counts[type]--;
				updateInputValue();
			}
		});

		function updateInputValue() {
			const inputValue = [];
			for (const type in counts) {
				if (counts[type] > 0) {
					inputValue.push(`${counts[type]} ${type.charAt(0).toUpperCase() + type.slice(1)}`);
				}
			}
			$('#selectedValue').val(inputValue.join(', '));
		}

		function toggleDropdown(event) {
			const dropdown = $('.dropdown');
			dropdown.toggleClass('active');

      // Reset counts for adults and children to zero when Rooms is clicked
      if (event.target.id === 'selectedValue') {
      	counts.adults = 0;
      	counts.children = 0;
      	updateInputValue();
      }
      event.stopPropagation();
    }

    $(document).click(function (event) {
    	const dropdown = $('.dropdown');
    	if (!dropdown.is(event.target) && dropdown.has(event.target).length === 0) {
    		dropdown.removeClass('active');
    	}
    });

    $('#selectedValue').click(toggleDropdown);
  });
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$("#myModal").modal('show');
    // Autocomplete for hotel destination
    $("#hotel-destination").autocomplete({
    	source: function(request, response) {
    		$.ajax({
    			url: "{{ url('get_cities') }}",
    			dataType: "json",
    			data: {
    				term: request.term
    			},
    			success: function(data) {
    				response(data);
    			},
    			error: function(xhr, status, error) {
    				console.error("Error fetching autocomplete data:", error);
    				response([]);
    			}
    		});
    	},
    	minLength: 2,
    	select: function(event, ui) {
    		$(this).val(ui.item.name);
    		return false;
    	}
    }).data("ui-autocomplete")._renderItem = function (ul, item) {
    	return $("<li class='listss'>")
    	.data("ui-autocomplete-item", item)
    	.append("<a> " + item.name + "<br></a><hr>")
    	.appendTo(ul);
    };
  });

</script>
<script>
	$(function() {
		$('input[name="daterange"]').daterangepicker({
			opens: 'left'
		}, function(start, end, label) {
			console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
		});
	});  
</script>
{{-- <script>
    $(document).ready(function() {
        var lastSubmittedTime = localStorage.getItem('lastSubmittedTime');
        var currentTime = new Date().getTime(); // Current time in milliseconds
        var timeDifference = currentTime - lastSubmittedTime;

        if (!lastSubmittedTime || timeDifference >= 30 * 1000) {
            // Submit the form automatically
            $('#search_hotels_form').submit();

            // Construct form data
            var formData = new FormData();
            formData.append("search_input", "{{ $req['search_input'] }}");
            formData.append("daterange", "{{ $req['daterange'] }}");
            formData.append("rooms", "{{ $req['rooms'] }}");

            // Configure fetch request
            var requestOptions = {
                method: 'POST',
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                },
                redirect: 'follow'
            };

            // Send fetch request
            fetch("{{ url('/search/hotels') }}", requestOptions)
                .then(response => response.text())
                .then(result => {
                    if ($('.hotel_list').length > 0) {
                        $('.hotel_list').css('display', 'block');
                    }
                })
                .catch(error => console.log('error', error));

            localStorage.setItem('lastSubmittedTime', currentTime);
        } else {
            // If the form was submitted recently, do nothing
        }
    });
  </script> --}}
	{{-- $(document).ready(function () {
		$("#room_facilities b").each(function (key, value) {
			$(value).text("");
		});
	}); --}}
</script>
@endsection