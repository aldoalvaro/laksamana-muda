@extends('layouts.app')

@section('title', 'Manajemen Promo')

@section('content')
    <h4>Daftar Promo Aktif</h4>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nama Promo</th>
                <th>Kode Promo</th>
                <th>Diskon</th>
                <th>Berakhir Pada</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($promo as $promo)
            <tr>
                <td>{{ $promo->nama_promo }}</td>
                <td><span class="badge bg-info text-dark">{{ $promo->kode_promo }}</span></td>
                <td>{{ $promo->diskon }} {{ $promo->tipe_diskon == 'persen' ? '%' : 'IDR' }}</td>
                <td>{{ date('d M Y', strtotime($promo->tanggal_selesai)) }}</td>
                <td>
                    <span class="badge {{ $promo->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($promo->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('promo.admin.edit', $promo->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    
                    <form action="{{ route('promo.admin.destroy', $promo->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus promo ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('promo.admin.create') }}" class="btn btn-primary">Tambah Promo</a>
@endsection