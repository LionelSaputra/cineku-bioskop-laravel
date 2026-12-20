<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'CineKu Bioskop'))</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">
    <div id="app" class="min-vh-100 d-flex flex-column">
        <nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('movies.index') }}">
                    <span class="badge bg-danger rounded-2 px-2 py-1">CINE</span>
                    <span>CineKu</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto ms-md-3 gap-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('movies.index') ? 'active fw-semibold' : '' }}"
                               href="{{ route('movies.index') }}">
                                Now Playing
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a id="detailDropdown"
                               class="nav-link dropdown-toggle {{ request()->routeIs('movies.show') ? 'active fw-semibold' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Detail
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0" aria-labelledby="detailDropdown">
                                @forelse (\App\Models\Movie::where('is_now_playing', true)->get() as $navMovie)
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center gap-3 {{ request()->route('movie')?->id === $navMovie->id ? 'active' : '' }}"
                                           href="{{ route('movies.show', $navMovie) }}">
                                            <span>{{ $navMovie->title }}</span>
                                            <small class="{{ request()->route('movie')?->id === $navMovie->id ? 'text-white-50' : 'text-muted' }}">{{ $navMovie->genre }}</small>
                                        </a>
                                    </li>
                                @empty
                                    <li><span class="dropdown-item text-muted">Belum ada film</span></li>
                                @endforelse
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active fw-semibold' : '' }}"
                               href="{{ route('tickets.index') }}">
                                My Ticket
                            </a>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto align-items-md-center gap-2">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="btn btn-outline-light btn-sm px-3" href="{{ route('login') }}">
                                        {{ __('Login') }}
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-danger btn-sm px-3" href="{{ route('register') }}">
                                        {{ __('Register') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-semibold text-white" href="#"
                                   role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('tickets.index') }}">
                                        My Ticket
                                    </a>
                                    @if (Route::has('verification.notice'))
                                        <a class="dropdown-item" href="{{ route('verification.notice') }}">
                                            Email Verification
                                        </a>
                                    @endif
                                    @if (Route::has('password.confirm'))
                                        <a class="dropdown-item" href="{{ route('password.confirm') }}">
                                            Confirm Password
                                        </a>
                                    @endif
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1 py-4">
            @yield('content')
        </main>

        <footer class="bg-dark text-secondary py-3 mt-auto">
            <div class="container text-center small">
                &copy; {{ date('Y') }} CineKu Bioskop &middot; Web Programming (Laravel + Bootstrap + MySQL)
            </div>
        </footer>
    </div>
</body>
</html>
