@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-list"></i> CRUD Kategori
@endsection

@section('admin-content')
<style>
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .category-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
    }

    .category-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 1rem;
    }

    .category-count {
        color: #667eea;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .category-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-sm {
        padding: 0.5rem 0.8rem;
        font-size: 0.85rem;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        color: white;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 style="margin: 0; font-size: 1.5rem; font-weight: 700; color: #333;">
        <i class="fas fa-list"></i> Daftar Kategori
    </h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="category-grid">
    @forelse ($categories as $cat)
        <div class="category-card">
            <div class="category-name">
                <i class="fas fa-tag"></i> {{ $cat->category }}
            </div>
            <div class="category-count">
                Tools: {{ \App\Models\Tool::where('category', $cat->category)->count() }}
            </div>
            <div class="category-actions">
                <a href="{{ route('admin.categories.edit', $cat->category) }}" class="btn-sm btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.categories.destroy', $cat->category) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-sm btn-delete">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div style="text-align: center; padding: 3rem; grid-column: 1/-1;">
            <i class="fas fa-inbox" style="font-size: 4rem; color: rgba(0,0,0,0.1); display: block; margin-bottom: 1rem;"></i>
            <p style="color: #999; font-size: 1.1rem;">Tidak ada data kategori</p>
        </div>
    @endforelse
</div>

@endsection
