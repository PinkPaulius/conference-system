@extends('layouts.app')

@section('content')
    <div class="glass-card">
    <h2>{{ __('messages.admin.home_title') }}</h2>
    <div class="list-group">
        <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action">
            {{ __('messages.admin.manage_users') }}
        </a>
        <a href="{{ route('admin.conferences.index') }}" class="list-group-item list-group-item-action">
            {{ __('messages.admin.manage_conferences') }}
        </a>
    </div>
    </div>
@endsection
