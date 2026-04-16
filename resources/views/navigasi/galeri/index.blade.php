<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri - Café Laksamana Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.navbar')

<div class="container py-5 text-center">
    <h2>Galeri Café Laksamana Muda</h2>
    <p class="text-muted">Suasana, hidangan, dan kebersamaan di Café kami.</p>
    <div class="row mt-4">
        @foreach($galeri as $item)
        <div class="col-md-3 mb-4">
            <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded shadow-sm" alt="">
        </div>
        @endforeach
    </div>
</div>
</body>
</html>
