{{-- ==== BERSAMA (dipakai semua modul) ==== --}}
@extends('layout')
@section('judul', 'Login')

@section('konten')
<div class="kotak-auth">
    <h1>Login</h1>
    <p class="text-secondary small">Sign in to access the clinic information system.</p>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.proses') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@klinik.test" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <p class="text-center small mt-3 mb-0">
        Don't have an account? <a href="{{ route('register') }}">Register here</a>
    </p>

    <div class="muted mt-4 lh-lg">
        Test accounts (password for all: <strong>password</strong>)<br>
        admin@klinik.test &middot; staf@klinik.test &middot; dokter@klinik.test<br>
        perawat@klinik.test &middot; pasien@klinik.test
    </div>
</div>
@endsection
