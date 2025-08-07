@extends('layouts.header')
@section('content')
<style>
    .card{
        box-shadow:  20px 20px 60px #bebebe,
         -20px -20px 60px #ffffff;
    }
</style>
<div class="page-header d-print-none">
            <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between">
                            <h4 class="font-weight-bold text-primary d-flex justify-content-between">Hotel Rooms List</h4>
                             @if(\Auth::user()->role==1)
                                <div class="card-actions card-toolbar d-flex justify-content-between">
                                    <!--begin::Button-->
                                    <a href="{{url('admin/hotelsRoom/create')}}" style="color:  white; background-image: linear-gradient(180deg, #313331 10%, #224abe 100%);" class="btn d-none d-sm-inline-block">
                                        <span class="svg-icon svg-icon-md">
                                            + Add  {{@$module['singular']}}
                                        </span>
                                    </a>
                                </div>
                             @endif
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Room Image</th>
                                            <th>Name</th>
                                            <th>Location</th>
                                            <th>Hotel</th>
                                            <th>From Date</th>
                                            <th>To Date</th>
                                            @if(\Auth::user()->role==1)
                                                <th class="w-1">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($users['data']) && sizeof($users['data'])>0)
                                        @foreach($users['data'] as $key => $val)
                                        <tr class="list_{{$val[$module['db_key']]}}">
                                            <th scope="row">{{ ( $currentPage - 1 ) * $perPage + $key + 1 }}</th>
                                            <td><img width="100px" src="{{asset('storage/images/'. $val['Thumbnail'])}}" alt=""></td>
                                            <td>{{$val['Name']}}</td>
                                            <td>{{$val['Location']}}</td>
                                            <td>{{$val['hotel']['HotelName']}}</td>
                                            <td>{{ date('d-m-Y', strtotime($val['Fromdate']))}} </td>
                                            <td>{{ date('d-m-Y', strtotime($val['Todate']))}}</td>
                                            @if(\Auth::user()->role==1)
                                            <td>
                                                <div class="btn-group dropleft">
                                                    <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{$action}}/edit/{{$val[$module['db_key']]}}" data-url="{{$action}}/edit/{{$val[$module['db_key']]}}">Edit</a>
                                                        <a class="dropdown-item" data-action="delete_record" href="{{url($module['action'].'/delete/'.$val[$module['db_key']])}}" data-url="{{url($module['action'].'/delete/'.$val[$module['db_key']])}}">Delete</a>
                                                    </div>
                                                </div>
                                            </td>
                                            @endif
                                        </tr>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
        </div>
    </div>
</div>

@endsection
