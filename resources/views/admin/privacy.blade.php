@extends('layouts.header')
@section('content')
<div class="container">
    <div class="card mt-5">
        <div class="card-header">
            <h5 class="card-title">Privacy Policy</h5>
        </div>
        <div class="card-body">
            <form class="" method="post" action="{{ url('admin/privacy') }}" enctype="multipart/form-data"
                data-action="make_ajax_file" data-action-after="reload">
                @csrf
                <div class="card-body">
                    <div class="row">
                       <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Image</label>
                                <input name="image" id="" type="file" class="form-control" >
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Value</label>
                                <textarea name="value" id="editor" class="form-control ckeditor">{{ $privacy->value ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Value ZH</label>
                                <textarea name="value_zh" id="HotelFacilities" class="form-control ckeditor">{{ @$privacy->value_zh ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success d-none d-sm-inline-block mr-2">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- <script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.ckeditor').ckeditor();
        });
    </script> -->
@endsection
