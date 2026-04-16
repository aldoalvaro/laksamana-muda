@extends('layouts.app')

@section('title', 'Manajemen Menu')

@section('content')
    <h4>Daftar Menu Restoran</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Foto</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr>
                <td>
                    @if($menu->foto)
                        <img src="{{ asset('storage/' . $menu->foto) }}"
                             alt="Foto {{ $menu->nama_menu }}"
                             style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                    @else
                        <span class="text-muted">Tidak ada foto</span>
                    @endif
                </td>

                <td>{{ $menu->nama_menu }}</td>
                <td>{{ $menu->kategori }}</td>
                <td>Rp {{ number_format((float)$menu->harga, 0, ',', '.') }}</td>
                <td>{{ Str::limit($menu->deskripsi, 50) }}</td>

                <td>
                    @if($menu->is_available)
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-secondary">Habis</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus menu ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('menu.create') }}" class="btn btn-primary">Tambah Menu Baru</a>
@endsection
