@php
    $links = [
        ['route' => 'homepage', 'label' => 'Home', 'show' => 'always'],
        ['route' => 'articles.index', 'label' => 'Articoli', 'show' => 'always'],
        ['route' => 'articles.create', 'label' => 'Scrivi', 'show' => 'auth_writer_admin'],
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'show' => 'auth_admin'],
        ['route' => 'revisor.dashboard', 'label' => 'Dashboard', 'show' => 'auth_revisor'],
        ['route' => 'careers', 'label' => 'Lavora con noi', 'show' => 'guest_norole'],
        ['route' => 'writer.dashboard', 'label' => 'Dashboard', 'show' => 'auth_writer'],
    ];
@endphp

@foreach($links as $link)
    @php
        $show = match ($link['show']) {
            'always' => true,
            'auth_writer_admin' => Auth::check() && (Auth::user()->is_writer || Auth::user()->is_admin),
            'auth_admin' => Auth::check() && Auth::user()->is_admin,
            'auth_revisor' => Auth::check() && Auth::user()->is_revisor,
            'auth_writer' => Auth::check() && Auth::user()->is_writer,
            'guest_norole' => !(Auth::check() && (Auth::user()->is_admin || Auth::user()->is_revisor || Auth::user()->is_writer)),
            default => false,
        };
    @endphp

    @if($show)
        <li class="nav-item {{ $itemClass }}">
            <a class="nav-link nav-center-link fw-semibold{{ request()->routeIs($link['route']) ? ' active' : '' }}"
               href="{{ route($link['route']) }}">{{ $link['label'] }}
            </a>
        </li>
    @endif
@endforeach
