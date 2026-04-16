<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Promo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded shadow" style="max-width: 600px;">
        <h4>Edit Promo</h4>
        <hr>
        <form action="{{ route('promo.admin.update', $promo->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama Promo</label>
                <input type="text" name="nama_promo" class="form-control" value="{{ $promo->nama_promo }}" required>
            </div>
            <div class="mb-3">
                <label>Kode Promo</label>
                <input type="text" name="kode_promo" class="form-control" value="{{ $promo->kode_promo }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Besar Diskon (%)</label>
                    <input type="number" name="diskon_persen" class="form-control" value="{{ $promo->diskon_persen }}" min="1" max="100" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Berakhir</label>
                    <input type="date" name="tanggal_berakhir" class="form-control" value="{{ $promo->tanggal_berakhir }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="aktif" {{ $promo->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak aktif" {{ $promo->status == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Promo</button>
            <a href="{{ route('promo.admin.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>