@extends('layouts.app')

@section('title', 'History Pesanan')

@section('content')
    <h4>History Pesanan</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nama Pesanan</th>
                <th>Jumlah / Hari</th>
                <th>Jumlah / Minggu</th>
                <th>Jumlah / Bulan</th>
                <th>Total Pendapatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tablePesanan">
            @foreach($pesanan as $item)
            <tr>
                <td>{{ $item->nama_pesanan }}</td>
                <td>{{ $item->jumlah_hari }}</td>
                <td>{{ $item->jumlah_minggu }}</td>
                <td>{{ $item->jumlah_bulan }}</td>
                
                <td>Rp {{ number_format((float)$item->total_pendapatan, 0, ',', '.') }}</td>
                
                <td>
                    <a href="{{ route('pesanan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    
                    <form action="{{ route('pesanan.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('pesanan.create') }}" class="btn btn-primary">Tambah Pesanan</a>
@endsection