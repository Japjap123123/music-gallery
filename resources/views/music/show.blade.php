<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Music - Music Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; }
        .page-header { padding: 1.5rem 2rem; font-size: 1.4rem; font-weight: 600; border-bottom: 1px solid #eee; }
        .detail-label { font-weight: 600; color: #888; font-size: 0.8rem; text-transform: uppercase; }
        .detail-value { font-size: 1rem; margin-bottom: 1rem; }
        .btn-dark-custom { background: #2d2d2d; color: #fff; border: none; }
        .btn-dark-custom:hover { background: #444; color: #fff; }
    </style>
</head>
<body>

<div class="page-header">Music Gallery</div>

<div class="container mt-4" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Music Details</h4>
        <a href="{{ route('music.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>

    <div class="detail-label">Title</div>
    <div class="detail-value">{{ $music->title }}</div>

    <div class="detail-label">Artists</div>
    <div class="detail-value">{{ $music->artists }}</div>

    <div class="detail-label">Genre</div>
    <div class="detail-value">{{ $music->genre }}</div>

    <div class="d-flex gap-2 mt-3">
        <a href="{{ route('music.edit', $music) }}" class="btn btn-dark-custom">Edit</a>
        <form action="{{ route('music.destroy', $music) }}" method="POST"
              onsubmit="return confirm('Delete this music entry?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger" type="submit">Delete</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>