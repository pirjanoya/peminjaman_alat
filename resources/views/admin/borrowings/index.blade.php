@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-clipboard-list"></i> CRUD Data Peminjaman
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

    .badge-status {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .badge-pending { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; }
    .badge-borrowed { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
    .badge-returned { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
    .badge-rejected { background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%); color: white; }

    .action-buttons { display: flex; gap: 0.5rem; }
    .btn-sm { padding: 0.5rem 0.8rem; font-size: 0.85rem; border-radius: 6px; border: none; }

    .btn-approve {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
        text-decoration: none;
    }

    .btn-reject {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        color: white;
        text-decoration: none;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        color: white;
        cursor: pointer;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 style="margin: 0; font-size: 1.5rem; font-weight: 700; color: #333;">
        <i class="fas fa-list"></i> Daftar Peminjaman
    </h2>
    <a href="{{ route('admin.borrowings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Peminjaman
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-container">
    @if ($borrowings->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Alat</th>
                    <th>Peminjam</th>
                    <th>Qty</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($borrowings as $b)
                    <tr>
                        <td>#{{ $b->id }}</td>
                        <td>{{ $b->tool->name ?? '-' }}</td>
                        <td>{{ $b->pengguna->nama ?? '-' }}</td>
                        <td>{{ $b->quantity }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->borrow_date)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->expected_return_date)->format('d/m/Y') }}</td>
                        <td><span class="badge-status badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                        <td>
                            <div class="action-buttons">
                                @if ($b->status == 'pending')
                                    <form action="{{ route('admin.borrowings.approve', $b) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-sm btn-approve"><i class="fas fa-check"></i> Approve</button>
                                    </form>
                                    <form action="{{ route('admin.borrowings.reject', $b) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-sm btn-reject"><i class="fas fa-times"></i> Reject</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.borrowings.destroy', $b) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 3rem;">
            <i class="fas fa-inbox" style="font-size: 4rem; color: rgba(0,0,0,0.1); display: block; margin-bottom: 1rem;"></i>
            <p style="color: #999; font-size: 1.1rem;">Tidak ada data peminjaman</p>
        </div>
    @endif
</div>

@endsection
