<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Assignment Tracker</title>

    <!-- Icons (Phosphor Icons for clean look) -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    @if (!Request::is('login') && !Request::is('register'))
        <nav class="navbar">
            <div class="container nav-container">
                <a href="{{ url('/') }}" class="nav-brand">
                    <div class="nav-brand-icon">
                        <i class="ph ph-book-open"></i>
                    </div>
                    <span>Assignment Tracker</span>
                </a>

                <div class="nav-user">
                    @auth
                        <span class="user-status">
                            <i class="ph ph-circle" style="color: #2ED573; font-weight: fill; font-size: 10px;"></i>
                            Logged in as: <strong>{{ Auth::user()->email }}</strong>
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="ph ph-sign-out"></i> Logout
                            </button>
                        </form>
                    @else
                        <!-- Demo Purposes Only -->
                        <a href="{{ route('login') }}" class="btn-logout" style="text-decoration: none;">
                            <i class="ph ph-sign-out"></i> Log Out
                        </a>
                    @endauth
                </div>
            </div>
        </nav>
    @endif

    <main class="container">
        @yield('content')
    </main>

    @if (Request::is('login') || Request::is('register'))
        <div style="text-align: center; margin-top: 32px; color: #aaa; font-size: 0.85rem;">
            Demo mode: Any username and password will work
        </div>
    @endif
</body>

</html>