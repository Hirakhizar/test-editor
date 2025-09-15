<!doctype html>
<html>
<head><title>Files</title></head>
<body>
    <h1>Files</h1>
    <a href="{{ route('files.create') }}">Upload New PDF</a>
    <ul>
        @foreach($files as $file)
            <li>
                {{ $file->name }} -
                <a href="{{ route('files.show', $file->id) }}">Open Editor</a>
            </li>
        @endforeach
    </ul>
    @if(session('success')) <p>{{ session('success') }}</p> @endif
</body>
</html>
