# BankingApps Web Dashboard

A Laravel-based dashboard for managing bank accounts, branches, transactions, and administrative users.

## Ringkasan

Aplikasi ini adalah front-end dashboard berbasis Laravel 13 yang berfungsi sebagai konsol admin untuk berinteraksi dengan API backend Spring Boot.

Fitur utama:
- Login admin melalui API Spring Boot
- Tampilkan dan kelola akun nasabah
- Tampilkan transaksi
- Kelola cabang bank
- Kelola admin cabang dan audit log (khusus Super Admin)
- Logout dan proteksi akses per peran pengguna

## Struktur Utama

- `app/Http/Controllers`
  - `AuthController` — login, logout, dan tampilan login
  - `DashboardController` — dashboard utama admin
  - `AccountController` — daftar akun dan update status akun
  - `BranchController` — daftar cabang, pembuatan cabang baru
  - `TransactionController` — daftar transaksi
  - `AuditController` — audit log dan daftar branch admin (Super Admin)
  - `AdminController` — pendaftaran admin baru (Super Admin)
- `app/Services/SpringBootAuthService.php` — otentikasi terhadap Spring Boot API
- `app/Models/Account.php` dan `app/Models/Branch.php` — model data menggunakan Sushi untuk mengambil data dari API
- `routes/web.php` — rute aplikasi dan middleware
- `config/services.php` — konfigurasi URL API Spring Boot

## Persyaratan

- PHP ^8.3
- Laravel 13.x
- Node.js & npm
- Vite + Tailwind CSS
- API backend Spring Boot tersedia dan dapat diakses

## Instalasi

1. Clone repositori:
   ```bash
   git clone <repo-url>
   cd web-dashboard
   ```
2. Pasang dependensi PHP:
   ```bash
   composer install
   ```
3. Pasang dependensi JavaScript:
   ```bash
   npm install
   ```
4. Buat file lingkungan:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Atur URL API Spring Boot di `.env`:
   ```env
   SPRINGBOOT_API_URL=https://dev.wisnufebri.cloud/api/v1
   ```
6. Build aset frontend:
   ```bash
   npm run build
   ```

## Jalankan Aplikasi

Untuk mode pengembangan:
```bash
php artisan serve
npm run dev
```

Jika ingin menggunakan script `composer setup` yang sudah ada di `package.json`:
```bash
composer run setup
```

## Rute Penting

- `/login` — halaman login
- `/logout` — aksi logout
- `/admin/dashboard` — dashboard admin
- `/admin/accounts` — daftar akun
- `/admin/transactions` — daftar transaksi
- `/admin/branches` — daftar cabang
- `/admin/branches/create` — buat cabang baru (Super Admin)
- `/admin/audit-logs` — audit log (Super Admin)
- `/admin/branch-admins` — daftar admin cabang (Super Admin)
- `/admin/register-admin` — register admin baru (Super Admin)

## Pengaturan Peran

Aplikasi menggunakan peran yang diambil dari token JWT Spring Boot:
- `ROLE_SUPER_ADMIN` — akses penuh termasuk manajemen cabang dan admin
- peran lainnya — akses standar ke fitur admin biasa

## Catatan Tambahan

- Semua permintaan data utama menggunakan token API yang disimpan di sesi Laravel (`spring_boot_token`).
- Model `Account` dan `Branch` menggunakan paket `sushi` untuk menyajikan data yang berasal dari API sebagai model Eloquent sementara.
- Pastikan backend Spring Boot mengembalikan `token`, `role`, `accounts`, `branches`, dan `transactions` sesuai yang dibutuhkan.

## Lisensi

Aplikasi ini menggunakan lisensi MIT karena basis Laravel dan paket pendukung lainnya.
