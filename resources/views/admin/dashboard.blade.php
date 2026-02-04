@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-chart-line"></i> Dashboard
@endsection

@section('admin-content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
        animation: fadeIn 0.5s ease-out;
    }

    .stat-card {
        border-radius: 12px;
        overflow: hidden;
        color: white;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.2);
        animation: slideUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }
    .stat-card:nth-child(5) { animation-delay: 0.5s; }
    .stat-card:nth-child(6) { animation-delay: 0.6s; }
    .stat-card:nth-child(7) { animation-delay: 0.7s; }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }

    .stat-card.primary { background: var(--primary-gradient); }
    .stat-card.secondary { background: var(--secondary-gradient); }
    .stat-card.success { background: var(--success-gradient); }
    .stat-card.info { background: var(--info-gradient); }
    .stat-card.warning { background: var(--warning-gradient); }

    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        opacity: 0.9;
    }

    .stat-number {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        font-family: 'Playfair Display', serif;
        letter-spacing: -1px;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-link {
        display: inline-block;
        margin-top: 1rem;
        padding: 0.6rem 1.2rem;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }

    .stat-link:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateX(4px);
    }

    .content-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 2.5rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .content-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #333;
    }

    .content-title i {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2rem;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .feature-list li {
        padding: 1.2rem 1.5rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.05) 100%);
        border-left: 4px solid #667eea;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
        color: #333;
        font-weight: 500;
    }

    .feature-list li:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.1) 100%);
        transform: translateX(8px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
    }

    .feature-list i {
        color: #667eea;
        font-size: 1.3rem;
        min-width: 30px;
        text-align: center;
    }

    .feature-list li:nth-child(1) i { background: var(--primary-gradient); }
    .feature-list li:nth-child(2) i { background: var(--secondary-gradient); }
    .feature-list li:nth-child(3) i { background: var(--success-gradient); }
    .feature-list li:nth-child(4) i { background: var(--warning-gradient); }
    .feature-list li:nth-child(5) i { background: var(--info-gradient); }
    .feature-list li:nth-child(6) i { background: var(--primary-gradient); }
    .feature-list li:nth-child(7) i { background: var(--secondary-gradient); }
    .feature-list li:nth-child(8) i { background: var(--success-gradient); }

    .feature-list li i {
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
    }

    .feature-list li:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .stat-card {
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 2rem;
        }

        .content-card {
            padding: 1.5rem;
        }
    }
</style>

<div class="dashboard-stats">
    <div class="stat-card primary">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-number">{{ $total_users }}</div>
        <p class="stat-label">Total Pengguna</p>
        <a href="{{ route('admin.users') }}" class="stat-link"><i class="fas fa-arrow-right"></i> Kelola</a>
    </div>

    <div class="stat-card secondary">
        <div class="stat-icon"><i class="fas fa-tools"></i></div>
        <div class="stat-number">{{ $total_tools }}</div>
        <p class="stat-label">Total Alat</p>
        <a href="{{ route('admin.tools') }}" class="stat-link"><i class="fas fa-arrow-right"></i> Kelola</a>
    </div>

    <div class="stat-card success">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-number">{{ $available_tools }}</div>
        <p class="stat-label">Alat Tersedia</p>
        <a href="{{ route('admin.tools') }}" class="stat-link"><i class="fas fa-arrow-right"></i> Lihat</a>
    </div>

    <div class="stat-card info">
        <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
        <div class="stat-number">{{ $total_borrowings }}</div>
        <p class="stat-label">Total Peminjaman</p>
        <a href="{{ route('admin.borrowings') }}" class="stat-link"><i class="fas fa-arrow-right"></i> Lihat</a>
    </div>

    <div class="stat-card warning">
        <div class="stat-icon"><i class="fas fa-hourglass-start"></i></div>
        <div class="stat-number">{{ $pending_borrowings }}</div>
        <p class="stat-label">Permohonan Pending</p>
        <a href="{{ route('admin.borrowings') }}" class="stat-link"><i class="fas fa-arrow-right"></i> Proses</a>
    </div>

    <div class="stat-card primary">
        <div class="stat-icon"><i class="fas fa-exchange-alt"></i></div>
        <div class="stat-number">{{ $active_borrowings }}</div>
        <p class="stat-label">Peminjaman Aktif</p>
        <a href="{{ route('admin.borrowings') }}" class="stat-link"><i class="fas fa-arrow-right"></i> Lihat</a>
    </div>

    <div class="stat-card secondary">
        <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-number">{{ $overdue_count }}</div>
        <p class="stat-label">Barang Overdue</p>
        <a href="{{ route('admin.returns') }}" class="stat-link"><i class="fas fa-arrow-right"></i> Proses</a>
    </div>
</div>

<div class="content-card">
    <h2 class="content-title">
        <i class="fas fa-cog"></i> Fitur Admin yang Tersedia
    </h2>
    <p style="color: #666; margin-bottom: 2rem; font-size: 1.05rem;">
        Sebagai administrator, Anda memiliki akses penuh ke semua fitur sistem peminjaman alat:
    </p>
    <ul class="feature-list">
        <li>
            <i class="fas fa-sign-in-alt"></i>
            <span><strong>Login</strong> - Akses sistem dengan role administrator</span>
        </li>
        <li>
            <i class="fas fa-sign-out-alt"></i>
            <span><strong>Logout</strong> - Keluar dari sistem dengan aman</span>
        </li>
        <li>
            <i class="fas fa-users"></i>
            <span><strong>CRUD User</strong> - Kelola pengguna (admin, petugas, peminjam)</span>
        </li>
        <li>
            <i class="fas fa-tools"></i>
            <span><strong>CRUD Alat</strong> - Kelola data alat (tambah, edit, hapus, view)</span>
        </li>
        <li>
            <i class="fas fa-list"></i>
            <span><strong>CRUD Kategori</strong> - Kelola kategori alat di sistem</span>
        </li>
        <li>
            <i class="fas fa-clipboard-list"></i>
            <span><strong>CRUD Data Peminjaman</strong> - Kelola semua peminjaman di sistem</span>
        </li>
        <li>
            <i class="fas fa-undo"></i>
            <span><strong>CRUD Pengembalian</strong> - Proses dan kelola pengembalian alat</span>
        </li>
        <li>
            <i class="fas fa-history"></i>
            <span><strong>Log Aktivitas</strong> - Lihat riwayat semua aktivitas di sistem</span>
        </li>
    </ul>
</div>

@endsection
