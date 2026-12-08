# Panduan Wajib Penggunaan Able Pro Theme

## Tujuan

Template ini dibuat agar setiap project baru memiliki tampilan yang konsisten. Karena itu, semua halaman aplikasi **wajib mengikuti Able Pro** sebagai design system utama.

## Prinsip wajib

### 1. Gunakan layout yang sesuai

Halaman admin standar pada template ini menggunakan layout horizontal sebagai default. Layout vertical tersedia untuk kebutuhan khusus:

```blade
@extends('layouts.app')

@section('title', 'Judul Halaman')

@section('content')
    {{-- Isi halaman --}}
@endsection
```

Layout tersebut sudah menyediakan struktur HTML, sidebar, header, footer, theme customizer, CSS, JavaScript, font, dan asset Able Pro. Gunakan `layouts.horizontal` untuk dashboard horizontal dan `layouts.front` untuk halaman publik/landing.

### 2. Jangan membuat layout sendiri

Tidak boleh membuat file seperti:

- `layouts/master.blade.php`;
- `layouts/admin.blade.php`;
- `layouts/dashboard.blade.php`;
- layout dengan sidebar/header/footer duplikat; atau
- layout dengan Bootstrap/theme lain.

Gunakan `resources/views/layouts/app.blade.php`, `resources/views/layouts/horizontal.blade.php`, atau `resources/views/layouts/front.blade.php` sesuai jenis halaman. Jika membutuhkan variasi baru, gunakan section, component, atau partial yang tetap mengikuti struktur Able Pro.

### 3. Gunakan komponen theme

Sebelum membuat HTML/CSS baru, cari referensi di:

- `public/able-pro/` untuk demo halaman lengkap;
- `public/assets/css/` untuk class dan styling;
- `public/assets/js/` untuk plugin dan perilaku interaktif;
- `resources/views/dashboard.blade.php` untuk contoh Blade yang sudah terintegrasi.

Prioritaskan komponen berikut dari Able Pro:

- card dan widget;
- button dan badge;
- form input, select, checkbox, dan validation state;
- table dan pagination;
- modal, dropdown, offcanvas, dan alert;
- breadcrumb dan page header;
- tab, accordion, list group, dan timeline;
- icon Tabler, Feather, Phosphor, atau icon font yang sudah tersedia;
- grid Bootstrap dan utility class Able Pro.

## Prosedur membuat halaman baru

1. Tentukan route dan nama view Laravel.
2. Cari halaman demo Able Pro yang paling mirip di `public/able-pro/`.
3. Salin hanya struktur komponen yang diperlukan ke view Blade.
4. Ubah asset menjadi `{{ asset('assets/...') }}`.
5. Ubah link internal menjadi `route('nama-route')`.
6. Gunakan data dari controller/model, bukan data statis jika halaman sudah terhubung ke backend.
7. Pastikan halaman responsive mengikuti perilaku theme.
8. Jalankan `php artisan view:cache` dan test terkait sebelum dianggap selesai.

Contoh minimal:

```blade
@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Daftar Pengguna</h5>
                </div>
                <div class="card-body">
                    {{-- Konten halaman --}}
                </div>
            </div>
        </div>
    </div>
@endsection
```

## Aturan asset dan dependency

- Gunakan asset lokal dari `public/assets` terlebih dahulu.
- Jangan menggunakan URL relatif seperti `../assets/...` di Blade.
- Jangan memasukkan CSS inline untuk menggantikan style theme.
- Jangan menambahkan Tailwind, Bootstrap versi lain, AdminLTE, CoreUI, atau UI framework lain.
- Tambahkan dependency baru hanya jika fitur tidak tersedia di asset/plugin theme dan kebutuhan tersebut sudah dijelaskan.

## Pengecualian resmi

Pembuatan komponen atau layout baru hanya diperbolehkan bila kebutuhan benar-benar tidak tersedia di Able Pro. Contoh yang dapat menjadi alasan:

- visualisasi atau interaksi khusus yang tidak tersedia di theme;
- integrasi vendor yang memiliki markup wajib;
- kebutuhan aksesibilitas atau keamanan yang tidak dapat dicapai dengan komponen bawaan; atau
- kebutuhan bisnis yang sangat spesifik.

Sebelum membuat pengecualian, lakukan pencarian pada demo dan asset theme. Dokumentasikan:

- komponen Able Pro yang sudah diperiksa;
- alasan komponen tersebut tidak cukup;
- dampak terhadap konsistensi visual; dan
- alasan solusi baru dibuat sebagai component/partial kecil, bukan layout global.

Pengecualian **tidak otomatis mengizinkan** pembuatan layout global baru.

## Checklist review

- [ ] View menggunakan layout yang sesuai: `layouts.app`, `layouts.horizontal`, atau `layouts.front`.
- [ ] Tidak ada sidebar/header/footer baru yang menduplikasi theme.
- [ ] Komponen visual memakai class dan asset Able Pro.
- [ ] Asset lokal memakai helper `asset()`.
- [ ] Link internal memakai `route()`.
- [ ] Tidak ada framework UI atau CDN baru tanpa alasan.
- [ ] Pengecualian sudah didokumentasikan jika ada.
- [ ] View cache dan test berhasil.
