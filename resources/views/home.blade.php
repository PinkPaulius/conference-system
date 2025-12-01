@extends('layouts.app')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container py-5">
            <h1 class="display-5 fw-bold">{{ __('messages.app.title') }}</h1>
            <p class="col-md-8 fs-5">
                {{ __('messages.app.student_info', ['name' => $studentName, 'group' => $studentGroup]) }}
            </p>
            <hr>
            <div class="d-flex gap-2">
                <a class="btn btn-primary" href="{{ route('client.conferences.index') }}">
                    {{ __('messages.nav.client') }}
                </a>
                <a class="btn btn-secondary" href="{{ route('employee.conferences.index') }}">
                    {{ __('messages.nav.employee') }}
                </a>
                <a class="btn btn-dark" href="{{ route('admin.home') }}">
                    {{ __('messages.nav.admin') }}
                </a>
            </div>
        </div>
    </div>
@endsection
