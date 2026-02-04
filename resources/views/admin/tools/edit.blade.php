@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-tools"></i> Edit Alat
@endsection

@section('admin-content')
<style>
    .form-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 2.5rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 700px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 2px solid #e0e0e0;
        padding: 0.75rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-back {
        background: #e0e0e0;
        color: #333;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .form-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 2rem;
        color: #333;
    }
</style>

<div class="form-container">
    <h2 class="form-title">
        <i class="fas fa-edit"></i> Edit Alat: {{ $tool->name }}
    </h2>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Validasi Gagal!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.tools.update', $tool) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Alat <span style="color: red;">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $tool->name) }}" required>
        </div>

        <div class="form-group">
            <label for="category">Kategori <span style="color: red;">*</span></label>
            <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $tool->category) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $tool->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="quantity">Jumlah Total <span style="color: red;">*</span></label>
            <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', $tool->quantity) }}" required min="1">
        </div>

        <div class="form-group">
            <label for="available_quantity">Jumlah Tersedia <span style="color: red;">*</span></label>
            <input type="number" class="form-control @error('available_quantity') is-invalid @enderror" id="available_quantity" name="available_quantity" value="{{ old('available_quantity', $tool->available_quantity) }}" required min="0">
        </div>

        <div class="form-group">
            <label for="condition">Kondisi <span style="color: red;">*</span></label>
            <select class="form-select @error('condition') is-invalid @enderror" id="condition" name="condition" required>
                <option value="good" {{ old('condition', $tool->condition) == 'good' ? 'selected' : '' }}>Baik</option>
                <option value="fair" {{ old('condition', $tool->condition) == 'fair' ? 'selected' : '' }}>Sedang</option>
                <option value="poor" {{ old('condition', $tool->condition) == 'poor' ? 'selected' : '' }}>Rusak</option>
            </select>
        </div>

        <div class="form-group">
            <label for="location">Lokasi</label>
            <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $tool->location) }}">
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Perbarui</button>
            <a href="{{ route('admin.tools') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

@endsection
