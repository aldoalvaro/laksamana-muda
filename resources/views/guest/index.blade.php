@extends('guest.layout.app')

@section('title', 'Beranda - Laksamana Muda Cafe')

@section('guest')

<!-- HERO SECTION -->
<section class="page-section clearfix" id="beranda">
    <div class="container">
        <div class="intro">
            <img class="intro-img img-fluid mb-3 mb-lg-0 rounded" src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800" alt="Laksamana Muda Coffee" />
            <div class="intro-text left-0 text-center bg-faded p-5 rounded">
                <h2 class="section-heading mb-4">
                    <span class="section-heading-upper">Selamat Datang di</span>
                    <span class="section-heading-lower">Laksamana Muda</span>
                </h2>
                <p class="mb-3">Tempat nongkrong terbaik dengan suasana nyaman, kopi pilihan, makanan lezat, dan live music setiap weekend. Nikmati pengalaman berbeda di setiap kunjungan Anda!</p>
                <div class="intro-button mx-auto">
                    <a class="btn btn-primary btn-xl" href="#menu">Lihat Menu</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CERITA KAMI -->
<section class="page-section" id="tentang">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=600&h=400&fit=crop"
                     class="img-fluid rounded shadow"
                     alt="Interior Laksamana Muda">
            </div>
            <div class="col-lg-6">
                <div class="bg-faded p-5 rounded">
                    <h2 class="section-heading mb-4">
                        <span class="section-heading-upper">Kenali Kami Lebih Dekat</span>
                        <span class="section-heading-lower">Tentang Laksamana Muda</span>
                    </h2>
                    <p>
                        Laksamana Muda Coffee & Live Space didirikan dengan visi menciptakan ruang berkumpul yang nyaman
                        bagi semua kalangan. Berawal dari kecintaan terhadap kopi berkualitas dan musik live,
                        kami menghadirkan konsep cafe yang unik di Pekanbaru.
                    </p>
                    <p>
                        Nama "Laksamana Muda" terinspirasi dari semangat petualangan dan keberanian untuk mencoba hal baru.
                        Kami percaya bahwa setiap cangkir kopi memiliki ceritanya sendiri, dan setiap pengunjung adalah
                        bagian dari perjalanan kami.
                    </p>
                    <p class="mb-0">
                        Dengan tim barista profesional, chef berpengalaman, dan musisi berbakat, kami berkomitmen
                        memberikan pengalaman terbaik di setiap kunjungan Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KEUNGGULAN KAMI -->
<section class="page-section bg-faded">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading mb-3">
                <span class="section-heading-upper">Mengapa Memilih Kami</span>
                <span class="section-heading-lower">Keunggulan Kami</span>
            </h2>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-white rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-cup-hot text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Kopi Premium</h4>
                    <p class="mb-0">Biji kopi pilihan dari berbagai daerah di Indonesia, diolah oleh barista profesional</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-white rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-music-note-beamed text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Live Music</h4>
                    <p class="mb-0">Nikmati pertunjukan musik live setiap weekend dari musisi lokal berbakat</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-white rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-wifi text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Fast WiFi</h4>
                    <p class="mb-0">Internet cepat dan stabil, cocok untuk bekerja atau belajar sambil menikmati kopi</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-white rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-lightning-charge text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Colokan Listrik</h4>
                    <p class="mb-0">Setiap meja dilengkapi colokan listrik untuk kemudahan pengunjung</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-white rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-snow text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">AC & Outdoor</h4>
                    <p class="mb-0">Pilihan tempat duduk indoor ber-AC dan outdoor yang sejuk</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-white rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-p-square text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Parkir Luas</h4>
                    <p class="mb-0">Area parkir yang luas dan aman untuk kendaraan Anda</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROMO AKTIF SECTION -->
@if(isset($promoAktif) && count($promoAktif) > 0)
<section class="page-section" id="promo-aktif">
    <div class="container">
        <div class="product-item">
            <div class="product-item-title d-flex">
                <div class="bg-faded p-5 d-flex ms-auto rounded">
                    <h2 class="section-heading mb-0">
                        <span class="section-heading-upper">Jangan Lewatkan!</span>
                        <span class="section-heading-lower">Promo Menu Spesial</span>
                    </h2>
                </div>
            </div>
            <div class="row mt-4">
                @foreach ($promoAktif as $item)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow position-relative">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-danger fs-6">
                                @if($item->promo->jenis_promo == 'percentage')
                                    {{ $item->promo->jumlah_promo }}% OFF
                                @else
                                    Rp {{ number_format($item->promo->jumlah_promo, 0, ',', '.') }} OFF
                                @endif
                            </span>
                        </div>
                        <img src="{{ asset('storage/' . $item->menu->foto) }}"
                             class="card-img-top"
                             alt="{{ $item->menu->nama_menu }}"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop'">
                        <div class="card-body bg-faded">
                            <h5 class="card-title text-primary">{{ $item->menu->nama_menu }}</h5>
                            <p class="card-text">{{ Str::limit($item->menu->deskripsi, 80) }}</p>

                            <div class="mb-2">
                                @php
                                    $hargaAsli = $item->menu->harga;
                                    if($item->promo->jenis_promo == 'percentage') {
                                        $hargaPromo = $hargaAsli - ($hargaAsli * $item->promo->jumlah_promo / 100);
                                    } else {
                                        $hargaPromo = $hargaAsli - $item->promo->jumlah_promo;
                                    }
                                @endphp
                                <p class="mb-1">
                                    <span class="text-decoration-line-through text-muted">
                                        Rp {{ number_format($hargaAsli, 0, ',', '.') }}
                                    </span>
                                </p>
                                <p class="text-danger mb-0 fs-5">
                                    <strong>Rp {{ number_format($hargaPromo, 0, ',', '.') }}</strong>
                                </p>
                            </div>

                            <div class="mt-3">
                                <p class="mb-1">
                                    <small class="text-muted">
                                        <i class="bi bi-tag-fill"></i> <strong>Kode:</strong> {{ $item->promo->kode_promo }}
                                    </small>
                                </p>
                                <p class="mb-0">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar-event"></i> <strong>Berlaku:</strong>
                                        {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M') }} -
                                        {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<!-- EVENT SECTION -->
@if(isset($events) && count($events) > 0)
<section class="page-section bg-faded" id="events">
    <div class="container">
        <div class="product-item">
            <div class="product-item-title d-flex">
                <div class="bg-white p-5 d-flex me-auto rounded shadow">
                    <h2 class="section-heading mb-0">
                        <span class="section-heading-upper">Acara Mendatang</span>
                        <span class="section-heading-lower">Event & Live Performance</span>
                    </h2>
                </div>
            </div>
            <div class="row mt-4">
                @foreach ($events as $event)
                <div class="col-lg-12 mb-4">
                    <div class="card border-0 shadow">
                        <div class="row g-0">
                            <div class="col-md-5">
                                @if($event->fotoEvents->count() > 0)
                                    <div id="eventCarousel{{ $event->id }}" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-inner">
                                            @foreach($event->fotoEvents as $index => $foto)
                                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                <img src="{{ asset('storage/' . $foto->foto_path) }}"
                                                     class="d-block w-100"
                                                     alt="Event Photo"
                                                     style="height: 300px; object-fit: cover;"
                                                     onerror="this.src='https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600&h=400&fit=crop'">
                                            </div>
                                            @endforeach
                                        </div>
                                        @if($event->fotoEvents->count() > 1)
                                        <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel{{ $event->id }}" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel{{ $event->id }}" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                        @endif
                                    </div>
                                @else
                                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600&h=400&fit=crop"
                                         class="img-fluid"
                                         alt="{{ $event->nama_event }}"
                                         style="height: 300px; width: 100%; object-fit: cover;">
                                @endif
                            </div>
                            <div class="col-md-7">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h3 class="card-title text-primary mb-0">{{ $event->nama_event }}</h3>
                                        @php
                                            $tipeColors = [
                                                'music' => 'bg-primary',
                                                'sport' => 'bg-success',
                                                'art' => 'bg-warning',
                                                'workshop' => 'bg-info',
                                                'other' => 'bg-secondary'
                                            ];
                                            $badgeColor = $tipeColors[$event->tipe_event] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeColor }} fs-6">{{ ucfirst($event->tipe_event) }}</span>
                                    </div>

                                    @if($event->deskripsi)
                                    <p class="card-text mb-3">{{ $event->deskripsi }}</p>
                                    @endif

                                    <div class="event-details">
                                        <p class="mb-2">
                                            <i class="bi bi-calendar-check text-primary"></i>
                                            <strong>Tanggal:</strong>
                                            {{ \Carbon\Carbon::parse($event->tanggal_mulai)->translatedFormat('d F Y') }}
                                            @if($event->tanggal_mulai != $event->tanggal_selesai)
                                                - {{ \Carbon\Carbon::parse($event->tanggal_selesai)->translatedFormat('d F Y') }}
                                            @endif
                                        </p>

                                        <p class="mb-2">
                                            <i class="bi bi-geo-alt-fill text-danger"></i>
                                            <strong>Lokasi:</strong> {{ $event->lokasi }}
                                        </p>

                                        @if($event->nama_artis)
                                            @php
                                                $artisArray = json_decode($event->nama_artis);
                                            @endphp
                                            @if(is_array($artisArray) && count($artisArray) > 0)
                                            <p class="mb-2">
                                                <i class="bi bi-person-circle text-success"></i>
                                                <strong>Featuring:</strong>
                                                @foreach($artisArray as $index => $artis)
                                                    <span class="badge bg-secondary">{{ $artis }}</span>
                                                @endforeach
                                            </p>
                                            @endif
                                        @endif
                                    </div>

                                    @php
                                        $now = \Carbon\Carbon::now();
                                        $mulai = \Carbon\Carbon::parse($event->tanggal_mulai);
                                        $selesai = \Carbon\Carbon::parse($event->tanggal_selesai);
                                    @endphp

                                    @if($now->lt($mulai))
                                        <div class="alert alert-info mt-3 mb-0">
                                            <i class="bi bi-clock"></i> Akan dimulai dalam {{ $now->diffInDays($mulai) }} hari
                                        </div>
                                    @elseif($now->between($mulai, $selesai))
                                        <div class="alert alert-success mt-3 mb-0">
                                            <i class="bi bi-broadcast"></i> <strong>Sedang Berlangsung!</strong>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <a href="{{ url('/events') }}" class="btn btn-primary btn-xl">Lihat Semua Event</a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- MENU SECTION -->
@if($menu && count($menu) > 0)
<section class="page-section" id="menu">
    <div class="container">
        <div class="product-item">
            <div class="product-item-title d-flex">
                <div class="bg-faded p-5 d-flex ms-auto rounded shadow">
                    <h2 class="section-heading mb-0">
                        <span class="section-heading-upper">Pilihan Terbaik</span>
                        <span class="section-heading-lower">Menu Andalan Kami</span>
                    </h2>
                </div>
            </div>
            <div class="row mt-4">
                @foreach ($menu as $item)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <img src="{{ asset('images/menu/' . $item->foto) }}"
                             class="card-img-top"
                             alt="{{ $item->nama_menu }}"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop'">
                        <div class="card-body bg-white text-center">
                            <h5 class="card-title">{{ $item->nama_menu }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($item->deskripsi, 80) }}</p>
                            <p class="text-primary mb-0">
                                <strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                            </p>
                            @if(!$item->is_available)
                                <span class="badge bg-secondary mt-2">Sedang Tidak Tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('guest.menu') }}" class="btn btn-primary btn-xl">Lihat Semua Menu</a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- LOKASI & KONTAK -->
<section class="page-section cta" id="kontak">
    <div class="container">
        <div class="row">
            <div class="col-xl-9 mx-auto">
                <div class="cta-inner bg-faded text-center rounded">
                    <h2 class="section-heading mb-5">
                        <span class="section-heading-upper">Kunjungi Kami</span>
                        <span class="section-heading-lower">Lokasi & Kontak</span>
                    </h2>

                    <div class="row mb-5">
                        <div class="col-md-6 mb-4">
                            <div class="bg-white p-4 rounded shadow h-100">
                                <i class="bi bi-geo-alt-fill text-danger" style="font-size: 2.5rem;"></i>
                                <h4 class="mt-3 mb-3">Alamat</h4>
                                <p class="mb-0">
                                    Jl. Sudirman No. 123<br>
                                    Pekanbaru, Riau 28282<br>
                                    Indonesia
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="bg-white p-4 rounded shadow h-100">
                                <i class="bi bi-telephone-fill text-success" style="font-size: 2.5rem;"></i>
                                <h4 class="mt-3 mb-3">Hubungi Kami</h4>
                                <p class="mb-0">
                                    <strong>Telepon:</strong> (0761) 123-4567<br>
                                    <strong>WhatsApp:</strong> +62 812-3456-7890<br>
                                    <strong>Email:</strong> info@laksamanamuda.com
                                </p>
                            </div>
                        </div>
                    </div>

                    <h3 class="mb-3">Jam Operasional</h3>
                    <ul class="list-unstyled list-hours mb-4 text-left mx-auto" style="max-width: 400px;">
                        <li class="list-unstyled-item list-hours-item d-flex">
                            Senin - Kamis
                            <span class="ms-auto">10:00 - 22:00 WIB</span>
                        </li>
                        <li class="list-unstyled-item list-hours-item d-flex">
                            Jumat - Sabtu
                            <span class="ms-auto">10:00 - 23:00 WIB</span>
                        </li>
                        <li class="list-unstyled-item list-hours-item d-flex">
                            Minggu
                            <span class="ms-auto">12:00 - 21:00 WIB</span>
                        </li>
                    </ul>

                    <p class="address mb-4">
                        <em>
                            <strong>Live Music setiap Jumat & Sabtu malam!</strong>
                        </em>
                    </p>

                    <div class="bg-white p-4 rounded mb-4">
                        <h4 class="mb-3">Ikuti Media Sosial Kami</h4>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a href="#" class="btn btn-primary btn-lg">
                                <i class="bi bi-instagram"></i> Instagram
                            </a>
                            <a href="#" class="btn btn-primary btn-lg">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                            <a href="#" class="btn btn-success btn-lg">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>

                    <!-- Google Maps Embed -->
                    <div class="ratio ratio-16x9">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15958.669472727955!2d101.4477825!3d0.5070677!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5a92e1c5c7f63%3A0x5c3a0d8e3e7c3f63!2sPekanbaru%2C%20Riau!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="rounded">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
    .gap-3 {
        gap: 1rem !important;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        padding: 20px;
    }

    .event-details i {
        width: 20px;
        display: inline-block;
    }
</style>
@endpush
