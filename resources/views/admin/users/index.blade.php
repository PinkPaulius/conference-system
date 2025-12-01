@extends('layouts.app')

@section('content')
    <div class="glass-card">
    <h2>{{ __('messages.users.title') }}</h2>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>{{ __('messages.users.first_name') }}</th>
            <th>{{ __('messages.users.last_name') }}</th>
            <th>{{ __('messages.users.email') }}</th>
            <th>{{ __('messages.users.actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($items as $u)
            <tr>
                <td>{{ $u['id'] }}</td>
                <td>{{ $u['first_name'] }}</td>
                <td>{{ $u['last_name'] }}</td>
                <td>{{ $u['email'] }}</td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $u['id']) }}">
                        {{ __('messages.buttons.edit') }}
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.home') }}" class="btn btn-link">{{ __('messages.buttons.back') }}</a>
    </div>
@endsection
