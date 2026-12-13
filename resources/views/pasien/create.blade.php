{{-- ==== MODUL A: PASIEN (Livio) ==== --}}
@extends('layout')
@section('judul', 'Patient Registration')

@section('konten')
<h1>Patient Registration Form</h1>
<p class="text-secondary small">Fill in the patient profile, medical record number, address, and emergency contact.</p>

<form action="{{ route('pasien.store') }}" method="POST">
    @csrf

    @include('pasien._form')

    <div class="d-flex gap-2 mt-4">
        @if (auth()->user()->role !== 'patient')
            <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">Back</a>
        @else
            <button type="reset" class="btn btn-outline-secondary">Reset</button>
        @endif
        <button type="submit" class="btn btn-primary">Save Patient</button>
    </div>
</form>
@endsection
