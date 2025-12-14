@extends('layouts.app')

@section('content')
    <div class="glass-card">
        <h2>{{ $conf->title }}</h2>
        <p class="text-muted">{{ $conf->date->format('Y-m-d') }} {{ $conf->time }} | {{ $conf->address }}</p>
        <p>{{ $conf->description }}</p>
        <p><strong>{{ __('messages.conferences.speakers') }}:</strong> {{ $conf->speakers }}</p>

        @auth
            @if($conf->isUserRegistered(Auth::user()))
                <div class="alert alert-success mt-3">
                    ✓ {{ __('messages.conferences.already_registered') }}
                </div>
            @else
                <form method="post" action="{{ route('client.conferences.register', $conf->id) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-success">{{ __('messages.conferences.register') }}</button>
                </form>
            @endif
        @else
            <div class="alert alert-info mt-3">
                {{ __('messages.conferences.login_to_register') }}
            </div>
        @endauth

        <a href="{{ route('client.conferences.index') }}" class="btn btn-link mt-3">{{ __('messages.buttons.back') }}</a>
    </div>
@endsection
