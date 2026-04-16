<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <h4>Edit Pesanan</h4>
    <a href="{{ route('pesanan.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('pesanan.update', $pesanan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama_pesanan" class="form-label">Nama Pesanan</label>
            <input type="text" class="form-control" id="nama_pesanan" name="nama_pesanan" value="{{ $pesanan->nama_pesanan }}" required>
        </div>
        <div class="mb-3">
            <label for="jumlah_hari" class="form-label">Jumlah / Hari</label>
            <input type="number" class="form-control" id="jumlah_hari" name="jumlah_hari" value="{{ $pesanan->jumlah_hari }}" required>
        </div>
        <div class="mb-3">
            <label for="jumlah_minggu" class="form-label">Jumlah / Minggu</label>
            <input type="number" class="form-control" id="jumlah_minggu" name="jumlah_minggu" value="{{ $pesanan->jumlah_minggu }}" required>
        </div>
        <div class="mb-3">
            <label for="jumlah_bulan" class="form-label">Jumlah / Bulan</label>
            <input type="number" class="form-control" id="jumlah_bulan" name="jumlah_bulan" value="{{ $pesanan->jumlah_bulan }}" required>
        </div>
        <div class="mb-3">
            <label for="total_pendapatan" class="form-label">Total Pendapatan (Rp)</label>
            <input type="number" step="0.01" class="form-control" id="total_pendapatan" name="total_pendapatan" value="{{ $pesanan->total_pendapatan }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</body>
</html>