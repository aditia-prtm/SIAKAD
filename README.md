# SIAKAD Sekolah

Aplikasi web **Sistem Informasi Akademik Sekolah (SIAKAD)** berbasis **PHP Native (PDO)** dan **MySQL/MariaDB** untuk mengelola data akademik sekolah dalam satu basis data terpusat (`siakad_sekolah`).

---

## Teknologi
- **Backend:** PHP 8.2 Native (PDO *prepared statements*)
- **Database:** MySQL 8.0+ / MariaDB 10.4+ (`siakad_sekolah`)
- **Frontend:** HTML5, CSS3, JavaScript Native

---

## Fitur Utama
- **Autentikasi & Hak Akses (RBAC):** Login/logout dengan 3 peran (`admin`, `guru`, `siswa`) beserta toggle lihat/sembunyi password.
- **Dashboard Dinamis:** Statistik ringkas sekolah untuk admin, daftar pengajaran & kelas perwalian untuk guru, serta rekap nilai semester 1 untuk siswa.
- **Data Master & CRUD:** Pengelolaan data `guru`, `mapel`, `kelas`, `siswa` (termasuk status `aktif`, `lulus`, `pindah`, `keluar`), dan `pengajaran`.
- **Detail Data:** Halaman detail `siswa` (profil + transkrip nilai semester 1 & 2), detail `kelas` (anggota siswa & pengajaran), serta detail `guru`.
- **Pengelolaan Nilai:** Input, edit, filter, dan hapus nilai (`tugas`, `UTS`, `UAS`) dengan validasi skor `0–100` dan kesesuaian kelas siswa dengan kelas pengajaran.
- **Laporan & Rekapitulasi (Siap Cetak):**
  - Rekap Nilai Akhir (`30% Tugas + 30% UTS + 40% UAS`) & Predikat `A/B/C/D`
  - Statistik Nilai per Mapel (`COUNT`, `AVG`, `MIN`, `MAX`, `SUM`)
  - Rekap Kelas, Peringkat 5 Siswa Tertinggi, & Kelas Tanpa Pengajaran
  - Daftar Kandidat Remedial (`UAS < 70`), Siswa di Atas Rata-rata, & Beban Mengajar Guru

---

## Struktur Direktori

```text
basdat/
├── auth/           # Login & logout
├── assets/         # CSS & JavaScript
├── config/         # Konfigurasi aplikasi & koneksi PDO
├── db/             # DDL.sql, DML_Progres3.sql, & script reset password demo
├── docs/           # PROJECT.md, ARCHITECTURE.md, ROADMAP.md
├── includes/       # Helper global, auth guard, & layout (header/navbar/footer)
├── modules/        # Modul fitur (siswa, guru, kelas, mapel, pengajaran, nilai, laporan)
└── index.php       # Halaman Dashboard utama
```

---

## Cara Menjalankan (XAMPP)

1. **Nyalakan Service XAMPP**
   - Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.

2. **Import Database**
   - Buka `http://localhost/phpmyadmin`.
   - Import [db/DDL.sql](db/DDL.sql) terlebih dahulu untuk membuat database `siakad_sekolah` dan seluruh tabel.
   - Import [db/DML_Progres3.sql](db/DML_Progres3.sql) untuk mengisi data awal.

3. **Konfigurasi Koneksi Database**
   - Pastikan [config/database.php](config/database.php) sesuai dengan pengaturan MySQL lokal Anda (jika belum ada, salin dari [config/database.example.php](config/database.example.php)).

4. **Set Password Akun Demo (Untuk Login)**
   - Jalankan perintah berikut dari folder project agar seluruh akun demo memakai hash password `password123`:
     ```powershell
     C:\xampp\php\php.exe db/reset_demo_passwords.php
     ```

5. **Jalankan Web**
   - **Via PHP Built-in Server:**
     ```powershell
     C:\xampp\php\php.exe -S localhost:8000
     ```
     Lalu buka `http://localhost:8000`.
   - **Via Apache XAMPP:**
     Hubungkan folder project ke `C:\xampp\htdocs\basdat` (copy atau junction), lalu buka `http://localhost/basdat`.

---

## Akun Demo
Setelah menjalankan `db/reset_demo_passwords.php`, gunakan kredensial berikut (password: `password123`):

| Peran | Username Contoh |
| :--- | :--- |
| **Admin** | `admin01` |
| **Guru** | `guru01` |
| **Siswa** | `siswa2026001` |
