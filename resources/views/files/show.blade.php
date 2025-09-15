<!DOCTYPE html>
<html>
<head>
  <title>PDF Editor - {{ $file->name }}</title>
  <style>
    #viewer { width:100%; height:100vh; border:none; }
  </style>
</head>
<body>
  <h2>{{ $file->name }}</h2>

  <!-- Use the official viewer -->
  <iframe 
    id="viewer"
    src="{{ asset('pdfjs/viewer.html') }}?file={{ urlencode(asset('storage/' . $file->path)) }}&saveUrl={{ urlencode(route('files.save', $file)) }}&csrf={{ csrf_token() }}">
</iframe>

</body>
</html>
