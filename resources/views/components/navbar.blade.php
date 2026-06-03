<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('homepage') }}">
            <i class="bi bi-pencil-square me-2"></i>The Aulab Post
        </a>

        <div class="d-flex align-items-center gap-2 d-lg-none order-last">
            <button class="btn p-1 text-light" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch"
                    aria-label="Cerca">
                <i class="bi bi-search fs-5"></i>
            </button>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item mx-2 mx-lg-3">
                    <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('homepage') ? ' active' : '' }}"
                       href="{{ route('homepage') }}">Home</a>
                </li>

                <li class="nav-item mx-2 mx-lg-3">
                    <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('articles.index') ? ' active' : '' }}"
                       href="{{ route('articles.index') }}">Articoli</a>
                </li>

                @auth
                    @if (Auth::user()->is_writer || Auth::user()->is_admin)
                        <li class="nav-item mx-2 mx-lg-3">
                            <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('articles.create') ? ' active' : '' }}"
                               href="{{ route('articles.create') }}">Scrivi</a>
                        </li>
                    @endif

                    @if (Auth::user()->is_admin)
                        <li class="nav-item mx-2 mx-lg-3">
                            <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}"
                               href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                    @endif

                    @if (Auth::user()->is_revisor)
                        <li class="nav-item mx-2 mx-lg-3">
                            <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('revisor.dashboard') ? ' active' : '' }}"
                               href="{{ route('revisor.dashboard') }}">Dashboard</a>
                        </li>
                    @endif
                @endauth

                @unless (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_revisor || Auth::user()->is_writer))
                    <li class="nav-item mx-2 mx-lg-3">
                        <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('careers') ? ' active' : '' }}"
                           href="{{ route('careers') }}">Lavora con noi</a>
                    </li>
                @endunless
            </ul>

            <div class="d-flex align-items-center gap-2 gap-lg-3">

                <form action="{{ route('articles.search') }}" method="GET" class="d-none d-lg-block" role="search">
                    <div class="search-expand">
                        <i class="bi bi-search search-expand-icon"></i>
                        <input class="form-control search-expand-input" type="search" name="q"
                               placeholder="Cerca articoli..." aria-label="Cerca">
                    </div>
                </form>

                @guest

                    <a href="{{ route('login') }}" class="nav-link nav-login-link fw-semibold">Accedi</a>

                    <a href="{{ route('register') }}" class="btn btn-custom">Registrati</a>
                @endguest

                @auth

                    <span class="text-light fw-semibold py-2 text-nowrap">{{ Auth::user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-light btn-sm fw-semibold">Logout</button>
                    </form>
                @endauth
            </div>
        </div>

        <div class="collapse w-100 d-lg-none mt-2" id="mobileSearch">
            <form action="{{ route('articles.search') }}" method="GET" role="search">
                <div class="search-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input class="form-control nav-search-input w-100" type="search" name="q"
                           placeholder="Cerca articoli..." aria-label="Cerca">
                </div>
            </form>
        </div>
    </div>
</nav>
