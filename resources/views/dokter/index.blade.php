{{-- ==== MODUL B: DOKTER (Ryu) ==== --}}
@extends('layout')
@section('judul', 'Doctors')

@section('konten')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1>Doctors</h1>
        <span class="sub">{{ $data->count() }} doctors registered</span>
    </div>

    @if (auth()->user()->isAdmin())
    <div class="d-flex gap-2">
        <form action="{{ route('dokter.reset') }}" method="POST"
              onsubmit="return confirm('Delete ALL doctor data?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">Reset Data</button>
        </form>
        <a href="{{ route('dokter.create') }}" class="btn btn-primary btn-sm">+ Add Doctor</a>
    </div>
    @endif
</div>

<div class="table-responsive">
<table class="table table-hover table-klinik align-top">
    <thead>
        <tr>
            <th>No</th><th>Code</th><th>Name</th><th>Specialization</th>
            <th>Practice Days</th><th>Phone</th><th class="text-end">Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($data as $i => $r)
        <tr>
            <td class="muted">{{ $i + 1 }}</td>
            <td><span class="kode">{{ $r->kode_dokter }}</span></td>
            <td>
                <strong>{{ $r->nama_lengkap }}</strong>
                @if ($r->gelar)<div class="muted">{{ $r->gelar }}</div>@endif
            </td>
            <td>{{ $r->spesialisasi }}</td>
            <td>
                @if ($r->hari_praktik)
                    @foreach (explode(',', $r->hari_praktik) as $hari)
                        <span class="badge rounded-pill badge-klinik">{{ $hari }}</span>
                    @endforeach
                @else
                    <span class="muted">-</span>
                @endif
            </td>
            <td>{{ $r->telepon }}</td>
            <td class="text-end text-nowrap">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dokter.edit', $r) }}" class="btn btn-link btn-sm p-0 me-2">Edit</a>
                    <form action="{{ route('dokter.destroy', $r) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this doctor?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-link btn-sm p-0 text-danger">Delete</button>
                    </form>
                @else
                    <span class="muted">View only</span>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center muted py-4">No doctor data yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
