<div class="sidebar">

    @if (auth()->check())
        <h5 class="text-center py-3 border-bottom">Dashboard</h5>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('pesanan.index') }}" class="{{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
            Pesanan
        </a>

        {{-- Admin dan owner --}}
        <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">
            Manajemen Menu
        </a>

        <a href="{{ route('promo.admin.index') }}" class="{{ request()->routeIs('promo.*') ? 'active' : '' }}">
            Manajemen Promo
        </a>


        <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
            Manajemen User
        </a>
        
        <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
            Manajemen User
        </a>


        <a href="{{ route('logout') }}" class="text-danger mt-auto d-block px-3 py-3">
            Logout
        </a>
    @endif

</div>
