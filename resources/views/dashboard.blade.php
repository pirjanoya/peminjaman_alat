@extends('layout')

@section('title', 'Dashboard')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --danger-gradient: linear-gradient(135deg, #f5576c 0%, #ef476f 100%);
    }

    .dashboard-container {
        padding: 0;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 70px);
    }

    /* Welcome Section */
    .welcome-card {
        background: var(--primary-gradient);
        color: white;
        padding: 3rem;
        border-radius: 15px;
        margin: 2rem 2rem 0;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    }

    .welcome-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .welcome-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
        gap: 2rem;
    }

    .welcome-text h1 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        font-weight: 800;
    }

    .welcome-text p {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    .welcome-text .wave-emoji {
        display: inline-block;
        animation: wave 0.5s ease-in-out;
    }

    @keyframes wave {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(20deg); }
        75% { transform: rotate(-20deg); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(30px); }
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        padding: 2rem;
        margin-top: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--stat-gradient);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        font-size: 2.5rem;
        background: linear-gradient(135deg, var(--stat-color, #667eea), var(--stat-color-dark, #764ba2));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0.5rem 0;
        color: #2c3e50;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #7f8c8d;
        font-weight: 600;
    }

    .stat-card.primary { --stat-gradient: var(--primary-gradient); }
    .stat-card.secondary { --stat-gradient: var(--secondary-gradient); }
    .stat-card.success { --stat-gradient: var(--success-gradient); }
    .stat-card.info { --stat-gradient: var(--info-gradient); }
    .stat-card.warning { --stat-gradient: var(--warning-gradient); }
    .stat-card.danger { --stat-gradient: var(--danger-gradient); }

    /* Content Sections */
    .content-section {
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .section-title i {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Data Table */
    .data-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .data-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: var(--primary-gradient);
        color: white;
    }

    .data-table thead th {
        padding: 1.2rem;
        font-weight: 700;
        text-align: left;
        letter-spacing: 0.5px;
    }

    .data-table tbody tr {
        border-bottom: 1px solid #ecf0f1;
        transition: all 0.3s ease;
    }

    .data-table tbody tr:hover {
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    }

    .data-table tbody td {
        padding: 1.2rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 3rem;
        color: #bdc3c7;
        margin-bottom: 1rem;
    }

    /* Badge Styles */
    .badge {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-pending {
        background: rgba(255, 193, 7, 0.15);
        color: #ff9800;
    }

    .badge-borrowed {
        background: rgba(33, 150, 243, 0.15);
        color: #2196f3;
    }

    .badge-returned {
        background: rgba(76, 175, 80, 0.15);
        color: #4caf50;
    }

    .badge-rejected {
        background: rgba(244, 67, 54, 0.15);
        color: #f44336;
    }

    .badge-overdue {
        background: rgba(244, 67, 54, 0.15);
        color: #f44336;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-sm {
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-approve {
        background: var(--success-gradient);
        color: white;
    }

    .btn-approve:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(17, 153, 142, 0.3);
    }

    .btn-reject {
        background: var(--danger-gradient);
        color: white;
    }

    .btn-reject:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(245, 87, 108, 0.3);
    }

    .btn-borrow {
        background: var(--primary-gradient);
        color: white;
    }

    .btn-borrow:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-edit {
        background: var(--info-gradient);
        color: white;
    }

    .btn-delete {
        background: #e74c3c;
        color: white;
    }

    /* Tools Grid */
    .tools-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .tool-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .tool-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .tool-card-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1.5rem;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .tool-name {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .tool-category {
        font-size: 0.85rem;
        opacity: 0.9;
    }

    .tool-card-body {
        padding: 1.5rem;
    }

    .tool-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }

    .tool-info strong {
        color: #2c3e50;
    }

    .tool-status {
        padding: 0.8rem;
        border-radius: 8px;
        background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
        color: #27ae60;
        text-align: center;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .tool-status.unavailable {
        background: linear-gradient(135deg, rgba(244, 67, 54, 0.1) 0%, rgba(239, 71, 111, 0.1) 100%);
        color: #e74c3c;
    }

    .tool-card-footer {
        padding-top: 1rem;
        border-top: 1px solid #ecf0f1;
    }

    .tool-card-footer .btn-borrow {
        width: 100%;
        padding: 0.8rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .welcome-content {
            flex-direction: column;
            gap: 1rem;
        }

        .welcome-text h1 {
            font-size: 1.5rem;
        }

        .welcome-card {
            padding: 2rem;
            margin: 1rem;
        }

        .stats-grid {
            padding: 1rem;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }

        .content-section {
            padding: 1rem;
        }

        .tools-grid {
            grid-template-columns: 1fr;
        }

        .data-table tbody td {
            padding: 0.8rem;
            font-size: 0.9rem;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-card">
        <div class="welcome-content">
            <div class="welcome-text">
                <h1 class="welcome-title">
                    <span class="wave-emoji">👋</span> 
                    Halo, {{ Auth::user()->nama ?? 'Pengguna' }}
                </h1>
                <p class="welcome-subtitle">
                    @if($userRole === 'admin')
                        Kelola semua data alat dan peminjaman
                    @elseif($userRole === 'petugas')
                        Setujui dan kelola peminjaman alat
                    @else
                        Meminjam dan kelola alat Anda
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- ADMIN DASHBOARD -->
    @if($userRole === 'admin')
        <!-- Stats Section -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <i class="fas fa-boxes stat-icon"></i>
                <h3 class="stat-number">{{ $tools_count }}</h3>
                <p class="stat-label">Total Alat</p>
            </div>
            <div class="stat-card info">
                <i class="fas fa-check-circle stat-icon"></i>
                <h3 class="stat-number">{{ $available_tools }}</h3>
                <p class="stat-label">Alat Tersedia</p>
            </div>
            <div class="stat-card secondary">
                <i class="fas fa-history stat-icon"></i>
                <h3 class="stat-number">{{ $borrowings_count }}</h3>
                <p class="stat-label">Total Peminjaman</p>
            </div>
            <div class="stat-card success">
                <i class="fas fa-spinner stat-icon"></i>
                <h3 class="stat-number">{{ $active_borrowings }}</h3>
                <p class="stat-label">Sedang Dipinjam</p>
            </div>
            <div class="stat-card warning">
                <i class="fas fa-clock stat-icon"></i>
                <h3 class="stat-number">{{ $pending_borrowings }}</h3>
                <p class="stat-label">Menunggu Persetujuan</p>
            </div>
            <div class="stat-card danger">
                <i class="fas fa-exclamation-triangle stat-icon"></i>
                <h3 class="stat-number">{{ $overdue_count }}</h3>
                <p class="stat-label">Terlambat</p>
            </div>
        </div>

        <!-- Recent Borrowings -->
        <div class="content-section">
            <h2 class="section-title">
                <i class="fas fa-history"></i> Riwayat Peminjaman Terbaru
            </h2>
            <div class="data-table">
                @if($recent_borrowings->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_borrowings as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->pengguna->nama ?? '-' }}</td>
                                    <td>{{ $borrowing->tool->name ?? '-' }}</td>
                                    <td>{{ $borrowing->quantity }}</td>
                                    <td>{{ $borrowing->borrow_date->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $borrowing->expected_return_date->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        @if($borrowing->status === 'pending')
                                            <span class="badge badge-pending">Menunggu</span>
                                        @elseif($borrowing->status === 'borrowed')
                                            @if($borrowing->isOverdue())
                                                <span class="badge badge-overdue">Terlambat</span>
                                            @else
                                                <span class="badge badge-borrowed">Dipinjam</span>
                                            @endif
                                        @elseif($borrowing->status === 'returned')
                                            <span class="badge badge-returned">Dikembalikan</span>
                                        @else
                                            <span class="badge badge-rejected">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada data peminjaman</p>
                    </div>
                @endif
            </div>
        </div>


    <!-- PETUGAS DASHBOARD -->
    @elseif($userRole === 'petugas')
        <!-- Stats Section -->
        <div class="stats-grid">
            <div class="stat-card warning">
                <i class="fas fa-hourglass stat-icon"></i>
                <h3 class="stat-number">{{ $pending_count }}</h3>
                <p class="stat-label">Menunggu Persetujuan</p>
            </div>
            <div class="stat-card success">
                <i class="fas fa-spinner stat-icon"></i>
                <h3 class="stat-number">{{ $active_count }}</h3>
                <p class="stat-label">Sedang Dipinjam</p>
            </div>
            <div class="stat-card danger">
                <i class="fas fa-exclamation-triangle stat-icon"></i>
                <h3 class="stat-number">{{ $overdue_count }}</h3>
                <p class="stat-label">Terlambat</p>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="content-section">
            <h2 class="section-title">
                <i class="fas fa-hourglass"></i> Menunggu Persetujuan
            </h2>
            <div class="data-table">
                @if($pending_borrowings->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pending_borrowings as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->pengguna->nama ?? '-' }}</td>
                                    <td>{{ $borrowing->tool->name ?? '-' }}</td>
                                    <td>{{ $borrowing->quantity }}</td>
                                    <td>{{ $borrowing->borrow_date->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $borrowing->expected_return_date->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-approve">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-reject">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <p>Tidak ada permintaan yang menunggu persetujuan</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Active Borrowings -->
        <div class="content-section">
            <h2 class="section-title">
                <i class="fas fa-spinner"></i> Sedang Dipinjam
            </h2>
            <div class="data-table">
                @if($active_borrowings->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($active_borrowings as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->pengguna->nama ?? '-' }}</td>
                                    <td>{{ $borrowing->tool->name ?? '-' }}</td>
                                    <td>{{ $borrowing->quantity }}</td>
                                    <td>{{ $borrowing->borrow_date->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $borrowing->expected_return_date->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        @if($borrowing->isOverdue())
                                            <span class="badge badge-overdue">Terlambat</span>
                                        @else
                                            <span class="badge badge-borrowed">Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Tidak ada alat yang sedang dipinjam</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Overdue Items -->
        @if($overdue_borrowings->count() > 0)
        <div class="content-section">
            <h2 class="section-title">
                <i class="fas fa-exclamation-triangle"></i> Peminjaman Terlambat
            </h2>
            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Jumlah</th>
                            <th>Tanggal Kembali</th>
                            <th>Hari Terlambat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdue_borrowings as $borrowing)
                            <tr>
                                <td>{{ $borrowing->pengguna->nama ?? '-' }}</td>
                                <td>{{ $borrowing->tool->name ?? '-' }}</td>
                                <td>{{ $borrowing->quantity }}</td>
                                <td>{{ $borrowing->expected_return_date->format('d M Y') ?? '-' }}</td>
                                <td>{{ now()->diffInDays($borrowing->expected_return_date) }} hari</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Return History -->
        <div class="content-section">
            <h2 class="section-title">
                <i class="fas fa-history"></i> Riwayat Pengembalian
            </h2>
            <div class="data-table">
                @if($returned_borrowings->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returned_borrowings as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->pengguna->nama ?? '-' }}</td>
                                    <td>{{ $borrowing->tool->name ?? '-' }}</td>
                                    <td>{{ $borrowing->quantity }}</td>
                                    <td>{{ $borrowing->borrow_date->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $borrowing->actual_return_date->format('d M Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada pengembalian</p>
                    </div>
                @endif
            </div>
        </div>

    <!-- PEMINJAM DASHBOARD -->
    @else
        <!-- Stats Section -->
        <div class="stats-grid">
            <div class="stat-card warning">
                <i class="fas fa-hourglass stat-icon"></i>
                <h3 class="stat-number">{{ $pending_count }}</h3>
                <p class="stat-label">Menunggu Persetujuan</p>
            </div>
            <div class="stat-card success">
                <i class="fas fa-spinner stat-icon"></i>
                <h3 class="stat-number">{{ $active_count }}</h3>
                <p class="stat-label">Sedang Dipinjam</p>
            </div>
            <div class="stat-card info">
                <i class="fas fa-check-circle stat-icon"></i>
                <h3 class="stat-number">{{ $returned_count }}</h3>
                <p class="stat-label">Sudah Dikembalikan</p>
            </div>
            <div class="stat-card danger">
                <i class="fas fa-exclamation-triangle stat-icon"></i>
                <h3 class="stat-number">{{ $overdue_count }}</h3>
                <p class="stat-label">Terlambat</p>
            </div>
        </div>

        <!-- Your Borrowings -->
        <div class="content-section">
            <h2 class="section-title">
                <i class="fas fa-history"></i> Riwayat Peminjaman Saya
            </h2>
            <div class="data-table">
                @if($user_borrowings->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user_borrowings as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->tool->name ?? '-' }}</td>
                                    <td>{{ $borrowing->quantity }}</td>
                                    <td>{{ $borrowing->borrow_date->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $borrowing->expected_return_date->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        @if($borrowing->status === 'pending')
                                            <span class="badge badge-pending">Menunggu</span>
                                        @elseif($borrowing->status === 'borrowed')
                                            @if($borrowing->isOverdue())
                                                <span class="badge badge-overdue">Terlambat</span>
                                            @else
                                                <span class="badge badge-borrowed">Sedang Dipinjam</span>
                                            @endif
                                        @elseif($borrowing->status === 'returned')
                                            <span class="badge badge-returned">Dikembalikan</span>
                                        @else
                                            <span class="badge badge-rejected">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Anda belum pernah meminjam alat</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Available Tools to Borrow -->
        <div class="content-section">
            
            <div class="tools-grid">
                @forelse($available_tools as $tool)
                    
                @empty
                    <div class="empty-state" style="grid-column: 1/-1;">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada alat yang tersedia untuk dipinjam</p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</div>

@endsection
