@extends('guest.layout.app')

@section('title', 'Menu - Laksamana Muda Cafe')

@section('guest')

<!-- PAGE HEADER -->
<section class="page-section clearfix">
    <div class="container">
        <div class="intro">
            <img class="intro-img img-fluid mb-3 mb-lg-0 rounded" src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800" alt="Menu Laksamana Muda" />
            <div class="intro-text left-0 text-center bg-faded p-5 rounded">
                <h2 class="section-heading mb-4">
                    <span class="section-heading-upper">Nikmati Cita Rasa</span>
                    <span class="section-heading-lower">Menu Kami</span>
                </h2>
                <p class="mb-0">Berbagai pilihan makanan dan minuman berkualitas untuk menemani hari Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- FILTER KATEGORI -->
<section class="page-section">
    <div class="container">
        <div class="text-center mb-4">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary filter-btn active" data-filter="all">Semua</button>
                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="Makanan">Makanan</button>
                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="Minuman">Minuman</button>
                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="Dessert">Dessert</button>
                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="Snack">Snack</button>
            </div>
        </div>

        <!-- MENU GRID -->
        <div class="row" id="menuContainer">
            @forelse ($menu as $item)
            <div class="col-md-4 col-sm-6 mb-4 menu-item" data-category="{{ $item->kategori }}">
                <div class="card h-100 border-0 shadow">
                    <img src="{{ asset('images/menu/' . $item->foto) }}"
                         class="card-img-top"
                         alt="{{ $item->nama_menu }}"
                         style="height: 250px; object-fit: cover;"
                         onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop'">
                    <div class="card-body bg-faded">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $item->nama_menu }}</h5>
                            <span class="badge bg-primary">{{ $item->kategori }}</span>
                        </div>
                        @if($item->deskripsi)
                            <p class="card-text text-muted small">{{ Str::limit($item->deskripsi, 100) }}</p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h5 class="text-primary mb-0">Rp {{ number_format($item->harga, 0, ',', '.') }}</h5>
                            @if($item->is_available)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Tidak Tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h5>Menu sedang tidak tersedia</h5>
                    <p class="mb-0">Silakan kembali lagi nanti</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Filter menu berdasarkan kategori
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const menuItems = document.querySelectorAll('.menu-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');

                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                // Filter items
                menuItems.forEach(item => {
                    const category = item.getAttribute('data-category');

                    if (filter === 'all' || category === filter) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 10);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Add transition styles
        menuItems.forEach(item => {
            item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        });
    });
</script>
@endpush
