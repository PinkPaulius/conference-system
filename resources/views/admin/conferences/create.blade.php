@extends('layouts.app')

@section('content')
    <div class="glass-card">
    <h2>{{ __('messages.conferences.create') }}</h2>

    <form method="post" action="{{ route('admin.conferences.store') }}">
        @csrf
        @include('admin.conferences._form', ['conference' => $conference])
        <button type="submit" class="btn btn-primary">{{ __('messages.conferences.create_action') }}</button>
        <a href="{{ route('admin.conferences.index') }}" class="btn btn-link">{{ __('messages.buttons.back') }}</a>
    </form>
    </div>
@endsection
