# Aturan Pengembangan Template

Dokumen ini wajib dibaca dan diikuti oleh setiap AI coding agent maupun developer yang menambahkan fitur ke template ini.

## Aturan utama UI

1. **Wajib menggunakan layout dan komponen Able Pro yang sudah tersedia.**
2. **Dilarang membuat layout utama, sidebar, header, navbar, footer, atau sistem styling baru** jika kebutuhan tersebut sudah tersedia di theme.
3. Halaman Blade baru harus menggunakan:

   ```blade
   @extends('layouts.app')
   ```

   lalu menempatkan isi halaman di `@section('content')`.
4. Gunakan class Bootstrap, class Able Pro, icon, warna, spacing, card, table, form, modal, dan komponen lain dari theme yang sudah ada.
5. Asset harus diambil dari `public/assets` menggunakan helper Blade:

   ```blade
   {{ asset('assets/path/to/file') }}
   ```

6. Jangan menambahkan CDN, framework CSS/JS lain, atau library UI baru tanpa alasan teknis yang jelas.
7. Jangan menyalin halaman HTML theme secara mentah ke halaman baru. Ambil struktur komponen yang diperlukan dan ubah link internal menjadi route Laravel.

## Pengecualian

Layout atau komponen baru hanya boleh dibuat jika:

- kebutuhan fitur memang tidak tersedia di Able Pro;
- komponen Able Pro yang ada tidak dapat memenuhi kebutuhan setelah dikonfigurasi secara wajar; atau
- ada kebutuhan teknis yang tidak dapat diselesaikan dengan theme saat ini.

Jika membuat pengecualian, agent/developer wajib:

1. memastikan komponen theme sudah dicari terlebih dahulu;
2. menjelaskan alasan pengecualian pada dokumentasi atau pull request;
3. tetap mengikuti visual, warna, tipografi, spacing, responsive behavior, dan pola interaksi Able Pro;
4. membuat komponen baru sekecil dan sereusable mungkin; dan
5. tidak mengganti layout global tanpa persetujuan eksplisit.

## Struktur yang harus dipertahankan

- `resources/views/layouts/app.blade.php` — layout global Able Pro.
- `resources/views/dashboard.blade.php` — contoh implementasi halaman.
- `public/assets/` — asset theme yang dipakai oleh Blade.
- `public/able-pro/` — demo HTML asli sebagai referensi komponen dan halaman.
- `docs/THEME-GUIDELINES.md` — panduan lengkap penggunaan theme.

Panduan lengkap tersedia di [docs/THEME-GUIDELINES.md](docs/THEME-GUIDELINES.md).
