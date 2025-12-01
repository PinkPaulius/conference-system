@extends('layouts.app')

@section('content')
    <div class="hero-section">
        <h1 class="display-4 fw-bold mb-3">{{ __('messages.app.title') }}</h1>
        <p class="fs-5 mb-4">
            {{ __('messages.app.student_info', ['name' => $studentName, 'group' => $studentGroup]) }}
        </p>
        <hr>
        <div class="d-flex gap-3 flex-wrap">
            <a class="btn btn-primary btn-lg" href="{{ route('client.conferences.index') }}">
                {{ __('messages.nav.client') }}
            </a>
            <a class="btn btn-secondary btn-lg" href="{{ route('employee.conferences.index') }}">
                {{ __('messages.nav.employee') }}
            </a>
            <a class="btn btn-dark btn-lg" href="{{ route('admin.home') }}">
                {{ __('messages.nav.admin') }}
            </a>
        </div>
    </div>
@endsection
