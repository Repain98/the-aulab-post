<nav class="navbar navbar-expand-lg custom-navbar position-relative">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('homepage') }}">
            <i class="bi bi-pencil-square me-2"></i>The Aulab Post
        </a>

        <button class="navbar-toggler d-lg-none ms-auto" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- DESKTOP (>= lg) -->
            <ul class="navbar-nav d-none d-lg-flex position-absolute start-50 top-50 translate-middle">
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

            <div class="d-none d-lg-flex align-items-center gap-2 gap-lg-3 ms-auto">
                <form action="{{ route('articles.search') }}" method="GET" class="d-none d-lg-block me-lg-4" role="search">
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
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-light btn-sm fw-semibold">Logout</button>
                    </form>
                @endauth
            </div>

            <!-- MOBILE (< lg) -->
            <div class="d-lg-none">
                <div class="d-flex align-items-start">
                    <ul class="navbar-nav flex-grow-1">
                        <li class="nav-item mx-2">
                            <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('homepage') ? ' active' : '' }}"
                               href="{{ route('homepage') }}">Home</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('articles.index') ? ' active' : '' }}"
                               href="{{ route('articles.index') }}">Articoli</a>
                        </li>
                        @auth
                            @if (Auth::user()->is_writer || Auth::user()->is_admin)
                                <li class="nav-item mx-2">
                                    <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('articles.create') ? ' active' : '' }}"
                                       href="{{ route('articles.create') }}">Scrivi</a>
                                </li>
                            @endif
                            @if (Auth::user()->is_admin)
                                <li class="nav-item mx-2">
                                    <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}"
                                       href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                            @endif
                            @if (Auth::user()->is_revisor)
                                <li class="nav-item mx-2">
                                    <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('revisor.dashboard') ? ' active' : '' }}"
                                       href="{{ route('revisor.dashboard') }}">Dashboard</a>
                                </li>
                            @endif
                        @endauth
                        @unless (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_revisor || Auth::user()->is_writer))
                            <li class="nav-item mx-2">
                                <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs('careers') ? ' active' : '' }}"
                                   href="{{ route('careers') }}">Lavora con noi</a>
                            </li>
                        @endunless
                    </ul>

                    <div class="d-flex flex-column align-items-end flex-shrink-0 ms-3" style="flex: 0 0 45%;">
                        <form action="{{ route('articles.search') }}" method="GET" class="search-wrapper mt-3 w-75">
                            <i class="bi bi-search search-icon"></i>
                            <input class="form-control nav-search-input" type="search" name="q"
                                   placeholder="Cerca articoli..." aria-label="Cerca">
                        </form>

                        @guest
                            <div class="d-flex flex-row align-items-center" style="width:75%;margin-top:1rem;font-size:0.95rem;">
                                <a href="{{ route('login') }}" class="nav-link nav-login-link fw-semibold py-1">Accedi</a>
                                <a href="{{ route('register') }}" class="btn btn-custom ms-auto" style="padding:0.5rem 0.75rem;">Registrati</a>
                            </div>
                        @endguest
                        @auth
                            <div class="d-flex flex-row align-items-center" style="width:75%;margin-top:1rem;font-size:0.95rem;">
                                <span class="nav-link nav-login-link fw-semibold text-truncate py-1" style="min-width:0;">{{ Auth::user()->name }}</span>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline ms-auto flex-shrink-0">
                                    @csrf
                                    <button class="btn btn-outline-light fw-semibold" style="padding:0.47rem 0.75rem;">Logout</button>
                                </form>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
