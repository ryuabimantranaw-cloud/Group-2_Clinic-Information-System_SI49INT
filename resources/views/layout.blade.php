{{-- ==== BERSAMA (dipakai semua modul) ==== --}}
{{-- Kerangka semua halaman: Bootstrap 5 + navbar + notifikasi + slot konten --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Home') | Healthy Outpatient Clinic</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tampilan.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-klinik">
  <div class="container-xl">
    <a class="navbar-brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Healthy Outpatient Clinic</a>

    @auth
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="menuUtama">
        <ul class="navbar-nav align-items-lg-center gap-lg-2">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}" href="{{ route('pasien.index') }}">Patients</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}" href="{{ route('dokter.index') }}">Doctors</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('drugs.*') ? 'active' : '' }}" href="{{ route('drugs.index') }}">Medicines</a></li>
            <li class="nav-item ms-lg-3 small text-secondary">
                {{ auth()->user()->name }} <span class="badge rounded-pill badge-klinik">{{ auth()->user()->roleLabel() }}</span>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link text-danger">Logout</button>
                </form>
            </li>
        </ul>
    </div>
    @endauth
  </div>
</nav>

{{-- Banner judul halaman (dipakai Home) --}}
@yield('hero')

<main class="container-xl my-4">
    <div class="{{ View::hasSection('tanpa_kotak') ? '' : 'kotak' }}">
        {{-- Notifikasi hijau (sukses) & merah (akses ditolak) untuk semua modul --}}
        @if (session('pesan') || session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('pesan') ?? session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('konten')
    </div>
</main>

<footer class="footer-klinik">
    <div class="container-xl d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} Healthy Outpatient Clinic &mdash; Outpatient Clinic Information System</span>
        <span>Web Application Development</span>
    </div>
</footer>

<script src="{{ asset('bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
