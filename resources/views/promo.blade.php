@extends('guest.layout.app')

@section('title', 'Promo - Laksamana Muda Cafe')

@section('guest')

<!-- HEADER -->
<section class="page-section clearfix">
    <div class="container">
        <div class="intro">
            <img class="intro-img img-fluid mb-3 mb-lg-0 rounded"
                 src="https://images.unsplash.com/photo-1559622214-f8c5d0bdbec8?w=800" />
            <div class="intro-text left-0 text-center bg-faded p-5 rounded">
                <h2 class="section-heading mb-4">
                    <span class="section-heading-upper">Promo Spesial</span>
                    <span class="section-heading-lower">Hari Ini</span>
                </h2>
                <p class="mb-0">Nikmati berbagai promo menarik dari kami</p>
            </div>
        </div>
    </div>
</section>

<!-- LIST PROMO -->
<section class="page-section">
    <div class="container">
        <div class="row">

            @forelse ($promo as $item)
            <div class="col-md-6 mb-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">
                            <h5 class="text-primary">{{ $item->nama_promo }}</h5>
                            <span class="badge bg-success">{{ $item->jenis_promo }}</span>
                        </div>

                        <p><strong>Kode:</strong> {{ $item->kode_promo }}</p>

                        <p>
                            <strong>Potongan:</strong>
                            Rp {{ number_format($item->jumlah_promo, 0, ',', '.') }}
                        </p>

                        @if($item->deskripsi)
                            <p class="text-muted">{{ $item->deskripsi }}</p>
                        @endif

                        <hr>

                        <h6>Menu yang terkena promo:</h6>

                        @if($item->promoAktif->count())
                            <ul class="list-group list-group-flush">
                                @foreach ($item->promoAktif as $promoAktif)
                                    <li class="list-group-item d-flex justify-content-between">
                                        {{ $promoAktif->menu->nama_menu ?? '-' }}
                                        <span class="badge bg-primary">
                                            Rp {{ number_format($promoAktif->menu->harga ?? 0, 0, ',', '.') }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <small class="text-muted fst-italic">Belum ada menu promo</small>
                        @endif

                    </div>
                </div>
            </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        Belum ada promo tersedia
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>

@endsection
