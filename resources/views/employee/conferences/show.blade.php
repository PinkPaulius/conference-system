@extends('layouts.app')

@section('content')
    <div class="glass-card">
    <h2>{{ $conf['title'] }}</h2>
    <p class="text-muted">{{ $conf['date'] }} {{ $conf['time'] }} | {{ $conf['address'] }}</p>
    <p>{{ $conf['description'] }}</p>
    <p><strong>{{ __('messages.conferences.speakers') }}:</strong> {{ $conf['speakers'] }}</p>

    <hr>
    <h4>{{ __('messages.conferences.registered_clients') }}</h4>
    <ul>
        @forelse($registered as $u)
            <li>{{ $u['first_name'] }} {{ $u['last_name'] }} ({{ $u['email'] }})</li>
        @empty
            <li class="text-muted">{{ __('messages.conferences.no_registered') }}</li>
        @endforelse
    </ul>

        <a href="{{ route('employee.conferences.index') }}" class="btn btn-link">{{ __('messages.buttons.back') }}</a>
    </div>
@endsection
