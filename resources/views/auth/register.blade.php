{{-- ==== BERSAMA (dipakai semua modul) ==== --}}
@extends('layout')
@section('judul', 'Register')

@section('konten')
<div class="kotak-auth">
    <h1>Create Account</h1>
    <p class="text-secondary small">New accounts are registered as <strong>Patient</strong>. Other roles are assigned by the admin.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form action="{{ route('register.proses') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
            <div class="form-text">At least 8 characters.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center small mt-3 mb-0">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
</div>
@endsection
