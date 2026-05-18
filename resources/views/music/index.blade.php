<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Music Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; }
        .page-header { padding: 1.5rem 2rem; font-size: 1.4rem; font-weight: 600; border-bottom: 1px solid #eee; }
        .section-title { font-size: 1.6rem; font-weight: 700; margin-bottom: 1rem; }
        .music-card { border: 1px solid #dee2e6; border-radius: 6px; padding: 1rem 1.25rem; margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center; }
        .music-info .title { font-weight: 600; font-size: 1rem; margin-bottom: 2px; }
        .music-info .artists, .music-info .genre { font-size: 0.875rem; color: #555; }
        .btn-create { background: #2d2d2d; color: #fff; border: none; padding: 0.45rem 1.1rem; border-radius: 5px; }
        .btn-create:hover { background: #444; color: #fff; }
    </style>
</head>
<body>

<div class="page-header">Music Gallery</div>

<div class="container mt-4" style="max-width: 900px;">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="section-title">Music</div>

    <a href="{{ route('music.create') }}" class="btn btn-create mb-3">Create music</a>

    @forelse($music as $item)
        <div class="music-card">
            <div class="music-info">
                <div class="title">{{ $item->title }}</div>
                <div class="artists">{{ $item->artists }}</div>
                <div class="genre">{{ $item->genre }}</div>
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Actions
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('music.show', $item) }}">View</a></li>
                    <li><a class="dropdown-item" href="{{ route('music.edit', $item) }}">Edit</a></li>
                    <li>
                        <form action="{{ route('music.destroy', $item) }}" method="POST"
                              onsubmit="return confirm('Delete this music entry?')">
                            @csrf @method('DELETE')
                            <button class="dropdown-item text-danger" type="submit">Delete</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    @empty
        <p class="text-muted">No music entries found.</p>
    @endforelse

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>