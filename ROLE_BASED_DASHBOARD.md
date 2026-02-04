# Role-Based Dashboard Documentation

## Overview
Sistem ini sekarang memiliki dashboard yang responsif terhadap role user. Setiap role memiliki fitur dan tampilan yang berbeda sesuai dengan tanggung jawabnya.

## 3 Role dalam Sistem

### 1. **ADMIN** (Administrator)
**Identifikasi:** `role = 'admin'`

**Fitur Utama:**
- ✅ **Kelola Alat (CRUD)**
  - Tambah alat baru
  - Edit informasi alat
  - Hapus alat
  - Lihat stok/ketersediaan

- ✅ **Lihat Dashboard Lengkap**
  - Total alat dalam sistem
  - Alat yang tersedia
  - Total peminjaman
  - Peminjaman yang sedang berjalan
  - Peminjaman menunggu persetujuan
  - Peminjaman yang terlambat

- ✅ **Lihat Riwayat Peminjaman**
  - Riwayat lengkap semua peminjaman
  - Detail peminjam, alat, dan tanggal

**Menu Sidebar:**
- Dashboard
- Kelola Alat
- Riwayat Peminjaman

---

### 2. **PETUGAS** (Officer)
**Identifikasi:** `role = 'petugas'`

**Fitur Utama:**
- ✅ **Setujui/Tolak Peminjaman**
  - Lihat daftar permintaan peminjaman yang menunggu
  - Tombol Setujui (approve) - mengubah status menjadi 'borrowed'
  - Tombol Tolak (reject) - mengubah status menjadi 'rejected'

- ✅ **Monitor Peminjaman Aktif**
  - Lihat alat yang sedang dipinjam
  - Lihat informasi peminjam
  - Identifikasi peminjaman yang terlambat

- ✅ **Lihat Riwayat Pengembalian**
  - Lihat alat yang sudah dikembalikan
  - Informasi kapan alat dikembalikan

**Menu Sidebar:**
- Dashboard
- Persetujuan (Approval Queue)

**Dashboard Stats:**
- Menunggu Persetujuan
- Sedang Dipinjam
- Terlambat

---

### 3. **PEMINJAM** (Borrower)
**Identifikasi:** `role = 'peminjam'`

**Fitur Utama:**
- ✅ **Meminjam Alat**
  - Lihat alat yang tersedia untuk dipinjam
  - Pilih alat yang ingin dipinjam
  - Isi form dengan jumlah dan tanggal kembali
  - Submit permintaan peminjaman (status: pending)

- ✅ **Lihat Riwayat Peminjaman Saya**
  - Riwayat peminjaman pribadi
  - Status setiap peminjaman
  - Identifikasi peminjaman yang terlambat

**Menu Sidebar:**
- Dashboard
- Alat Tersedia (untuk meminjam)
- Riwayat Saya

**Dashboard Stats:**
- Menunggu Persetujuan
- Sedang Dipinjam
- Sudah Dikembalikan
- Terlambat

---

## Database Schema Updates

### Tabel `pengguna`
```sql
CREATE TABLE pengguna (
    id BIGINT PRIMARY KEY,
    nama VARCHAR(255),
    email VARCHAR(255),
    username VARCHAR(255),
    password VARCHAR(255),
    role ENUM('admin', 'petugas', 'peminjam'),
    timestamps
)
```

### Tabel `borrowings` (Updated)
```sql
ALTER TABLE borrowings ADD COLUMN pengguna_id BIGINT FOREIGN KEY REFERENCES pengguna(id)
```

**Status Peminjaman:**
- `pending` - Menunggu persetujuan petugas
- `borrowed` - Disetujui dan sedang dipinjam
- `returned` - Sudah dikembalikan
- `rejected` - Ditolak oleh petugas

---

## Model Relationships

### Pengguna Model
```php
// Helper methods
$user->isAdmin()     // true jika role = admin
$user->isPetugas()   // true jika role = petugas
$user->isPeminjam()  // true jika role = peminjam

// Relationships
$user->borrowings()  // Get semua peminjaman user
```

### Borrowing Model
```php
$borrowing->pengguna   // Get data peminjam
$borrowing->tool       // Get data alat
$borrowing->isOverdue() // Check apakah terlambat
```

---

## Route Endpoints

### Authentication
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `POST /logout` - Proses logout

### Dashboard
- `GET /dashboard` - Dashboard (role-aware)

### Tools Management (Untuk semua role)
- `GET /tools` - Lihat daftar alat
- `GET /tools/{tool}` - Detail alat

### Borrowing Management
- `GET /borrowings` - Daftar peminjaman
- `GET /borrowings/create/{tool}` - Form pinjam alat
- `POST /borrowings/{tool}` - Submit permintaan pinjam
- `POST /borrowings/{borrowing}/approve` - Setujui peminjaman (petugas)
- `POST /borrowings/{borrowing}/reject` - Tolak peminjaman (petugas)
- `POST /borrowings/{borrowing}/return` - Return alat

---

## Dashboard Components

### 1. Welcome Card
- Menampilkan greeting dengan nama user
- Subtitle dinamis berdasarkan role

### 2. Stats Grid
**Admin View:**
- Total Alat
- Alat Tersedia
- Total Peminjaman
- Sedang Dipinjam
- Menunggu Persetujuan
- Terlambat

**Petugas View:**
- Menunggu Persetujuan
- Sedang Dipinjam
- Terlambat

**Peminjam View:**
- Menunggu Persetujuan
- Sedang Dipinjam
- Sudah Dikembalikan
- Terlambat

### 3. Data Tables
**Admin:**
- Riwayat Peminjaman Terbaru (10 records)
- Tools Grid dengan CRUD actions

**Petugas:**
- Approval Queue (Pending)
- Active Borrowings
- Overdue Items
- Return History

**Peminjam:**
- Riwayat Peminjaman Saya
- Tools Grid (Alat untuk dipinjam)

---

## Color Schema

Dashboard menggunakan gradient color scheme:
```css
--primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Purple */
--secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); /* Pink */
--success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);  /* Green */
--info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);      /* Blue */
--warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);   /* Yellow */
--danger-gradient: linear-gradient(135deg, #f5576c 0%, #ef476f 100%);    /* Red */
```

---

## Testing the Dashboard

### Test Accounts (Default)
- **Admin:** admin@peminjaman.com / password
- **Petugas:** petugas@peminjaman.com / password
- **Peminjam:** pirja@peminjaman.com / password

### Test Flow
1. Login dengan akun admin
2. Lihat dashboard admin dengan stats lengkap
3. Logout dan login dengan petugas
4. Lihat approval queue dan manage peminjaman
5. Logout dan login dengan peminjam
6. Coba pinjam alat dan lihat riwayat

---

## Files Modified/Created

### Modified Files:
- `app/Http/Controllers/DashboardController.php` - Add role-aware logic
- `app/Http/Controllers/BorrowingController.php` - Add approve/reject methods
- `app/Models/Pengguna.php` - Add role helper methods
- `app/Models/Borrowing.php` - Add pengguna relationship
- `resources/views/layout.blade.php` - Update sidebar with role menu
- `resources/views/dashboard.blade.php` - Complete rewrite with role-based views
- `routes/web.php` - Add approve/reject routes

### New Files:
- `database/migrations/2026_01_28_add_pengguna_id_to_borrowings_table.php` - Migration for pengguna_id

---

## Future Enhancements

- [ ] Add email notifications untuk approval/rejection
- [ ] Add fine/denda system untuk item terlambat
- [ ] Add export reports untuk admin
- [ ] Add dashboard charts dan analytics
- [ ] Add user management untuk admin
- [ ] Add borrowing history export (PDF/Excel)
- [ ] Add QR code untuk tracking alat
