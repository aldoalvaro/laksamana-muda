@extends('admin.layout.app')

@section('konten')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div class="text-muted">
            <i class="fas fa-calendar"></i> {{ date('d F Y') }}
        </div>
    </div>

    <!-- STATISTIK CARDS -->
    <div class="row">

        <!-- Total Menu -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Menu
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMenu }}</div>
                            <div class="text-xs text-muted mt-1">{{ $menuTersedia }} tersedia</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-utensils fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Event -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Event
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEvent }}</div>
                            <div class="text-xs text-muted mt-1">{{ $eventAktif }} sedang berlangsung</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Promo -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Promo
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPromo }}</div>
                            <div class="text-xs text-muted mt-1">{{ $promoAktif }} promo aktif</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total User -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total User
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUser }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- GRAFIK & INFO -->
    <div class="row">

        <!-- Grafik Kategori Menu -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Kategori Menu</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="chartKategori"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-3">
                            <i class="fas fa-circle text-primary"></i> Makanan ({{ $kategoriMakanan }})
                        </span>
                        <span class="mr-3">
                            <i class="fas fa-circle text-success"></i> Minuman ({{ $kategoriMinuman }})
                        </span>
                        <span class="mr-3">
                            <i class="fas fa-circle text-info"></i> Snack ({{ $kategoriSnack }})
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Overview -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Status</h6>
                </div>
                <div class="card-body">

                    <!-- Menu -->
                    <h6 class="text-xs font-weight-bold text-uppercase mb-2">Menu</h6>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-xs">Tersedia</span>
                            <span class="text-xs font-weight-bold text-success">{{ $menuTersedia }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success"
                                style="width: {{ $totalMenu > 0 ? ($menuTersedia / $totalMenu) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <!-- Event -->
                    <h6 class="text-xs font-weight-bold text-uppercase mb-2 mt-4">Event</h6>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-xs">Sedang Berlangsung</span>
                            <span class="text-xs font-weight-bold text-success">{{ $eventAktif }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success"
                                style="width: {{ $totalEvent > 0 ? ($eventAktif / $totalEvent) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <!-- Promo -->
                    <h6 class="text-xs font-weight-bold text-uppercase mb-2 mt-4">Promo</h6>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-xs">Promo Aktif</span>
                            <span class="text-xs font-weight-bold text-warning">{{ $promoAktif }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning"
                                style="width: {{ $totalPromo > 0 ? ($promoAktif / $totalPromo) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- EVENT & PROMO AKTIF -->
    <div class="row">

        <!-- Event Mendatang -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">Event Mendatang</h6>
                    <a href="{{ route('event.index') }}" class="btn btn-sm btn-success">Kelola</a>
                </div>
                <div class="card-body">
                    @if (count($eventMendatang) > 0)
                        @foreach ($eventMendatang as $event)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="mr-3">
                                    <div class="bg-success text-white rounded text-center p-2" style="width: 60px;">
                                        <div class="font-weight-bold" style="font-size: 20px;">
                                            {{ \Carbon\Carbon::parse($event->tanggal)->format('d') }}</div>
                                        <div style="font-size: 11px;">
                                            {{ \Carbon\Carbon::parse($event->tanggal)->format('M') }}</div>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 font-weight-bold">{{ $event->nama_event }}</h6>
                                    <p class="text-muted mb-0 small">
                                        <i class="fas fa-clock"></i>
                                        {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center mb-0">Tidak ada event mendatang</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Promo Aktif -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-warning">Promo Aktif</h6>
                    <a href="{{ route('promo.index') }}" class="btn btn-sm btn-warning">Kelola</a>
                </div>
                <div class="card-body">
                    @if (count($promoList) > 0)
                        @foreach ($promoList as $promo)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="mr-3">
                                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="fas fa-percent fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 font-weight-bold">{{ $promo->promo->nama_promo }}</h6>
                                    <p class="text-muted mb-0 small">
                                        Total: {{ $promo->promo->jumlah_promo }}%
                                        @if ($promo->berlaku_sampai)
                                            | Sampai {{ \Carbon\Carbon::parse($promo->berlaku_sampai)->format('d M Y') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center mb-0">Tidak ada promo aktif</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- AKSES CEPAT -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Akses Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('menu.index') }}" class="text-decoration-none">
                                <div class="border rounded p-4 h-100 hover-shadow">
                                    <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                                    <h6 class="font-weight-bold text-gray-800">Kelola Menu</h6>
                                    <p class="text-muted small mb-0">Tambah, edit, hapus menu</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('event.index') }}" class="text-decoration-none">
                                <div class="border rounded p-4 h-100 hover-shadow">
                                    <i class="fas fa-calendar-alt fa-3x text-success mb-3"></i>
                                    <h6 class="font-weight-bold text-gray-800">Kelola Event</h6>
                                    <p class="text-muted small mb-0">Atur event & acara</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('promo.index') }}" class="text-decoration-none">
                                <div class="border rounded p-4 h-100 hover-shadow">
                                    <i class="fas fa-tags fa-3x text-warning mb-3"></i>
                                    <h6 class="font-weight-bold text-gray-800">Kelola Promo</h6>
                                    <p class="text-muted small mb-0">Buat & atur promo</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('user.index') }}" class="text-decoration-none">
                                <div class="border rounded p-4 h-100 hover-shadow">
                                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                                    <h6 class="font-weight-bold text-gray-800">Kelola User</h6>
                                    <p class="text-muted small mb-0">Manajemen pengguna</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var ctx = document.getElementById('chartKategori');
            if (!ctx) {
                console.log("Canvas tidak ditemukan!");
                return;
            }

            new Chart(ctx, {
                type: 'doughnut',
                plugins: [ChartDataLabels],
                data: {
                    labels: ['Makanan', 'Minuman', 'Snack'],
                    datasets: [{
                        data: [
                            {{ $kategoriMakanan }},
                            {{ $kategoriMinuman }},
                            {{ $kategoriSnack }}
                        ],
                        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
                        hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                font: {
                                    size: 14
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    return data.labels.map(function(label, i) {
                                        const value = data.datasets[0].data[i];
                                        return {
                                            text: `${label} (${value})`,
                                            fillStyle: data.datasets[0].backgroundColor[i]
                                        };
                                    });
                                }
                            }
                        },
                        datalabels: {
                            color: '#000',
                            font: {
                                weight: 'bold',
                                size: 12
                            },
                            anchor: 'end',
                            align: 'end',
                            offset: 8,
                            formatter: (value, ctx) => {
                                let label = ctx.chart.data.labels[ctx.dataIndex];
                                if (value === 0) return ""; // sembunyikan kalau 0
                                return `${label} (${value})`;
                            }
                        }
                    },
                    cutout: '75%'
                }
            });
        });
    </script>

    <style>
        .chart-pie {
            height: 300px !important;
        }
    </style>
@endpush
