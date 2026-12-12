{{-- ==== MODUL B: DOKTER (Ryu) ==== --}}
@extends('layout')
@section('judul', $dokter ? 'Edit Doctor' : 'Add Doctor')

@php
    $hariDipilih = old('hari_praktik', $dokter && $dokter->hari_praktik ? explode(',', $dokter->hari_praktik) : []);
    $jk = old('jenis_kelamin', $dokter->jenis_kelamin ?? '');
    $sp = old('spesialisasi', $dokter->spesialisasi ?? '');
@endphp

@section('konten')
<h1>{{ $dokter ? 'Edit' : 'Add' }} Doctor</h1>
<p class="text-secondary small">Fill in the doctor's master data, practice permit (SIP) number, specialization, and contact.</p>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif

<form action="{{ $dokter ? route('dokter.update', $dokter) : route('dokter.store') }}" method="POST">
    @csrf
    @if ($dokter) @method('PUT') @endif

    <h3 class="judul-bagian">1. Doctor Identity</h3>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Doctor Code <span class="text-danger">*</span></label>
            <input type="text" name="kode_dokter" class="form-control" placeholder="Dr.001"
                   value="{{ old('kode_dokter', $dokter->kode_dokter ?? '') }}" required>
        </div>
        <div class="col-md-5">
            <label class="form-label">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="nama_lengkap" class="form-control" placeholder="Name without title"
                   value="{{ old('nama_lengkap', $dokter->nama_lengkap ?? '') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Title</label>
            <input type="text" name="gelar" class="form-control" placeholder="Sp.PD"
                   value="{{ old('gelar', $dokter->gelar ?? '') }}">
        </div>
        <div class="col-12">
            <label class="form-label d-block">Gender <span class="text-danger">*</span></label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" id="jk_l" name="jenis_kelamin" value="Male" {{ $jk === 'Male' ? 'checked' : '' }} required>
                <label class="form-check-label" for="jk_l">Male</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" id="jk_p" name="jenis_kelamin" value="Female" {{ $jk === 'Female' ? 'checked' : '' }}>
                <label class="form-check-label" for="jk_p">Female</label>
            </div>
        </div>
    </div>

    <h3 class="judul-bagian">2. Practice Permit &amp; Specialization</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">SIP Number <span class="text-danger">*</span></label>
            <input type="text" name="sip" class="form-control" placeholder="SIP-0001/2026"
                   value="{{ old('sip', $dokter->sip ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Specialization <span class="text-danger">*</span></label>
            <select name="spesialisasi" class="form-select" required>
                <option value="">-- Select Specialization --</option>
                @foreach ($daftarSpesialisasi as $s)
                    <option value="{{ $s }}" {{ $sp === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label d-block">Practice Days</label>
            @foreach ($daftarHari as $hari)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="hari_{{ $hari }}" name="hari_praktik[]" value="{{ $hari }}"
                           {{ in_array($hari, $hariDipilih) ? 'checked' : '' }}>
                    <label class="form-check-label" for="hari_{{ $hari }}">{{ $hari }}</label>
                </div>
            @endforeach
        </div>
    </div>

    <h3 class="judul-bagian">3. Contact</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="name@gmail.com"
                   value="{{ old('email', $dokter->email ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
            <input type="text" name="telepon" class="form-control" placeholder="08xxxxxxxxxx"
                   value="{{ old('telepon', $dokter->telepon ?? '') }}" required>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('dokter.index') }}" class="btn btn-outline-secondary">Back</a>
        <button type="submit" class="btn btn-primary">Save Doctor</button>
    </div>
</form>
@endsection
