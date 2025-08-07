@extends('layouts.front') 
@section('content')
 <style>
    .contact-section {
      background-color: #f8f9fa;
      padding: 60px 0;
    }
  </style>
 <section class="contact-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <h2 class="text-center mb-4">Import</h2>
          <form id="contactForm" action="{{ url('/import')}}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                  <label for="file">CSV File</label>
                  <input type="file" class="form-control" id="file" name="file" required>
              </div>
              <button type="submit" class="btn btn-gradient">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </section>
  <script>
    document.getElementById('file').addEventListener('change', function() {
        const file = this.files[0];
        if (file.size > 100 * 1024 * 1024) { // 100MB in bytes
            alert('File size exceeds 100MB');
            this.value = ''; // Clear the file input
        }
    });
</script>

@endsection