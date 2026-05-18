<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Music - Music Gallery</title>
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
    <h4 class="fw-bold mb-4">Create Music</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('music.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Song title" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Artists</label>
            <input type="text" name="artists" class="form-control" value="{{ old('artists') }}" placeholder="e.g. leon, cb" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" value="{{ old('genre') }}" placeholder="e.g. R&B" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-submit">Save</button>
            <a href="{{ route('music.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>