@extends('layout')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="borrowing-container">
    <!-- Header Section -->
    <div class="borrowing-header">
        <div class="header-content">
            <h1 class="header-title">
                <i class="fas fa-clock-rotate-left"></i> Riwayat Peminjaman
            </h1>
            <p class="header-subtitle">Kelola dan pantau semua peminjaman alat Anda</p>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-wrapper">
            <div class="filter-tabs">
                <a href="{{ route('borrowings.index') }}" class="filter-tab {{ !request()->has('status') ? 'active' : '' }}">
                    <i class="fas fa-list"></i>
                    <span>Semua</span>
                </a>
                <a href="?status=borrowed" class="filter-tab {{ request()->get('status') === 'borrowed' ? 'active' : '' }}">
                    <i class="fas fa-hourglass-half"></i>
                    <span>Sedang Dipinjam</span>
                </a>
                <a href="?status=returned" class="filter-tab {{ request()->get('status') === 'returned' ? 'active' : '' }}">
                    <i class="fas fa-check-circle"></i>
                    <span>Dikembalikan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Borrowings Grid/Table -->
    <div class="borrowings-content">
        @forelse($borrowings as $borrowing)
            <div class="borrowing-card">
                <!-- Card Header -->
                <div class="borrowing-header-card">
                    <div class="borrowing-title">
                        <h3 class="tool-name">{{ $borrowing->tool->name }}</h3>
                        <span class="tool-code">{{ $borrowing->tool->code }}</span>
                    </div>
                    <div class="borrowing-status">
                        @if($borrowing->status === 'borrowed')
                            <span class="status-badge status-borrowed">
                                <i class="fas fa-spinner"></i> Sedang Dipinjam
                            </span>
                        @elseif($borrowing->status === 'returned')
                            <span class="status-badge status-returned">
                                <i class="fas fa-check-circle"></i> Dikembalikan
                            </span>
                        @else
                            <span class="status-badge status-other">
                                {{ ucfirst($borrowing->status) }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Card Body -->
                <div class="borrowing-body">
                    <div class="borrowing-grid">
                        <!-- Peminjam Info -->
                        <div class="info-group">
                            <label class="info-label">
                                <i class="fas fa-user"></i> Peminjam
                            </label>
                            <div class="info-content">
                                @php
                                    $peminjamNama = $borrowing->pengguna->nama ?? $borrowing->user->name ?? '-';
                                    $peminjamEmail = $borrowing->pengguna->email ?? $borrowing->user->email ?? '-';
                                @endphp
                                <p class="info-value">{{ $peminjamNama }}</p>
                                <p class="info-secondary">{{ $peminjamEmail }}</p>
                            </div>
                        </div>

                        <!-- Jumlah -->
                        <div class="info-group">
                            <label class="info-label">
                                <i class="fas fa-box"></i> Jumlah
                            </label>
                            <div class="info-content">
                                <p class="info-value quantity-badge">{{ $borrowing->quantity }} Unit</p>
                            </div>
                        </div>

                        <!-- Tanggal Pinjam -->
                        <div class="info-group">
                            <label class="info-label">
                                <i class="fas fa-calendar-alt"></i> Tanggal Pinjam
                            </label>
                            <div class="info-content">
                                <p class="info-value">{{ $borrowing->borrow_date->format('d M Y') }}</p>
                                <p class="info-secondary">{{ $borrowing->borrow_date->format('H:i') }} WIB</p>
                            </div>
                        </div>

                        <!-- Tanggal Kembali -->
                        <div class="info-group">
                            <label class="info-label">
                                <i class="fas fa-calendar-check"></i> Tanggal Kembali
                            </label>
                            <div class="info-content">
                                @if($borrowing->actual_return_date)
                                    <p class="info-value">{{ $borrowing->actual_return_date->format('d M Y') }}</p>
                                    <p class="info-secondary">{{ $borrowing->actual_return_date->format('H:i') }} WIB</p>
                                @else
                                    <p class="info-value">Diharapkan: {{ $borrowing->expected_return_date->format('d M Y') }}</p>
                                    @if($borrowing->isOverdue())
                                        <p class="info-overdue">⚠️ TERLAMBAT</p>
                                    @else
                                        <p class="info-secondary">Sisa {{ $borrowing->expected_return_date->diffInDays() }} hari</p>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="borrowing-footer">
                    @if($borrowing->status === 'borrowed')
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="return-form">
                            @csrf
                            <button type="submit" class="btn-return">
                                <i class="fas fa-undo"></i> Kembalikan
                            </button>
                        </form>
                    @else
                        <div class="btn-view-detail">
                            <i class="fas fa-check-circle"></i> Dikembalikan
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3>Belum Ada Riwayat</h3>
                <p>Anda belum memiliki riwayat peminjaman. Mulai pinjam alat sekarang!</p>
                <a href="{{ route('tools.index') }}" class="btn-start-borrow">
                    <i class="fas fa-plus-circle"></i> Pinjam Alat
                </a>
            </div>
        @endforelse
    </div>
</div>

<style>
    .borrowing-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f7ff 0%, #f0f3ff 100%);
        padding: 2rem 1rem;
    }

    /* Header Section */
    .borrowing-header {
        max-width: 1400px;
        margin: 0 auto 3rem;
        animation: slideInDown 0.6s ease;
    }

    .header-content {
        background: var(--primary-gradient);
        border-radius: 20px;
        padding: 3rem 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
    }

    .header-content::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        filter: blur(40px);
    }

    .header-title {
        position: relative;
        z-index: 2;
        font-size: 2.8rem;
        font-weight: 800;
        margin: 0 0 0.5rem 0;
        letter-spacing: -2px;
        line-height: 1.1;
    }

    .header-title i {
        margin-right: 1rem;
        opacity: 0.9;
    }

    .header-subtitle {
        position: relative;
        z-index: 2;
        font-size: 1.15rem;
        opacity: 0.95;
        margin: 0;
        font-weight: 500;
    }

    /* Filter Section */
    .filter-section {
        max-width: 1400px;
        margin: 0 auto 2rem;
        animation: slideInUp 0.6s ease;
    }

    .filter-wrapper {
        background: white;
        border-radius: 14px;
        padding: 1rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .filter-tabs {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .filter-tab {
        padding: 0.9rem 1.5rem;
        border-radius: 10px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: 600;
        color: #7f8c8d;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #f8f9fa;
        border: 2px solid transparent;
    }

    .filter-tab i {
        font-size: 1rem;
    }

    .filter-tab:hover {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }

    .filter-tab.active {
        background: var(--primary-gradient);
        color: white;
        border-color: transparent;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    /* Borrowings Content */
    .borrowings-content {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2rem;
    }

    @media (max-width: 768px) {
        .borrowings-content {
            grid-template-columns: 1fr;
        }
    }

    /* Borrowing Card */
    .borrowing-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        animation: fadeIn 0.6s ease;
    }

    .borrowing-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.2);
    }

    /* Card Header */
    .borrowing-header-card {
        background: linear-gradient(135deg, #f5f7ff 0%, #f0f3ff 100%);
        padding: 1.5rem;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }

    .borrowing-title {
        flex: 1;
    }

    .tool-name {
        margin: 0 0 0.5rem 0;
        font-size: 1.2rem;
        font-weight: 700;
        color: #2c3e50;
        line-height: 1.3;
    }

    .tool-code {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        background: #e9ecef;
        color: #667eea;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .borrowing-status {
        flex-shrink: 0;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.55rem 1.1rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.82rem;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-borrowed {
        background: linear-gradient(135deg, rgba(240, 147, 251, 0.2) 0%, rgba(245, 87, 108, 0.2) 100%);
        color: #e74c3c;
        border: 1px solid rgba(245, 87, 108, 0.3);
    }

    .status-borrowed i {
        animation: spin 2s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .status-returned {
        background: linear-gradient(135deg, rgba(17, 153, 142, 0.2) 0%, rgba(56, 239, 125, 0.2) 100%);
        color: #27ae60;
        border: 1px solid rgba(56, 239, 125, 0.3);
    }

    .status-other {
        background: linear-gradient(135deg, rgba(149, 165, 166, 0.15) 0%, rgba(189, 195, 199, 0.15) 100%);
        color: #7f8c8d;
        border: 1px solid rgba(189, 195, 199, 0.3);
    }

    /* Card Body */
    .borrowing-body {
        flex: 1;
        padding: 1.5rem;
    }

    .borrowing-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 576px) {
        .borrowing-grid {
            grid-template-columns: 1fr;
        }
    }

    .info-group {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .info-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-label i {
        color: #667eea;
        font-size: 0.95rem;
    }

    .info-content {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .info-value {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #2c3e50;
    }

    .info-secondary {
        margin: 0;
        font-size: 0.85rem;
        color: #7f8c8d;
        font-weight: 500;
    }

    .info-overdue {
        margin: 0;
        font-size: 0.85rem;
        color: #e74c3c;
        font-weight: 700;
        animation: blink 1.5s ease-in-out infinite;
    }

    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    .quantity-badge {
        display: inline-block;
        padding: 0.6rem 1rem;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-radius: 8px;
        color: #667eea;
        width: fit-content;
    }

    /* Card Footer */
    .borrowing-footer {
        padding: 1.2rem 1.5rem;
        border-top: 1px solid #e9ecef;
        background: white;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .return-form {
        margin: 0;
    }

    .btn-return,
    .btn-view-detail {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-return {
        background: var(--success-gradient);
        color: white;
    }

    .btn-return:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(17, 153, 142, 0.3);
    }

    .btn-view-detail {
        background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
        color: #11998e;
        cursor: default;
        font-weight: 700;
        border: 2px solid rgba(17, 153, 142, 0.3);
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        background: white;
        border-radius: 16px;
        padding: 4rem 2rem;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-icon {
        font-size: 4rem;
        color: #d0d0d0;
        margin-bottom: 1.5rem;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 1rem 0 0.5rem;
    }

    .empty-state p {
        color: #7f8c8d;
        margin: 0 0 1.5rem;
        font-size: 1rem;
    }

    .btn-start-borrow {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1rem 2rem;
        background: var(--primary-gradient);
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-start-borrow:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    /* Animations */
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .return-form {
        width: 100%;
    }
</style>
@endsection
