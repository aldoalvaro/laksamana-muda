@extends('guest.layout.app')

@section('title', 'Event - Laksamana Muda Cafe')

@section('guest')

@php
    $event = $event ?? collect();
@endphp

<!-- ===================== -->
<!-- PAGE HEADER -->
<!-- ===================== -->
<section class="page-section clearfix">
    <div class="container">
        <div class="intro d-flex flex-column flex-lg-row align-items-center gap-4">
            <img
                class="intro-img img-fluid mb-3 mb-lg-0 rounded shadow"
                src="https://images.unsplash.com/photo-1515165562835-c4c4b21b6b91?w=1200"
                alt="Event Laksamana Muda"
                style="max-width:420px; object-fit:cover;"
            >
            <div class="intro-text text-center text-lg-start bg-faded p-5 rounded shadow w-100">
                <h2 class="section-heading mb-4">
                    <span class="section-heading-upper">Acara Spesial</span>
                    <span class="section-heading-lower">Event Kami</span>
                </h2>
                <p class="mb-0">
                    Temukan berbagai event menarik yang kami selenggarakan khusus untuk Anda di Laksamana Muda Cafe.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== -->
<!-- DAFTAR EVENT (RAPI GRID) -->
<!-- ===================== -->
<section class="page-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">

            @forelse ($event as $item)
                @php
                    $foto = $item->fotoEvents->first()->foto_path ?? null;
                @endphp

                <div class="col-xl-4 col-lg-6 col-md-6 d-flex">
                    <div class="card border-0 shadow-sm w-100 d-flex flex-column">

                        {{-- FOTO EVENT --}}
                        <img
                            src="{{ $foto ? asset(  $foto) : 'https://images.unsplash.com/photo-1515165562835-c4c4b21b6b91?w=800' }}"
                            class="card-img-top"
                            style="height: 240px; object-fit: cover;"
                            alt="{{ $item->nama_event ?? 'Event' }}"
                        >

                        <div class="card-body bg-faded d-flex flex-column">

                            <!-- Judul & Tipe -->
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="mb-0 text-primary fw-bold">
                                    {{ $item->nama_event ?? 'Event Tanpa Judul' }}
                                </h5>
                                <span class="badge bg-success text-uppercase">
                                    {{ $item->tipe_event ?? '-' }}
                                </span>
                            </div>

                            <!-- Lokasi -->
                            <p class="mb-1 small">
                                <strong>Lokasi:</strong> {{ $item->lokasi ?? '-' }}
                            </p>

                            <!-- Tanggal -->
                            <p class="mb-1 small">
                                <strong>Tanggal:</strong>
                                {{ optional($item->tanggal_mulai)->format('d M Y') ?? '-' }}
                                @if($item->tanggal_selesai)
                                    - {{ optional($item->tanggal_selesai)->format('d M Y') }}
                                @endif
                            </p>

                            <!-- Artis -->
                            @if (!empty($item->nama_artis))
                                <p class="mb-1 small">
                                    <strong>Artis Tampil:</strong>
                                    {{ is_array($item->nama_artis) ? implode(', ', $item->nama_artis) : $item->nama_artis }}
                                </p>
                            @endif

                            <!-- Deskripsi -->
                            @if (!empty($item->deskripsi))
                                <p class="text-muted small mt-2 mb-3">
                                    {{ Str::limit($item->deskripsi, 140) }}
                                </p>
                            @endif

                            <!-- Spacer agar card rata -->
                            <div class="flex-grow-1"></div>

                            <!-- Footer kecil -->
                            <div class="mt-2 pt-2 border-top small text-muted">
                                Laksamana Muda Cafe
                            </div>

                        </div>
                    </div>
                </div>

            @empty
                <!-- JIKA BELUM ADA EVENT -->
                <div class="col-12">
                    <div class="alert alert-info text-center shadow-sm">
                        <h5 class="mb-2">Belum Ada Event</h5>
                        <p class="mb-0">Silakan cek kembali nanti untuk informasi event terbaru.</p>
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>
<style>
/* JARAK AMAN ANTARA HEADER EVENT & CARD */
.page-section.clearfix {
    margin-bottom: 90px !important;   /* ini yang turunkan card */
    padding-bottom: 40px !important;  /* jaga jarak dalam */
}

/* Pastikan section card tidak naik ke atas */
.page-section.clearfix + .page-section {
    margin-top: 0 !important;
    padding-top: 0 !important;
}
</style>

@endsection
