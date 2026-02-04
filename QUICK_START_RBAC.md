# 🚀 Quick Start Guide - Role-Based Login

## Apa yang Baru?

Sistem sekarang memiliki **3 role dengan hak akses berbeda** seperti yang diminta di PDF:

- **ADMIN** → Manajemen lengkap sistem
- **PETUGAS** → Operator peminjaman alat
- **PEMINJAM** → User reguler yang meminjam alat

---

## Login Credentials untuk Testing

### 1️⃣ **ADMIN**
```
Email: admin@peminjaman.com
Password: admin123
```
👉 Akan masuk ke: `/admin/dashboard`

### 2️⃣ **PETUGAS** 
```
Email: petugas@peminjaman.com
Password: petugas123
```
👉 Akan masuk ke: `/petugas/dashboard`

### 3️⃣ **PEMINJAM**
```
Email: pirja@peminjaman.com
Password: pirja123
```
👉 Akan masuk ke: `/peminjam/dashboard`

---

## Fitur Utama

### ✨ Auto-Redirect pada Login
Setiap user akan otomatis diarahkan ke dashboard sesuai rolenya setelah login berhasil.

### 🔐 Route Protection
- Routes admin hanya bisa diakses oleh admin
- Routes petugas hanya bisa diakses oleh petugas
- Routes peminjam hanya bisa diakses oleh peminjam

Jika mencoba akses route yang tidak boleh:
```
❌ Anda tidak memiliki akses ke halaman ini.
```

### 🎨 Sidebar Dynamic
Menu sidebar akan berubah sesuai role user yang login.

---

## Cara Testing

### Test Admin:
1. Buka `/login`
2. Masukkan: `admin@peminjaman.com` / `admin123`
3. Klik Login
4. ✅ Akan redirect ke `/admin/dashboard`
5. Sidebar menampilkan menu admin

### Test Petugas:
1. Logout dari admin (atau buka tab baru)
2. Login dengan: `petugas@peminjaman.com` / `petugas123`
3. ✅ Akan redirect ke `/petugas/dashboard`
4. Sidebar menampilkan menu petugas

### Test Peminjam:
1. Logout dari petugas
2. Login dengan: `pirja@peminjaman.com` / `pirja123`
3. ✅ Akan redirect ke `/peminjam/dashboard`
4. Sidebar menampilkan menu peminjam

---

## Test Authorization

### ❌ Access Denied Test:

**Sebagai Peminjam, coba akses admin:**
1. Login sebagai peminjam (pirja@peminjaman.com)
2. Coba akses `/admin/dashboard` di URL bar
3. ✅ Akan ditolak dengan error message

**Sebagai Petugas, coba akses admin:**
1. Login sebagai petugas (petugas@peminjaman.com)
2. Coba akses `/admin/dashboard`
3. ✅ Akan ditolak dengan error message

---

## File Dokumentasi

Untuk dokumentasi lebih lengkap, baca:
- **`RBAC_DOCUMENTATION.md`** - Dokumentasi teknis lengkap
- **`RBAC_IMPLEMENTATION.md`** - Summary implementasi

---

## Troubleshooting

### ❓ Q: Login tapi tidak redirect ke dashboard
**A:** Clear cache browser (Ctrl+Shift+Delete) atau hard refresh (Ctrl+F5)

### ❓ Q: Sidebar masih menampilkan menu lama
**A:** Logout dan login lagi, atau clear browser cache

### ❓ Q: "Anda tidak memiliki akses ke halaman ini"
**A:** Role Anda tidak sesuai dengan hak akses halaman. Gunakan user yang tepat.

---

## Fitur Login Bonus ✨

Semua kali login yang berhasil akan menampilkan:

```
✅ Notifikasi kotak HIJAU dengan pesan "Login berhasil!"
```

Ini sudah diimplementasikan di task sebelumnya!

---

## Sidebar Animation 🎬

Sidebar juga sudah memiliki animasi smooth:
- Slide keluar dari kiri (seperti aplikasi X)
- Dark overlay di background saat terbuka
- Bisa ditutup dengan klik overlay

---

**Ready to test?** 🎉  
Login sekarang dengan salah satu credentials di atas!

---

**Last Updated:** January 27, 2026
