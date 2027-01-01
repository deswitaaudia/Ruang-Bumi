# RuangBumi — Website Edukasi Lingkungan (Laravel 12)

RuangBumi adalah website edukasi ringan tentang pemilahan sampah dan kebiasaan ramah lingkungan. Materi disajikan sebagai informasi umum dan mendorong tindakan positif sehari-hari.

## Fitur
- Beranda dengan pengenalan dan pintasan topik.
- Panduan tiga kategori sampah: organik, anorganik, dan residu.
- Daftar kebiasaan ramah lingkungan.
- Checklist kebiasaan sederhana (status hanya tersimpan selama halaman terbuka).
- Kuis 5 pertanyaan dengan umpan balik dan skor otomatis.
- Navigasi responsif untuk ponsel dan desktop.

## Teknologi
- Laravel 12
- PHP 8.2.12 atau lebih baru yang kompatibel dengan Laravel 12
- Blade, HTML, CSS, dan JavaScript
- Tidak memerlukan database untuk fitur yang tersedia.

## Cara memasang
Butuh PHP 8.2.12, Composer, dan internet. Tidak perlu database.

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Catatan
Website ini tidak membutuhkan koneksi database, login, atau penyimpanan data pribadi. Untuk panduan pemilahan yang lebih spesifik, ikuti ketentuan pengelolaan sampah di daerah dan fasilitas daur ulang setempat.
