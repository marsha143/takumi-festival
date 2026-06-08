# Takumi Festival - Sistem Pendaftaran Kompetisi Akademik

## Deskripsi Project

Takumi Festival merupakan aplikasi berbasis Laravel 13 yang digunakan untuk mengelola proses pendaftaran kompetisi akademik secara online.

Sistem ini membantu peserta dalam melakukan pendaftaran kompetisi, mengunggah bukti pembayaran, serta memantau status verifikasi. Admin dapat mengelola kompetisi, memverifikasi peserta, mengonfirmasi pembayaran, dan mengekspor data peserta ke dalam format PDF maupun Excel.

---

# Fitur Utama

## Dashboard

* Total Kompetisi
* Total Peserta
* Total Verifikasi

---

## Manajemen Kompetisi

* Tambah Kompetisi
* Lihat Kompetisi
* Edit Kompetisi
* Hapus Kompetisi
* Lihat Data Kompetisi
* Detail Kompetisi

---

## Manajemen Peserta

* Lihat Data Peserta
* Detail Peserta
* Filter Kompetisi
* Filter Status Pembayaran
* Pencarian Peserta
* Verifikasi Peserta
* Konfirmasi Pembayaran
* Tolak Pembayaran
* Hapus Data Peserta
* Export PDF
* Export Excel

---

## Pengaturan Pembayaran

* Tambah Data Pembayaran
* Edit Data Pembayaran
* Hapus Data Pembayaran
* Menampilkan Informasi Rekening Pembayaran

---

## Registrasi Kompetisi

* Melihat Daftar Kompetisi
* Melakukan Pendaftaran Kompetisi
* Mengisi Formulir Pendaftaran

---

## Pembayaran dan Riwayat Pendaftaran

* Upload Bukti Pembayaran
* Melihat Status Pembayaran
* Melihat Status Verifikasi
* Melihat Riwayat Pendaftaran

---

# Hak Akses

## Admin

* Mengakses Dashboard
* Mengelola Kompetisi
* Mengelola Peserta
* Memverifikasi Peserta
* Mengelola Pengaturan Pembayaran
* Konfirmasi Pembayaran
* Export PDF
* Export Excel

## Participant

* Melihat Kompetisi
* Melakukan Pendaftaran Kompetisi
* Upload Bukti Pembayaran
* Melihat Status Verifikasi

---

# Teknologi Yang Digunakan

* Laravel 13
* PHP 8.5
* MySQL
* Tailwind CSS
* Blade Template
* DomPDF
* AJAX (Fetch API)
* Vite

---

# Struktur Database

## users

* id
* name
* email
* phone
* institution
* password
* role
* created_at
* updated_at

---

## competitions

* id
* name
* category
* description
* start_date
* end_date
* created_at
* updated_at

---

## registrations

* id
* participant_id
* competition_id
* competition_number
* verification_status
* rejection_reason
* verified_at
* verified_by
* created_at
* updated_at

---

## payments

* id
* registration_id
* proof
* status
* notes
* confirmed_at
* created_at
* updated_at

---

## payment_settings

* id
* bank_name
* account_name
* account_number
* amount
* information
* created_at
* updated_at

---

# Cara Instalasi

## Clone Repository

```bash
git clone https://github.com/marsha143/takumi-festival.git
```

## Masuk Ke Folder Project

```bash
cd takumi-festival
```

## Install Dependency PHP

```bash
composer install
```

## Install Dependency Frontend

```bash
npm install
```

## Copy Environment

Windows

```bash
copy .env.example .env
```

Linux

```bash
cp .env.example .env
```

## Generate Key

```bash
php artisan key:generate
```

## Buat Database

Buat database baru di MySQL.

Contoh:

```
takumi_festival
```

Kemudian sesuaikan konfigurasi database pada file `.env`.

## Migrasi Database

```bash
php artisan migrate
```

atau

```bash
php artisan migrate:fresh --seed
```

## Storage Link

```bash
php artisan storage:link
```

## Jalankan Vite

```bash
npm run dev
```

## Jalankan Server

```bash
php artisan serve
```

---

# Akun Login

## Admin

Email

```
admin@takumi.test
```

Password

```
admin123
```

## Participant

Email

```
peserta0001@takumi.test
```

Password

```
password
```

> Format email seeder: `peserta0001@takumi.test` hingga `peserta0250@takumi.test`
> Semua akun peserta seeder menggunakan password yang sama: `password`
>
> Distribusi kompetisi:
> - Coswalk → peserta0001 – peserta0100
> - Nihonggo Shiken → peserta0101 – peserta0170
> - Karauke → peserta0171 – peserta0250

---

# Repository

https://github.com/marsha143/takumi-festival

---

# Link PDF

https://1drv.ms/b/c/8E4937544615618E/IQBlgReYEnCcR4kPEFGCcWIjAVGLzqOYBKfNf8gMEQhZtE8?e=fpnI1x

---

# Author

Project UAS Pemrograman Web 2

**Takumi Festival - Sistem Pendaftaran Kompetisi Akademik Berbasis Web**