# 📧 Login System Update - Email Based Authentication

## Apa yang Berubah?

Sistem login telah diperbarui untuk menggunakan **Email dan Password** saja (bukan username lagi).

---

## 🔑 Credentials Login Terbaru

### **ADMIN**
```
Email:    admin@peminjaman.com
Password: admin123
```

### **PETUGAS**
```
Email:    petugas@peminjaman.com
Password: petugas123
```

### **PEMINJAM**
```
Email:    pirja@peminjaman.com
Password: pirja123
```

---

## 📝 Field Login di Form

Sekarang form login hanya menampilkan:
- ✅ **Email Address** (bukan username)
- ✅ **Password**

---

## 🔄 Database Changes

### Migration Baru:
- `database/migrations/2025_01_27_000001_add_email_to_pengguna_table.php`
- Menambahkan column `email` ke table `pengguna`

### Updated Files:
- `app/Models/Pengguna.php` - Tambah email ke fillable
- `database/seeders/PenggunaSeeder.php` - Update credentials dengan email

---

## 🧪 Testing

1. **Clear database dan re-seed** (opsional):
   ```bash
   php artisan migrate:refresh --seed
   ```

2. **Login dengan email**:
   - Go to `/login`
   - Masukkan email dan password
   - Click Login

3. **Redirect otomatis** sesuai role:
   - Admin → `/admin/dashboard`
   - Petugas → `/petugas/dashboard`
   - Peminjam → `/peminjam/dashboard`

---

## 📚 Documentation

Untuk info lebih lengkap tentang role-based login:
- [QUICK_START_RBAC.md](QUICK_START_RBAC.md) - Panduan cepat

---

## ⚠️ Important Notes

1. **Database Migration**: Jalankan migration untuk menambahkan column email
   ```bash
   php artisan migrate
   ```

2. **Existing Users**: Jika sudah ada data user lama, tambahkan email manual atau via tinker

3. **Form Validation**: Email harus valid dan unique

4. **Password Hash**: Semua password di-hash dengan bcrypt

---

**Status:** ✅ IMPLEMENTED  
**Version:** 2.0  
**Date:** January 27, 2026
