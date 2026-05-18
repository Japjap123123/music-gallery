<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Music - Music Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; }
        .page-header { padding: 1.5rem 2rem; font-size: 1.4rem; font-weight: 600; border-bottom: 1px solid #eee; }
        .form-label { font-weight: 500; }
        .btn-submit { background: #2d2d2d; color: #fff; border: none; }
        .btn-submit:hover { background: #444; color: #fff; }
    </style>
</head>
<body>

<div class="page-header">Music Gallery</div>

<div class="container mt-4" style="max-width: 600px;">
    <h4 class="fw-bold mb-4">Edit Music</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('music.update', $music) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $music->title) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Artists</label>
            <input type="text" name="artists" class="form-control" value="{{ old('artists', $music->artists) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" value="{{ old('genre', $music->genre) }}" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-submit">Update</button>
            <a href="{{ route('music.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>