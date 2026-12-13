{{-- ==== MODUL A: PASIEN (Livio) ==== --}}
@extends('layout')
@section('judul', 'Edit Patient')

@section('konten')
<h1>Edit Patient</h1>
<p class="text-secondary small">Update data of {{ $pasien->nama }} ({{ $pasien->no_rm }}).</p>

<form action="{{ route('pasien.update', $pasien) }}" method="POST">
    @csrf
    @method('PUT')

    @include('pasien._form')

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>
</form>
@endsection
