@extends('admin.layout.main')

@section('title', 'Beranda - Laksamana Muda Cafe')

@section('content')

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Laksamana Muda Coffee & Live Space</h1>
            <p>Tempat nongkrong terbaik dengan suasana nyaman & makanan lezat.</p>
            <a href="" class="btn-primary">Lihat Menu</a>
        </div>
    </section>

    <!-- PROMO -->
    <div class="container fade-in">
        <h3>Promo & Event Terbaru</h3>
        <div class="grid">
            @foreach ($promo as $item)
            <div class="card">
                <div class="card-image"
                    style="background-image:url('https://images.unsplash.com/photo-1504674900247-0877df9cc836');">
                </div>
                <div class="card-body">
                    <h4>{{ $item->nama_promo }}</h4>
                    <p>{{ $item->deskripsi }}</p>
                    <small>Berlaku hingga {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- MENU -->
    <div class="container">
        <h3>Menu Andalan Kami</h3>
        <div class="grid">
            @foreach ($menu as $item)
            <div class="card">
                <div class="card-image"
                    style="background-image: url('{{ asset('storage/' . $item->foto) }}');">
                </div>
                <div class="card-body">
                    <h4>{{ $item->nama_menu }}</h4>
                    <p>Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

@endsection
