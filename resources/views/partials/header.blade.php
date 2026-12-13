<header>
    <div class="container bar">
        <a href="{{ route('home') }}" class="brand">Aku &amp; Kamu</a>

        <nav>
            <a href="{{ route('campaigns.index') }}" class="{{ request()->routeIs('campaigns.*') ? 'active' : '' }}">Campaign</a>
            <a href="{{ route('donations.index') }}" class="{{ request()->routeIs('donations.*') ? 'active' : '' }}">Daftar donasi</a>

            @auth
                @if (auth()->user()->canManage())
                    <a href="{{ route('manage.dashboard') }}" class="{{ request()->routeIs('manage.dashboard') ? 'active' : '' }}">Dashboard</a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('manage.campaigns.index') }}" class="{{ request()->routeIs('manage.campaigns.*') ? 'active' : '' }}">Kelola campaign</a>
                    @endif

                    <a href="{{ route('manage.donations.index') }}" class="{{ request()->routeIs('manage.donations.*') ? 'active' : '' }}">Kelola donasi</a>
                @endif
            @endauth
        </nav>

        @auth
            <span class="role-tag">{{ auth()->user()->role }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm">Keluar ({{ auth()->user()->name }})</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-light">Daftar</a>
        @endauth
    </div>
</header>
