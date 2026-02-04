# 🚀 Panduan Menjalankan Sistem Peminjaman Alat

## Step-by-Step Menjalankan Aplikasi

### 1. Persiapan Awal

Buka terminal PowerShell atau Command Prompt di direktori project:

```powershell
cd c:\laragon\www\peminjaman_alat
```

### 2. Install Dependensi PHP (Jika Belum)

```powershell
composer install
```

Output yang diharapkan:
```
Loading composer repositories with package information
Updating dependencies
...
✓ Successfully installed
```

### 3. Install Dependensi Node.js (Jika Belum)

```powershell
npm install
```

### 4. Konfigurasi Database

**Edit file `.env`** (buka dengan notepad atau text editor):

Cari section database dan sesuaikan dengan konfigurasi MySQL Anda:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peminjaman_alat
DB_USERNAME=root
DB_PASSWORD=
```

Jika menggunakan Laragon, biasanya:
- Host: 127.0.0.1
- Username: root  
- Password: (kosong)

### 5. Buat Database (Jika Belum Ada)

Buka MySQL client atau Laragon MySQL console:

```sql
CREATE DATABASE peminjaman_alat;
```

### 6. Jalankan Migrasi Database

```powershell
php artisan migrate
```

Output yang diharapkan:
```
Migration table created successfully.
Migrating: 2025_01_16_000001_create_tools_table
...
✓ Migrations completed
```

### 7. Isi Data Dummy (Seeding)

```powershell
php artisan db:seed
```

Output yang diharapkan:
```
  Seeded: Database\Seeders\DatabaseSeeder
✓ Database seeding completed successfully.
```

### 8. Jalankan Development Server

**Terminal 1** - Laravel Server:

```powershell
php artisan serve
```

Output yang diharapkan:
```
  INFO  Server running on [http://127.0.0.1:8000].

  Press Ctrl+C to stop the server
```

**Terminal 2 (Baru)** - Vite Dev Server (untuk hot reload CSS/JS):

```powershell
npm run dev
```

Output yang diharapkan:
```
VITE v5.0.0  ready in 234 ms

➜  Local:   http://localhost:5173/
➜  press h to show help
```

### 9. Buka Aplikasi di Browser

Akses melalui salah satu URL:
- 🌐 **http://127.0.0.1:8000** (Production)
- 🌐 **http://localhost:5173** (Development dengan hot reload)

## 📊 Halaman-Halaman yang Tersedia

### Dashboard (`/`)
- Statistik total alat, peminjaman, peminjaman aktif, dan terlambat
- Quick actions untuk navigasi cepat

### Katalog Alat (`/tools`)
- Grid view semua alat yang tersedia
- Filter by category
- Informasi ketersediaan
- Tombol detail dan pinjam

### Detail Alat (`/tools/{id}`)
- Informasi lengkap alat
- Spesifikasi dan kondisi
- Riwayat peminjaman terbaru
- Tombol pinjam

### Form Peminjaman (`/borrowings/create/{id}`)
- Formulir lengkap untuk peminjaman
- Validasi jumlah dan tanggal
- Konfirmasi sebelum submit

### Riwayat Peminjaman (`/borrowings`)
- Tabel semua peminjaman
- Filter by status
- Info detail peminjam dan alat
- Tombol kembalikan alat

## 🧪 Data Dummy yang Tersedia

### User yang Sudah Ada:

1. **John Doe**
   - Email: john@example.com

2. **Jane Smith**
   - Email: jane@example.com

### Alat yang Sudah Ada:

1. **Bor Listrik Makita** (DRL-001) - 2 tersedia
2. **Gergaji Tangan Profesional** (SAW-001) - 4 tersedia
3. **Obeng Set 24 Pcs** (SCD-001) - 8 tersedia
4. **Multimeter Digital** (MUL-001) - 1 tersedia
5. **Palu Besi 2 Kg** (HAM-001) - 5 tersedia
6. **Tangga Lipat Aluminium** (LAD-001) - 3 tersedia
7. **Mata Gerinda Set 10 Pcs** (GRD-001) - 12 tersedia
8. **Kotak Alat Plastik Besar** (BOX-001) - 6 tersedia

### Peminjaman yang Sudah Ada:

- John meminjam Bor Listrik (1 unit) - Sedang dipinjam
- Jane meminjam Gergaji Tangan (2 unit) - Sudah dikembalikan
- John meminjam Obeng Set (1 unit) - Sedang dipinjam

## ⚠️ Reset Database

Jika ingin menghapus semua data dan mulai dari awal:

```powershell
php artisan migrate:fresh --seed
```

**Hati-hati!** Perintah ini akan:
- ❌ Menghapus semua tabel
- ✅ Membuat tabel baru
- ✅ Mengisi data dummy

## 🐛 Troubleshooting

### Masalah: "PDOException: SQLSTATE[HY000]"
**Solusi:**
- Pastikan MySQL service berjalan (Laragon)
- Cek konfigurasi DB di file `.env`
- Pastikan database sudah dibuat

### Masalah: "Class App\Models\Tool not found"
**Solusi:**
```powershell
composer dump-autoload
```

### Masalah: CSS/JavaScript tidak tampil
**Solusi:**
- Pastikan `npm run dev` berjalan di terminal terpisah
- Clear browser cache (Ctrl+Shift+Delete)
- Reload halaman (Ctrl+F5)

### Masalah: "Port 8000 already in use"
**Solusi:**
```powershell
php artisan serve --port=8001
```

### Masalah: Migrasi gagal
**Solusi:**
```powershell
php artisan migrate --fresh
```

## 🎨 Kustomisasi

### Mengubah Warna Tema

Edit file `tailwind.config.js` untuk mengubah warna:

```javascript
theme: {
    extend: {
        colors: {
            primary: '#3B82F6',  // Ubah warna primer
            // ...
        }
    }
}
```

### Menambah Alat Baru

```powershell
php artisan tinker
```

```php
App\Models\Tool::create([
    'name' => 'Nama Alat',
    'description' => 'Deskripsi',
    'category' => 'Kategori',
    'code' => 'CODE-001',
    'quantity' => 5,
    'available_quantity' => 5,
    'condition' => 'good'
]);
```

## 📚 Resource Berguna

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Blade Template Engine](https://laravel.com/docs/blade)

## ✨ Tips & Trik

1. **Hot Reload CSS/JS**: Pastikan `npm run dev` berjalan untuk development
2. **Database Inspector**: Gunakan `php artisan tinker` untuk query cepat
3. **Clear Cache**: `php artisan cache:clear` jika ada perubahan config
4. **View Cache**: `php artisan view:clear` jika view tidak update
5. **Logs**: Cek `storage/logs/laravel.log` untuk error details

---

Happy Coding! 🚀
