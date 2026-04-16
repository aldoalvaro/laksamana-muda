<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Event - Café Laksamana Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.navbar')

<div class="container py-5">
    <h2 class="text-center mb-4">Event Café</h2>
    @foreach($events as $event)
    <div class="card mb-3">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ asset('storage/' . $event->gambar) }}" class="img-fluid rounded-start" alt="{{ $event->judul }}">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">{{ $event->judul }}</h5>
                    <p>{{ $event->deskripsi }}</p>
                    <p class="text-muted">Tanggal: {{ $event->tanggal_event }}</p>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
</body>
</html>
