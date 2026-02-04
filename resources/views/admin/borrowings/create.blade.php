@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-plus-circle"></i> Tambah Peminjaman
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
        width: 100%;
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

    .btn-submit, .btn-back {
        padding: 0.8rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        border: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-back {
        background: #e0e0e0;
        color: #333;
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
        <i class="fas fa-plus"></i> Tambah Peminjaman Baru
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

    <form action="{{ route('admin.borrowings.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="tool_id">Alat <span style="color: red;">*</span></label>
            <select class="form-select @error('tool_id') is-invalid @enderror" id="tool_id" name="tool_id" required>
                <option value="">-- Pilih Alat --</option>
                @foreach ($tools as $tool)
                    <option value="{{ $tool->id }}" {{ old('tool_id') == $tool->id ? 'selected' : '' }}>
                        {{ $tool->name }} (Tersedia: {{ $tool->available_quantity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="pengguna_id">Peminjam <span style="color: red;">*</span></label>
            <select class="form-select @error('pengguna_id') is-invalid @enderror" id="pengguna_id" name="pengguna_id" required>
                <option value="">-- Pilih Peminjam --</option>
                @foreach ($pengguna as $p)
                    <option value="{{ $p->id }}" {{ old('pengguna_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="quantity">Jumlah <span style="color: red;">*</span></label>
            <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" required min="1">
        </div>

        <div class="form-group">
            <label for="borrow_date">Tanggal Pinjam <span style="color: red;">*</span></label>
            <input type="date" class="form-control @error('borrow_date') is-invalid @enderror" id="borrow_date" name="borrow_date" value="{{ old('borrow_date') }}" required>
        </div>

        <div class="form-group">
            <label for="expected_return_date">Tanggal Kembali <span style="color: red;">*</span></label>
            <input type="date" class="form-control @error('expected_return_date') is-invalid @enderror" id="expected_return_date" name="expected_return_date" value="{{ old('expected_return_date') }}" required>
        </div>

        <div class="form-group">
            <label for="notes">Catatan</label>
            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('admin.borrowings') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

@endsection
