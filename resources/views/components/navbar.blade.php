<nav class="navbar navbar-expand-lg custom-navbar sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('homepage') }}">
            The Aulab Post
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto">

                    <li class="nav-item mx-4">
                    <a class="nav-link nav-center-link{{ request()->routeIs('homepage') ? ' active' : '' }}" href="{{ route('homepage') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item mx-4">
                    <a class="nav-link nav-center-link{{ request()->routeIs('articles.index') ? ' active' : '' }}" href="{{ route('articles.index') }}">
                        Articoli
                    </a>
                </li>

                @auth
                    <li class="nav-item mx-4">
                        <a class="nav-link nav-center-link{{ request()->routeIs('articles.create') ? ' active' : '' }}" href="{{ route('articles.create') }}">
                            Scrivi
                        </a>
                    </li>
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-3">

                @guest
                    <a href="{{ route('login') }}" class="nav-link text-light">
                        Accedi
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-custom">
                        Registrati
                    </a>
                @endguest

                @auth
                    <span class="text-light small">
                        {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>
