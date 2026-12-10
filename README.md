# MYCRUD — CRUD Data Mahasiswa (PHP Native & MySQL)

Aplikasi latihan dasar **Create, Read, Update, dan Delete (CRUD)** data mahasiswa menggunakan **PHP native prosedural** dan ekstensi **MySQLi**. Seluruh operasi dipisahkan ke file masing-masing di dalam folder `CRUD/` yang terhubung ke tabel `tbl_mahasiswa` pada database `mycrud`, mencatat informasi **Kelompok, Nama Lengkap, NIM, Nomor Kontak, Email**, dan **Program Studi**.

### Fitur Utama
- **Tampil data (`read.php`):** menampilkan seluruh baris `tbl_mahasiswa` dalam tabel HTML yang diurutkan dari entri terbaru (`ORDER BY id DESC`).
- **Tambah data (`create.php`):** formulir input mahasiswa baru dengan escaping string (`mysqli_real_escape_string`) lalu mengarahkan kembali ke `read.php` dengan parameter status (`sukses_tambah` / `gagal_tambah`).
- **Ubah data (`update.php`):** mengambil data mahasiswa berdasarkan parameter `?id`, menampilkan nilai sebelumnya di formulir, lalu memperbarui database (`sukses_update` / `gagal_update`).
- **Hapus data (`delete.php`):** menghapus data mahasiswa berdasarkan parameter `?id` dan kembali ke `read.php`.
- **Konfigurasi terpusat (`config.php`):** satu file koneksi MySQLi yang di-`include_once` oleh setiap halaman CRUD.

---

## Ringkasan File Operasi (`CRUD/`)

| File | Operasi | Keterangan |
| :--- | :---: | :--- |
| `CRUD/config.php` | Koneksi | Menghubungkan PHP ke MySQL (`localhost`, user `root`, database `mycrud`) |
| `CRUD/read.php` | **Read** | Halaman utama tabel daftar mahasiswa beserta tautan Tambah, Ubah, & Hapus |
| `CRUD/create.php` | **Create** | Formulir & proses `INSERT` data mahasiswa baru |
| `CRUD/update.php` | **Update** | Formulir & proses `UPDATE` data mahasiswa berdasarkan `id` |
| `CRUD/delete.php` | **Delete** | Proses `DELETE` baris mahasiswa berdasarkan `id` |

---

## Struktur Folder

```text
.
├── CRUD/
│   ├── config.php    # Konfigurasi koneksi MySQLi
│   ├── read.php      # Daftar data mahasiswa (halaman utama)
│   ├── create.php    # Form & aksi tambah mahasiswa
│   ├── update.php    # Form & aksi ubah mahasiswa
│   └── delete.php    # Aksi hapus mahasiswa
└── README.md
```

---

## Cara Menjalankan di Lokal

Pastikan server lokal PHP & MySQL (seperti **Laragon** atau **XAMPP**) sudah berjalan.

1. **Clone repositori ke folder web server** (misalnya `www/MYCRUD` di Laragon atau `htdocs/MYCRUD` di XAMPP):
   ```bash
   git clone https://github.com/alvinhibatullah/MYCRUD.git
   ```
2. **Buat database `mycrud` dan tabel `tbl_mahasiswa` di MySQL:**
   ```sql
   CREATE DATABASE IF NOT EXISTS mycrud;
   USE mycrud;

   CREATE TABLE tbl_mahasiswa (
       id INT AUTO_INCREMENT PRIMARY KEY,
       kelompok VARCHAR(50) NOT NULL,
       nama_lengkap VARCHAR(100) NOT NULL,
       nim VARCHAR(20) NOT NULL,
       nomor_kontak VARCHAR(30),
       email VARCHAR(100),
       program_studi VARCHAR(100) NOT NULL
   );
   ```
3. **Sesuaikan kredensial database** di `CRUD/config.php` bila berbeda dari default (`localhost`, user `root`, password kosong, database `mycrud`).
4. **Buka di browser:**
   ```text
   http://localhost/MYCRUD/CRUD/read.php
   ```
   *(Catatan: proyek ini dibuat untuk latihan dasar PHP prosedural. Untuk penggunaan produksi, disarankan beralih ke prepared statements, validasi input, dan escaping output penuh.)*
