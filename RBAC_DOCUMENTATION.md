# Role-Based Access Control (RBAC) Documentation

## Sistem Role dan Hak Akses

Sistem Peminjaman Alat mengimplementasikan 3 role dengan hak akses yang berbeda-beda:

### 1. **ADMIN** 
**Username:** admin  
**Password:** admin123  

#### Hak Akses:
- ✅ Dashboard Admin (Analytics & Management)
- ✅ Daftar Alat (View, Create, Edit, Delete)
- ✅ Riwayat Peminjaman (View All)
- ✅ Manajemen User
- ✅ Laporan Sistem

#### Dashboard:
- Akses ke `/admin/dashboard`
- Melihat statistik lengkap sistem
- Mengelola semua alat
- Melihat semua riwayat peminjaman

---

### 2. **PETUGAS** (Staff/Operator)
**Username:** petugas  
**Password:** petugas123  

#### Hak Akses:
- ✅ Dashboard Petugas (Overview Operasional)
- ✅ Daftar Alat (View, Edit Status)
- ✅ Riwayat Peminjaman (View, Process Returns)
- ✅ Approve/Reject Peminjaman
- ✅ Update Status Alat

#### Dashboard:
- Akses ke `/petugas/dashboard`
- Melihat peminjaman yang pending
- Melihat alat yang aktif dipinjam
- Memproses pengembalian alat

---

### 3. **PEMINJAM** (Borrower/User)
**Username:** pirja  
**Password:** pirja123  

#### Hak Akses:
- ✅ Dashboard Peminjam (Personal Dashboard)
- ✅ Pinjam Alat (Browse & Request)
- ✅ Riwayat Saya (View Personal History)
- ❌ Edit/Delete Alat
- ❌ Manajemen User
- ❌ View Riwayat User Lain

#### Dashboard:
- Akses ke `/peminjam/dashboard`
- Melihat alat yang tersedia untuk dipinjam
- Melihat history peminjaman pribadi
- Request peminjaman alat

---

## Implementasi Teknis

### 1. Database Schema
```sql
-- Field role di tabel pengguna
role enum('admin', 'petugas', 'peminjam')
```

### 2. Model Methods (Pengguna.php)
```php
public function isAdmin()     { return $this->role === 'admin'; }
public function isPetugas()   { return $this->role === 'petugas'; }
public function isPeminjam()  { return $this->role === 'peminjam'; }
```

### 3. Middleware Protection
```php
// app/Http/Middleware/CheckRole.php
// Mengecek apakah user memiliki role yang sesuai

// Penggunaan di routes:
Route::middleware(['auth', 'role:admin'])->group(...)
```

### 4. Routes Configuration
```php
// Admin Routes - Only for admin users
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(...)

// Petugas Routes - Only for petugas users
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->group(...)

// Peminjam Routes - Only for peminjam users
Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->group(...)
```

### 5. Auto-Redirect pada Login
AuthController menggunakan match expression untuk redirect otomatis:
```php
$redirectUrl = match($user->role) {
    'admin' => '/admin/dashboard',
    'petugas' => '/petugas/dashboard',
    'peminjam' => '/peminjam/dashboard',
    default => '/dashboard'
};
```

### 6. Conditional Sidebar Navigation
Layout menampilkan menu berbeda berdasarkan role:
```blade
@if(Auth::user()->isAdmin())
    <!-- Admin Menu Items -->
@elseif(Auth::user()->isPetugas())
    <!-- Petugas Menu Items -->
@elseif(Auth::user()->isPeminjam())
    <!-- Peminjam Menu Items -->
@endif
```

---

## Testing Role-Based Access

### Admin Access:
1. Login dengan username: `admin` / password: `admin123`
2. Akan redirect ke `/admin/dashboard`
3. Sidebar menampilkan menu khusus admin
4. Akses routes `/admin/*` dapat dilakukan

### Petugas Access:
1. Login dengan username: `petugas` / password: `petugas123`
2. Akan redirect ke `/petugas/dashboard`
3. Sidebar menampilkan menu khusus petugas
4. Coba akses `/admin/dashboard` → akan ditolak dengan error 403

### Peminjam Access:
1. Login dengan username: `pirja` / password: `pirja123`
2. Akan redirect ke `/peminjam/dashboard`
3. Sidebar menampilkan menu khusus peminjam
4. Akses terbatas hanya ke fitur peminjaman pribadi

---

## File-File yang Dimodifikasi

### Backend:
- `app/Http/Middleware/CheckRole.php` - Middleware role checking
- `app/Http/Controllers/AuthController.php` - Role-based redirect
- `app/Http/Controllers/DashboardController.php` - Role-based redirect
- `app/Http/Controllers/AdminDashboardController.php` - Updated to use Auth::user()
- `app/Http/Controllers/PetugasDashboardController.php` - Updated to use Auth::user()
- `app/Http/Controllers/PeminjamDashboardController.php` - Updated to use Auth::user()
- `bootstrap/app.php` - Register role middleware
- `routes/web.php` - Add role protection to routes

### Frontend:
- `resources/views/layout.blade.php` - Conditional sidebar navigation
- `resources/views/admin/dashboard.blade.php` - Updated Auth calls
- `resources/views/petugas/dashboard.blade.php` - Updated Auth calls
- `resources/views/peminjam/dashboard.blade.php` - Updated Auth calls

---

## Security Notes

1. **Middleware Protection**: Semua route dengan prefix admin/petugas/peminjam dilindungi dengan middleware `role:role_name`

2. **Unauthorized Access**: User yang tidak memiliki role sesuai akan redirect ke `/dashboard` dengan error message

3. **Session Management**: Session diinvalidate saat logout untuk security

4. **Password Hashing**: Semua password di-hash dengan bcrypt

5. **CSRF Protection**: Form logout memiliki CSRF token

---

## Menambah User Baru dengan Role Tertentu

Gunakan command tinker atau buat seeder baru:

```php
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

Pengguna::create([
    'nama' => 'Nama User',
    'username' => 'username_unik',
    'password' => Hash::make('password_aman'),
    'role' => 'admin' // atau 'petugas' / 'peminjam'
]);
```

---

## Troubleshooting

### Issue: "Anda tidak memiliki akses ke halaman ini"
**Solusi**: User tidak memiliki role yang sesuai. Gunakan user yang tepat.

### Issue: Sidebar tidak update saat pindah user
**Solusi**: Clear browser cache atau hard refresh (Ctrl+F5)

### Issue: Login tidak redirect ke dashboard yang tepat
**Solusi**: Pastikan role di database sudah benar (admin/petugas/peminjam)

---

**Last Updated:** January 27, 2026  
**Version:** 1.0
