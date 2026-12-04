# App Perpustakaan

Aplikasi manajemen perpustakaan berbasis **Laravel 12** yang dikembangkan untuk tugas praktikum/proyek mata kuliah framework web, mencakup pengelolaan data utama perpustakaan, transaksi peminjaman, dashboard serta laporan, *seeder/factory*, dan integrasi REST API (`books`, `members`, `loans`, dan `stats`)[cite: 11].

## Fitur Utama

* **Manajemen Data Perpustakaan:** Pengelolaan data buku (`books`), anggota (`members`), dan transaksi peminjaman (`loans`).
* **Dashboard & Laporan:** Ringkasan data serta laporan peminjaman perpustakaan.
* **REST API:** Endpoint API untuk data buku, anggota, peminjaman, dan statistik.
* **Seeder & Factory:** Penyediaan data awal dan data dummy untuk pengujian aplikasi.
* **Alur Git (`main` & `dev`):** Pengembangan bertahap pada branch `dev` sebelum digabungkan ke branch `main`.

## Tech Stack

* **Framework:** Laravel 12
* **Bahasa >=** PHP 8.2
* **Database:** MySQL / MariaDB
* **Package & Asset:** Composer, Node.js / NPM

## Panduan Instalasi & Menjalankan Proyek

1. **Clone repository**
   ```bash
   git clone [https://github.com/wisnu-01/app-perpustakaan.git](https://github.com/wisnu-01/app-perpustakaan.git)
   cd app-perpustakaan
