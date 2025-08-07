@extends('layouts.header')
@section('title')
{{ $page_title }}
@endsection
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
<h4 class="font-weight-bold text-primary d-flex justify-content-between">Tour List</h4>
@if(\Auth::user()->role==1)
<div style="display: flex;gap:8px;">
<div class="card-actions card-toolbar d-flex justify-content-between">
<!--begin::Button-->
<a href="#" class="btn"  data-toggle="modal" data-target="#exampleModal" style="color:  white; background-image: linear-gradient(180deg, #313331 10%, #224abe 100%);" class="btn d-none d-sm-inline-block">
<span class="svg-icon svg-icon-md">
+ Add Image
</span>
</a>
</div>
<div class="card-actions card-toolbar d-flex justify-content-between">
<!--begin::Button-->
<a href="{{$action}}/create" style="color:  white; background-image: linear-gradient(180deg, #313331 10%, #224abe 100%);" class="btn d-none d-sm-inline-block">
<span class="svg-icon svg-icon-md">
+ Add  {{@$module['singular']}}
</span>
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
<input type="hidden" name="page" value="tours">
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
<th>Price</th>
<th class="w-1">Action</th>
</tr>
</thead>
<tbody>
@if (!empty($tours['data']) && sizeof($tours['data']) > 0)
@foreach ($tours['data'] as $key => $val)
<tr class="list_{{ $val[$module['db_key']] }}">
<th scope="row">{{ ++$key }}</th>
<!-- <td class="pl-0" data-id="{{ $val[$module['db_key']] }}" data-input="text" data-field="title">
<img class="w-25" src="{{ asset('storage/upload/' . $val['featured_img']) }}" alt="">
</td> -->
<td  data-id="{{ $val[$module['db_key']] }}"
data-input="text" data-field="title">
{{ $val['title'] }}</td>
<td  data-id="{{ $val[$module['db_key']] }}"
data-input="text" data-field="title">
${{ $val['price'] }}</td>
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
