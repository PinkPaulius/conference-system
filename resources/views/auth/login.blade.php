@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="glass-card">
                <h2 class="text-center mb-4">{{ __('messages.auth.login') }}</h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.auth.email') }}</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required autofocus>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.auth.password') }}</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               required>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            {{ __('messages.auth.login_button') }}
                        </button>
                        <a href="{{ route('register') }}" class="btn btn-link">
                            {{ __('messages.auth.no_account') }}
                        </a>
                    </div>
                </form>

                <hr class="my-4">
                <div class="text-center text-muted">
                    <small>{{ __('messages.auth.test_accounts') }}</small><br>
                    <small>Admin: admin@test.com / password</small><br>
                    <small>Employee: employee@test.com / password</small><br>
                    <small>Client: client@test.com / password</small>
                </div>
            </div>
        </div>
    </div>
@endsection
