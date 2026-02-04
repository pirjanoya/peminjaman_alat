@extends('layout')

@section('title', 'Dashboard Peminjam')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    .dashboard-container {
        padding: 2rem;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 100px);
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .dashboard-header {
        margin-bottom: 3rem;
        animation: slideDown 0.6s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dashboard-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: #333;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .dashboard-title i {
        background: var(--info-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2.8rem;
    }

    .dashboard-subtitle {
        color: #666;
        font-size: 1rem;
        margin: 0;
    }

    .welcome-role {
        display: inline-block;
        background: var(--info-gradient);
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 25px;
        font-weight: 700;
        font-size: 0.85rem;
        margin-top: 0.8rem;
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
    }

    /* Stat Cards */
    .stat-card {
        border-radius: 12px;
        overflow: hidden;
        color: white;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 1.5rem;
        animation: slideUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }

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

    .stat-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }

    .stat-card.warning { background: var(--warning-gradient); }
    .stat-card.info { background: var(--info-gradient); }
    .stat-card.success { background: var(--success-gradient); }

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

    /* Content Card */
    .content-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 2.5rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        animation: slideUp 0.8s ease-out;
    }

    .content-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(79, 172, 254, 0.15);
        border-color: rgba(79, 172, 254, 0.3);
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
        background: var(--info-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2rem;
    }

    /* Info List */
    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-list li {
        padding: 1.2rem 1.5rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, rgba(79, 172, 254, 0.08) 0%, rgba(0, 242, 254, 0.05) 100%);
        border-left: 4px solid #4facfe;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
        color: #333;
        font-weight: 500;
    }

    .info-list li:hover {
        background: linear-gradient(135deg, rgba(79, 172, 254, 0.15) 0%, rgba(0, 242, 254, 0.1) 100%);
        transform: translateX(8px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.1);
    }

    .info-list i {
        color: #4facfe;
        font-size: 1.3rem;
        min-width: 30px;
        text-align: center;
    }

    .info-list li i {
        font-weight: 900;
    }

    .info-list li:last-child {
        margin-bottom: 0;
    }

    /* Quick Links Section */
    .quick-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .quick-link-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        animation: slideUp 0.8s ease-out;
        animation-fill-mode: both;
    }

    .quick-link-card:nth-child(1) { animation-delay: 0.5s; }
    .quick-link-card:nth-child(2) { animation-delay: 0.6s; }

    .quick-link-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(79, 172, 254, 0.15);
        border-color: rgba(79, 172, 254, 0.3);
    }

    .quick-link-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        background: var(--info-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .quick-link-card h5 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 0.8rem;
    }

    .quick-link-card p {
        color: #666;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .quick-link-btn {
        display: inline-block;
        background: var(--info-gradient);
        color: white;
        padding: 0.8rem 1.8rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
    }

    .quick-link-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1.5rem;
        }

        .dashboard-title {
            font-size: 2rem;
        }

        .content-card {
            padding: 1.5rem;
        }

        .quick-links {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">
            <i class="fas fa-user"></i> Dashboard Peminjam
        </h1>
        <p class="dashboard-subtitle">Selamat datang, {{ Auth::user()->nama }}! 👋</p>
        <div class="welcome-role">
            <i class="fas fa-user-circle"></i> Peminjam
        </div>
    </div>

    <!-- Alert Messages -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan!</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="stat-number">{{ $pendingBorrowings }}</div>
                <p class="stat-label">Peminjaman Pending</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="stat-card info">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number">{{ $activeBorrowings }}</div>
                <p class="stat-label">Peminjaman Aktif</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="stat-number">{{ $completedBorrowings }}</div>
                <p class="stat-label">Peminjaman Selesai</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="content-card">
                <h2 class="content-title">
                    <i class="fas fa-book"></i> Panduan Peminjaman
                </h2>
                <p style="color: #666; margin-bottom: 2rem; font-size: 1.05rem;">
                    Berikut adalah informasi tentang peminjaman alat di sistem kami:
                </p>
                <ul class="info-list">
                    <li>
                        <i class="fas fa-search"></i>
                        <span>Jelajahi katalog alat yang tersedia untuk dipinjam</span>
                    </li>
                    <li>
                        <i class="fas fa-plus-circle"></i>
                        <span>Buat permintaan peminjaman alat yang diinginkan</span>
                    </li>
                    <li>
                        <i class="fas fa-eye"></i>
                        <span>Pantau status peminjaman Anda (pending, aktif, selesai)</span>
                    </li>
                    <li>
                        <i class="fas fa-undo"></i>
                        <span>Catat pengembalian alat setelah selesai digunakan</span>
                    </li>
                    <li>
                        <i class="fas fa-history"></i>
                        <span>Lihat riwayat lengkap semua peminjaman Anda</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
        <div class="quick-link-card">
            <div class="quick-link-icon">
                <i class="fas fa-cubes"></i>
            </div>
            <h5>Katalog Alat</h5>
            <p>Jelajahi semua alat yang tersedia untuk dipinjam dengan deskripsi lengkap.</p>
            <a href="{{ route('tools.index') }}" class="quick-link-btn">
                <i class="fas fa-arrow-right me-2"></i>Lihat Katalog
            </a>
        </div>

        <div class="quick-link-card">
            <div class="quick-link-icon">
                <i class="fas fa-history"></i>
            </div>
            <h5>Riwayat Peminjaman</h5>
            <p>Lihat semua peminjaman Anda sebelumnya dan status pengembalian.</p>
            <a href="{{ route('borrowings.index') }}" class="quick-link-btn">
                <i class="fas fa-arrow-right me-2"></i>Lihat Riwayat
            </a>
        </div>
    </div>
</div>

@endsection
    :root {
        --primary: #1e3a5f;
        --primary-dark: #0f1e3b;
        --accent: #4facfe;
        --accent-dark: #00f2fe;
        --text-light: #e0e0e0;
        --text-white: #ffffff;
        --border-color: rgba(255, 255, 255, 0.1);
        --card-bg: rgba(30, 58, 95, 0.4);
    }

    body {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        min-height: 100vh;
    }

    .dashboard-header {
        background: rgba(30, 58, 95, 0.3);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: var(--text-white);
    }

    .dashboard-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .dashboard-subtitle {
        color: var(--text-light);
        font-size: 1rem;
        margin: 0;
    }

    .stat-card {
        background: var(--card-bg);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 1.5rem;
        color: var(--text-white);
        transition: all 0.3s ease;
        height: 100%;
        margin-bottom: 1.5rem;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(79, 172, 254, 0.3);
        box-shadow: 0 10px 40px rgba(79, 172, 254, 0.1);
    }

    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        font-family: 'Playfair Display', serif;
    }

    .stat-label {
        font-size: 0.9rem;
        color: var(--text-light);
        margin: 0;
    }

    .content-card {
        background: var(--card-bg);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 2rem;
        color: var(--text-white);
        transition: all 0.3s ease;
    }

    .content-card:hover {
        border-color: rgba(79, 172, 254, 0.3);
        box-shadow: 0 10px 40px rgba(79, 172, 254, 0.1);
    }

    .content-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .content-title i {
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 1.8rem;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-list li {
        padding: 1rem;
        margin-bottom: 0.8rem;
        background: rgba(255, 255, 255, 0.05);
        border-left: 4px solid var(--accent);
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .info-list li:hover {
        background: rgba(79, 172, 254, 0.15);
        transform: translateX(5px);
    }

    .info-list i {
        color: var(--accent);
        font-size: 1.2rem;
        min-width: 30px;
        text-align: center;
    }

    .welcome-role {
        display: inline-block;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
        color: var(--primary-dark);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .container-fluid {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
    }

    @media (max-width: 768px) {
        .dashboard-title {
            font-size: 1.8rem;
        }

        .dashboard-header {
            padding: 1.5rem;
        }

        .container-fluid {
            padding: 1rem;
        }
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">
            <i class="fas fa-user"></i> Dashboard Peminjam
        </h1>
        <p class="dashboard-subtitle">Selamat datang, {{ Auth::user()->nama }}!</p>
        <div class="welcome-role">
            <i class="fas fa-user-circle"></i> Peminjam
        </div>
    </div>

    <!-- Alert Messages -->
    @if($errors->any())
        <div style="background: rgba(220, 53, 69, 0.15); border: 1px solid rgba(220, 53, 69, 0.3); color: #ff6b7a; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem;">
            <strong>Terjadi kesalahan!</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(session('success'))
        <div style="background: rgba(56, 239, 125, 0.15); border: 1px solid rgba(56, 239, 125, 0.3); color: #38ef7d; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row" style="margin-bottom: 2rem;">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number">{{ $pendingBorrowings }}</div>
                <p class="stat-label">Peminjaman Pending</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number">{{ $activeBorrowings }}</div>
                <p class="stat-label">Peminjaman Aktif</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="stat-number">{{ $completedBorrowings }}</div>
                <p class="stat-label">Peminjaman Selesai</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <div class="col-lg-12">
            <div class="content-card">
                <h2 class="content-title">
                    <i class="fas fa-book"></i> Panduan Peminjaman
                </h2>
                <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                    Berikut adalah informasi tentang peminjaman alat di sistem kami:
                </p>
                <ul class="info-list">
                    <li>
                        <i class="fas fa-search"></i>
                        <span>Jelajahi katalog alat yang tersedia untuk dipinjam</span>
                    </li>
                    <li>
                        <i class="fas fa-plus-circle"></i>
                        <span>Buat permintaan peminjaman alat yang diinginkan</span>
                    </li>
                    <li>
                        <i class="fas fa-eye"></i>
                        <span>Pantau status peminjaman Anda (pending, aktif, selesai)</span>
                    </li>
                    <li>
                        <i class="fas fa-undo"></i>
                        <span>Catat pengembalian alat setelah selesai digunakan</span>
                    </li>
                    <li>
                        <i class="fas fa-history"></i>
                        <span>Lihat riwayat lengkap semua peminjaman Anda</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row" style="margin-top: 2rem;">
        <div class="col-lg-6" style="margin-bottom: 1.5rem;">
            <div class="content-card" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    <i class="fas fa-cubes"></i>
                </div>
                <h5 style="font-size: 1.3rem; margin-bottom: 0.5rem;">Lihat Katalog Alat</h5>
                <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.9rem;">Jelajahi semua alat yang tersedia untuk dipinjam</p>
                <a href="{{ route('tools.index') }}" style="display: inline-block; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%); color: var(--primary-dark); padding: 0.8rem 1.5rem; border-radius: 10px; text-decoration: none; font-weight: 700; transition: all 0.3s ease;">Buka Katalog</a>
            </div>
        </div>
        <div class="col-lg-6" style="margin-bottom: 1.5rem;">
            <div class="content-card" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    <i class="fas fa-history"></i>
                </div>
                <h5 style="font-size: 1.3rem; margin-bottom: 0.5rem;">Riwayat Peminjaman</h5>
                <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.9rem;">Lihat semua peminjaman Anda sebelumnya</p>
                <a href="{{ route('borrowings.index') }}" style="display: inline-block; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%); color: var(--primary-dark); padding: 0.8rem 1.5rem; border-radius: 10px; text-decoration: none; font-weight: 700; transition: all 0.3s ease;">Lihat Riwayat</a>
            </div>
        </div>
    </div>
</div>

@endsection
