@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<div class="card bg-pattern">
    <div class="card-body p-4">
        <div class="text-center w-75 m-auto">
            <div class="auth-logo">
                <a href="{{ route('login') }}" class="logo logo-dark text-center">
                    <span class="logo-lg"><img src="{{ asset('ubold/assets/images/logo-dark.png') }}" alt="" height="22"></span>
                </a>
                <a href="{{ route('login') }}" class="logo logo-light text-center">
                    <span class="logo-lg"><img src="{{ asset('ubold/assets/images/logo-light.png') }}" alt="" height="22"></span>
                </a>
            </div>
            <p class="text-muted mb-4 mt-3">Masuk untuk mengelola pencatatan keuangan.</p>
        </div>

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

        <form method="POST" action="{{ route('login.login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
            </div>
            <div class="text-center d-grid">
                <button class="btn btn-primary" type="submit">Masuk</button>
            </div>
        </form>
    </div>
</div>
@endsection
