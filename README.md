# Klinik Mini





Sistem informasi manajemen klinik mini yang dibangun dengan Laravel.

## Fitur Utama
- Manajemen pasien
- Pendaftaran rekam medis
- Manajemen dokter dan jadwal
- Laporan klinik

## Instalasi

1. Clone repository
```bash
git clone <repository-url>
cd laravel/doc_web
```

2. Install dependencies
```bash
composer install
```

3. Setup file konfigurasi
```bash
cp .env.example .env
php artisan key:generate
```

4. Setup database
```bash
php artisan migrate
```

## Menggunakan Seeder

Jalankan seeder untuk mengisi data dummy:

```bash
# Jalankan semua seeder
php artisan db:seed

## Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@test.com | password |
| User | user@test.com | password |

```

## Menjalankan Aplikasi

```bash
php artisan serve
```

## soal
Untuk detail soal dan persyaratan project ini, lihat file: [UAS_Rizki Anantama_Web Programming_IS_INF_Take Home-1.pdf](./UAS_Rizki%20Anantama_Web%20Programming_IS_INF_Take%20Home-1.pdf)


Akses aplikasi di `http://localhost:8000`

