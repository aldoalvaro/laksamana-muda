@extends('layouts.main')

@section('title', 'Promo - Laksamana Muda Cafe')

@section('content')

<div class="container">

    <h3 class="text-center mb-4">Promo & Diskon Terbaru</h3>

    <!-- GRID PROMO -->
    <div class="grid">
        @forelse ($promo as $item)
            <div class="card">

                <div class="card-image"
                     style="background-image: url('{{ asset('storage/promo/' . $item->foto) }}')">
                </div>

                <div class="card-body">
                    <h4>{{ $item->judul }}</h4>

                    <p>{{ $item->deskripsi }}</p>

                    <small class="text-muted">
                        Berlaku hingga:
                        {{ \Carbon\Carbon::parse($item->berlaku_sampai)->translatedFormat('d F Y') }}
                    </small>
                </div>

            </div>
        @empty
            <p class="text-center">Belum ada promo tersedia saat ini.</p>
        @endforelse
    </div>

</div>

@endsection
