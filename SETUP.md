# 🔧 Sistem Peminjaman Alat

Aplikasi web modern untuk manajemen peminjaman alat/peralatan dengan desain yang menarik dan user-friendly.

## Fitur Utama

✨ **Dashboard Interaktif** - Visualisasi statistik peminjaman alat secara real-time

📦 **Katalog Alat** - Daftar lengkap alat dengan informasi detail dan ketersediaan

📋 **Manajemen Peminjaman** - Mudah mencatat dan melacak peminjaman alat

🎨 **Desain Modern** - Interface yang indah menggunakan Tailwind CSS

⚡ **Real-time Updates** - Status peminjaman yang selalu terkini

## Teknologi yang Digunakan

- **Laravel 11** - Framework PHP modern
- **Tailwind CSS 4** - Styling framework yang powerful
- **MySQL** - Database management
- **Vite** - Build tool yang cepat
- **Blade** - Template engine Laravel

## Instalasi dan Setup

### Prasyarat
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js dan npm
- MySQL/MariaDB

### Langkah Instalasi

1. **Clone atau ekstrak project**
   ```bash
   cd c:\laragon\www\peminjaman_alat
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Install dependensi Node.js**
   ```bash
   npm install
   ```

4. **Setup file .env**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Setup database**
   - Edit file `.env` dan sesuaikan konfigurasi database
   - Jalankan migrasi: `php artisan migrate`
   - Jalankan seeder untuk sample data: `php artisan db:seed`

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Jalankan server development**
   ```bash
   php artisan serve
   ```

9. **Di terminal terpisah, jalankan Vite dev server** (untuk hot reload CSS/JS)
   ```bash
   npm run dev
   ```

Akses aplikasi di: `http://127.0.0.1:8000`

## Default Credentials (Setelah Seeding)

- **User 1**
  - Email: john@example.com
  - Password: password

- **User 2**
  - Email: jane@example.com
  - Password: password

## Struktur Database

### Tabel Users
- id
- name
- email
- password
- timestamps

### Tabel Tools
- id
- name
- description
- category
- code (unique)
- quantity
- available_quantity
- condition
- image
- timestamps

### Tabel Borrowings
- id
- user_id (foreign key)
- tool_id (foreign key)
- quantity
- borrow_date
- expected_return_date
- actual_return_date
- status (borrowed, returned, pending)
- notes
- timestamps

## Routes Utama

| Route | Method | Deskripsi |
|-------|--------|-----------|
| `/` | GET | Dashboard |
| `/tools` | GET | Daftar semua alat |
| `/tools/{id}` | GET | Detail alat |
| `/borrowings` | GET | Riwayat peminjaman |
| `/borrowings/create/{tool_id}` | GET | Form peminjaman |
| `/borrowings/{tool_id}` | POST | Simpan peminjaman |
| `/borrowings/{id}/return` | POST | Kembalikan alat |

## Fitur yang Dapat Dikembangkan

- [ ] Autentikasi pengguna lengkap
- [ ] Role-based access control (Admin, User)
- [ ] Email notifications
- [ ] SMS reminder untuk pengembalian
- [ ] Export laporan ke PDF/Excel
- [ ] QR code untuk tracking alat
- [ ] API untuk mobile app
- [ ] Dashboard analytics yang lebih detail
- [ ] Multi-language support
- [ ] Dark mode

## Struktur Folder

```
peminjaman_alat/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── ToolController.php
│   │   └── BorrowingController.php
│   └── Models/
│       ├── User.php
│       ├── Tool.php
│       └── Borrowing.php
├── resources/
│   ├── views/
│   │   ├── layout.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── tools/
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   └── borrowings/
│   │       ├── index.blade.php
│   │       └── create.blade.php
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── routes/
│   └── web.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── config/
└── ...
```

## Tips Penggunaan

1. **Dashboard** - Lihat overview statistik peminjaman alat
2. **Katalog Alat** - Jelajahi semua alat yang tersedia dengan kategori
3. **Pinjam Alat** - Klik tombol "Pinjam" pada alat yang diinginkan
4. **Riwayat** - Pantau semua peminjaman aktif dan yang sudah dikembalikan
5. **Kembalikan** - Catat pengembalian alat langsung dari halaman riwayat

## Troubleshooting

**Masalah: CSS tidak muncul**
- Pastikan sudah menjalankan `npm run dev`
- Clear cache browser (Ctrl+Shift+Delete)

**Masalah: Database error**
- Cek konfigurasi di file `.env`
- Pastikan MySQL service berjalan
- Jalankan `php artisan migrate:fresh --seed`

**Masalah: Port 8000 sudah digunakan**
- Gunakan port lain: `php artisan serve --port=8001`

## Lisensi

MIT License

## Kontribusi

Kontribusi sangat diterima! Silakan membuat pull request dengan perbaikan atau fitur baru.

---

Dibuat dengan ❤️ untuk mempermudah manajemen peminjaman alat
