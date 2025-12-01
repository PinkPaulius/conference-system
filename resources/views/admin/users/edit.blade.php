@extends('layouts.app')

@section('content')
    <div class="glass-card">
    <h2>{{ __('messages.users.edit') }}: {{ $user['first_name'] }} {{ $user['last_name'] }}</h2>

    <form method="post" action="{{ route('admin.users.update', $user['id']) }}" class="mt-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">{{ __('messages.users.first_name') }}</label>
            <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                   name="first_name" value="{{ old('first_name', $user['first_name']) }}" required>
            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('messages.users.last_name') }}</label>
            <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                   name="last_name" value="{{ old('last_name', $user['last_name']) }}" required>
            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('messages.users.email') }}</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email', $user['email']) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">{{ __('messages.buttons.save') }}</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-link">{{ __('messages.buttons.back') }}</a>
    </form>
    </div>
@endsection
