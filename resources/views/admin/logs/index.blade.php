@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-history"></i> Log Aktivitas
@endsection

@section('admin-content')
<style>
    .table-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow-x: auto;
    }

    table {
        margin-bottom: 0;
        width: 100%;
    }

    thead {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.05) 100%);
    }

    thead th {
        color: #333;
        font-weight: 700;
        border: none;
        padding: 1rem;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    tbody td {
        padding: 1rem;
        border-color: rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    tbody tr:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.02) 100%);
    }

    .badge-action {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .badge-create { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
    .badge-update { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
    .badge-delete { background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%); color: white; }
    .badge-approve { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .badge-reject { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; }
    .badge-return { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }

    .pagination {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        margin-top: 2rem;
    }

    .pagination a, .pagination span {
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
        text-decoration: none;
        color: #667eea;
    }

    .pagination .active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
    }

    .clear-logs-btn {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        color: white;
        border: none;
        padding: 0.8rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 1rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 style="margin: 0; font-size: 1.5rem; font-weight: 700; color: #333;">
        <i class="fas fa-list"></i> Log Aktivitas Sistem
    </h2>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-container">
    @if ($logs->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td>{{ \App\Models\User::find($log->user_id)->name ?? 'System' }}</td>
                        <td><span class="badge-action badge-{{ strtolower($log->action) }}">{{ $log->action }}</span></td>
                        <td><strong>{{ ucfirst($log->type) }}</strong></td>
                        <td>{{ $log->description }}</td>
                        <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            @if ($logs->onFirstPage())
                <span>&laquo;</span>
            @else
                <a href="{{ $logs->previousPageUrl() }}">&laquo;</a>
            @endif

            @foreach ($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                @if ($page == $logs->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($logs->hasMorePages())
                <a href="{{ $logs->nextPageUrl() }}">&raquo;</a>
            @else
                <span>&raquo;</span>
            @endif
        </div>

        <!-- Clear Logs Button -->
        <form action="{{ route('admin.logs.destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus semua log? Tindakan ini tidak dapat dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="clear-logs-btn">
                <i class="fas fa-trash"></i> Hapus Semua Log
            </button>
        </form>

    @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p style="color: #999; font-size: 1.1rem;">Tidak ada log aktivitas</p>
        </div>
    @endif
</div>

@endsection
