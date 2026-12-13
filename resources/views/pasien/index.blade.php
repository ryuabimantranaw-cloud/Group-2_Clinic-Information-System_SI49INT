{{-- ==== MODUL A: PASIEN (Livio) ==== --}}
@extends('layout')
@section('judul', 'Patients')

@section('konten')
@php
    $isStaff = in_array(auth()->user()->role, ['admin', 'doctor', 'nurse']);
    $isAdmin = auth()->user()->role === 'admin';
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1>Patients</h1>
        <span class="sub">
            {{ $pasiens->count() }} patients registered &middot;
            {{ $pasiens->where('jenis_kelamin', 'Male')->count() }} male &middot;
            {{ $pasiens->where('jenis_kelamin', 'Female')->count() }} female
        </span>
    </div>

    @if ($isStaff)
        <a href="{{ route('pasien.index', ['tambah' => 1]) }}" class="btn btn-primary btn-sm">+ Add Patient</a>
    @endif
</div>

<div class="table-responsive">
<table class="table table-hover table-klinik align-top">
    <thead>
        <tr>
            <th>No</th><th>MRN</th><th>Patient Name</th><th>Sex</th><th>Age</th>
            <th>Blood</th><th>Phone</th><th>Address</th><th>Emergency Contact</th>
            <th class="text-end">Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($pasiens as $p)
        <tr>
            <td class="muted">{{ $loop->iteration }}</td>
            <td><span class="kode">{{ $p->no_rm }}</span></td>
            <td>
                <strong>{{ $p->nama }}</strong>
                <div class="muted">ID: {{ $p->nik ?: '-' }}</div>
            </td>
            <td>{{ $p->jenis_kelamin === 'Male' ? 'M' : 'F' }}</td>
            <td class="text-nowrap">{{ \Carbon\Carbon::parse($p->tgl_lahir)->age }} yrs</td>
            <td><span class="badge rounded-pill badge-klinik">{{ $p->gol_darah }}</span></td>
            <td>{{ $p->no_hp }}</td>
            <td>
                {{ $p->alamat }}
                <div class="muted">{{ $p->kota }}</div>
            </td>
            <td>
                {{ $p->darurat_nama }} <span class="muted">({{ $p->darurat_hubungan }})</span>
                <div class="muted">{{ $p->darurat_hp }}</div>
            </td>
            <td class="text-end text-nowrap">
                @if ($isStaff)
                    <a href="{{ route('pasien.show', $p) }}" class="btn btn-link btn-sm p-0 me-2">Detail</a>
                    <a href="{{ route('pasien.edit', $p) }}" class="btn btn-link btn-sm p-0 me-2">Edit</a>
                    @if ($isAdmin)
                        <form action="{{ route('pasien.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this patient?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-link btn-sm p-0 text-danger">Delete</button>
                        </form>
                    @endif
                @else
                    <span class="muted">View only</span>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="10" class="text-center muted py-4">No patient data yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
