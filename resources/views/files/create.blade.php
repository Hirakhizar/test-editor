<!doctype html>
<html>
<head><title>Upload PDF</title></head>
<body>
  <h1>Upload PDF</h1>
  <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" accept="application/pdf" required>
    <button type="submit">Upload</button>
  </form>
  <p><a href="{{ route('files.index') }}">Back to list</a></p>
</body>
</html>
