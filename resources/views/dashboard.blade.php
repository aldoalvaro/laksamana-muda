@extends('admin.layout.app')

@section('title', 'Dashboard Utama')

@section('content')
    <h5>Selamat Datang!</h5>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">PESANAN HARI INI</h6>
                    <h3 class="text-primary">{{ isset($jumlahPesanan) ? $jumlahPesanan : '0' }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">PENDAPATAN HARI INI</h6>
                    <h3 class="text-success">Rp {{ isset($pendapatan) ? number_format($pendapatan, 0, ',', '.') : '0' }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-5">
        <strong>Info:</strong> Gunakan sidebar untuk mengelola Menu dan Promo.
    </div>
@endsection
