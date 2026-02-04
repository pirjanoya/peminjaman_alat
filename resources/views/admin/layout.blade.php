@extends('layout')

@section('title', 'Admin Panel')

@section('content')
<style>
    .admin-container {
        display: flex;
        min-height: calc(100vh - 100px);
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .admin-sidebar {
        width: 280px;
        background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
        box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        position: fixed;
        height: calc(100vh - 100px);
        overflow-y: auto;
        top: 80px;
        left: 0;
        z-index: 100;
    }

    .admin-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .admin-sidebar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
    }

    .admin-sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 3px;
    }

    .admin-sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.5);
    }

    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-title {
        color: white;
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sidebar-title i {
        font-size: 1.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .sidebar-menu {
        padding: 1rem 0;
        list-style: none;
        margin: 0;
    }

    .sidebar-menu-group {
        margin-bottom: 1.5rem;
    }

    .sidebar-menu-group-title {
        color: rgba(255,255,255,0.5);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 0.5rem 1.5rem;
        font-weight: 700;
    }

    .sidebar-menu-item {
        margin: 0.3rem 0.5rem;
    }

    .sidebar-menu-item a {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: rgba(255,255,255,0.8);
        padding: 0.8rem 1.2rem;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    .sidebar-menu-item a i {
        width: 20px;
        text-align: center;
        font-size: 1.1rem;
    }

    .sidebar-menu-item a:hover {
        background: rgba(255,255,255,0.1);
        color: white;
        transform: translateX(4px);
    }

    .sidebar-menu-item a.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .admin-main {
        margin-left: 280px;
        flex: 1;
        padding: 2rem;
    }

    .admin-header {
        margin-bottom: 2rem;
    }

    .admin-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 800;
        color: #333;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .admin-title i {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .admin-breadcrumb {
        font-size: 0.9rem;
        color: #666;
    }

    .admin-breadcrumb a {
        color: #667eea;
        text-decoration: none;
        margin: 0 0.3rem;
    }

    .admin-breadcrumb a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .admin-sidebar {
            width: 100%;
            height: auto;
            position: relative;
            top: auto;
        }

        .admin-main {
            margin-left: 0;
            padding: 1rem;
        }

        .sidebar-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .sidebar-menu-item a {
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
        }
    }

    .logout-btn {
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .logout-btn a {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #ff6b6b;
        padding: 0.8rem 1.2rem;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
        margin: 0 0.5rem;
    }

    .logout-btn a:hover {
        background: rgba(255, 107, 107, 0.1);
        color: #ff5252;
    }
</style>

<div class="admin-container">
    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h1 class="sidebar-title">
                <i class="fas fa-shield-alt"></i>
                Admin Panel
            </h1>
        </div>

        <ul class="sidebar-menu">
            <!-- Dashboard -->
            <li class="sidebar-menu-group">
                <div class="sidebar-menu-group-title">Menu Utama</div>
                <ul class="sidebar-menu" style="padding: 0; margin: 0;">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.dashboard') }}" class="@if(Route::is('admin.dashboard')) active @endif">
                            <i class="fas fa-home"></i>
                            Dashboard
                        </a>
                    </li>
                </ul>
            </li>

            <!-- User Management -->
            <li class="sidebar-menu-group">
                <div class="sidebar-menu-group-title">Manajemen Data</div>
                <ul class="sidebar-menu" style="padding: 0; margin: 0;">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.users') }}" class="@if(Route::is('admin.users*')) active @endif">
                            <i class="fas fa-users"></i>
                            CRUD User
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.tools') }}" class="@if(Route::is('admin.tools*')) active @endif">
                            <i class="fas fa-tools"></i>
                            CRUD Alat
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.categories') }}" class="@if(Route::is('admin.categories*')) active @endif">
                            <i class="fas fa-list"></i>
                            CRUD Kategori
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Borrowing Management -->
            <li class="sidebar-menu-group">
                <div class="sidebar-menu-group-title">Peminjaman</div>
                <ul class="sidebar-menu" style="padding: 0; margin: 0;">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.borrowings') }}" class="@if(Route::is('admin.borrowings')) active @endif">
                            <i class="fas fa-clipboard-list"></i>
                            CRUD Data Peminjaman
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.returns') }}" class="@if(Route::is('admin.returns')) active @endif">
                            <i class="fas fa-undo"></i>
                            CRUD Pengembalian
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Logs -->
            <li class="sidebar-menu-group">
                <div class="sidebar-menu-group-title">Sistem</div>
                <ul class="sidebar-menu" style="padding: 0; margin: 0;">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.logs') }}" class="@if(Route::is('admin.logs*')) active @endif">
                            <i class="fas fa-history"></i>
                            Log Aktivitas
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Logout -->
            <li class="logout-btn">
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer; padding: 0; display: flex; align-items: center; gap: 1rem; color: #ff6b6b; padding: 0.8rem 1.2rem; border-radius: 6px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; margin: 0 0.5rem;">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Admin Header -->
        <div class="admin-header">
            <h1 class="admin-title">
                @yield('admin-title', 'Admin Panel')
                @isset($admin_icon)
                    <i class="{{ $admin_icon }}"></i>
                @endisset
            </h1>
            @yield('admin-breadcrumb')
        </div>

        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h4 class="alert-heading">
                    <i class="fas fa-exclamation-circle"></i>
                    Terjadi Kesalahan
                </h4>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Admin Content -->
        @yield('admin-content')
    </main>
</div>

<script>
    // Set active menu item based on current route
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        const menuItems = document.querySelectorAll('.sidebar-menu-item a');
        
        menuItems.forEach(item => {
            if (item.getAttribute('href') === currentPath) {
                item.classList.add('active');
            }
        });
    });
</script>
@endsection
