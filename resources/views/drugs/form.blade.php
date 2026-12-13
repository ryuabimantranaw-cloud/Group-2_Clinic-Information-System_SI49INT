{{-- ==== MODUL C: OBAT (Rifky) ==== --}}
@extends('layout')

@php $isEdit = $drug->exists; @endphp

@section('judul', $isEdit ? 'Edit Medicine' : 'Add Medicine')

@section('konten')
<h1>{{ $isEdit ? 'Edit' : 'Add' }} Medicine</h1>
<p class="text-secondary small">Fill in the medicine master data, category, dosage form, manufacturer, stock, and price.</p>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
    </div>
@endif

<form action="{{ $isEdit ? route('drugs.update', $drug) : route('drugs.store') }}" method="POST">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <h3 class="judul-bagian">1. Medicine Details</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Medicine Code <span class="text-danger">*</span></label>
            <input type="text" name="drug_code" class="form-control" placeholder="DRG-001" value="{{ old('drug_code', $drug->drug_code) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Medicine Name <span class="text-danger">*</span></label>
            <input type="text" name="drug_name" class="form-control" placeholder="Paracetamol" value="{{ old('drug_name', $drug->drug_name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Dosage / Strength <span class="text-danger">*</span></label>
            <input type="text" name="dosage" class="form-control" placeholder="500mg" value="{{ old('dosage', $drug->dosage) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Category <span class="text-danger">*</span></label>
            <input type="text" name="category" class="form-control" placeholder="Analgesic / Antibiotic" value="{{ old('category', $drug->category) }}" required>
        </div>
    </div>

    <h3 class="judul-bagian">2. Dosage Form</h3>
    @foreach (\App\Models\Drug::FORMS as $f)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" id="form_{{ $f }}" name="preparation_form" value="{{ $f }}"
                   {{ old('preparation_form', $drug->preparation_form) === $f ? 'checked' : '' }}>
            <label class="form-check-label" for="form_{{ $f }}">{{ $f }}</label>
        </div>
    @endforeach

    <h3 class="judul-bagian">3. Manufacturer &amp; Registration</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Manufacturer <span class="text-danger">*</span></label>
            <input type="text" name="manufacturer" class="form-control" placeholder="PT. ABC Pharma" value="{{ old('manufacturer', $drug->manufacturer) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">BPOM Registration No.</label>
            <input type="text" name="bpom_number" class="form-control" placeholder="DBL1234567890A1" value="{{ old('bpom_number', $drug->bpom_number) }}">
        </div>
    </div>

    <h3 class="judul-bagian">4. Stock &amp; Price</h3>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
            <input type="number" name="stock" min="0" class="form-control" placeholder="100" value="{{ old('stock', $drug->stock) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Unit <span class="text-danger">*</span></label>
            <input type="text" name="unit" class="form-control" placeholder="Tablet" value="{{ old('unit', $drug->unit) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Unit Price (Rp) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="10000" value="{{ old('price', $drug->price) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Expiry Date <span class="text-danger">*</span></label>
            <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $drug->expiry_date?->format('Y-m-d')) }}" required>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('drugs.index') }}" class="btn btn-outline-secondary">Back</a>
        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Save Changes' : 'Save Medicine' }}</button>
    </div>
</form>
@endsection
