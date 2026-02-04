@extends('layout')

@section('title', $tool->name)

@section('content')
<style>
    /* Tool Detail Page Styles */
    .detail-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 0;
        animation: fadeIn 0.6s ease-out;
    }

    @media (max-width: 576px) {
        .detail-wrapper {
            padding: 1rem 0;
        }
    }

    /* Back Button */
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

    /* Main Detail Card */
    .tool-detail-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        margin-bottom: 2.5rem;
    }

    .tool-detail-card:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .detail-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
    }

    @media (max-width: 992px) {
        .detail-container {
            grid-template-columns: 1fr;
        }
    }

    /* Image Section */
    .image-section {
        background: var(--primary-gradient);
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    @media (max-width: 992px) {
        .image-section {
            min-height: 300px;
        }
    }

    .image-section::before {
        content: '';
        position: absolute;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -80px;
        right: -80px;
    }

    .image-section::after {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        bottom: -40px;
        left: -40px;
    }

    .image-wrapper {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-wrapper img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        animation: slideInUp 0.6s ease-out;
    }

    .image-wrapper i {
        font-size: 5rem;
        opacity: 0.2;
    }

    /* Info Section */
    .info-section {
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    @media (max-width: 576px) {
        .image-section,
        .info-section {
            padding: 1.5rem;
        }

        .info-section {
            padding: 1.5rem;
        }
    }

    /* Tool Header */
    .tool-header {
        margin-bottom: 1.5rem;
    }

    .tool-title {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .tool-title h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        letter-spacing: -0.5px;
        color: #1a1a2e;
        margin-bottom: 0;
    }

    @media (max-width: 576px) {
        .tool-title h1 {
            font-size: 1.75rem;
        }
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--primary-gradient);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        align-self: center;
    }

    .tool-description {
        color: #666;
        font-size: 1rem;
        line-height: 1.7;
        margin-bottom: 0;
        font-weight: 400;
    }

    /* Details Grid */
    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 576px) {
        .details-grid {
            grid-template-columns: 1fr;
        }
    }

    .detail-item {
        background: linear-gradient(135deg, #f5f7ff 0%, #f0f4ff 100%);
        border: 2px solid rgba(102, 126, 234, 0.1);
        border-radius: 12px;
        padding: 1.25rem;
        transition: all 0.3s ease;
    }

    .detail-item:hover {
        border-color: #667eea;
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.15);
    }

    .detail-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #667eea;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .detail-label i {
        font-size: 0.9rem;
    }

    .detail-value {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a1a2e;
    }

    .detail-value.status-available {
        background: var(--success-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .detail-value.status-unavailable {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Action Buttons */
    .action-buttons {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    .btn-borrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem;
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        width: 100%;
    }

    .btn-borrow:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-unavailable {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        color: #666;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: not-allowed;
        width: 100%;
    }

    /* Recent Borrowings Section */
    .borrowing-history-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .borrowing-history-card:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .history-header {
        background: linear-gradient(135deg, #f5f7ff 0%, #f0f4ff 100%);
        border-bottom: 2px solid rgba(102, 126, 234, 0.1);
        padding: 1.75rem;
    }

    .history-header h5 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .history-header i {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 1.3rem;
    }

    /* Borrowing List */
    .borrowing-list {
        padding: 0;
    }

    .borrowing-item {
        display: grid;
        grid-template-columns: 2fr 1fr 1.5fr 1fr;
        gap: 1rem;
        padding: 1.5rem 1.75rem;
        border-bottom: 1px solid #f0f0f0;
        align-items: center;
        transition: all 0.3s ease;
    }

    .borrowing-item:last-child {
        border-bottom: none;
    }

    .borrowing-item:hover {
        background: rgba(102, 126, 234, 0.02);
    }

    @media (max-width: 768px) {
        .borrowing-item {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        .borrowing-item-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #667eea;
            margin-bottom: 0.3rem;
        }
    }

    .borrowing-name {
        font-weight: 600;
        color: #1a1a2e;
        font-size: 0.95rem;
    }

    .borrowing-quantity {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--primary-gradient);
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        width: fit-content;
    }

    .borrowing-date {
        color: #666;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .borrowing-status {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        width: fit-content;
    }

    .status-borrowed {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    .status-returned {
        background: var(--success-gradient);
        color: white;
    }

    .status-pending {
        background: var(--info-gradient);
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #999;
    }

    .empty-state i {
        font-size: 3rem;
        color: #ddd;
        margin-bottom: 1rem;
    }

    .empty-state p {
        font-size: 0.95rem;
        font-weight: 500;
        margin-bottom: 0;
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
</style>

<div class="detail-wrapper">
    <!-- Back Button -->
    <a href="{{ route('tools.index') }}" class="back-button">
        <i class="fas fa-arrow-left"></i> Kembali ke Katalog
    </a>

    <!-- Tool Detail Card -->
    <div class="tool-detail-card">
        <div class="detail-container">
            <!-- Image Section -->
            <div class="image-section">
                <div class="image-wrapper">
                    @if($tool->image)
                        <img src="{{ asset('storage/' . $tool->image) }}" alt="{{ $tool->name }}">
                    @else
                        <i class="fas fa-box"></i>
                    @endif
                </div>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <!-- Header -->
                <div>
                    <div class="tool-header">
                        <div class="tool-title">
                            <h1>{{ $tool->name }}</h1>
                            <span class="category-badge">
                                <i class="fas fa-tag"></i> {{ ucfirst($tool->category) }}
                            </span>
                        </div>
                        <p class="tool-description">{{ $tool->description }}</p>
                    </div>

                    <!-- Details Grid -->
                    <div class="details-grid">
                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-barcode"></i> Kode Alat
                            </div>
                            <div class="detail-value">{{ $tool->code }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-shield-alt"></i> Kondisi
                            </div>
                            <div class="detail-value">{{ ucfirst($tool->condition) }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-cubes"></i> Ketersediaan
                            </div>
                            <div class="detail-value">{{ $tool->available_quantity }}/{{ $tool->quantity }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-check-square"></i> Status
                            </div>
                            <div class="detail-value {{ $tool->available_quantity > 0 ? 'status-available' : 'status-unavailable' }}">
                                {{ $tool->available_quantity > 0 ? '✓ Tersedia' : '✗ Habis' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    @if($tool->available_quantity > 0)
                        <a href="{{ route('borrowings.create', $tool) }}" class="btn-borrow">
                            <i class="fas fa-check-circle"></i> Pinjam Alat Ini
                        </a>
                    @else
                        <button disabled class="btn-unavailable">
                            <i class="fas fa-ban"></i> Alat Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Borrowings Section -->
    <div class="borrowing-history-card">
        <div class="history-header">
            <h5>
                <i class="fas fa-history"></i> Riwayat Peminjaman Terbaru
            </h5>
        </div>

        <div class="borrowing-list">
            @forelse($tool->borrowings()->latest()->limit(5)->get() as $borrowing)
                <div class="borrowing-item">
                    <div>
                        <div class="borrowing-item-label">Peminjam</div>
                        <div class="borrowing-name">{{ $borrowing->user->name }}</div>
                    </div>
                    <div>
                        <div class="borrowing-item-label">Jumlah</div>
                        <div class="borrowing-quantity">
                            <i class="fas fa-box-open"></i> {{ $borrowing->quantity }}
                        </div>
                    </div>
                    <div>
                        <div class="borrowing-item-label">Tanggal Pinjam</div>
                        <div class="borrowing-date">{{ $borrowing->borrow_date->format('d/m/Y H:i') }}</div>
                    </div>
                    <div>
                        <div class="borrowing-item-label">Status</div>
                        <div class="borrowing-status {{ 'status-' . $borrowing->status }}">
                            @if($borrowing->status === 'borrowed')
                                <i class="fas fa-hourglass-half"></i> Dipinjam
                            @elseif($borrowing->status === 'returned')
                                <i class="fas fa-check"></i> Dikembalikan
                            @else
                                <i class="fas fa-clock"></i> {{ ucfirst($borrowing->status) }}
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada riwayat peminjaman untuk alat ini</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
