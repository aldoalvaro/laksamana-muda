@extends('admin.layout.app')

@section('konten')
    <h1 class="h3 mb-2 text-gray-800">Manajemen Menu</h1>
    <p class="mb-4">Halaman ini menampilkan data menu dan memungkinkan tambah, edit, dan hapus menu.</p>

    <!-- CARD -->
    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Menu</h6>

            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                + Tambah Menu
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th>Tersedia</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($menu as $i => $m)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $m->nama_menu }}</td>
                                <td>Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($m->kategori) }}</td>
                                <td>
                                    @if ($m->is_available)
                                        <span class="badge badge-success">Tersedia</span>
                                    @else
                                        <span class="badge badge-danger">Habis</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($m->foto)
                                        <img src="{{ asset('images/menu/' . $m->foto) }}" width="60">
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm" data-toggle="modal"
                                        data-target="#modalEdit{{ $m->id }}">
                                        Edit
                                    </button>

                                    <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#modalHapus{{ $m->id }}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="modalEdit{{ $m->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('menu.update', $m->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Menu</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="form-group">
                                                    <label>Nama Menu</label>
                                                    <input type="text" name="nama_menu" class="form-control"
                                                        value="{{ $m->nama_menu }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Harga</label>
                                                    <input type="number" name="harga" class="form-control"
                                                        value="{{ $m->harga }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control">{{ $m->deskripsi }}</textarea>
                                                </div>

                                                <div class="form-group">
                                                    <label>Kategori</label>
                                                    <select name="kategori" class="form-control">
                                                        <option value="makanan"
                                                            {{ $m->kategori == 'makanan' ? 'selected' : '' }}>Makanan
                                                        </option>
                                                        <option value="minuman"
                                                            {{ $m->kategori == 'minuman' ? 'selected' : '' }}>Minuman
                                                        </option>
                                                        <option value="snack"
                                                            {{ $m->kategori == 'snack' ? 'selected' : '' }}>Snack</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Ketersediaan</label>
                                                    <select name="is_available" class="form-control">
                                                        <option value="1" {{ $m->is_available ? 'selected' : '' }}>
                                                            Tersedia</option>
                                                        <option value="0" {{ !$m->is_available ? 'selected' : '' }}>
                                                            Habis</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Foto (opsional)</label>
                                                    <input type="file" name="foto" class="form-control">
                                                    <small class="text-muted">Kosongkan jika tidak mengubah foto</small>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-warning">Update</button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>

                            <!-- MODAL HAPUS -->
                            <div class="modal fade" id="modalHapus{{ $m->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('menu.destroy', $m->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Menu</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <p>Apakah yakin ingin menghapus menu <b>{{ $m->nama_menu }}</b>?</p>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Menu</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control" required>
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                                <option value="snack">Snack</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Ketersediaan</label>
                            <select name="is_available" class="form-control" required>
                                <option value="1">Tersedia</option>
                                <option value="0">Habis</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Foto</label>
                            <input type="file" name="foto" class="form-control">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>

                </div>

            </form>
        </div>
    </div>
@endsection
