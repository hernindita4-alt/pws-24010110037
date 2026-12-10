# Laravel Web Service – Province, City, and District API

## Identitas Mahasiswa

- **Nama:** Hernindita Vivilianzani
- **NIM:** 24010110037
- **Provinsi:** Papua Barat Daya
- **Kode Provinsi:** PBD

## Deskripsi Project

Project ini merupakan aplikasi REST API berbasis Laravel yang digunakan untuk mengelola data Provinsi (Province), Kabupaten/Kota (City), dan Kecamatan/Distrik (District).

API menyediakan fitur CRUD (Create, Read, Update, Delete), relasi antar tabel, validasi data, pagination, serta soft delete.

## Teknologi yang Digunakan

- PHP
- Laravel 13
- MySQL
- XAMPP
- Postman
- Visual Studio Code

## Perhitungan Provinsi Berdasarkan NIM

Dua digit terakhir NIM adalah **37**.

Rumus perhitungan:

`(37 mod 38) + 1 = 38`

Berdasarkan hasil perhitungan tersebut, provinsi nomor 38 adalah **Papua Barat Daya**, dengan kode provinsi **PBD**.

## Struktur Data

### 1. Province
- id
- code
- name
- created_at
- updated_at
- deleted_at

### 2. City
- id
- province_id
- code
- name
- created_at
- updated_at
- deleted_at

### 3. District
- id
- city_id
- code
- name
- created_at
- updated_at
- deleted_at

## Relasi Database

- Province memiliki banyak City (One to Many).
- City dimiliki oleh satu Province (Many to One).
- City memiliki banyak District (One to Many).
- District dimiliki oleh satu City (Many to One).

## Cara Menjalankan Project

1. Clone repository:

   ```bash
   git clone https://github.com/hernindita4-alt/pws-24010110037.git
   ```

2. Masuk ke folder project:

   ```bash
   cd pws-24010110037
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Untuk Windows, file `.env.example` juga dapat disalin secara manual menjadi `.env`.

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama:

   ```text
   webservice-laravel
   ```

7. Atur konfigurasi database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=webservice-laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```

8. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

9. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

10. API dapat diakses melalui:

   `http://127.0.0.1:8000/api`

## Daftar Endpoint API

### Province

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/provinces` | Menampilkan semua provinsi |
| POST | `/api/provinces` | Menambahkan provinsi |
| GET | `/api/provinces/{province}` | Detail provinsi |
| PUT/PATCH | `/api/provinces/{province