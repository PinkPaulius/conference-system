@extends('layouts.app')

@section('content')
    <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center">
            <h2>{{ __('messages.conferences.list') }}</h2>
            <a class="btn btn-success" href="{{ route('admin.conferences.create') }}">
                {{ __('messages.conferences.create') }}
            </a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger mt-2">{{ session('error') }}</div>
        @endif

        <table class="table table-striped mt-3">
            <thead>
            <tr>
                <th>#</th>
                <th>{{ __('messages.conferences.name') }}</th>
                <th>{{ __('messages.conferences.date') }}</th>
                <th>{{ __('messages.conferences.time') }}</th>
                <th>{{ __('messages.conferences.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as $c)
                <tr>
                    <td>{{ $c['id'] }}</td>
                    <td>{{ $c['title'] }}</td>
                    <td>{{ $c['date'] }}</td>
                    <td>{{ $c['time'] }}</td>
                    <td class="d-flex gap-2">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.conferences.edit', $c['id']) }}">
                            {{ __('messages.conferences.edit_action') }}
                        </a>

                        <form method="post" action="{{ route('admin.conferences.destroy', $c['id']) }}"
                              data-delete="true"
                              data-title="Ar tikrai trinti?"
                              data-text="{{ $c['title'] }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                {{ __('messages.conferences.delete') }}
                            </button>
                        </form>

                        <a class="btn btn-sm btn-outline-secondary"
                           href="{{ route('employee.conferences.show', $c['id']) }}">
                            {{ __('messages.conferences.show') }}
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <a href="{{ route('admin.home') }}" class="btn btn-link">{{ __('messages.buttons.back') }}</a>
    </div>
@endsection
