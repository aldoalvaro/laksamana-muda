<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <h4>History Pesanan</h4>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">← Kembali</a>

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
            <tr>
                <td>Kopi Hitam</td>
                <td>35</td>
                <td>210</td>
                <td>900</td>
                <td>Rp 9.000.000</td>
                <td>
                    <button class="btn btn-warning btn-sm">Edit</button>
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>

    <button class="btn btn-primary">Tambah Pesanan</button>
</body>
</html>
