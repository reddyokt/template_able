# Laravel 12 + Able Pro Blade Template

Template Laravel 12 dengan Able Pro Bootstrap 5 yang sudah dipisahkan menjadi landing page, dashboard vertical, dan dashboard horizontal.

## Route Demo

| URL | Layout |
| --- | --- |
| `/` | Front/landing page |
| `/dashboard` | Dashboard default dengan horizontal navigation |
| `/dashboard/horizontal` | Alias dashboard dengan horizontal navigation |

## Instalasi

```bash
git clone https://github.com/reddyokt/template_able.git nama-project
cd nama-project
composer install
```

Buat environment dan application key:

```bash
cp .env.example .env
php artisan key:generate
```

Di Windows, gunakan `copy .env.example .env` sebagai pengganti `cp`.

Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Struktur Layout

- `resources/views/layouts/front.blade.php` — layout landing page.
- `resources/views/layouts/app.blade.php` — layout dashboard vertical untuk kebutuhan khusus.
- `resources/views/layouts/horizontal.blade.php` — layout dashboard horizontal.
- `resources/views/layouts/partials/` — partial sidebar, topbar, footer, customizer, dan scripts.
- `resources/views/dashboard/partials/content.blade.php` — konten dashboard yang dipakai ulang oleh dua mode navigasi.
- `public/assets/` — asset CSS, JavaScript, font, icon, dan gambar Able Pro.
- `public/able-pro/` — demo HTML Able Pro untuk referensi komponen.

## Membuat Halaman

Halaman admin standar menggunakan layout vertical:

```blade
@extends('layouts.app')

@section('title', 'Halaman Baru')

@section('content')
    <div class="card">
        <div class="card-body">Isi halaman</div>
    </div>
@endsection
```

Untuk halaman yang membutuhkan navigasi horizontal, gunakan `@extends('layouts.horizontal')`. Halaman publik/landing menggunakan `@extends('layouts.front')`.

Gunakan route Laravel untuk link internal dan helper asset untuk asset theme:

```blade
<a href="{{ route('dashboard') }}">Dashboard</a>
<img src="{{ asset('assets/images/logo-dark.svg') }}" alt="Logo">
```

## Panduan Theme

Gunakan komponen, class, warna, spacing, icon, card, table, form, modal, dan plugin dari Able Pro. Jangan membuat sidebar, header, footer, atau framework UI baru jika komponen theme sudah tersedia.

Panduan lengkap tersedia di [`docs/THEME-GUIDELINES.md`](docs/THEME-GUIDELINES.md), sedangkan aturan coding agent tersedia di [`AGENTS.md`](AGENTS.md).

## Validasi

```bash
php artisan view:cache
php artisan test
```

## Lisensi Theme

Able Pro adalah theme pihak ketiga. Gunakan asset sesuai lisensi pembelian dari sumber resminya dan jangan mendistribusikan asset theme di luar hak penggunaan yang dimiliki.

## Repository

https://github.com/reddyokt/template_able
