<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded shadow" style="max-width: 600px;">
        <h4>Edit Menu</h4>
        <hr>
        <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control" value="{{ $menu->nama_menu }}" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Snack" {{ $menu->kategori == 'Snack' ? 'selected' : '' }}>Snack</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ $menu->harga }}" required>
            </div>

            <div class="mb-3">
                <label>Status Ketersediaan</label>
                <select name="is_available" class="form-select">
                    <option value="1" {{ $menu->is_available ? 'selected' : '' }}>Tersedia</option>
                    <option value="0" {{ !$menu->is_available ? 'selected' : '' }}>Habis</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ $menu->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label>Foto Menu Saat Ini</label><br>
                <img src="{{ asset('storage/' . $menu->foto) }}" width="120" class="img-thumbnail mb-2">
            </div>

            <div class="mb-3">
                <label>Ganti Foto (Opsional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
