{{-- ==== MODUL A: PASIEN (Livio) ==== --}}
@extends('layout')
@section('judul', 'Patient Detail')

@section('konten')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1>{{ $pasien->nama }}</h1>
        <span class="kode">{{ $pasien->no_rm }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
        <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-primary btn-sm">Edit</a>
    </div>
</div>

<table class="table table-klinik">
    <tbody>
        <tr><th class="w-25 text-secondary fw-semibold">National ID (NIK)</th><td>{{ $pasien->nik ?: '-' }}</td></tr>
        <tr><th class="text-secondary fw-semibold">Date of Birth</th><td>{{ \Carbon\Carbon::parse($pasien->tgl_lahir)->format('d-m-Y') }} ({{ \Carbon\Carbon::parse($pasien->tgl_lahir)->age }} yrs)</td></tr>
        <tr><th class="text-secondary fw-semibold">Gender</th><td>{{ $pasien->jenis_kelamin }}</td></tr>
        <tr><th class="text-secondary fw-semibold">Blood Type</th><td>{{ $pasien->gol_darah }}</td></tr>
        <tr><th class="text-secondary fw-semibold">Phone</th><td>{{ $pasien->no_hp }}</td></tr>
        <tr><th class="text-secondary fw-semibold">Address</th><td>{{ $pasien->alamat }}, {{ $pasien->kota }}</td></tr>
        <tr><th class="text-secondary fw-semibold">Emergency Contact</th><td>{{ $pasien->darurat_nama }} ({{ $pasien->darurat_hubungan }}) &middot; {{ $pasien->darurat_hp }}</td></tr>
        <tr><th class="text-secondary fw-semibold">Registered On</th><td>{{ $pasien->created_at->format('d M Y, H:i') }}</td></tr>
    </tbody>
</table>
@endsection
