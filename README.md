# e-Arsip v1.0 - Digital Archiving System

Aplikasi manajemen arsip surat berbasis web dengan fitur Approval Workflow untuk mengelola surat masuk dan keluar secara digital.

## Fitur Utama

1. **Role Based Access Control (RBAC)**
   - Role Admin: Akses penuh ke semua resource, bisa menyetujui/menolak surat
   - Role Anggota: Akses terbatas, hanya bisa mengelola surat miliknya sendiri

2. **Approval Workflow**
   - Pengajuan surat dengan status "Menunggu Persetujuan"
   - Penolakan dengan alasan penolakan yang terlihat oleh pengirim
   - Persetujuan surat dengan penomoran otomatis oleh HRD
   - Revisi surat otomatis reset status ke "Menunggu Persetujuan"

3. **Digital Archiving**
   - Upload file surat dalam format PDF
   - Upload lampiran tambahan
   - Penyimpanan file dengan visibility private
   - Akses file publik melalui storage link

4. **Database Notifications**
   - Notifikasi untuk status persetujuan surat
   - Notifikasi terintegrasi dengan Filament panel

5. **Data Isolation**
   - Anggota hanya dapat melihat dan mengelola surat miliknya sendiri
   - Admin dapat melihat dan mengelola semua surat

## Tech Stack

- **Framework:** Laravel 11
- **PHP Version:** PHP 8.2
- **Admin Panel:** Filament v3.3
- **Permission Management:** Spatie Laravel Permission
- **Notifications:** Laravel Notifications
- **Database:** MySQL/PostgreSQL

## Prasyarat

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL atau PostgreSQL
- Git

## Cara Install

1. **Clone repository**
   ```bash
   git clone <repository-url>
   cd e-arsip
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database**
   
   Edit file `.env` dan sesuaikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=e_arsip
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Jalankan migration dan seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Setup storage link**
   ```bash
   php artisan storage:link
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Jalankan server**
   ```bash
   php artisan serve
   ```

9. **Akses aplikasi**
   
   Buka browser dan akses: `http://127.0.0.1:8000`

## Akun Default

Setelah menjalankan seeder, Anda dapat login dengan akun berikut:

### Admin (HRD)
- **Email:** admin@example.com
- **Password:** password123
- **Hak Akses:** Penuh (semua resource dan approval workflow)

### Anggota (Staff)
- **Email:** anggota@example.com
- **Password:** password123
- **Hak Akses:** Terbatas (hanya surat milik sendiri)

## Struktur Database

### Tabel Utama
- `users`: Data pengguna dengan role dan permissions
- `surats`: Data surat dengan workflow status
- `kategoris`: Kategori surat
- `notifications`: Notifikasi database

### Kolom Workflow pada Tabel Surats
- `user_id`: ID pengirim surat
- `status`: Status persetujuan (Menunggu Persetujuan, Disetujui, Ditolak)
- `file_surat`: File surat utama
- `alasan_penolakan`: Alasan penolakan dari HRD
- `nomor_surat`: Nomor surat (diisi oleh HRD setelah disetujui)

## Konfigurasi

### Filament Panel
- Panel ID: admin
- Path: Root domain (/)
- Brand Name: e-Arsip
- Primary Color: Indigo
- Font: Poppins

### Security
- Semua file disimpan dengan visibility private
- Akses file publik melalui storage link
- Password di-hash menggunakan bcrypt
- CSRF protection aktif

## Maintenance

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Generate Permissions
```bash
php artisan shield:generate
```

### Sync Admin Permissions
```bash
php artisan app:sync-admin-permissions
```

## Deployment

Pastikan untuk menjalankan perintah berikut setelah deployment:

```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
```

## Kontribusi

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Proyek ini dilisensikan di bawah MIT License.

## Kontak

Untuk pertanyaan dan dukungan, silakan hubungi tim pengembang.

---

**e-Arsip v1.0** - Solusi Digital Archiving Modern
