# Project Docker — Petunjuk Menjalankan

Panduan ini menjelaskan langkah cepat untuk menjalankan proyek ini menggunakan Docker di lingkungan pengembangan (Windows PowerShell). Isi meliputi: cloning repository, menjalankan container dengan Docker Compose, perintah Laravel (artisan), build aset frontend, seeding database, dan pengecekan/penyelesaian masalah umum.

## Prasyarat

- Git
- Docker Desktop (dengan Docker Engine dan Docker Compose)
- (Opsional) Node.js & npm/yarn jika ingin membangun frontend secara lokal

Pastikan Docker Desktop berjalan dan Anda sudah login jika diperlukan.

## 1 — Clone repository

```powershell
git clone https://github.com/abahruddin/simple-wms.git
cd simple-wms
```

Contoh:

```powershell
git clone https://github.com/abahruddin/simple-wms.git
cd simple-wms
```

## 2 — File environment

Buat salinan `.env`:

```powershell
cp .env.example .env
```

Catatan: Sesuaikan database, mail, atau kredensial lain pada `.env` jika perlu.

## 3 — Menjalankan Docker (development)

Gunakan Docker Compose untuk membangun dan menjalankan container. Di PowerShell gunakan perintah:

```powershell
docker compose up -d --build
```

atau jika sistem Anda masih memakai `docker-compose` binary:

```powershell
docker-compose up -d --build
```

Perintah di atas akan membangun image dan menjalankan service yang didefinisikan di `docker-compose.yml`.

Periksa container yang berjalan:

```powershell
docker ps
```

## 4 — Menjalankan perintah Artisan / Composer di dalam container

Untuk menjalankan perintah Laravel dari host, masuk ke shell container service aplikasi (ganti `<service>` sesuai nama service di `docker-compose.yml`, seringnya `app` atau `php`):

```powershell
docker compose exec app sh
# atau bila menggunakan bash
docker compose exec app bash
```

Contoh perintah yang umum dijalankan di dalam container:

```powershell
# generate app key
php artisan key:generate

# jalankan migrasi dan seed data
php artisan migrate --seed

```

Jika Anda tak ingin masuk ke shell, panggil langsung lewat docker compose exec:

```powershell
docker compose exec app php artisan migrate --seed
```

## 5 — Membangun & menjalankan frontend

```powershell
docker compose exec node sh -c "npm install && npm run dev"
```

Jika Anda membangun frontend secara lokal:

```powershell
cd src
npm install
npm run dev
```

Pastikan port yang dipakai Vite / dev server terekspos oleh Docker jika dijalankan di container.

## 6 — Shutdown dan membersihkan

Matikan container (tetap menyimpan volume):

```powershell
docker compose down
```

Untuk menghapus container, network, dan volume yang diciptakan oleh compose (HATI-HATI: akan menghapus data di volume):

```powershell
docker compose down -v --rmi local
```

## 7 — Troubleshooting umum

- Jika container tidak mau jalan: jalankan `docker compose logs` atau `docker compose logs <service>` untuk melihat error.
- Jika migration gagal karena koneksi database: periksa env DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD dan pastikan service database di compose sudah mulai (cek `docker ps`).
- Jika port konflik: periksa port yang dipetakan di `docker-compose.yml` dan ubah bila perlu.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
"# simple-wms" 
