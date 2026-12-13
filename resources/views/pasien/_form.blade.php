{{-- ==== MODUL A: PASIEN (Livio) ==== --}}
{{-- Isi form yang dipakai bersama oleh create.blade.php dan edit.blade.php --}}
@php
    $pasien = $pasien ?? null;
    $v = fn ($name) => old($name, $pasien?->{$name});
    $err = fn ($name) => $errors->has($name) ? 'is-invalid' : '';
@endphp

<h3 class="judul-bagian">1. Patient Identity</h3>
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Medical Record No. <span class="text-danger">*</span></label>
        <input name="no_rm" type="text" class="form-control {{ $err('no_rm') }}" value="{{ $v('no_rm') }}" placeholder="RM-000123">
        @error('no_rm')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label">Full Name <span class="text-danger">*</span></label>
        <input name="nama" type="text" class="form-control {{ $err('nama') }}" value="{{ $v('nama') }}" placeholder="Name as on ID card">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">National ID (NIK)</label>
        <input name="nik" type="text" class="form-control {{ $err('nik') }}" value="{{ $v('nik') }}" placeholder="16-digit NIK">
        @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
        <input name="tgl_lahir" type="date" class="form-control {{ $err('tgl_lahir') }}"
               value="{{ $v('tgl_lahir') ? \Carbon\Carbon::parse($v('tgl_lahir'))->format('Y-m-d') : '' }}">
        @error('tgl_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label d-block">Gender <span class="text-danger">*</span></label>
        <div class="form-check form-check-inline mt-1">
            <input class="form-check-input" type="radio" id="jk_l" name="jenis_kelamin" value="Male" @checked($v('jenis_kelamin') === 'Male')>
            <label class="form-check-label" for="jk_l">Male</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" id="jk_p" name="jenis_kelamin" value="Female" @checked($v('jenis_kelamin') === 'Female')>
            <label class="form-check-label" for="jk_p">Female</label>
        </div>
        @error('jenis_kelamin')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Blood Type <span class="text-danger">*</span></label>
        <select name="gol_darah" class="form-select {{ $err('gol_darah') }}">
            <option value="">-- Select --</option>
            @foreach (['-', 'A', 'B', 'AB', 'O'] as $gd)
                <option value="{{ $gd }}" @selected($v('gol_darah') === $gd)>{{ $gd }}</option>
            @endforeach
        </select>
        @error('gol_darah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
        <input name="no_hp" type="text" class="form-control {{ $err('no_hp') }}" value="{{ $v('no_hp') }}" placeholder="08xxxxxxxxxx">
        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h3 class="judul-bagian">2. Address</h3>
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Full Address <span class="text-danger">*</span></label>
        <textarea name="alamat" rows="3" class="form-control {{ $err('alamat') }}" placeholder="Street, RT/RW, Village, District">{{ $v('alamat') }}</textarea>
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">City/Regency <span class="text-danger">*</span></label>
        <input name="kota" type="text" class="form-control {{ $err('kota') }}" value="{{ $v('kota') }}" placeholder="Bandung">
        @error('kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h3 class="judul-bagian">3. Emergency Contact</h3>
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Contact Name <span class="text-danger">*</span></label>
        <input name="darurat_nama" type="text" class="form-control {{ $err('darurat_nama') }}" value="{{ $v('darurat_nama') }}">
        @error('darurat_nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Relationship</label>
        <select name="darurat_hubungan" class="form-select {{ $err('darurat_hubungan') }}">
            @foreach (['Parent', 'Spouse', 'Sibling', 'Child', 'Other'] as $h)
                <option value="{{ $h }}" @selected($v('darurat_hubungan') === $h)>{{ $h }}</option>
            @endforeach
        </select>
        @error('darurat_hubungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Contact Phone <span class="text-danger">*</span></label>
        <input name="darurat_hp" type="text" class="form-control {{ $err('darurat_hp') }}" value="{{ $v('darurat_hp') }}" placeholder="08xxxxxxxxxx">
        @error('darurat_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
