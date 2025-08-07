@extends('layouts.header')
@section('title')
{{ $page_title }}
@endsection
@section('content')
<div class="container">
    <div class="card mt-5">
        <div class="card-header">
            <h5 class="card-title">{{ @$page_title }}</h5>
        </div>
        <div class="card-body">
            <form method="post" action="{{ $action }}" enctype="multipart/form-data" data-action="make_ajax_file"
            data-action-after="reload">
            @csrf
            <div class="card-body">
                <div class="row">
                        <div class="col-lg-12 col-md-12">
                          <div class="mb-3">
                            <label for="title" class="form-label">Title <span
                                class="text-danger">*</span></label>
                                <input type='text' name="title" id="title" value="{{ $row->title }}" class="form-control" required="" data-target="#slug" />
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                          <div class="mb-3">
                            <label for="title" class="form-label">Title ZH <span
                                class="text-danger">*</span></label>
                                <input type='text' name="title_zh" id="title_zh" value="{{ @$row->title_zh }}" class="form-control" required="" data-target="#slug" />
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                                <input type='text' name="slug" id="slug" value="{{ $row->slug }}"
                                class="form-control" />
                            </div>
                        </div>
                       <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="meta_title" class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ $row->meta_title }}" />
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Meta Description</label>
                                <textarea name="meta_description" id="" class="form-control ">{{ $row->meta_description }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="editor" class="form-control ckeditor">{{ $row->description }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description ZH</label>
                                <textarea name="description_zh" id="DesCription" class="form-control ckeditor">{{ $row->description_zh }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="featured_img" class="form-label">Featured Image</label>
                                <input type="file" name="featured_img" id="editor" class="form-control ckeditor"/>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success d-none d-sm-inline-block mr-2">Update</button>
                        <a class="btn btn-secondary" href="{{ url('admin/blogs') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    @section('script')
    <script type="text/javascript">
        $(document).on("keyup", '#chapter_name', function(event) {
            let val = $(this).val();
            let target = $(this).attr("data-target");
            $(target).val(baseJS.slugify(val));
        });
    </script>
    @endsection
    @endsection
    