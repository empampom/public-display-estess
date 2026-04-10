@extends('layouts.app')

@push('style')
    <style>
        body {
            background: linear-gradient(120deg, #2980b9 0%, #6dd5fa 100%);
        }
        .login-card {
            border-radius: 18px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
            background: #fff;
            padding: 2.5rem 2rem 2rem 2rem;
            margin-top: 30px;
        }
        .login-logo {
            width: 60px;
            height: 60px;
            margin-bottom: 10px;
        }
        .login-title {
            font-weight: 700;
            letter-spacing: 1px;
            color: #2980b9;
        }
        .form-control:focus {
            border-color: #2980b9;
            box-shadow: 0 0 0 2px #6dd5fa44;
        }
        .btn-login {
            background: linear-gradient(90deg, #2980b9 0%, #6dd5fa 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            letter-spacing: 1px;
            transition: background 0.3s;
        }
        .btn-login:hover {
            background: linear-gradient(90deg, #2573a6 0%, #4bbbe7 100%);
        }
        .login-link {
            color: #2980b9;
            text-decoration: none;
        }
        .login-link:hover {
            text-decoration: underline;
        }
    </style>
@endpush

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="login-card card border-0 shadow-lg" style="width: 370px;">
        <div class="text-center mb-3">
            <img src="{{ asset(env('URL_LOGO') ?? 'images/logo/favicon.png') }}" alt="Logo" class="login-logo rounded-circle shadow-sm">
            <h4 class="login-title mb-0">Login Konfigurasi</h4>
        </div>
        <div class="card-body p-0">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form method="POST" action="{{ route('login.konfigurasi') }}" autocomplete="off">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required autofocus placeholder="Masukkan username">
                </div>
                <div class="mb-2">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                </div>
                <div class="mb-3 text-end">
                    <a href="#" class="small login-link">Lupa Password?</a>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-login py-2">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
