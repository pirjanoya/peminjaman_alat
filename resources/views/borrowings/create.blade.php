@extends('layout')

@section('title', 'Pinjam - ' . $tool->name)

@section('content')
<style>
    /* Borrowing Form Styles */
    .borrowing-wrapper {
        max-width: 700px;
        margin: 0 auto;
        animation: fadeIn 0.6s ease-out;
        padding: 2rem 0;
    }

    @media (max-width: 576px) {
        .borrowing-wrapper {
            padding: 1rem 0;
        }
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 1.2rem;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        color: #666;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        margin-bottom: 2rem;
    }

    .back-button:hover {
        border-color: #667eea;
        color: #667eea;
        background: rgba(102, 126, 234, 0.05);
        transform: translateX(-2px);
    }

    .borrowing-form-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .borrowing-form-card:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    /* Header Section */
    .form-header {
        background: var(--primary-gradient);
        color: white;
        padding: 3rem 2.5rem;
        position: relative;
        overflow: hidden;
    }

    @media (max-width: 576px) {
        .form-header {
            padding: 2rem 1.5rem;
        }
    }

    .form-header::before {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        top: -50px;
        right: -50px;
    }

    .form-header-content {
        position: relative;
        z-index: 1;
    }

    .form-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }

    @media (max-width: 576px) {
        .form-header h1 {
            font-size: 1.5rem;
        }
    }

    .form-header p {
        font-size: 0.95rem;
        opacity: 0.9;
        margin-bottom: 0;
    }

    /* Form Body */
    .form-body {
        padding: 2.5rem;
    }

    @media (max-width: 576px) {
        .form-body {
            padding: 1.5rem;
        }
    }

    /* Tool Information Card */
    .tool-info-card {
        background: white;
        border: 2px solid #f0f0f0;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .tool-info-card:hover {
        border-color: var(--primary-gradient);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
    }

    .tool-info-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .tool-info-header i {
        font-size: 1.5rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .tool-info-header h6 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0;
        color: #1a1a2e;
    }

    .tool-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 576px) {
        .tool-info-grid {
            grid-template-columns: 1fr;
        }
    }

    .tool-info-item {
        display: flex;
        flex-direction: column;
    }

    .tool-info-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #999;
        margin-bottom: 0.5rem;
    }

    .tool-info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a2e;
        word-break: break-word;
    }

    /* Form Group */
    .form-group-wrapper {
        margin-bottom: 1.75rem;
    }

    .form-label-custom {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #1a1a2e;
        margin-bottom: 0.75rem;
    }

    .form-label-custom i {
        font-size: 1rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .form-control::placeholder {
        color: #999;
        font-weight: 400;
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .form-text {
        font-size: 0.8rem;
        color: #999;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    .invalid-feedback {
        font-size: 0.85rem;
        color: #dc3545;
        margin-top: 0.5rem;
        display: block;
        font-weight: 500;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    /* User Information Card */
    .user-info-card {
        background: linear-gradient(135deg, #f5f7ff 0%, #f0f4ff 100%);
        border: 2px solid rgba(102, 126, 234, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .user-info-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid rgba(102, 126, 234, 0.2);
    }

    .user-info-header i {
        font-size: 1.5rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .user-info-header h6 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0;
        color: #1a1a2e;
    }

    .user-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 576px) {
        .user-info-grid {
            grid-template-columns: 1fr;
        }
    }

    .user-info-item {
        display: flex;
        flex-direction: column;
    }

    .user-info-item.full-width {
        grid-column: 1 / -1;
    }

    .user-info-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #667eea;
        margin-bottom: 0.5rem;
    }

    .user-info-value {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1a1a2e;
    }

    /* Action Buttons */
    .button-group {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 1rem;
        margin-top: 2.5rem;
    }

    @media (max-width: 576px) {
        .button-group {
            grid-template-columns: 1fr;
        }
    }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background: white;
        color: #666;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
    }

    .btn-cancel:hover {
        border-color: #667eea;
        color: #667eea;
        background: rgba(102, 126, 234, 0.05);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        width: 100%;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="borrowing-wrapper">
    <!-- Back Button -->
    <a href="{{ route('tools.show', $tool) }}" class="back-button">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <!-- Form Card -->
    <div class="borrowing-form-card">
        <!-- Header -->
        <div class="form-header">
            <div class="form-header-content">
                <h1>Form Peminjaman</h1>
                <p>Lengkapi detail peminjaman alat Anda dengan teliti</p>
            </div>
        </div>

        <!-- Form Body -->
        <div class="form-body">
            <!-- Tool Information Card -->
            <div class="tool-info-card">
                <div class="tool-info-header">
                    <i class="fas fa-wrench"></i>
                    <h6>Informasi Alat</h6>
                </div>
                <div class="tool-info-grid">
                    <div class="tool-info-item">
                        <span class="tool-info-label">Nama Alat</span>
                        <span class="tool-info-value">{{ $tool->name }}</span>
                    </div>
                    <div class="tool-info-item">
                        <span class="tool-info-label">Kategori</span>
                        <span class="tool-info-value">{{ ucfirst($tool->category) }}</span>
                    </div>
                    <div class="tool-info-item">
                        <span class="tool-info-label">Kode Alat</span>
                        <span class="tool-info-value">{{ $tool->code }}</span>
                    </div>
                    <div class="tool-info-item">
                        <span class="tool-info-label">Stok Tersedia</span>
                        <span class="tool-info-value" style="color: #11998e; font-weight: 700;">{{ $tool->available_quantity }} Unit</span>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('borrowings.store', $tool) }}" method="POST">
                @csrf

                <!-- Quantity Field -->
                <div class="form-group-wrapper">
                    <label class="form-label-custom">
                        <i class="fas fa-box"></i>
                        Jumlah Peminjaman
                    </label>
                    <input 
                        type="number" 
                        id="quantity" 
                        name="quantity" 
                        min="1" 
                        max="{{ $tool->available_quantity }}"
                        value="{{ old('quantity', 1) }}"
                        required
                        class="form-control @error('quantity') is-invalid @enderror"
                        placeholder="Masukkan jumlah alat"
                    >
                    <div class="form-text">Maksimal {{ $tool->available_quantity }} unit tersedia</div>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Expected Return Date Field -->
                <div class="form-group-wrapper">
                    <label class="form-label-custom">
                        <i class="fas fa-calendar-alt"></i>
                        Tanggal Pengembalian
                    </label>
                    <input 
                        type="date" 
                        id="expected_return_date" 
                        name="expected_return_date"
                        value="{{ old('expected_return_date') }}"
                        required
                        min="{{ now()->addDay()->format('Y-m-d') }}"
                        class="form-control @error('expected_return_date') is-invalid @enderror"
                    >
                    <div class="form-text">Minimal: Besok ({{ now()->addDay()->format('d/m/Y') }})</div>
                    @error('expected_return_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Notes Field -->
                <div class="form-group-wrapper">
                    <label class="form-label-custom">
                        <i class="fas fa-sticky-note"></i>
                        Catatan Peminjaman
                    </label>
                    <textarea 
                        id="notes" 
                        name="notes" 
                        class="form-control @error('notes') is-invalid @enderror"
                        placeholder="Contoh: Keperluan proyek A, akan digunakan dengan hati-hati..."
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- User Information Card -->
                <div class="user-info-card">
                    <div class="user-info-header">
                        <i class="fas fa-user-circle"></i>
                        <h6>Informasi Peminjam</h6>
                    </div>
                    <div class="user-info-grid">
                        <div class="user-info-item">
                            <span class="user-info-label">Nama Lengkap</span>
                            <span class="user-info-value">{{ auth()->user()->name ?? 'N/A' }}</span>
                        </div>
                        <div class="user-info-item">
                            <span class="user-info-label">Email</span>
                            <span class="user-info-value">{{ auth()->user()->email ?? 'N/A' }}</span>
                        </div>
                        <div class="user-info-item full-width">
                            <span class="user-info-label">Tanggal & Waktu Peminjaman</span>
                            <span class="user-info-value">{{ now()->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="button-group">
                    <a href="{{ route('tools.show', $tool) }}" class="btn-cancel">
                        <i class="fas fa-times-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check-circle"></i> Konfirmasi Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
