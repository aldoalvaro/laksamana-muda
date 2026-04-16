@extends('guest.layout.app')

@section('title', 'Tentang Kami - Laksamana Muda Cafe')

@section('guest')

<!-- PAGE HEADER -->
<section class="page-section clearfix">
    <div class="container">
        <div class="intro">
            <img class="intro-img img-fluid mb-3 mb-lg-0 rounded" src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800" alt="Tentang Laksamana Muda" />
            <div class="intro-text left-0 text-center bg-faded p-5 rounded">
                <h2 class="section-heading mb-4">
                    <span class="section-heading-upper">Kenali Kami Lebih Dekat</span>
                    <span class="section-heading-lower">Tentang Laksamana Muda</span>
                </h2>
                <p class="mb-0">Lebih dari sekedar kopi, kami adalah komunitas</p>
            </div>
        </div>
    </div>
</section>

<!-- CERITA KAMI -->
<section class="page-section">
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
                        <span class="section-heading-upper">Perjalanan Kami</span>
                        <span class="section-heading-lower">Cerita Laksamana Muda</span>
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

<!-- VISI & MISI -->
<section class="page-section bg-faded">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="bg-white p-5 rounded shadow h-100">
                    <div class="text-center mb-4">
                        <i class="bi bi-eye text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="text-center mb-4">Visi Kami</h3>
                    <p class="text-center mb-0">
                        Menjadi coffee shop dan live space terdepan di Pekanbaru yang dikenal dengan kualitas
                        produk, pelayanan prima, dan atmosfer yang menginspirasi kreativitas serta kebersamaan.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="bg-white p-5 rounded shadow h-100">
                    <div class="text-center mb-4">
                        <i class="bi bi-bullseye text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="text-center mb-4">Misi Kami</h3>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Menyajikan kopi dan makanan berkualitas tinggi</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Menciptakan ruang yang nyaman untuk semua kalangan</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mendukung talenta lokal melalui live music</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Memberikan pelayanan terbaik kepada setiap pengunjung</li>
                        <li class="mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i> Menjadi bagian dari komunitas lokal</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KEUNGGULAN KAMI -->
<section class="page-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading mb-3">
                <span class="section-heading-upper">Mengapa Memilih Kami</span>
                <span class="section-heading-lower">Keunggulan Kami</span>
            </h2>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-faded rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-cup-hot text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Kopi Premium</h4>
                    <p class="mb-0">Biji kopi pilihan dari berbagai daerah di Indonesia, diolah oleh barista profesional</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-faded rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-music-note-beamed text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Live Music</h4>
                    <p class="mb-0">Nikmati pertunjukan musik live setiap weekend dari musisi lokal berbakat</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-faded rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-wifi text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Fast WiFi</h4>
                    <p class="mb-0">Internet cepat dan stabil, cocok untuk bekerja atau belajar sambil menikmati kopi</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-faded rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-lightning-charge text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">Colokan Listrik</h4>
                    <p class="mb-0">Setiap meja dilengkapi colokan listrik untuk kemudahan pengunjung</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-faded rounded shadow h-100">
                    <div class="mb-3">
                        <i class="bi bi-snow text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="mb-3">AC & Outdoor</h4>
                    <p class="mb-0">Pilihan tempat duduk indoor ber-AC dan outdoor yang sejuk</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center p-4 bg-faded rounded shadow h-100">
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

<!-- LOKASI & KONTAK -->
<section class="page-section cta">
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
                    <ul class="list-unstyled list-hours mb-5 text-left mx-auto" style="max-width: 400px;">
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

                    <div class="bg-white p-4 rounded mb-4">
                        <h4 class="mb-3">Ikuti Media Sosial Kami</h4>
                        <div class="d-flex justify-content-center gap-3">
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

                    <!-- Google Maps Embed (Optional) -->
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
</style>
@endpush
