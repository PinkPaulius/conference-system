<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.app.title') }}</title>
    @if(session('status'))
        <meta name="flash-message" content="{{ session('status') }}">
    @endif
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">{{ __('messages.app.title') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="navbarMain" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">{{ __('messages.nav.home') }}</a>
                </li>
                @auth
                    @if(Auth::user()->isClient() || Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('client.conferences.index') }}">{{ __('messages.nav.client') }}</a>
                        </li>
                    @endif
                    @if(Auth::user()->isEmployee() || Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('employee.conferences.index') }}">{{ __('messages.nav.employee') }}</a>
                        </li>
                    @endif
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.home') }}">{{ __('messages.nav.admin') }}</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('client.conferences.index') }}">{{ __('messages.nav.client') }}</a>
                    </li>
                @endauth
            </ul>
            <div class="d-flex align-items-center text-white">
                <!-- Language Switcher -->
                <div class="btn-group me-3" role="group">
                    <a href="{{ route('lang.switch', 'lt') }}"
                       class="btn btn-sm {{ app()->getLocale() == 'lt' ? 'btn-light' : 'btn-outline-light' }}">
                        LT
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="btn btn-sm {{ app()->getLocale() == 'en' ? 'btn-light' : 'btn-outline-light' }}">
                        EN
                    </a>
                </div>

                @auth
                    <span class="me-2">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light">{{ __('messages.nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2">{{ __('messages.auth.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-light">{{ __('messages.auth.register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container mt-4">
    @yield('content')
</main>

<script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
