<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">

        <a class="navbar-brand" href="{{ route('homepage') }}">The Aulab Post</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item mx-3">
                    <a class="nav-link nav-center-link{{ request()->routeIs('homepage') ? ' active' : '' }}"
                       href="{{ route('homepage') }}">Home
                    </a>
                </li>

                <li class="nav-item mx-3">
                    <a class="nav-link nav-center-link{{ request()->routeIs('articles.index') ? ' active' : '' }}"
                       href="{{ route('articles.index') }}">Articoli
                    </a>
                </li>

                @auth
                    @if (Auth::user()->is_writer || Auth::user()->is_admin)
                        <li class="nav-item mx-3">
                            <a class="nav-link nav-center-link{{ request()->routeIs('articles.create') ? ' active' : '' }}"
                               href="{{ route('articles.create') }}">Scrivi
                            </a>
                        </li>
                    @endif

                    @if (Auth::user()->is_admin)
                        <li class="nav-item mx-3">
                            <a class="nav-link nav-center-link{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}"
                               href="{{ route('admin.dashboard') }}">Admin
                            </a>
                        </li>
                    @endif
                @endauth

                @unless (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_revisor || Auth::user()->is_writer))
                    <li class="nav-item mx-3">
                        <a class="nav-link nav-center-link{{ request()->routeIs('careers') ? ' active' : '' }}"
                           href="{{ route('careers') }}">Lavora con noi
                        </a>
                    </li>
                @endunless
            </ul>

            <div class="d-flex align-items-center gap-3">

                @guest

                    <a href="{{ route('login') }}" class="nav-link nav-login-link">Accedi</a>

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
    </div>
</nav>
