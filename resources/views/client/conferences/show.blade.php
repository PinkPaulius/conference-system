@extends('layouts.app')

@section('content')
    <div class="glass-card">
    <h2>{{ $conf['title'] }}</h2>
    <p class="text-muted">{{ $conf['date'] }} {{ $conf['time'] }} | {{ $conf['address'] }}</p>
    <p>{{ $conf['description'] }}</p>
    <p><strong>{{ __('messages.conferences.speakers') }}:</strong> {{ $conf['speakers'] }}</p>

    <form method="post" action="{{ route('client.conferences.register', $conf['id']) }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-success">{{ __('messages.conferences.register') }}</button>
        <a href="{{ route('client.conferences.index') }}" class="btn btn-link">{{ __('messages.buttons.back') }}</a>
    </form>
    </div>
@endsection
