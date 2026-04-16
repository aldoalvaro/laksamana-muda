@extends('admin.layout.app')

@section('konten')
    <h1 class="h3 mb-2 text-gray-800">Manajemen User</h1>
    <p class="mb-4">Halaman ini menampilkan data user dan memungkinkan tambah, edit, dan hapus user.</p>

    <!-- CARD -->
    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>

            <!-- Button trigger modal -->
            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                + Tambah User
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $i => $u)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ ucfirst($u->role) }}</td>
                                <td class="text-center">
                                    <!-- Edit -->
                                    <button class="btn btn-warning btn-sm" data-toggle="modal"
                                        data-target="#modalEdit{{ $u->id }}">
                                        Edit
                                    </button>

                                    <!-- Hapus -->
                                    <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#modalHapus{{ $u->id }}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>

                            <!-- ============================= -->
                            <!-- ========== MODAL EDIT ======== -->
                            <!-- ============================= -->
                            <div class="modal fade" id="modalEdit{{ $u->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('user.update', $u->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Nama</label>
                                                    <input type="text" name="name" class="form-control"
                                                        value="{{ $u->name }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Email</label>
                                                    <input type="email" name="email" class="form-control"
                                                        value="{{ $u->email }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Role</label>
                                                    <select name="role" class="form-control">
                                                        <option value="admin" {{ $u->role == 'admin' ? 'selected' : '' }}>Admin
                                                        </option>
                                                        <option value="owner" {{ $u->role == 'owner' ? 'selected' : '' }}>Owner
                                                        </option>
                                                        <option value="user" {{ $u->role == 'user' ? 'selected' : '' }}>
                                                            User</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Password (kosongkan jika tidak ubah)</label>
                                                    <input type="password" name="password" class="form-control">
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

                            <!-- ============================= -->
                            <!-- ========= MODAL HAPUS ======= -->
                            <!-- ============================= -->
                            <div class="modal fade" id="modalHapus{{ $u->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('user.destroy', $u->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus User</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <p>Apakah yakin ingin menghapus user <b>{{ $u->name }}</b>?</p>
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


    <!-- ================================== -->
    <!-- ========= MODAL TAMBAH ============ -->
    <!-- ================================== -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah User</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control" required>
                                <option value="admin">Admin</option>
                                <option value="owner">Owner</option>
                                <option value="user">User</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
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
