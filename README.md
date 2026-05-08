<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Bug 1: Password Disimpan Plaintext
Penjelasan:
Password disimpan ke database tanpa dienkripsi
Dampak:
-Siapa pun yang akses database bisa membaca password asli pelanggan
-Pelanggan yang menggunakan password sama di akun lain (email, media sosial, mobile banking) akan ikut terancam
-Perusahaan bisa kena denda besar karena melanggar regulasi perlindungan data
-Kepercayaan pelanggan terhadap toko hilang

Bug 2: Login Manual Tanpa Verifikasi Hash
Penjelasan:
Sistem login menggunakan query manual yang membandingkan password langsung tanpa hash
Dampak:
-Hacker yang tahu email korban bisa mencoba menebak password dengan mudah
-Sistem autentikasi bisa dilewati sepenuhnya jika ada celah di kode
-Tidak ada perlindungan dari serangan brute force
-Akun pelanggan bisa diambil alih oleh orang tidak bertanggung jawab

Bug 3: IDOR - Ganti Angka di URL
Penjelasan:
Tidak ada pengecekan role dan tidak ada middleware yang melindungi route-route sensitif
Dampak:
-User biasa cukup ganti angka di URL untuk mengakses halaman admin
-Semua data pelanggan (nama, email, alamat, riwayat belanja) bisa dilihat siapa saja
-Data penjualan dan laporan keuangan toko bisa diakses user biasa
-Pelanggan lain bisa diedit atau dihapus oleh user sembarangan
-Integritas data toko tidak terjamin

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
