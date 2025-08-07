@extends('layouts.header')
@section('content')
<div class="container">
	<div class="row">
	<h1>Import Destinations</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif
		<form action="{{url('/admin/destination/import')}}" method="post" enctype="multipart/form-data">
			@csrf
			<label for="file" class="form-label">File Upload (.csv)</label>
			<input type="file" name="file" class="form-control">
			<button type="submit" class="form-control mt-2">Import</button>
		</form>
	</div>
</div>
@endsection