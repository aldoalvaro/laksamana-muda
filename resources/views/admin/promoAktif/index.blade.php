@extends('admin.layout.app')

@section('konten')
    <h1 class="h3 mb-2 text-gray-800">Manajemen Promo Aktif</h1>
    <p class="mb-4">Kelola promo yang sedang berjalan pada menu.</p>

    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Promo Aktif</h6>

            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                + Tambah Promo Aktif
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" width="100%" cellspacing="0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Menu</th>
                            <th>Promo</th>
                            <th>Harga Sebelum</th>
                            <th>Jumlah Promo</th>
                            <th>Harga Setelah</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($promoAktif as $i => $p)
                            @php
                                $hargaSebelum = $p->menu->harga;

                                if ($p->promo->jenis_promo == 'percentage') {
                                    // jumlah_promo = persen (contoh 10)
                                    $hargaPromo = ($hargaSebelum * $p->promo->jumlah_promo) / 100;


                                } else {
                                    // jumlah_promo = potongan langsung
                                    $hargaPromo = $p->promo->jumlah_promo;
                                }

                                $hargaSetelah = $hargaSebelum - $hargaPromo;
                            @endphp

                            <tr>
                                <td>{{ $i + 1 }}</td>

                                <td>{{ $p->menu->nama_menu }}</td>

                                <td>
                                    <b>{{ $p->promo->nama_promo }}</b><br>
                                    <small class="text-muted">{{ $p->promo->deskripsi }}</small>
                                </td>

                                <td>Rp {{ number_format($hargaSebelum, 0, ',', '.') }}</td>

                                <td>
                                    @if ($p->promo->jenis_promo == 'Diskon')
                                        {{ $p->promo->jumlah_promo }}%
                                    @else
                                        Rp {{ number_format($hargaPromo, 0, ',', '.') }}
                                    @endif
                                </td>

                                <td>Rp {{ number_format($hargaSetelah, 0, ',', '.') }}</td>

                                <td>{{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}</td>

                                <td class="text-center">

                                    <button class="btn btn-warning btn-sm" data-toggle="modal"
                                        data-target="#modalEdit{{ $p->id }}">
                                        Edit
                                    </button>

                                    <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#modalHapus{{ $p->id }}">
                                        Hapus
                                    </button>

                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog">

                                    <form action="{{ route('promoAktif.update', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Promo Aktif</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="form-group">
                                                    <label>Menu</label>
                                                    <select name="menu_id" class="form-control" required>
                                                        @foreach ($menu as $m)
                                                            <option value="{{ $m->id }}"
                                                                {{ $p->menu_id == $m->id ? 'selected' : '' }}>
                                                                {{ $m->nama_menu }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Promo</label>
                                                    <select name="promo_id" class="form-control" required>
                                                        @foreach ($promo as $pr)
                                                            <option value="{{ $pr->id }}"
                                                                {{ $p->promo_id == $pr->id ? 'selected' : '' }}>
                                                                {{ $pr->nama_promo }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Tanggal Mulai</label>
                                                    <input type="date" name="tanggal_mulai" class="form-control"
                                                        value="{{ $p->tanggal_mulai }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Tanggal Selesai</label>
                                                    <input type="date" name="tanggal_selesai" class="form-control"
                                                        value="{{ $p->tanggal_selesai }}" required>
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
                            <div class="modal fade" id="modalHapus{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog">

                                    <form action="{{ route('promoAktif.destroy', $p->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Promo Aktif</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <p>
                                                    Hapus promo <b>{{ $p->promo->nama_promo }}</b> dari menu
                                                    <b>{{ $p->menu->nama_menu }}</b>?
                                                </p>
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

            <form action="{{ route('promoAktif.store') }}" method="POST">
                @csrf

                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Promo Aktif</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Menu</label>
                            <select name="menu_id" class="form-control" required>
                                @foreach ($menu as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama_menu }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Promo</label>
                            <select name="promo_id" class="form-control" required>
                                @foreach ($promo as $pr)
                                    <option value="{{ $pr->id }}">{{ $pr->nama_promo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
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
