@extends('layouts.header')
@section('title')
{{ $page_title }}
@endsection
@section('content')

<style>
    .card {
        box-shadow: 20px 20px 60px #bebebe, -20px -20px 60px #ffffff;
    }
    
    .btn-primary {
        color: white;
        background-image: linear-gradient(180deg, #313331 10%, #224abe 100%);
        border: none;
    }
    
    .btn-primary:hover {
        background-image: linear-gradient(180deg, #224abe 10%, #313331 100%);
    }
    
    .table th, .table td {
        vertical-align: middle;
    }
    
    .card-header h4 {
        font-weight: bold;
        margin: 0;
    }
</style>

<div class="page-header d-print-none">
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h4 class="font-weight-bold text-primary">Blogs</h4>
                @if(\Auth::user()->role == 1)
                <div style="display: flex;gap:8px;">
                <div class="card-actions card-toolbar d-flex justify-content-between">
<!--begin::Button-->
<a href="#" class="btn"  data-toggle="modal" data-target="#exampleModal" style="color:  white; background-image: linear-gradient(180deg, #313331 10%, #224abe 100%);" class="btn d-none d-sm-inline-block">
<span class="svg-icon svg-icon-md">
+ Add Image
</span>
</a>
</div>
<div class="card-actions card-toolbar">
    <a href="{{ $action }}/create" class="btn btn-primary">
        <span>+ Add {{ @$module['singular'] }}</span>
    </a>
</div>
                </div>
                @endif



                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="exampleModalLabel">Add Page Image</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<form action="{{url('admin/page/image_store')}}" method="post" enctype="multipart/form-data">
@csrf  
<div class="modal-body">
<div class="row">
<input type="hidden" name="page" value="stories">
<div class="col-lg-12 col-md-12">
<div class="mb-3">
<label for="value" class="form-label">Image</label>
<input name="image" id="" type="file" class="form-control" >
</div>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
<button type="submit" class="btn btn-primary">Save changes</button>
</div>
</form> 
</div>
</div>
</div>



            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Featured Image</th>
                                <th>Created Date</th>
                                @if(\Auth::user()->role == 1)
                                <th class="w-1">Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($Blogs['data']) && sizeof($Blogs['data']) > 0)
                            @foreach ($Blogs['data'] as $key => $val)
                            <tr class="list_{{ $val[$module['db_key']] }}">
                                <th scope="row">{{ ($currentPage - 1) * $perPage + $key + 1 }}</th>
                                <td>{{ $val['title'] }}</td>
                                <td>
                                    <img src="{{ asset('storage/upload/' . $val['featured_img']) }}" alt="Featured Image" class="img-thumbnail" style="width: 100px; height: auto;">
                                </td>
                                <td>{{ date('Y-m-d', strtotime($val['created_at'])) }}</td>
                                @if(\Auth::user()->role == 1)
                                <td>
                                    <div class="btn-group dropleft">
                                        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ $action }}/edit/{{ $val[$module['db_key']] }}">Edit</a>
                                            <a class="dropdown-item" href="{{ url($module['action'] . '/delete/' . $val[$module['db_key']]) }}">Delete</a>
                                        </div>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="5" class="text-center">No Blogs Found</td>
                            </tr>
                            @endif
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
