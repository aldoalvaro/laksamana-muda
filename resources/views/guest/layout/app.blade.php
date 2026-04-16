<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Laksamana Muda Coffee & Live Space - Tempat nongkrong terbaik dengan suasana nyaman" />
    <meta name="author" content="Laksamana Muda" />

   <title>@yield('title', 'Laksamana Muda Coffee & Live Space')</title>

    {{-- Favicon dari logo setting --}}
    @if(!empty($site_logo))
        <link rel="icon" type="image/png" href="{{ asset($site_logo) }}" />
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />
    @endif

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i" rel="stylesheet" />

    <!-- Core Theme CSS -->
    <link href="{{ asset('guest/css/styles.css') }}" rel="stylesheet" />

    @stack('styles')
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark py-lg-4" id="mainNav">
        <div class="container">

            <!-- Logo -->
            @if($site_logo)
                <a class="navbar-brand d-flex align-items-center me-4" href="{{ url('/') }}">
                    <img src="{{ asset($site_logo) }}" alt="Logo" height="50" class="me-2">
                </a>
            @endif

            <a class="navbar-brand text-uppercase fw-bold d-lg-none" href="{{ url('/') }}">
                Laksamana Muda
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item px-lg-4">
                        <a class="nav-link text-uppercase" href="{{ route('beranda') }}">Beranda</a>
                    </li>
                    <li class="nav-item px-lg-4">
                        <a class="nav-link text-uppercase" href="{{ route('guest.menu') }}">Menu</a>
                    </li>
                    <li class="nav-item px-lg-4">
                        <a class="nav-link text-uppercase" href="{{ route('promos.index') }}">Promo</a>
                    </li>
                    <li class="nav-item px-lg-4">
                        <a class="nav-link text-uppercase" href="{{ route('guest.event') }}">Event</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <!-- Header -->
    <header>
        <h1 class="site-heading text-center text-faded d-none d-lg-block">
            <span class="site-heading-upper text-primary mb-3">Coffee & Live Music Space</span>
            <span class="site-heading-lower">Laksamana Muda</span>
        </h1>
    </header>

    <!-- Main Content -->
    <main>
        @yield('guest')
    </main>

    <!-- Footer -->
    <footer class="footer text-faded text-center py-5">
        <div class="container">
            <p class="m-0 small">
                Copyright &copy;
                Laksamana Muda Coffee & Live Space {{ date('Y') }}
            </p>

            <p class="m-0 small mt-2">
                <a href="#" class="text-decoration-none text-faded">Instagram</a> |
                <a href="#" class="text-decoration-none text-faded">Facebook</a> |
                <a href="#" class="text-decoration-none text-faded">WhatsApp</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core JS -->
    <script src="{{ asset('guest/js/scripts.js') }}"></script>

    <!-- Smooth Scroll + Active Menu -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 100;
                    window.scrollTo({
                        top: target.offsetTop - offset,
                        behavior: 'smooth'
                    });
                }
            });
        });

        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            let current = '';

            sections.forEach(section => {
                if (pageYOffset >= (section.offsetTop - 150)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>

    @stack('scripts')

</body>
</html>
