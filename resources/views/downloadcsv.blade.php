<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download CSV</title>
</head>
<body>
    <form action="{{url('download-csv')}}" method="POST">
        @csrf
        {{-- <input type="text" name="user">
        <input type="text" name="password">
        <input type="text" name="file">
        <input type="text" name="language"> --}}
   <button type="submit">Download</button>
   </form>
</body>
</html>
