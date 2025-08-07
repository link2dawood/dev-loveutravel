@extends('layouts.header')
@section('content')
<div class="container">
    <div class="card mt-5">
        <div class="card-header">
            <h5 class="card-title">Home Page</h5>
        </div>
        <div class="card-body">
            <form class="" method="post" action="{{ url('admin/home') }}" enctype="multipart/form-data"
                data-action="make_ajax_file" data-action-after="reload">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Tag Line</label>
                                <input name="tagline" id="" class="form-control " value="{{ $home->tagline ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label for="value" class="form-label">Tag Line ( Chines) </label>
                                <input name="tagline_zh" id="" class="form-control " value="{{ $home->tagline_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Why Choose Us</label>
                                <input name="why" id="" class="form-control " value="{{ $home->why ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label for="value" class="form-label">Why Choose Us ( Chines )</label>
                                <input name="why_zh" id="" class="form-control " value="{{ $home->why_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Image</label>
                                <input name="image" id="" type="file" class="form-control" >
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">1st Point</label>
                                <input name="first" id="" class="form-control " value="{{ $home->first ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">2nd Point</label>
                                <input name="second" id="" class="form-control " value="{{ $home->second ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">3rd Point</label>
                                <input name="third" id="" class="form-control " value="{{ $home->third ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">4th Point</label>
                                <input name="forth" id="" class="form-control " value="{{ $home->forth ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">5th Point</label>
                                <input name="fifth" id="" class="form-control " value="{{ $home->fifth ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">6th Point</label>
                                <input name="sixth" id="" class="form-control " value="{{ $home->sixth ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">1st Point ( Chines ) </label>
                                <input name="first_zh" id="" class="form-control " value="{{ $home->first_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">2nd Point ( Chines ) </label>
                                <input name="second_zh" id="" class="form-control " value="{{ $home->second_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">3rd Point ( Chines ) </label>
                                <input name="third_zh" id="" class="form-control " value="{{ $home->third_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">4th Point ( Chines ) </label>
                                <input name="forth_zh" id="" class="form-control " value="{{ $home->forth_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">5th Point ( Chines ) </label>
                                <input name="fifth_zh" id="" class="form-control " value="{{ $home->fifth_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="mb-3">
                                <label for="value" class="form-label">6th Point ( Chines ) </label>
                                <input name="sixth_zh" id="" class="form-control " value="{{ $home->sixth_zh ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Stories</label>
                                <textarea name="stories" id="editor" class="form-control ckeditor">{{ $home->stories ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Stories ( Chines ) </label>
                                <textarea name="stories_zh" id="editor" class="form-control ckeditor">{{ $home->_zh ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Email </label>
                                <input name="email" id="" class="form-control " value="{{ $home->email ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Phone </label>
                                <input name="phone" id="" class="form-control " value="{{ $home->phone ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="mb-3">
                                <label for="value" class="form-label">Discount </label>
                                <input name="discount" id="" class="form-control " value="{{ $home->discount ?? '' }}">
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

@endsection
