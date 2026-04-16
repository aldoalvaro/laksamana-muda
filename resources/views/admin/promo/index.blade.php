@extends('admin.layout.app')

@section('konten')
    <h1 class="h3 mb-2 text-gray-800">Manajemen Promo</h1>
    <p class="mb-4">Halaman ini menampilkan data promo dan memungkinkan tambah, edit, dan hapus promo.</p>

    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Promo</h6>

            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                + Tambah Promo
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Promo</th>
                            <th>Kode Promo</th>
                            <th>Jenis Promo</th>
                            <th>Jumlah Promo</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($promo as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $p->nama_promo }}</td>
                                <td>{{ $p->kode_promo }}</td>
                                <td>{{ $p->jenis_promo }}</td>
                                <td>{{ $p->jumlah_promo }}</td>
                                <td>{{ $p->deskripsi }}</td>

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

                            <!-- ===================================================== -->
                            <!-- ======================= MODAL EDIT =================== -->
                            <!-- ===================================================== -->
                            <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('promo.update', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Promo</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="form-group">
                                                    <label>Nama Promo</label>
                                                    <input type="text" name="nama_promo" class="form-control"
                                                        value="{{ $p->nama_promo }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Kode Promo</label>
                                                    <input type="text" name="kode_promo" class="form-control"
                                                        value="{{ $p->kode_promo }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Jenis Promo</label>
                                                    <select name="jenis_promo" class="form-control" required>
                                                        <option value="percentage"
                                                            {{ $p->jenis_promo == 'percentage' ? 'selected' : '' }}>
                                                            Diskon (%)
                                                        </option>
                                                        <option value="fixed"
                                                            {{ $p->jenis_promo == 'fixed' ? 'selected' : '' }}>
                                                            Cashback
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Jumlah Promo</label>
                                                    <input type="number" name="jumlah_promo" class="form-control"
                                                        value="{{ $p->jumlah_promo }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control">{{ $p->deskripsi }}</textarea>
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

                            <!-- ===================================================== -->
                            <!-- ======================= MODAL HAPUS ================== -->
                            <!-- ===================================================== -->
                            <div class="modal fade" id="modalHapus{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('promo.destroy', $p->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Promo</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <p>Apakah yakin ingin menghapus promo <b>{{ $p->nama_promo }}</b>?</p>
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

    <!-- ===================================================== -->
    <!-- ======================= MODAL TAMBAH ================= -->
    <!-- ===================================================== -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('promo.store') }}" method="POST">
                @csrf

                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Promo</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama Promo</label>
                            <input type="text" name="nama_promo" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Kode Promo</label>
                            <input type="text" name="kode_promo" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Jenis Promo</label>
                            <select name="jenis_promo" class="form-control" required>
                                <option value="percentage">Diskon (%)</option>
                                <option value="fixed">Cashback</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Promo</label>
                            <input type="number" name="jumlah_promo" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"></textarea>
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

    <!-- ===================================================== -->
    <!-- ======================= SCRIPT ======================= -->
    <!-- ===================================================== -->
    <script>
        function updateJumlahInput(selectElement, jumlahInputId) {
            const input = document.getElementById(jumlahInputId);
            if (!input) return;

            if (selectElement.value === "Diskon") {
                input.placeholder = "Masukkan persen diskon (%)";
                input.value = "";
                input.disabled = false;
            } else if (selectElement.value === "Cashback") {
                input.placeholder = "Masukkan nominal cashback (Rp)";
                input.value = "";
                input.disabled = false;
            }
        }

        document.addEventListener("DOMContentLoaded", function() {

            // Untuk modal TAMBAH
            const jenisTambah = document.querySelector("#modalTambah select[name='jenis_promo']");
            const jumlahTambah = document.querySelector("#modalTambah input[name='jumlah_promo']");

            if (jenisTambah && jumlahTambah) {
                jumlahTambah.id = "jumlahTambah";
                jenisTambah.addEventListener("change", function() {
                    updateJumlahInput(this, "jumlahTambah");
                });
                updateJumlahInput(jenisTambah, "jumlahTambah");
            }

            // Untuk semua modal EDIT
            const editSelects = document.querySelectorAll("[id^='modalEdit'] select[name='jenis_promo']");
            editSelects.forEach(function(select) {

                const modal = select.closest(".modal");
                const jumlahInput = modal.querySelector("input[name='jumlah_promo']");

                const uniqueId = "jumlahEdit_" + Math.random().toString(36).substr(2, 10);
                jumlahInput.id = uniqueId;

                select.addEventListener("change", function() {
                    updateJumlahInput(this, uniqueId);
                });

                updateJumlahInput(select, uniqueId);
            });

        });
    </script>
@endsection
