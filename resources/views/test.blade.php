@extends('layouts.front')
@section('content')
<style>
.ui-autocomplete {
    background-color: white !important;
    width: 100px;
    color: black !important;
    border-bottom: 1px;
    z-index: 99999999;
}

li {
    text-decoration: none;
    border-bottom: 1px;
    cursor: pointer;
}

a {
    text-decoration: none;
    color: black;
    border-bottom: 1px;
}

a:hover {
    text-decoration: none;
    color: #3e6bca;
}

/* CSS for scrollable autocomplete menu */
.ui-autocomplete {
    max-height: 200px;
    overflow-y: auto;
    overflow-x: hidden;
    width: 300px;
}

.scrollable-menu {
    overflow-y: auto;
    max-height: 200px;
    width: 300px;
}

.ui-helper-hidden-accessible {
    display: none !important;
}

.header-main {
    position: relative;
    overflow: hidden;
}

.header-overlay::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    /* Adjust the opacity as needed */
    z-index: 1;
    /* Ensure the overlay appears above the background image */
}

.contents {
    position: relative;
    z-index: 2;
    /* Ensure the content appears above the overlay */
}

.ellipsis {
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    /* number of lines to show */
    line-clamp: 3;
    -webkit-box-orient: vertical;
}

.nameeclips {
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    /* number of lines to show */
    line-clamp: 2;
    -webkit-box-orient: vertical;
}
</style>
<div class="col-md-12 px-0">
    <div class="header-main">
        <div class="container contents">
            <div>
                <h1 class="text-light main-heading" style="font-size: 80px;padding-top: 110px;margin-left: 107px;">Where
                want you to go?</h1>
            </div>
            <div class="d-flex justify-content-center" style="margin-top: 100px;">
                <div class="tabs">
                    <ul id="tabs-nav">
                        <li class="tab1"
                        style="background: linear-gradient(to left, #3e6bca 0%, #7469B6 100%);color: white;">
                        <a href="#tab1" style="color: white;">
                            <svg width="25" viewBox="-4 0 32 32" version="1.1"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            xmlns:sketch="http://www.bohemiancoding.com/sketch/ns">
                            <g id="Page-1" stroke="none" stroke-width="1" fill="#ffffff" fill-rule="evenodd"
                            sketch:type="MSPage">
                            <g id="Icon-Set" sketch:type="MSLayerGroup"
                            transform="translate(-104.000000, -411.000000)" fill="#ffffff">
                            <path
                            d="M116,426 C114.343,426 113,424.657 113,423 C113,421.343 114.343,420 116,420 C117.657,420 119,421.343 119,423 C119,424.657 117.657,426 116,426 L116,426 Z M116,418 C113.239,418 111,420.238 111,423 C111,425.762 113.239,428 116,428 C118.761,428 121,425.762 121,423 C121,420.238 118.761,418 116,418 L116,418 Z M116,440 C114.337,440.009 106,427.181 106,423 C106,417.478 110.477,413 116,413 C121.523,413 126,417.478 126,423 C126,427.125 117.637,440.009 116,440 L116,440 Z M116,411 C109.373,411 104,416.373 104,423 C104,428.018 114.005,443.011 116,443 C117.964,443.011 128,427.95 128,423 C128,416.373 122.627,411 116,411 L116,411 Z"
                            id="location" sketch:type="MSShapeGroup" fill="#ffffff">
                        </path>
                    </g>
                </g>
            </svg>

            <span>Hotels</span>
        </a>
    </li>
</ul>
<!-- END tabs-nav -->
<form action="{{ url('search/vetrius') }}" method="GET" id="search_hotels_form">
    <div id="tabs-content tabs-content-1" style="margin-top: -1px;">
        <div id="tab1" class="tab-content tabs-content-1 d-flex">
            <input type="hidden" id="destination-id" name="IDDestino">
            <input id="hotel-destination" type="text"
            class="search-input pl-3 head-search-1 search-input2-1" style="width: 440px;"
            placeholder="Destination" name="search_input">
            <input id="date-range" type="text"
            class="search-input search-input1 head-search-2 search-input2-2" name="daterange"
            placeholder="Checkin - Checkout"
            style="width: 311px; text-align: center; margin-left: -4px; border-left: 1px solid !important;">
            <button type="button" id="addRoomButton" class="search-btn ml-2 mr-2"
            style="border-radius: 0px !important;">Add Room</button>
            <input type="hidden" id="roomsInput" name="rooms" value="0">
            <input type="hidden" id="currency" name="currency" value="">
            <button type="submit" class="search-btn"
            style="border-radius: 0px !important;">Search</button>
        </div>
    </div>
    <div id="clients-per-room-container" class="mt-3"></div>
</form>

</div>
<div class="search-main">
</div>
</div>
</div>
<div class="header-overlay"></div>
</div>
</div>

@endsection
@section('script')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let roomCount = 0;

        document.getElementById('addRoomButton').addEventListener('click', function() {
            roomCount++;
            const roomContainer = document.getElementById('clients-per-room-container');
            $('#roomsInput').val(roomCount);
            const roomDiv = document.createElement('div');
            roomDiv.className = 'room-container';
            roomDiv.id = `room-${roomCount}`;
            roomDiv.innerHTML = `
            <div class="row">
            <div class="col-md-2">
            <h4 class="text-white">Room ${roomCount}</h4></div>

            <div class="col-md-4 input-group">
            <label class="mr-2 text-white mt-2">Adults:</label>
            <button type="button" style="border: 1px solid black; background-color:white; width:30px;" onclick="decrementValue('adults-${roomCount}')">-</button>
            <input type="number" name="adults[]" id="adults-${roomCount}" value="2" min="0">
            <button type="button" style="border: 1px solid black; background-color:white; width:30px;" onclick="incrementValue('adults-${roomCount}')">+</button>
            </div>
            <div class="col-md-4 input-group">
            <label class="mr-2 text-white mt-2">Children:</label>
            <button type="button" style="border: 1px solid black; background-color:white; width:30px;" onclick="decrementValue('children-${roomCount}')">-</button>
            <input type="number" name="children[]" id="children-${roomCount}" value="0" min="0">
            <button type="button" style="border: 1px solid black; background-color:white; width:30px;" onclick="incrementValue('children-${roomCount}')">+</button>
            </div></div>
            `;

            roomContainer.appendChild(roomDiv);
            updateSummary();
        });
    });

    function incrementValue(id) {
        const input = document.getElementById(id);
        input.value = parseInt(input.value) + 1;
        updateSummary();
    }

    function decrementValue(id) {
        const input = document.getElementById(id);
        if (input.value > 0) {
            input.value = parseInt(input.value) - 1;
            updateSummary();
        }
    }

    function updateSummary() {
        const rooms = document.querySelectorAll('.room-container').length;
        const adults = Array.from(document.querySelectorAll('input[name="adults[]"]')).reduce((sum, input) => sum +
            parseInt(input.value), 0);
        const children = Array.from(document.querySelectorAll('input[name="children[]"]')).reduce((sum, input) => sum +
            parseInt(input.value), 0);

        document.getElementById('selectedValue').value = `${rooms} Rooms, ${adults} Adults, ${children} Children`;
        document.getElementById('roomsInput').value = rooms;
    }
</script>
<script type="text/javascript">
    $(document).ready(function() {
        // Autocomplete for hotel destination
        $("#hotel-destination").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ url('vetrious_destination') }}",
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
            minLength: 2, // Minimum characters before search starts
            select: function(event, ui) {
                $(this).val(ui.item.name);  // Change 'Name' to 'name'
                $("#destination-id").val(ui.item.IDDestino);
                return false;
            },
            open: function() {
                $(this).data("ui-autocomplete").menu.element.addClass("scrollable-menu");
            }
        }).data("ui-autocomplete")._renderItem = function(ul, item) {
            return $("<li>")
            .data("ui-autocomplete-item", item)
            .append("<a>" + item.name + "<br></a><hr>")  // Change 'Name' to 'name'
            .appendTo(ul);
        };
    });
</script>

    <script>
        $(function() {
            $('input[name="daterange"]').daterangepicker({
                opens: 'left'
            }, function(start, end, label) {});
        });
        $(document).ready(function () {
    // Set the initial value of the currency input to the selected option
    $('#currency').val($('#currency-selector').val());

    // When the currency is changed, update the hidden input value
    $('#currency-selector').on('change', function () {
        var selectedCurrency = $(this).val();
        $('#currency').val(selectedCurrency);
    });
});

</script>
@endsection
