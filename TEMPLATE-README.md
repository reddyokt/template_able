# Laravel 12 + Able Pro Blade Template

Template dasar untuk project Laravel baru dengan landing page dan dashboard Able Pro Bootstrap.

> **Aturan wajib:** semua halaman harus menggunakan layout Able Pro yang sudah tersedia. Jangan membuat layout/theme sendiri kecuali kebutuhan tersebut memang tidak tersedia di Able Pro. Lihat [panduan theme](docs/THEME-GUIDELINES.md) dan [aturan agent](AGENTS.md).

## Menjalankan

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000/`, `/dashboard`, atau `/dashboard/horizontal`.

## Struktur theme

- `resources/views/layouts/front.blade.php` — layout landing page.
- `resources/views/layouts/app.blade.php` — layout dashboard vertical untuk kebutuhan khusus.
- `resources/views/layouts/horizontal.blade.php` — layout dashboard horizontal.
- `resources/views/dashboard.blade.php` — dashboard default dengan horizontal navigation.
- `resources/views/dashboard/horizontal.blade.php` — contoh dashboard horizontal.
- `public/assets/` — asset CSS, JavaScript, font, dan gambar yang dipakai Blade.
- `public/able-pro/` — demo HTML asli dari paket theme untuk referensi komponen dan halaman.

## Membuat halaman baru

```blade
@extends('layouts.app')

@section('title', 'Halaman Baru')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">Isi halaman</div>
            </div>
        </div>
    </div>
@endsection
```

Tambahkan route di `routes/web.php`, lalu gunakan `route()` pada link internal.

## Aturan penggunaan theme

Panduan lengkap penggunaan theme, prosedur pengecualian, aturan asset, dan checklist review tersedia di [docs/THEME-GUIDELINES.md](docs/THEME-GUIDELINES.md).
