@extends('guest.layout.app')

@section('title', 'Promo - Laksamana Muda Cafe')

@section('guest')

@php
    $promo = $promo ?? collect(); // anti error jika kosong
@endphp

<!-- ===================== -->
<!-- PAGE HEADER -->
<!-- ===================== -->
<section class="page-section clearfix">
    <div class="container">
        <div class="intro d-flex flex-column flex-lg-row align-items-center gap-4">
            <img
                class="intro-img img-fluid mb-3 mb-lg-0 rounded shadow"
                src="https://images.unsplash.com/photo-1559622214-f8c5d0bdbec8?w=800"
                alt="Promo Laksamana Muda Cafe"
                style="max-width:420px; object-fit:cover;">

            <div class="intro-text text-center text-lg-start bg-faded p-5 rounded shadow w-100">
                <h2 class="section-heading mb-4">
                    <span class="section-heading-upper">Penawaran Spesial</span>
                    <span class="section-heading-lower">Promo Kami</span>
                </h2>
                <p class="mb-0">
                    Nikmati berbagai promo menarik setiap hari di Laksamana Muda Cafe dengan harga terbaik.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== -->
<!-- DAFTAR PROMO (FIX GRID) -->
<!-- ===================== -->
<!-- ===================== -->
<!-- DAFTAR PROMO (ANTI NYEMPIL TOTAL) -->
<!-- ===================== -->
<section class="page-section">
    <div class="container">
        <div class="row g-4">

            @forelse ($promo as $item)
                @php
                    $menus = $item->promoAktif ?? collect();
                @endphp

                <div class="col-lg-6 col-md-12">
                    <div class="card border-0 shadow-sm promo-card">

                        <div class="card-body bg-faded rounded">

                            <!-- Judul & Jenis Promo -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0 text-primary fw-bold">
                                    {{ $item->nama_promo ?? 'Promo' }}
                                </h5>
                                <span class="badge bg-success text-uppercase">
                                    {{ $item->jenis_promo ?? '-' }}
                                </span>
                            </div>

                            <!-- Kode -->
                            <p class="small mb-1">
                                <strong>Kode:</strong>
                                <span class="badge bg-dark ms-1">
                                    {{ $item->kode_promo ?? '-' }}
                                </span>
                            </p>

                            <!-- Potongan -->
                            <p class="small mb-2">
                                <strong>Potongan:</strong>
                                @if (($item->jenis_promo ?? '') === 'persen')
                                    {{ $item->jumlah_promo ?? 0 }}%
                                @else
                                    Rp {{ number_format($item->jumlah_promo ?? 0, 0, ',', '.') }}
                                @endif
                            </p>

                            <!-- Deskripsi -->
                            @if (!empty($item->deskripsi))
                                <p class="text-muted small mb-3">
                                    {{ $item->deskripsi }}
                                </p>
                            @endif

                            <hr>

                            <!-- Menu Promo -->
                            <h6 class="fw-semibold small mb-2">Menu Promo:</h6>

                            @if ($menus->count())
                                <ul class="list-group list-group-flush small">
                                    @foreach ($menus as $promoAktif)
                                        <li class="list-group-item d-flex justify-content-between px-0 py-1">
                                            {{ $promoAktif->menu->nama_menu ?? '-' }}
                                            <span class="badge bg-primary">
                                                Rp {{ number_format($promoAktif->menu->harga ?? 0, 0, ',', '.') }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-muted fst-italic small">
                                    Belum ada menu promo.
                                </span>
                            @endif

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center shadow-sm">
                        <h5 class="mb-2">Belum Ada Promo</h5>
                        <p class="mb-0">Promo akan segera tersedia.</p>
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>

<!-- ===================== -->
<!-- FORCE FIX CSS (ANTI NYEMPIL) -->
<!-- ===================== -->
<style>
.promo-card,
.promo-card * {
    position: static !important;
    transform: none !important;
    float: none !important;
}

.promo-card {
    width: 100% !important;
}
.page-section.clearfix {
    margin-bottom: 80px !important;
    padding-bottom: 80px !important;
}

/* Pastikan section card tidak naik */
.page-section.clearfix + .page-section {
    padding-top: 20px !important;
}
</style>


@endsection
