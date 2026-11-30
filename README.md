# Laravel 12 + Able Pro Blade Template

Template dasar Laravel 12 dengan layout dan komponen UI **Able Pro Bootstrap 5** yang siap digunakan untuk project baru.

Repository ini dibuat agar pembuatan project Laravel baru menjadi lebih cepat. Tidak perlu memulai dari awal karena struktur Laravel, layout Blade, asset theme, dashboard, dan dokumentasi sudah tersedia.

## Fitur

- Laravel Framework 12
- PHP 8.2+
- Layout Blade Able Pro
- Bootstrap 5
- Responsive admin dashboard
- Sidebar, header, footer, dan theme customizer
- Asset CSS, JavaScript, font, icon, dan gambar
- Contoh dashboard
- Demo halaman dan komponen Able Pro
- Aturan penggunaan theme untuk developer dan AI coding agent

## Demo

Setelah project dijalankan, buka:

```text
http://127.0.0.1:8000/
atau:
http://127.0.0.1:8000/dashboard
Instalasi
Clone repository:
git clone https://github.com/reddyokt/template_able.git nama-project
cd nama-project
Install dependency Laravel:
composer install
Buat file environment.
Windows
copy .env.example .env
Linux/macOS
cp .env.example .env
Generate application key:
php artisan key:generate
Jalankan migration:
php artisan migrate
Jalankan aplikasi:
php artisan serve
Buka:
http://127.0.0.1:8000
Struktur Theme
resources/views/layouts/app.blade.php
Layout utama Able Pro yang wajib digunakan oleh halaman Blade.
resources/views/dashboard.blade.php
Contoh halaman dashboard yang sudah menggunakan layout Able Pro.
public/assets/
Asset CSS, JavaScript, font, icon, gambar, dan plugin theme.
public/able-pro/
Demo HTML asli Able Pro yang dapat digunakan sebagai referensi komponen dan halaman.
AGENTS.md
Aturan wajib untuk developer dan AI coding agent.
docs/THEME-GUIDELINES.md
Panduan lengkap penggunaan Able Pro Theme.
Membuat Halaman Baru
Semua halaman admin baru wajib menggunakan layout yang sudah tersedia:
@extends('layouts.app')

@section('title', 'Halaman Baru')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Judul Halaman</h5>
                </div>

                <div class="card-body">
                    Isi halaman di sini.
                </div>
            </div>
        </div>
    </div>
@endsection
Tambahkan route di routes/web.php:
use Illuminate\Support\Facades\Route;

Route::view('/users', 'users.index')->name('users.index');
Aturan Penggunaan Theme
Setiap halaman wajib menggunakan layout Able Pro yang sudah tersedia.
Dilarang membuat layout sendiri seperti:
- layouts/master.blade.php
- layouts/admin.blade.php
- layouts/dashboard.blade.php
- Sidebar baru
- Header baru
- Footer baru
- Theme atau framework UI lain
Gunakan:
@extends('layouts.app')
Gunakan komponen, class, warna, typography, spacing, icon, card, table, form, modal, dan plugin dari Able Pro.
Pengecualian
Layout atau komponen baru hanya boleh dibuat apabila fitur yang dibutuhkan benar-benar tidak tersedia di Able Pro.
Jika terdapat pengecualian:
1. Pastikan komponen Able Pro sudah dicari terlebih dahulu.
2. Jelaskan alasan komponen baru diperlukan.
3. Tetap ikuti gaya visual Able Pro.
4. Buat component atau partial sekecil dan sereusable mungkin.
5. Jangan mengganti layout global tanpa persetujuan.
Panduan lengkap tersedia di:
docs/THEME-GUIDELINES.md
Asset Theme
Gunakan helper Laravel untuk memanggil asset:
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

<img src="{{ asset('assets/images/logo-dark.svg') }}" alt="Logo">
Hindari penggunaan path relatif seperti:
../assets/css/style.css
Frontend Dependency
Layout utama menggunakan asset theme yang sudah tersedia di public/assets, sehingga halaman dashboard dapat langsung digunakan tanpa proses build frontend tambahan.
Jika membutuhkan dependency frontend Laravel standar:
npm install
npm run dev
Testing
Jalankan test Laravel:
php artisan test
Validasi Blade:
php artisan view:cache
Environment
File .env tidak disertakan ke repository. Gunakan .env.example sebagai acuan konfigurasi environment.
Jangan commit:
- .env
- credential database
- API key
- token
- password
- file sensitif lainnya
Lisensi Theme
Able Pro merupakan theme pihak ketiga. Asset dan komponen theme harus digunakan sesuai lisensi pembelian dan ketentuan lisensi dari sumber resmi theme.
Jangan mendistribusikan ulang asset theme di luar hak penggunaan lisensi yang dimiliki.
Author
Created by reddyokt
Repository:
https://github.com/reddyokt/template_able
