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
                            <h4 class="font-weight-bold text-primary d-flex justify-content-between">Coupon List</h4>
                             @if(\Auth::user()->role==1)
                                <div class="card-actions card-toolbar d-flex justify-content-between">
                                    <!--begin::Button-->
                                    <a href="{{url('admin/coupon/create')}}" style="color:  white; background-image: linear-gradient(180deg, #313331 10%, #224abe 100%);" class="btn d-none d-sm-inline-block">
                                        <span class="svg-icon svg-icon-md">
                                            + Add Coupon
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
                                            <th>Code</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Exipre Date</th>
                                            @if(\Auth::user()->role==1)
                                                <th class="w-1">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($coupons) > 0)
                                        @foreach($coupons as $index => $val)

                                        <tr class="list_1">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>{{$val->code}}</td>
                                            <td>{{$val->type}}</td>
                                            <td>{{$val->amount}}</td>
                                            <td>{{date('Y-m-d',strtotime($val->expire_date))}}</td>
                                         
                                            @if(\Auth::user()->role==1)
                                            <td>
                                                <div class="btn-group dropleft">
                                                    <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{url('admin/coupon/edit/'.$val->id)}}" data-url="">Edit</a>
                                                        <a class="dropdown-item" data-action="delete_record" href="{{url('admin/coupon/delete/'.$val->id)}}" data-url="">Delete</a>
                                                    </div>
                                                </div>
                                            </td>
                                            @endif
                                        </tr>
                                        @endforeach

                                        @else
                                        <tr>
                                           <td colspan="7">No Data Found</td>
                                        </tr>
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
