@extends('layout')

@section('title', 'Daftar Alat')

@section('content')
<div class="tools-container">
    <!-- Header Section -->
    <div class="tools-header">
        <div class="header-content">
            <div class="header-text">
                <h1 class="header-title">
                    <i class="fas fa-boxes-stacked"></i> Katalog Alat
                </h1>
                <p class="header-subtitle">Jelajahi dan pinjam alat yang Anda butuhkan</p>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
        <div class="search-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Cari alat berdasarkan nama atau kode..." id="searchInput">
        </div>
    </div>

    <!-- Tools Grid -->
    <div class="tools-grid">
        @forelse($tools as $tool)
            <div class="tool-card" data-name="{{ strtolower($tool->name) }}" data-code="{{ strtolower($tool->code) }}">
                <!-- Tool Image Section -->
                <div class="tool-image-wrapper">
                    <div class="tool-image-container">
                        @if($tool->image)
                            <img src="{{ asset('storage/' . $tool->image) }}" alt="{{ $tool->name }}" class="tool-image">
                        @else
                            <div class="tool-placeholder">
                                <i class="fas fa-toolbox"></i>
                            </div>
                        @endif
                    </div>
                    <div class="tool-status-badge">
                        @if($tool->available_quantity > 0)
                            <span class="status-available">
                                <i class="fas fa-check-circle"></i> Tersedia
                            </span>
                        @else
                            <span class="status-unavailable">
                                <i class="fas fa-times-circle"></i> Habis
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Tool Content -->
                <div class="tool-content">
                    <!-- Category Badge -->
                    <div class="tool-category">
                        <span class="category-badge">{{ ucfirst($tool->category) }}</span>
                    </div>

                    <!-- Tool Name -->
                    <h3 class="tool-name">{{ $tool->name }}</h3>

                    <!-- Tool Description -->
                    <p class="tool-description">{{ Str::limit($tool->description, 80) }}</p>

                    <!-- Tool Details -->
                    <div class="tool-details">
                        <div class="detail-item">
                            <span class="detail-label">Kode</span>
                            <span class="detail-value">{{ $tool->code }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Kondisi</span>
                            <span class="detail-value condition-{{ strtolower($tool->condition) }}">
                                {{ ucfirst($tool->condition) }}
                            </span>
                        </div>
                    </div>

                    <!-- Availability Bar -->
                    <div class="availability-section">
                        <div class="availability-label">
                            <span>Ketersediaan</span>
                            <span class="availability-count">{{ $tool->available_quantity }}/{{ $tool->quantity }}</span>
                        </div>
                        <div class="availability-bar">
                            <div class="availability-fill" style="width: {{ ($tool->available_quantity / $tool->quantity) * 100 }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Tool Actions -->
                <div class="tool-actions">
                    <a href="{{ route('tools.show', $tool) }}" class="action-link action-detail">
                        <i class="fas fa-eye"></i>
                        <span>Lihat Detail</span>
                    </a>
                    @if($tool->available_quantity > 0)
                        <a href="{{ route('borrowings.create', $tool) }}" class="action-link action-borrow">
                            <i class="fas fa-plus-circle"></i>
                            <span>Pinjam Sekarang</span>
                        </a>
                    @else
                        <button disabled class="action-link action-disabled">
                            <i class="fas fa-ban"></i>
                            <span>Tidak Tersedia</span>
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3>Tidak Ada Alat</h3>
                    <p>Belum ada alat yang tersedia saat ini</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --danger-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .tools-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f7ff 0%, #f0f3ff 100%);
        padding: 2rem 1rem;
    }

    /* Header Section */
    .tools-header {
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

    .header-text {
        position: relative;
        z-index: 2;
    }

    .header-title {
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
        font-size: 1.15rem;
        opacity: 0.95;
        margin: 0;
        font-weight: 500;
    }

    /* Search and Filter Section */
    .search-filter-section {
        max-width: 1400px;
        margin: 0 auto 3rem;
        animation: slideInUp 0.6s ease;
    }

    .search-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-icon {
        position: absolute;
        left: 1.5rem;
        color: #667eea;
        font-size: 1.1rem;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        padding: 1.2rem 1.2rem 1.2rem 3.5rem;
        border: 2px solid white;
        border-radius: 14px;
        font-size: 1rem;
        font-weight: 500;
        background: white;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.25);
    }

    .search-input::placeholder {
        color: #b0b8d4;
    }

    /* Tools Grid */
    .tools-grid {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        animation: fadeIn 0.6s ease;
    }

    @media (max-width: 768px) {
        .tools-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .tools-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }

    /* Tool Card */
    .tool-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .tool-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.2);
    }

    /* Tool Image */
    .tool-image-wrapper {
        position: relative;
        height: 240px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        overflow: hidden;
    }

    .tool-image-wrapper::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        filter: blur(40px);
        z-index: 1;
    }

    .tool-image-container {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
        position: relative;
        z-index: 2;
        transition: transform 0.4s ease;
    }

    .tool-card:hover .tool-image-container {
        transform: scale(1.05);
    }

    .tool-image {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        padding: 1.5rem;
        filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.1));
        transition: transform 0.4s ease;
    }

    .tool-card:hover .tool-image {
        transform: scale(1.1);
    }

    .tool-placeholder {
        font-size: 5.5rem;
        color: rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
    }

    .tool-card:hover .tool-placeholder {
        color: rgba(255, 255, 255, 0.6);
        font-size: 6rem;
    }

    .tool-status-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 10;
    }

    .status-available,
    .status-unavailable {
        padding: 0.6rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        backdrop-filter: blur(10px);
    }

    .status-available {
        background: rgba(17, 153, 142, 0.95);
        color: white;
    }

    .status-unavailable {
        background: rgba(240, 147, 251, 0.95);
        color: white;
    }

    /* Tool Content */
    .tool-content {
        flex: 1;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .tool-category {
        margin-bottom: 0.5rem;
    }

    .category-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: #667eea;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .tool-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .tool-description {
        font-size: 0.9rem;
        color: #7f8c8d;
        margin: 0;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Tool Details */
    .tool-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .detail-label {
        font-size: 0.8rem;
        color: #7f8c8d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 0.95rem;
        font-weight: 700;
        color: #2c3e50;
    }

    .condition-baik {
        color: #11998e;
    }

    .condition-sedang {
        color: #f39c12;
    }

    .condition-buruk {
        color: #e74c3c;
    }

    /* Availability Section */
    .availability-section {
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }

    .availability-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        font-weight: 600;
        color: #7f8c8d;
    }

    .availability-count {
        color: #667eea;
        font-weight: 700;
    }

    .availability-bar {
        height: 6px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
    }

    .availability-fill {
        height: 100%;
        background: var(--success-gradient);
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    /* Tool Actions */
    .tool-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.8rem;
        padding: 1rem 1.5rem;
        border-top: 1px solid #e9ecef;
        background: #f8f9fa;
    }

    .action-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.4rem;
        padding: 0.8rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .action-link i {
        font-size: 1.2rem;
    }

    .action-detail {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: #667eea;
    }

    .action-detail:hover {
        background: var(--primary-gradient);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.25);
    }

    .action-borrow {
        background: var(--success-gradient);
        color: white;
    }

    .action-borrow:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(17, 153, 142, 0.3);
    }

    .action-disabled {
        background: #e9ecef;
        color: #7f8c8d;
        cursor: not-allowed;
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
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 1rem 0 0.5rem;
    }

    .empty-state p {
        color: #7f8c8d;
        margin: 0;
        font-size: 1rem;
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

    /* Search Functionality */
    .tool-card.hidden {
        display: none;
    }
</style>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.tool-card');
        
        cards.forEach(card => {
            const name = card.dataset.name;
            const code = card.dataset.code;
            
            if (name.includes(searchTerm) || code.includes(searchTerm)) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    });
</script>
@endsection
