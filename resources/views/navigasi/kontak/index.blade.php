<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak - Café Laksamana Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.navbar')

<div class="container py-5">
    <h2 class="text-center mb-4">Hubungi Kami</h2>
    <p class="text-center">Kami senang mendengar dari Anda!</p>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Pesan</label>
                    <textarea class="form-control" rows="4"></textarea>
                </div>
                <button class="btn btn-primary w-100">Kirim</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
