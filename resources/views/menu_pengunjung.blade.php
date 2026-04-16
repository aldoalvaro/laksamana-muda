<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Laksamana Muda Cafe</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f9f9f9;
            color: #333;
            transition: 0.3s;
        }

        /* NAVBAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .nav-left {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
        }

        .nav-center {
            display: flex;
            gap: 25px;
            list-style: none;
            justify-content: center;
            flex: 1;
        }

        .nav-center a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: 0.2s;
        }

        .nav-center a:hover {
            color: #e67e22;
        }

        .nav-right {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        #darkModeToggle {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            background: #e67e22;
            color: white;
            transition: 0.3s;
        }

        #darkModeToggle:hover {
            background: #cf711c;
        }

        .login-btn {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .login-btn:hover {
            color: #e67e22;
        }

        /* HERO */
        .hero {
            background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836') center/cover no-repeat;
            padding: 100px 20px;
            text-align: center;
            color: white;
            position: relative;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            transition: 0.3s;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        /* CONTAINER */
        .container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        h3 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        /* KATEGORI FILTER */
        .category-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .category-filter button {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: #e67e22;
            color: white;
            font-weight: 500;
            transition: 0.3s;
        }

        .category-filter button:hover {
            background: #cf711c;
        }

        .category-filter button.active {
            background: #cf711c;
        }

        /* GRID MENU */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .card-image {
            height: 180px;
            background-size: cover;
            background-position: center;
        }

        .card-body {
            padding: 20px;
        }

        .card-body h4 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .card-body p {
            margin-bottom: 12px;
            font-weight: 600;
        }

        /* FOOTER */
        footer {
            background: #2c3e50;
            color: white;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            transition: 0.3s;
        }

        /* DARK MODE */
        body.dark-mode {
            background: #121212;
            color: #e0e0e0;
        }

        body.dark-mode nav {
            background: #1e1e1e;
        }

        body.dark-mode .nav-left {
            color: #ffffff;
            /* Logo jadi putih */
        }

        body.dark-mode nav a {
            color: #e0e0e0;
        }

        body.dark-mode nav a:hover {
            color: #ff9800;
        }

        body.dark-mode .hero::after {
            background: rgba(0, 0, 0, 0.65);
        }

        body.dark-mode .card {
            background: #1e1e1e;
            color: #e0e0e0;
        }

        body.dark-mode footer {
            background: #1b1b1b;
            color: #e0e0e0;
        }

        body.dark-mode .container h3 {
            color: #ffffff;
            /* Section title jadi putih */
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="nav-left logo">Laksamana Muda</div>
        <ul class="nav-center">
            <li><a href="{{ route('beranda') }}">Home</a></li>
            <li><a href="{{ route('menu.pengunjung') }}">Menu</a></li>
            <li><a href="{{ route('promo.pengunjung') }}">Promo</a></li>
            <li><a href="#">Event</a></li>
            <li><a href="#">Galeri</a></li>
            <li><a href="#">Tentang Kami</a></li>
            <li><a href="#">Kontak</a></li>
        </ul>
        <div class="nav-right">
            <button id="darkModeToggle">🌙</button>
            <a href="{{ route('login') }}" class="login-btn">Login</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Menu Kami</h1>
            <p>Pilih menu favoritmu dari kategori Minuman, Makanan, atau Snack</p>
        </div>
    </section>

    <!-- KATEGORI FILTER -->
    <div class="container">
        <div class="category-filter">
            <button class="active" data-category="all">Semua</button>
            <button data-category="Minuman">Minuman</button>
            <button data-category="Makanan">Makanan</button>
            <button data-category="Snack">Snack</button>
        </div>

        <!-- GRID MENU -->
        <div class="grid">
            @foreach ($menu as $item)
            <div class="card" data-category="{{ $item->kategori }}">
                <div class="card-image" style="background-image:url('{{ asset('storage/' . $item->foto) }}');"></div>
                <div class="card-body">
                    <h4>{{ $item->nama_menu }}</h4>
                    <p>Rp {{ number_format($item->harga,0,',','.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div>
            <strong>Alamat Kafe</strong><br>
            Jl. Soekarno - Hatta No.39, Labuh Baru Tim.
        </div>
        <div>
            <strong>Kontak</strong><br>
            0821-1234-6547
        </div>
        <div>
            <strong>Jam Buka</strong><br>
            Setiap hari: 08:00 - 23:00
        </div>
        <div>
            <strong>Sosial Media</strong><br>
            Instagram | TikTok | Facebook
        </div>
    </footer>

    <!-- DARK MODE & FILTER JS -->
    <script>
        // Dark Mode Persistent
        const toggleButton = document.getElementById('darkModeToggle');

        // Cek localStorage saat halaman dimuat
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            toggleButton.textContent = '☀️';
        } else {
            document.body.classList.remove('dark-mode');
            toggleButton.textContent = '🌙';
        }

        // Toggle dark mode saat tombol diklik
        toggleButton.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');

            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('darkMode', 'enabled');
                toggleButton.textContent = '☀️';
            } else {
                localStorage.setItem('darkMode', 'disabled');
                toggleButton.textContent = '🌙';
            }
        });

        // Filter Kategori
        const filterButtons = document.querySelectorAll('.category-filter button');
        const cards = document.querySelectorAll('.grid .card');

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const category = btn.getAttribute('data-category');
                cards.forEach(card => {
                    if (category === 'all' || card.getAttribute('data-category') === category) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>

</body>

</html>
