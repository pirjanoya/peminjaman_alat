@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-tools"></i> CRUD Alat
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

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-sm-action {
        padding: 0.5rem 0.8rem;
        font-size: 0.85rem;
        border-radius: 6px;
    }

    .btn-edit {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border: none;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-edit:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
    }

    table {
        margin-bottom: 0;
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

    .badge-condition {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .badge-good {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }

    .badge-fair {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    .badge-poor {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        color: white;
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

    .empty-state p {
        color: #999;
        font-size: 1.1rem;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 style="margin: 0; font-size: 1.5rem; font-weight: 700; color: #333;">
        <i class="fas fa-list"></i> Daftar Alat
    </h2>
    <a href="{{ route('admin.tools.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Alat
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-container">
    @if ($tools->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Total</th>
                    <th>Tersedia</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tools as $tool)
                    <tr>
                        <td>#{{ $tool->id }}</td>
                        <td><strong>{{ $tool->name }}</strong></td>
                        <td>{{ $tool->category }}</td>
                        <td>{{ $tool->quantity }}</td>
                        <td>{{ $tool->available_quantity }}</td>
                        <td>
                            <span class="badge-condition badge-{{ strtolower($tool->condition) }}">
                                {{ ucfirst($tool->condition) }}
                            </span>
                        </td>
                        <td>{{ $tool->location ?? '-' }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.tools.edit', $tool) }}" class="btn-edit btn-sm-action">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.tools.destroy', $tool) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete btn-sm-action">
                                        <i class="fas fa-trash"></i> Hapus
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
            <i class="fas fa-inbox"></i>
            <p>Tidak ada data alat</p>
        </div>
    @endif
</div>

@endsection
