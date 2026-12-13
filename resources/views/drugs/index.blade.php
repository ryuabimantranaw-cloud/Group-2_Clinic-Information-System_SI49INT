{{-- ==== MODUL C: OBAT (Rifky) ==== --}}
@extends('layout')
@section('judul', 'Medicines')

@section('konten')
@php $isAdmin = auth()->user()->isAdmin(); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1>Medicine Catalogue</h1>
        <span class="sub">{{ $drugs->count() }} medicines {{ $search !== '' ? 'found' : 'registered' }}</span>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" action="{{ route('drugs.index') }}">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" style="width: 240px"
                   placeholder="Search name or code...">
        </form>
        @if ($isAdmin)
            <a href="{{ route('drugs.create') }}" class="btn btn-primary btn-sm text-nowrap">+ Add Medicine</a>
        @endif
    </div>
</div>

<div class="table-responsive">
<table class="table table-hover table-klinik align-top">
    <thead>
        <tr>
            <th>No</th><th>Code</th><th>Medicine</th><th>Category</th><th>Form</th>
            <th>Manufacturer</th><th>Stock</th><th>Price</th><th>Expiry</th><th class="text-end">Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($drugs as $d)
        <tr>
            <td class="muted">{{ $loop->iteration }}</td>
            <td><span class="kode">{{ $d->drug_code }}</span></td>
            <td>
                <strong>{{ $d->drug_name }}</strong>
                <div class="muted">{{ $d->dosage }}</div>
            </td>
            <td>{{ $d->category }}</td>
            <td><span class="badge rounded-pill badge-klinik">{{ $d->preparation_form }}</span></td>
            <td>
                {{ $d->manufacturer }}
                @if ($d->bpom_number)<div class="muted">{{ $d->bpom_number }}</div>@endif
            </td>
            <td class="text-nowrap">{{ $d->stock }} {{ $d->unit }}</td>
            <td class="text-nowrap">Rp {{ number_format($d->price, 0, ',', '.') }}</td>
            <td class="text-nowrap">{{ $d->expiry_date->format('d/m/Y') }}</td>
            <td class="text-end text-nowrap">
                @if ($isAdmin)
                    <a href="{{ route('drugs.edit', $d) }}" class="btn btn-link btn-sm p-0 me-2">Edit</a>
                    <form method="POST" action="{{ route('drugs.destroy', $d) }}" class="d-inline"
                          onsubmit="return confirm('Delete this medicine?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-link btn-sm p-0 text-danger">Delete</button>
                    </form>
                @else
                    <span class="muted">View only</span>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="10" class="text-center muted py-4">{{ $search !== '' ? 'No medicine found.' : 'No medicine data yet.' }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
