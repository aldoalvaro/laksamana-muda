@extends('admin.layout.app')

@section('konten')

    <h1 class="h3 mb-2 text-gray-800">Manajemen Event</h1>
    <p class="mb-4">Kelola semua event yang tersedia.</p>

    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Event</h6>

            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                + Tambah Event
            </button>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Event</th>
                            <th>Deskripsi</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Nama Artis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($events as $event)
                            <tr class="text-center">

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @forelse($event->fotoEvents as $foto)
                                        <img src="{{ asset($foto->foto_path) }}" class="rounded mb-1" width="70">
                                        <br>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>

                                <td>{{ $event->nama_event }}</td>
                                <td>{{ $event->deskripsi }}</td>
                                <td>{{ $event->lokasi }}</td>

                                <td>
                                    {{ $event->tanggal_mulai }} <br>
                                    s/d <br>
                                    {{ $event->tanggal_selesai }}
                                </td>

                                <td>{{ $event->tipe_event }}</td>

                                <td>
                                    @if ($event->nama_artis)
                                        {{ implode(', ', $event->nama_artis) }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>

                                    <button class="btn btn-warning btn-sm mb-1" data-toggle="modal"
                                        data-target="#modalEdit{{ $event->id }}">
                                        Edit
                                    </button>

                                    <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#modalHapus{{ $event->id }}">
                                        Hapus
                                    </button>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted p-4">
                                    Belum ada event tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- ======================================================
   =============== MODAL TAMBAH EVENT ===================
   ====================================================== --}}

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-lg">

            <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Event</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama Event</label>
                            <input type="text" name="nama_event" class="form-control" required>
                        </div>

                       <div class="form-group">
                            <label>Deskripsi Event</label>
                            <input type="text" name="deskripsi" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Tipe Event</label>
                            <select name="tipe_event" class="form-control" required>
                                <option value="music">Music</option>
                                <option value="sport">Sport</option>
                                <option value="festival">Festival</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Nama Artis</label>

                            <button type="button" class="btn btn-success btn-sm mb-2 btn-add-artis">
                                + Tambah Artis
                            </button>

                            <div id="wrapper-artis"></div>
                        </div>

                        <div class="form-group">
                            <label>Foto Event (bisa lebih dari 1)</label>

                            <button type="button" class="btn btn-info btn-sm mb-2 btn-add-foto">
                                + Tambah Foto
                            </button>

                            <div id="wrapper-foto">
                                <div class="input-group mb-2">
                                    <input type="file" name="foto_event[]" class="form-control" accept="image/*">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-danger btn-remove-foto">X</button>
                                    </div>
                                </div>
                            </div>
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

    {{-- ======================================================
   =============== MODAL EDIT + HAPUS EVENT =============
   ====================================================== --}}

    @foreach ($events as $event)
        {{-- EDIT --}}
        <div class="modal fade" id="modalEdit{{ $event->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">

                <form action="{{ route('event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Event</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">

                            <div class="form-group">
                                <label>Nama Event</label>
                                <input type="text" name="nama_event" class="form-control"
                                    value="{{ $event->nama_event }}" required>
                            </div>

                            <div class="form-group">
                                <label>Deskripsi Event</label>
                                <input type="text" name="deskripsi" class="form-control"
                                    value="{{ $event->deskripsi }}" required>
                            </div>

                            <div class="form-group">
                                <label>Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" value="{{ $event->lokasi }}"
                                    required>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" class="form-control"
                                        value="{{ $event->tanggal_mulai->format('Y-m-d') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" class="form-control"
                                        value="{{ $event->tanggal_selesai->format('Y-m-d') }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Tipe Event</label>
                                <select name="tipe_event" class="form-control" required>
                                    <option value="music" {{ $event->tipe_event == 'music' ? 'selected' : '' }}>Music
                                    </option>
                                    <option value="sport" {{ $event->tipe_event == 'sport' ? 'selected' : '' }}>Sport
                                    </option>
                                    <option value="festival" {{ $event->tipe_event == 'festival' ? 'selected' : '' }}>
                                        Festival
                                    </option>
                                    <option value="lainnya" {{ $event->tipe_event == 'lainnya' ? 'selected' : '' }}>
                                        Lainnya
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Nama Artis</label>

                                <button type="button" class="btn btn-success btn-sm mb-2 btn-add-artis-edit"
                                    data-id="{{ $event->id }}">
                                    + Tambah Artis
                                </button>

                                <div id="wrapper-artis-edit-{{ $event->id }}">
                                    @if ($event->nama_artis)
                                        @foreach ($event->nama_artis as $artis)
                                            <div class="input-group mb-2">
                                                <input type="text" name="nama_artis[]" class="form-control"
                                                    value="{{ $artis }}" placeholder="Nama artis">

                                                <div class="input-group-append">
                                                    <button type="button"
                                                        class="btn btn-danger btn-remove-artis">X</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Foto Event Saat Ini</label>
                                <div class="mb-2">
                                    @forelse($event->fotoEvents as $fotoEvent)
                                        <div class="d-inline-block position-relative mr-2 mb-2">
                                            <img src="{{ asset('storage/' . $fotoEvent->foto_path) }}" class="rounded"
                                                width="100">
                                            <div class="form-check">
                                                <input type="checkbox" name="hapus_foto[]" value="{{ $fotoEvent->id }}"
                                                    class="form-check-input" id="hapus_foto_{{ $fotoEvent->id }}">
                                                <label class="form-check-label" for="hapus_foto_{{ $fotoEvent->id }}">
                                                    <small>Hapus</small>
                                                </label>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted">Belum ada foto</p>
                                    @endforelse
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Tambah Foto Baru (opsional)</label>

                                <button type="button" class="btn btn-info btn-sm mb-2 btn-add-foto-edit"
                                    data-id="{{ $event->id }}">
                                    + Tambah Foto
                                </button>

                                <div id="wrapper-foto-edit-{{ $event->id }}"></div>

                                <small class="text-muted d-block">Upload foto baru jika diperlukan</small>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-warning">Update</button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

        {{-- HAPUS --}}
        <div class="modal fade" id="modalHapus{{ $event->id }}" tabindex="-1">
            <div class="modal-dialog">

                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus event
                        <b>{{ $event->nama_event }}</b>?
                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>

                        <form action="{{ route('event.destroy', $event->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    @endforeach

    {{-- ======================================================
   =============== SCRIPT HANDLER =================
   ====================================================== --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.addEventListener("click", function(e) {

                // === TAMBAH ARTIS (TAMBAH) ===
                if (e.target.classList.contains("btn-add-artis")) {
                    e.preventDefault();
                    let wrapper = document.getElementById("wrapper-artis");

                    wrapper.insertAdjacentHTML("beforeend", `
                <div class="input-group mb-2">
                    <input type="text" name="nama_artis[]" class="form-control" placeholder="Nama artis">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger btn-remove-artis">X</button>
                    </div>
                </div>
            `);
                }

                // === TAMBAH ARTIS (EDIT) ===
                if (e.target.classList.contains("btn-add-artis-edit")) {
                    e.preventDefault();
                    let id = e.target.getAttribute("data-id");
                    let wrapper = document.getElementById(`wrapper-artis-edit-${id}`);

                    wrapper.insertAdjacentHTML("beforeend", `
                <div class="input-group mb-2">
                    <input type="text" name="nama_artis[]" class="form-control" placeholder="Nama artis">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger btn-remove-artis">X</button>
                    </div>
                </div>
            `);
                }

                // === HAPUS INPUT ARTIS ===
                if (e.target.classList.contains("btn-remove-artis")) {
                    e.preventDefault();
                    e.target.closest(".input-group").remove();
                }

                // === TAMBAH FOTO (TAMBAH) ===
                if (e.target.classList.contains("btn-add-foto")) {
                    e.preventDefault();
                    let wrapper = document.getElementById("wrapper-foto");

                    wrapper.insertAdjacentHTML("beforeend", `
                <div class="input-group mb-2">
                    <input type="file" name="foto_event[]" class="form-control" accept="image/*">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger btn-remove-foto">X</button>
                    </div>
                </div>
            `);
                }

                // === TAMBAH FOTO (EDIT) ===
                if (e.target.classList.contains("btn-add-foto-edit")) {
                    e.preventDefault();
                    let id = e.target.getAttribute("data-id");
                    let wrapper = document.getElementById(`wrapper-foto-edit-${id}`);

                    wrapper.insertAdjacentHTML("beforeend", `
                <div class="input-group mb-2">
                    <input type="file" name="foto_event_baru[]" class="form-control" accept="image/*">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger btn-remove-foto">X</button>
                    </div>
                </div>
            `);
                }

                // === HAPUS INPUT FOTO ===
                if (e.target.classList.contains("btn-remove-foto")) {
                    e.preventDefault();
                    e.target.closest(".input-group").remove();
                }

            });

        });
    </script>

@endsection
