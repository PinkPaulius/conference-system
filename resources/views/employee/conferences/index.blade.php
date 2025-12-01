@extends('layouts.app')

@section('content')
    <div class="glass-card">
    <h2>{{ __('messages.conferences.list') }}</h2>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>{{ __('messages.conferences.name') }}</th>
            <th>{{ __('messages.conferences.date') }}</th>
            <th>{{ __('messages.conferences.time') }}</th>
            <th>{{ __('messages.conferences.actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($items as $c)
            <tr>
                <td>{{ $c['title'] }}</td>
                <td>{{ $c['date'] }}</td>
                <td>{{ $c['time'] }}</td>
                <td>
                    <a href="{{ route('employee.conferences.show', $c['id']) }}" class="btn btn-sm btn-outline-primary">
                        {{ __('messages.conferences.show') }}
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endsection
