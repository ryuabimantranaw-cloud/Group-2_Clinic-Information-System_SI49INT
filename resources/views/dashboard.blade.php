{{-- ==== BERSAMA (dipakai semua modul) ==== --}}
{{-- Halaman Home: banner + 3 kartu fitur (Pasien, Dokter, Obat) --}}
@extends('layout')
@section('judul', 'Home')
@section('tanpa_kotak', true)

@php
    $role     = auth()->user()->role;
    $isAdmin  = $role === 'admin';
    $bisaTambahPasien = in_array($role, ['admin', 'doctor', 'nurse', 'patient']);
@endphp

@section('hero')
<section class="hero-klinik">
    <div class="container-xl">
        <span class="sapaan">Hello, {{ auth()->user()->name }} &middot; {{ auth()->user()->roleLabel() }}</span>
        <h1>Healthy Outpatient Clinic</h1>
        <p>Manage clinic patients, doctors, and medicines in one place. Choose a module below to get started.</p>
    </div>
</section>
@endsection

@section('konten')
<div class="row g-4">

    {{-- Pasien --}}
    <div class="col-md-6 col-lg-4">
        <div class="kartu-fitur">
            <div class="ikon ikon-biru">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="11" r="2.5"/><path d="M5.5 17c.6-1.8 2-2.8 3.5-2.8s2.9 1 3.5 2.8"/><path d="M15 10h3M15 14h3"/></svg>
            </div>
            <h2>Patient Management</h2>
            <p class="desk">Registration and profile data of clinic patients.</p>
            <ul>
                <li>Medical record number &amp; national ID</li>
                <li>Address and blood type</li>
                <li>Emergency family contact</li>
            </ul>
            <div class="jumlah"><strong>{{ $jumlahPasien }}</strong> patients registered</div>
            <div class="aksi">
                @if ($bisaTambahPasien)
                    <a href="{{ route('pasien.index', ['tambah' => 1]) }}" class="btn btn-primary btn-sm">+ Register Patient</a>
                @endif
                @if ($role !== 'patient')
                    <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary btn-sm">View Data</a>
                @endif
            </div>
        </div>
    </div>

    {{-- Dokter --}}
    <div class="col-md-6 col-lg-4">
        <div class="kartu-fitur">
            <div class="ikon ikon-hijau">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3.5"/><path d="M5 20c.8-3.6 3.6-5.5 7-5.5s6.2 1.9 7 5.5"/><path d="M12 14.5v3M10.5 16h3"/></svg>
            </div>
            <h2>Doctors &amp; Medical Staff</h2>
            <p class="desk">Master data of doctors practicing at the clinic.</p>
            <ul>
                <li>Practice permit number (SIP)</li>
                <li>Specialization and practice days</li>
                <li>Email and phone number</li>
            </ul>
            <div class="jumlah"><strong>{{ $jumlahDokter }}</strong> doctors registered</div>
            <div class="aksi">
                @if ($isAdmin)
                    <a href="{{ route('dokter.create') }}" class="btn btn-primary btn-sm">+ Add Doctor</a>
                @endif
                <a href="{{ route('dokter.index') }}" class="btn btn-outline-secondary btn-sm">View Data</a>
            </div>
        </div>
    </div>

    {{-- Obat --}}
    <div class="col-md-6 col-lg-4">
        <div class="kartu-fitur">
            <div class="ikon ikon-oranye">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="8.5" width="19" height="7" rx="3.5" transform="rotate(-45 12 12)"/><path d="M8.6 8.6l6.8 6.8"/></svg>
            </div>
            <h2>Medicine Catalogue</h2>
            <p class="desk">Master data of medicines and pharmacy stock.</p>
            <ul>
                <li>Category and dosage form</li>
                <li>Manufacturer &amp; BPOM number</li>
                <li>Stock, price, and expiry date</li>
            </ul>
            <div class="jumlah"><strong>{{ $jumlahObat }}</strong> medicines available</div>
            <div class="aksi">
                @if ($isAdmin)
                    <a href="{{ route('drugs.create') }}" class="btn btn-primary btn-sm">+ Add Medicine</a>
                @endif
                <a href="{{ route('drugs.index') }}" class="btn btn-outline-secondary btn-sm">View Data</a>
            </div>
        </div>
    </div>

</div>
@endsection
