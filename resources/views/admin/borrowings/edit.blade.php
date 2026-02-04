@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-edit"></i> Edit Peminjaman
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
        <i class="fas fa-edit"></i> Edit Peminjaman #{{ $borrowing->id }}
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

    <form action="{{ route('admin.borrowings.update', $borrowing) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="tool_id">Alat <span style="color: red;">*</span></label>
            <select class="form-select" id="tool_id" name="tool_id" required>
                @foreach ($tools as $tool)
                    <option value="{{ $tool->id }}" {{ old('tool_id', $borrowing->tool_id) == $tool->id ? 'selected' : '' }}>
                        {{ $tool->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="pengguna_id">Peminjam <span style="color: red;">*</span></label>
            <select class="form-select" id="pengguna_id" name="pengguna_id" required>
                @foreach ($pengguna as $p)
                    <option value="{{ $p->id }}" {{ old('pengguna_id', $borrowing->pengguna_id) == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="quantity">Jumlah <span style="color: red;">*</span></label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity', $borrowing->quantity) }}" required min="1">
        </div>

        <div class="form-group">
            <label for="borrow_date">Tanggal Pinjam <span style="color: red;">*</span></label>
            <input type="date" class="form-control" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', $borrowing->borrow_date) }}" required>
        </div>

        <div class="form-group">
            <label for="expected_return_date">Tanggal Kembali Target <span style="color: red;">*</span></label>
            <input type="date" class="form-control" id="expected_return_date" name="expected_return_date" value="{{ old('expected_return_date', $borrowing->expected_return_date) }}" required>
        </div>

        <div class="form-group">
            <label for="status">Status <span style="color: red;">*</span></label>
            <select class="form-select" id="status" name="status" required>
                <option value="pending" {{ old('status', $borrowing->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="borrowed" {{ old('status', $borrowing->status) == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                <option value="returned" {{ old('status', $borrowing->status) == 'returned' ? 'selected' : '' }}>Returned</option>
                <option value="rejected" {{ old('status', $borrowing->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Catatan</label>
            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $borrowing->notes) }}</textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Perbarui</button>
            <a href="{{ route('admin.borrowings') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

@endsection
