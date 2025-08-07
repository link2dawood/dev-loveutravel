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
        z-index: 1;
    }
    
    .contents {
        position: relative;
        z-index: 2;
    }
    
    .ellipsis {
        height: 100px;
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
        -webkit-line-clamp: 1;
        /* number of lines to show */
        line-clamp: 1;
        -webkit-box-orient: vertical;
    }
    #removebtn{
        background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);
        color: white;
    }
</style>
<div class="col-md-12 px-0">
<div class="header-main" style="background-image: url('{{ url("storage/Files/" . @$home->image) }}');">
        <div class="container contents">
            <div>
                <h1 class="text-light main-heading" style="font-size: 80px;padding-top: 110px;margin-left: 107px;">{!! app()->getLocale() === 'zh' ? $home->tagline_zh : $home->tagline !!}</h1>
            </div>
            <div class="d-flex justify-content-center" style="margin-top: 100px;">
                <div class="tabs">
                    <ul id="tabs-nav" style="margin-bottom: 15px;">
                        <li class="tab1"
                        style="background: linear-gradient(to left, #3e6bca 0%, #7469B6 100%);color: white;border-radius: 7px;">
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
            
            <span> {{ __('messages.hotels') }}</span>
        </a>
    </li>
</ul>
<!-- END tabs-nav -->
<form action="{{ url('search/hotels') }}" method="GET" id="search_hotels_form">
    <div id="tabs-content tabs-content-1" style="margin-top: -1px;">
        <div id="tab1" class="tab-content tabs-content-1 d-flex">
            <input id="hotel-destination" type="text"
            class="Haoder search-input pl-3 head-search-1 search-input2-1" style="width: 440px;border-radius: 7px 0px 0px 7px;"
            placeholder="{{ __('messages.destination') }}" name="search_input" >
            <input id="date-range" type="text"
            class="search-input search-input1 head-search-2 search-input2-2" name="daterange"
            placeholder="Checkin - Checkout"
            style="width: 311px; text-align: center; margin-left: -4px; border-left: 1px solid !important;border-radius: 0px 7px 7px 0px;">
           <button type="button" id="addRoomButton" class="search-btn ml-2 mr-2"
                style="border-radius: 7px;">{{ __('messages.add_room') }}</button>
            <input type="hidden" id="roomsInput" name="rooms" value="1">
            <input type="hidden" id="currency" name="currency" value="">
            <input type="hidden" id="GetDestinationid" name="destination_id" value="" >
            <button type="submit" class="search-btn"
            style="border-radius: 7px;">{{ __('messages.search') }}</button>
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
<div class="container">
    <div class="row">
        <div class="col-md-12 px-3 ma-top" style="margin-top: 100px;">
            <h1 class="text-center main-heading" style="font-size: 60px; font-weight: 900;">{!! app()->getLocale() === 'zh' ? $home->why_zh : $home->why_en !!}</h1>
        </div>
        <div class="col-lg-4 col-md-6 offers-sec" style="">
            <div class="card w-100">
                <div class="card-body d-flex align-items-center">
                    <div>
                        
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" viewBox="0 0 24 24" fill="none">
                            <path
                            d="M10 16V14.0003M10 14.0003V12M10 14.0003L12 14.0005M10 14.0003L8 14M21 12V11.2C21 10.0799 21 9.51984 20.782 9.09202C20.5903 8.71569 20.2843 8.40973 19.908 8.21799C19.4802 8 18.9201 8 17.8 8H3M21 12V16M21 12H19C17.8954 12 17 12.8954 17 14C17 15.1046 17.8954 16 19 16H21M21 16V16.8C21 17.9201 21 18.4802 20.782 18.908C20.5903 19.2843 20.2843 19.5903 19.908 19.782C19.4802 20 18.9201 20 17.8 20H6.2C5.0799 20 4.51984 20 4.09202 19.782C3.71569 19.5903 3.40973 19.2843 3.21799 18.908C3 18.4802 3 17.9201 3 16.8V8M18 8V7.2C18 6.0799 18 5.51984 17.782 5.09202C17.5903 4.71569 17.2843 4.40973 16.908 4.21799C16.4802 4 15.9201 4 14.8 4H6.2C5.07989 4 4.51984 4 4.09202 4.21799C3.71569 4.40973 3.40973 4.71569 3.21799 5.09202C3 5.51984 3 6.0799 3 7.2V8"
                            stroke="#3e6bca" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    
                    <div class="ml-3" style="font-size: 20px;">{!! app()->getLocale() === 'zh' ? $home->first_zh : $home->first !!}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 offers-sec" style="">
            <div class="card w-100">
                <div class="card-body d-flex align-items-center">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        fill="#3e6bca" width="40" version="1.1" id="Capa_1" viewBox="0 0 279.525 279.525"
                        xml:space="preserve">
                        <g>
                            <path
                            d="M165.066,1.544c-29.272,0-56.007,11.05-76.268,29.191c4.494,7.146,7.047,15.46,7.287,24.042l0.001,0.025l0.001,0.025   c0.102,3.867,0.333,7.735,0.664,11.597c15.368-21.117,40.258-34.88,68.315-34.88c46.571,0,84.459,37.888,84.459,84.459   c0,46.08-37.098,83.634-82.994,84.422c4.191,3.502,8.518,6.84,12.976,9.974l0.02,0.015l0.021,0.014   c6.07,4.282,11.014,9.896,14.483,16.317c49.133-12.861,85.493-57.633,85.493-110.742C279.525,52.89,228.18,1.544,165.066,1.544z" />
                            <path
                            d="M162.256,234.942c-13.076-10.438-21.234-17.389-32.909-28.204c-3.435-3.182-7.633-5.164-11.944-5.164   c-3.299,0-6.557,1.051-9.239,3.252c-2.768,2.33-5.536,4.66-8.305,6.989c-22.499-26.738-39.206-57.895-49.027-91.431   c3.472-1.016,6.945-2.033,10.417-3.049c7.652-2.343,11.252-10.512,10.129-18.701c-2.443-17.824-3.77-26.679-5.282-43.018   c-0.775-8.375-6.349-15.65-14.338-16.085c-1.246-0.121-2.491-0.181-3.726-0.181c-29.71,0-55.578,34.436-46.009,76.564   c11.907,52.172,37.684,100.243,74.551,139.031c15.102,15.856,33.603,23.036,50.312,23.036c17.627,0,33.261-7.984,40.833-22.195   C171.778,248.891,168.83,240.19,162.256,234.942z" />
                            <path
                            d="M130.645,118.121c-7.912,7.341-13.089,13.113-15.823,17.643c-1.93,3.195-3.338,6.573-4.187,10.04   c-0.399,1.632-0.032,3.326,1.007,4.649c1.038,1.321,2.596,2.079,4.276,2.079h37.758c4.626,0,8.39-3.764,8.39-8.39   c0-4.626-3.764-8.39-8.39-8.39h-17.051c0.139-0.164,0.282-0.328,0.428-0.493c1.114-1.254,3.842-3.874,8.107-7.785   c4.473-4.105,7.493-7.179,9.232-9.398c2.621-3.336,4.571-6.593,5.794-9.679c1.247-3.145,1.88-6.498,1.88-9.967   c0-6.224-2.254-11.507-6.699-15.705c-4.416-4.164-10.495-6.274-18.071-6.274c-6.884,0-12.731,1.802-17.377,5.356   c-2.803,2.146-4.961,5.119-6.415,8.839c-0.982,2.513-0.728,5.388,0.68,7.689c1.408,2.302,3.852,3.837,6.537,4.105   c0.299,0.03,0.597,0.045,0.891,0.045c3.779,0,7.149-2.403,8.387-5.979c0.388-1.121,0.901-2.012,1.527-2.65   c1.318-1.343,3.093-1.997,5.428-1.997c2.373,0,4.146,0.618,5.418,1.889c1.269,1.269,1.886,3.12,1.886,5.66   c0,2.359-0.843,4.819-2.505,7.314C140.862,108.028,138.199,111.083,130.645,118.121z" />
                            <path
                            d="M206.235,76.451h-6.307c-1.797,0-3.475,0.886-4.489,2.37l-29.168,42.698c-0.851,1.246-1.301,2.703-1.301,4.212v6.919   c0,2.997,2.439,5.436,5.436,5.436h23.945v5.787c0,4.775,3.885,8.66,8.66,8.66c4.775,0,8.66-3.885,8.66-8.66v-5.787h0.865   c4.437,0,8.047-3.61,8.047-8.047c0-4.437-3.61-8.047-8.047-8.047h-0.865V81.887C211.671,78.89,209.232,76.451,206.235,76.451z    M194.352,121.992h-10.748l10.748-15.978V121.992z" />
                        </g>
                    </svg>
                </div>
                <div class="ml-3" style="font-size: 20px;">{!! app()->getLocale() === 'zh' ? $home->second_zh : $home->second !!}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 offers-sec" style="">
        <div class="card w-100">
            <div class="card-body d-flex align-items-center">
                <div>
                    
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" viewBox="0 0 24 24" fill="none">
                        <path
                        d="M5.5 15.5C5.5 14.5572 5.5 14.0858 5.79289 13.7929C6.08579 13.5 6.55719 13.5 7.5 13.5H8.5C9.44281 13.5 9.91421 13.5 10.2071 13.7929C10.5 14.0858 10.5 14.5572 10.5 15.5V16.5C10.5 17.4428 10.5 17.9142 10.2071 18.2071C9.91421 18.5 9.44281 18.5 8.5 18.5C7.08579 18.5 6.37868 18.5 5.93934 18.0607"
                        stroke="#3e6bca" stroke-width="1.5" stroke-linecap="round" />
                        <path
                        d="M5.5 8.5C5.5 7.08579 5.5 6.37868 5.93934 5.93934C6.37868 5.5 7.08579 5.5 8.5 5.5C9.44281 5.5 9.91421 5.5 10.2071 5.79289C10.5 6.08579 10.5 6.55719 10.5 7.5V8.5C10.5 9.44281 10.5 9.91421 10.2071 10.2071C9.91421 10.5 9.44281 10.5 8.5 10.5H7.5C6.55719 10.5 6.08579 10.5 5.79289 10.2071C5.5 9.91421 5.5 9.44281 5.5 8.5Z"
                        stroke="#3e6bca" stroke-width="1.5" />
                        <path
                        d="M13.5 15.5C13.5 14.5572 13.5 14.0858 13.7929 13.7929C14.0858 13.5 14.5572 13.5 15.5 13.5H16.5C17.4428 13.5 17.9142 13.5 18.2071 13.7929C18.5 14.0858 18.5 14.5572 18.5 15.5C18.5 16.9142 18.5 17.6213 18.0607 18.0607C17.6213 18.5 16.9142 18.5 15.5 18.5C14.5572 18.5 14.0858 18.5 13.7929 18.2071C13.5 17.9142 13.5 17.4428 13.5 16.5V15.5Z"
                        stroke="#3e6bca" stroke-width="1.5" />
                        <path
                        d="M18.5 8.5C18.5 9.44281 18.5 9.91421 18.2071 10.2071C17.9142 10.5 17.4428 10.5 16.5 10.5H15.5C14.5572 10.5 14.0858 10.5 13.7929 10.2071C13.5 9.91421 13.5 9.44281 13.5 8.5V7.5C13.5 6.55719 13.5 6.08579 13.7929 5.79289C14.0858 5.5 14.5572 5.5 15.5 5.5C16.9142 5.5 17.6213 5.5 18.0607 5.93934"
                        stroke="#3e6bca" stroke-width="1.5" stroke-linecap="round" />
                        <path
                        d="M22 14C22 14.3492 22 14.6822 21.9991 15M14 22C17.7712 22 19.6569 22 20.8284 20.8284C21.4816 20.1752 21.7706 19.3001 21.8985 18"
                        stroke="#3e6bca" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M10 22C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14"
                        stroke="#3e6bca" stroke-width="1.5" stroke-linecap="round" />
                        <path
                        d="M10 2C6.22876 2 4.34315 2 3.17157 3.17157C2.51839 3.82475 2.22937 4.69989 2.10149 6M2 10C2 9.65081 2 9.31779 2.00093 9"
                        stroke="#3e6bca" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M14 2C17.7712 2 19.6569 2 20.8284 3.17157C22 4.34315 22 6.22876 22 10"
                        stroke="#3e6bca" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </div>
                
                <div class="ml-3" style="font-size: 20px;">{!! app()->getLocale() === 'zh' ? $home->third_zh : $home->third !!}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 offers-sec" style="">
        <div class="card w-100">
            <div class="card-body d-flex align-items-center">
                <div>
                    
                    <svg xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:cc="http://creativecommons.org/ns#"
                    xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
                    xmlns:svg="http://www.w3.org/2000/svg" xmlns="http://www.w3.org/2000/svg" version="1.1"
                    width="40" viewBox="0 0 14 14" id="svg2">
                    <metadata id="metadata8">
                        <rdf:RDF>
                        <cc:Work rdf:about="">
                        <dc:format>image/svg+xml</dc:format>
                        <dc:type rdf:resource="http://purl.org/dc/dcmitype/StillImage" />
                        <dc:title />
                    </cc:Work>
                </rdf:RDF>
            </metadata>
            <defs id="defs6" />
            <rect width="40" x="0" y="0" id="canvas"
            style="fill:none;stroke:none;visibility:hidden" />
            <path
            d="M 0.625,3 C 0.25,3 0,3.25 0,3.75 l 0,7.25 1.25,0 0,-1.75 c 0,0 10.380697,0.01892 11.5,0 L 12.75,11 14,11 14,8.625 14,4.75 C 14,4.4202582 13.86199,4 13.375,4 12.88801,4 12.75,4.4202582 12.75,4.75 l 0,3.25 -11.5,0 0,-4.25 C 1.25,3.25 1,3 0.625,3 z M 3.5,4 C 2.671573,4 2,4.671573 2,5.5 2,6.328427 2.671573,7 3.5,7 4.328427,7 5,6.328427 5,5.5 5,4.671573 4.328427,4 3.5,4 z m 2,1 0,2 6.5,0 C 12,6 10.963825,5 10,5 z"
            id="hotel" style="fill:#3e6bca;fill-opacity:1;stroke:none" />
        </svg>
    </div>
    
    <div class="ml-3" style="font-size: 20px;">{!! app()->getLocale() === 'zh' ? $home->forth_zh : $home->forth !!}</div>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 offers-sec" style="">
    <div class="card w-100">
        <div class="card-body d-flex align-items-center">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" width="40" viewBox="0 0 24 24" fill="none"
                style="stroke-width: 2;">
                <path
                d="M18.9771 5.02291L19.5074 4.49258V4.49258L18.9771 5.02291ZM18.9771 14.7904L19.5074 15.3207L18.9771 14.7904ZM7.14558 12.6684L6.61525 12.138L6.61525 12.138L7.14558 12.6684ZM3.43349 16.3804L3.96382 16.9108L3.96382 16.9108L3.43349 16.3804ZM7.61956 20.5665L7.08923 20.0362L7.08923 20.0362L7.61956 20.5665ZM11.3319 16.8541L10.8016 16.3238L11.3319 16.8541ZM3.00906 17.5904L2.26365 17.6732L3.00906 17.5904ZM3.24113 19.679L2.49572 19.7618L2.49572 19.7618L3.24113 19.679ZM4.32101 20.7589L4.23819 21.5043H4.23819L4.32101 20.7589ZM6.4096 20.9909L6.49242 20.2455H6.49242L6.4096 20.9909ZM3.52408 20.2677L4.05441 19.7374L4.05441 19.7374L3.52408 20.2677ZM3.73229 20.4759L3.20196 21.0062L3.20196 21.0063L3.73229 20.4759ZM7.40432 11.6311L6.67789 11.8177H6.67789L7.40432 11.6311ZM12.3689 16.5957L12.1823 17.3221L12.3689 16.5957ZM7.63832 17.063C7.34382 16.7717 6.86895 16.7743 6.57767 17.0688C6.2864 17.3633 6.28901 17.8382 6.58351 18.1294L7.63832 17.063ZM20.0119 8.20635C20.1258 8.60458 20.5411 8.83502 20.9393 8.72105C21.3375 8.60709 21.5679 8.19187 21.454 7.79365L20.0119 8.20635ZM21.3916 12.2267C21.5167 11.8318 21.2981 11.4103 20.9033 11.2851C20.5085 11.1599 20.0869 11.3785 19.9617 11.7733L21.3916 12.2267ZM13.1161 10.8839C12.628 10.3957 12.628 9.60427 13.1161 9.11612L12.0555 8.05546C10.9815 9.1294 10.9815 10.8706 12.0555 11.9445L13.1161 10.8839ZM14.8839 10.8839C14.3957 11.372 13.6043 11.372 13.1161 10.8839L12.0555 11.9445C13.1294 13.0185 14.8706 13.0185 15.9445 11.9445L14.8839 10.8839ZM14.8839 9.11612C15.372 9.60427 15.372 10.3957 14.8839 10.8839L15.9445 11.9445C17.0185 10.8706 17.0185 9.1294 15.9445 8.05546L14.8839 9.11612ZM15.9445 8.05546C14.8706 6.98151 13.1294 6.98151 12.0555 8.05546L13.1161 9.11612C13.6043 8.62796 14.3957 8.62796 14.8839 9.11612L15.9445 8.05546ZM19.5074 4.49258C16.5173 1.50247 11.6694 1.50247 8.67928 4.49258L9.73994 5.55324C12.1443 3.14892 16.0424 3.14892 18.4468 5.55324L19.5074 4.49258ZM6.61525 12.138L2.90316 15.8501L3.96382 16.9108L7.67591 13.1987L6.61525 12.138ZM8.14989 21.0968L9.39029 19.8564L8.32963 18.7958L7.08923 20.0362L8.14989 21.0968ZM9.39029 19.8564L11.8623 17.3845L10.8016 16.3238L8.32963 18.7958L9.39029 19.8564ZM2.26365 17.6732L2.49572 19.7618L3.98654 19.5962L3.75447 17.5076L2.26365 17.6732ZM4.23819 21.5043L6.32678 21.7364L6.49242 20.2455L4.40384 20.0135L4.23819 21.5043ZM2.99375 20.798L3.20196 21.0062L4.26263 19.9456L4.05441 19.7374L2.99375 20.798ZM4.40384 20.0135C4.35042 20.0075 4.30062 19.9836 4.26262 19.9456L3.20196 21.0063C3.48081 21.2851 3.84626 21.4607 4.23819 21.5043L4.40384 20.0135ZM2.49572 19.7618C2.53926 20.1537 2.7149 20.5192 2.99375 20.798L4.05441 19.7374C4.01641 19.6994 3.99248 19.6496 3.98654 19.5962L2.49572 19.7618ZM7.08923 20.0362C6.93242 20.193 6.71283 20.27 6.49242 20.2455L6.32678 21.7364C7.00007 21.8112 7.67087 21.5759 8.14989 21.0968L7.08923 20.0362ZM2.90316 15.8501C2.42414 16.3291 2.18884 16.9999 2.26365 17.6732L3.75447 17.5076C3.72999 17.2872 3.80701 17.0676 3.96382 16.9108L2.90316 15.8501ZM8.13075 11.4446C7.60655 9.4033 8.14412 7.14906 9.73994 5.55324L8.67928 4.49258C6.69321 6.47865 6.02725 9.28401 6.67789 11.8177L8.13075 11.4446ZM18.4468 14.2601C16.8509 15.8559 14.5967 16.3934 12.5554 15.8693L12.1823 17.3221C14.716 17.9728 17.5214 17.3068 19.5074 15.3207L18.4468 14.2601ZM11.8623 17.3845C11.9181 17.3287 12.0324 17.2836 12.1823 17.3221L12.5554 15.8693C11.9675 15.7183 11.2845 15.8409 10.8016 16.3238L11.8623 17.3845ZM7.67591 13.1987C8.15857 12.716 8.28182 12.0329 8.13075 11.4446L6.67789 11.8177C6.7163 11.9672 6.67127 12.082 6.61525 12.138L7.67591 13.1987ZM9.38736 18.7929L7.63832 17.063L6.58351 18.1294L8.33255 19.8593L9.38736 18.7929ZM18.4468 5.55324C19.213 6.3195 19.734 7.23555 20.0119 8.20635L21.454 7.79365C21.1079 6.58425 20.4583 5.4435 19.5074 4.49258L18.4468 5.55324ZM19.9617 11.7733C19.6735 12.6821 19.1692 13.5376 18.4468 14.2601L19.5074 15.3207C20.4038 14.4244 21.0325 13.3592 21.3916 12.2267L19.9617 11.7733Z"
                fill="#3e6bca" />
            </svg>
        </div>
        
        <div class="ml-3" style="font-size: 20px;">{!! app()->getLocale() === 'zh' ? $home->fifth_zh : $home->fifth !!}</div>
    </div>
</div>
</div>
<div class="col-lg-4 col-md-6 offers-sec" style="">
    <div class="card w-100">
        <div class="card-body d-flex align-items-center">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" width="40" viewBox="0 0 24 24"
                id="hotel" data-name="Flat Line" class="icon flat-line">
                <path id="secondary" d="M19,3H5A1,1,0,0,0,4,4V21h6V15h4v6h6V4A1,1,0,0,0,19,3Z"
                style="stroke-width: 2;" />
                <path id="primary"
                d="M14,21V15H10v6ZM8,7h2M8,11h2m6-4H14m2,4H14m6,10H4V4A1,1,0,0,1,5,3H19a1,1,0,0,1,1,1Zm1,0H3"
                style="fill: none; stroke:#3e6bca; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;" />
            </svg>
        </div>
        
        <div class="ml-3" style="font-size: 20px;">{!! app()->getLocale() === 'zh' ? $home->sixth_zh : $home->sixth !!}</div>
    </div>
</div>
</div>
</div>
</div>
<!-- hotels -->
<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 px-3 ma-top" style="margin-top: 120px;">
                <h1 class="text-center main-heading" style="font-size: 60px; font-weight: 900;">{{ __('messages.hot_offers') }}</h1>
            </div>
            <div class="col-md-12 px-5 py-4">
                <div class="full-slider" style="width: 100%;">
                    <div class="slider">
                        @foreach ($hotels as $val)
                        <div class="slick-slide">
                            <div class="card h-100" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);cursor: pointer;" onclick="window.location='{{ url('hotels/detail/' . $val->id) }}';">
                                <img class="card-img-top-main" src="{{ asset('storage/images/' . $val->Thumbnail) }}"
                                alt="Card image cap" style="max-width: 100%; max-height: 100%; object-fit: cover;">
                                <div class="card-body">
                                    <h3 class="card-title font-weight-bold text-dark nameeclips">{{ $val->HotelName }}
                                    </h3>
                                    <p class="card-text text-dark ellipsis">
                                        <!-- {{ strip_tags($val->Description) }} -->
                                        {{ Str::limit(strip_tags($val->Description), 50) }}
                                    </p>
                                    <div class="ratings mb-2">
                                        @php
                                        $category = $val->Category;
                                        $category = is_numeric($category) ? (int) $category : 0;
                                        $category = min(max($category, 0), 5); // Ensure $category is between 0 and 5
                                        @endphp
                                        @for ($i = 0; $i < $category; $i++)
                                        <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                        @endfor
                                        <span class="text-dark ml-3" style="font-size: 13px;">{{ $category }} {{ __('messages.star_hotel') }}</span>
                                        </div>
                                        <div class="reviews mb-4 d-flex">
                                            <span class="dots ml-0"></span>
                                            <span class="dots"></span>
                                            <span class="dots"></span>
                                            <span class="dots"></span>
                                            <span class="dots"></span>
                                            <span class="text-dark" style="font-size: 13px; margin-left: 28px;">{{ __('messages.very_good') }}
                                                {{ $val->Reviews }} {{ __('messages.reviews') }}</span>
                                            </div>
                                            <a href="{{ url('hotels/detail/' . $val->id) }}" class="btns">{{ __('messages.view_details') }}</a>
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
        <!-- stories -->
        <section>
            <div class="container mt-5">
                <div class="row align-items-center">
                    <div class="col-md-12" style="">
                        <h1 class="text-center main-heading" style="font-size: 60px; font-weight: 900;">{{ __('messages.stories_blogs') }}</h1>
                    </div>
                    <div class="col-md-7" >
                        <img src="https://www.bespecialtours.com/storage/app/public/upload/IfY2fRPnUtoCInuKWq7hywGekB9GCWuYw68VJUDa.jpg" class="img-fluid rounded shadow" alt="Love U Travel Stories Image">
                    </div>
                    <div class="col-md-5">
                    {!! app()->getLocale() === 'zh' ? $home->stories_zh : $home->stories !!}
                        <!-- <h5 class="text-uppercase text-muted mb-2">Travel, Lifestyle, Culture</h5>
                        <h2 class="fw-bold mb-3">Discover the World with Love U Travel Stories</h2>
                        <p class="text-muted mb-4">Uncover hidden gems, savor authentic recipes, and immerse yourself in captivating travel tales. From insider tips to heartfelt interviews with locals, Love U Travel Stories brings you closer to the people, places, and cultures that make every journey unforgettable. Let your next adventure begin here!</p> -->
                        <a href="{{url('stories')}}" class="btn btns px-4 py-2">{{ __('messages.explore') }} Love U Travel {{ __('messages.stories') }}</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- stories -->
        <!-- reviews -->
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
                                                    <span class="text-dark ml-3" style="font-size: 13px;">{{ $val->rating }} {{ __('messages.star_rating') }}</span>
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
        <div class="container">
            <div class="row">
                <div class="col-md-12 px-3 ma-top" style="margin-top: 70px; background-color: #456bc7; padding: 50px; border-radius: 10px;">
                    <h1 class="text-center main-heading" style="font-size: 60px; font-weight: 900; color: white;">{{ __('messages.discover_world') }}</h1>
                    <p class="text-center mt-3 sign-ups" style="font-size: 30px; color: white;">{{ __('messages.sign_up_deals') }}</p>
                    
                    <div class="col-md-12 d-flex justify-content-center" style="margin-top: 60px;">
                        <div class="d-flex">
                            <input type="email" class="search-input search-inputds pl-4 i32nput" 
                            style="width: 680px; border: 1px solid #ccc !important; border-radius: 10px 0px 0px 10px !important; padding: 15px; font-size: 18px;"
                            placeholder="{{ __('messages.your_e_mail') }}" name="">
                            <button type="submit" style="border-radius: 0px 10px 10px 0px !important; background: linear-gradient(to right, #7469B6 0%, #a4b8e1 100%) !important; color: WHITE; font-size: 18px; padding: 15px 30px;"
                            class="i32nputss search-btn">{{ __('messages.subscribe_now') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endsection
        @section('script')
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
        
      <script>
    document.addEventListener('DOMContentLoaded', function () {
        let roomCount = 0;

        // Add a default room on page load
        function addDefaultRoom() {
            roomCount++;
            addRoom(roomCount);
        }

        // Function to create a new room
        function addRoom(roomNum) {
            const roomContainer = document.getElementById('clients-per-room-container');
            $('#roomsInput').val(roomCount);
            const roomDiv = document.createElement('div');
            roomDiv.className = 'room-container';
            roomDiv.id = `room-${roomNum}`;
            roomDiv.innerHTML = `
                <div class="row">
                    <div class="col-md-5">
                        <h4 class="text-white text-right">Room ${roomNum}</h4>
                    </div>
                    <div class="col-md-2 input-group">
                        <label class="mr-2 text-white mt-2">Adults:</label>
                        <button type="button" style="border: 1px solid black; background-color:white; width:30px;border-radius: 7px 0px 0px 7px;" onclick="decrementValue('adults-${roomNum}')">-</button>
                        <input type="number" name="adults[]" id="adults-${roomNum}" value="2" min="0" style="width: 40px; text-align: center;">
                        <button type="button" style="border: 1px solid black; background-color:white; width:30px;border-radius: 0px 7px 7px 0px;" onclick="incrementValue('adults-${roomNum}')">+</button>
                    </div>
                    <div class="col-md-3 input-group">
                        <label class="mr-2 text-white mt-2">Children:</label>
                        <button type="button" style="border: 1px solid black; background-color:white; width:30px;border-radius: 7px 0px 0px 7px;" onclick="decrementValue('children-${roomNum}')">-</button>
                        <input type="number" name="children[]" id="children-${roomNum}" value="0" min="0" style="width: 40px; text-align: center;">
                        <button type="button" style="border: 1px solid black; background-color:white; width:30px;border-radius: 0px 7px 7px 0px;" onclick="incrementValue('children-${roomNum}')">+</button>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="removebtn" class="btn" style="border-radius: 7px;" onclick="removeRoom(${roomNum})">Remove</button>
                    </div>
                </div>
            `;
            roomContainer.appendChild(roomDiv);
            updateSummary();
        }

        // Add default room on load
        addDefaultRoom();

        // Add room on button click
        document.getElementById('addRoomButton').addEventListener('click', function () {
            roomCount++;
            addRoom(roomCount);
        });

        // Increment and decrement functions
        window.incrementValue = function(id) {
            const input = document.getElementById(id);
            input.value = parseInt(input.value) + 1;
            updateSummary();
        };

        window.decrementValue = function(id) {
            const input = document.getElementById(id);
            if (input.value > 0) {
                input.value = parseInt(input.value) - 1;
                updateSummary();
            }
        };

        // Remove room function
        window.removeRoom = function(roomNum) {
            const roomDiv = document.getElementById(`room-${roomNum}`);
            if (roomDiv) {
                roomDiv.remove();
                roomCount--;
                $('#roomsInput').val(roomCount);
                updateSummary();
            }
        };

        // Update summary function
        function updateSummary() {
            const rooms = document.querySelectorAll('.room-container').length;
            const adults = Array.from(document.querySelectorAll('input[name="adults[]"]')).reduce((sum, input) => sum +
                parseInt(input.value), 0);
            const children = Array.from(document.querySelectorAll('input[name="children[]"]')).reduce((sum, input) => sum +
                parseInt(input.value), 0);

            document.getElementById('roomsInput').value = rooms;
        }
    });
</script>
        <script type="text/javascript">
            $(document).ready(function() {
                // Autocomplete for hotel destination
                $("#hotel-destination").autocomplete({
                    source: function(request, response) {
                    

                        $.ajax({
                            url: "{{ url('get_destination') }}",
                            dataType: "json",
                            data: {
                                term: request.term
                            },
                            success: function(data) {
                                response(data);
                                console.log(data,'test console');
                            },
                            error: function(xhr, status, error) {
                                console.error("Error fetching autocomplete data:", error);
                                response([]);
                            }
                        });
                    },
                    minLength: 2, // Minimum characters before search starts
                    select: function(event, ui) {
                        // $(this).val(ui.item.name);
                        $(this).val(ui.item.name + ", " + ui.item.country_name);
                        return false;
                    },
                    open: function() {
                        $(this).data("ui-autocomplete").menu.element.addClass("scrollable-menu");
                    }
                }).data("ui-autocomplete")._renderItem = function(ul, item) {
                    return $("<li>")
                        .data("ui-autocomplete-item", item)
                       .append("<a class='AppendDestinationid' Destination_id='" + item.id + "'>" + item.name + ", " + item.country_name + "<br></a><hr>")
                        .appendTo(ul);
                    };
                });

                $(document).on('click', '.AppendDestinationid', function(e) {
    e.preventDefault();
    var destinationId = $(this).attr('Destination_id');
    $('#GetDestinationid').val(destinationId);
   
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
            