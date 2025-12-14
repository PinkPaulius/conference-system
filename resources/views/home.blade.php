@extends('layouts.app')

@section('content')
    <div class="hero-section">
        <h1 class="display-4 fw-bold mb-3">{{ __('messages.app.title') }}</h1>
        <p class="fs-5 mb-4">
            {{ __('messages.app.student_info', ['name' => $studentName, 'group' => $studentGroup]) }}
        </p>
        <hr>
        <div class="d-flex gap-3 flex-wrap">
            @auth
                @if(Auth::user()->isAdmin())
                    <a class="btn btn-dark btn-lg" href="{{ route('admin.home') }}">
                        {{ __('messages.nav.admin') }}
                    </a>
                @elseif(Auth::user()->isEmployee())
                    <a class="btn btn-secondary btn-lg" href="{{ route('employee.conferences.index') }}">
                        {{ __('messages.nav.employee') }}
                    </a>
                @else
                    <a class="btn btn-primary btn-lg" href="{{ route('client.conferences.index') }}">
                        {{ __('messages.nav.client') }}
                    </a>
                @endif
            @else
                <a class="btn btn-primary btn-lg" href="{{ route('login') }}">
                    {{ __('messages.auth.login') }}
                </a>
                <a class="btn btn-light btn-lg" href="{{ route('register') }}">
                    {{ __('messages.auth.register') }}
                </a>
                <a class="btn btn-secondary btn-lg" href="{{ route('client.conferences.index') }}">
                    {{ __('messages.nav.client') }}
                </a>
            @endauth
        </div>
    </div>
@endsection
