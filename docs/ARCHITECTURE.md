# Arsitektur & Struktur Direktori SIAKAD Sekolah (PHP Native + MySQL)

Dokumen ini merancang struktur aplikasi web **SIAKAD Sekolah** berdasarkan spesifikasi pada `PROJECT.md`, skema database `siakad_sekolah` pada `DDL.sql`, dan query operasional/analitik pada `DML_Progres3.sql`.

---

## 1. Gambaran Sistem & Stack
- **Backend:** PHP 8.2 Native (tanpa framework, menggunakan **PDO** dengan *prepared statements*).
- **Database:** MySQL / MariaDB (`siakad_sekolah`, 8 tabel: `users`, `admin`, `guru`, `kelas`, `siswa`, `mapel`, `pengajaran`, `nilai`).
- **Frontend:** HTML5, CSS3 / Bootstrap 5 (CDN atau lokal di `assets/`), JavaScript ringan.
- **Peran Pengguna (Role):**
  - `admin`: Akses penuh ke seluruh data master (`guru`, `siswa`, `kelas`, `mapel`, `pengajaran`), nilai, serta seluruh laporan & rekapitulasi.
  - `guru`: Melihat kelas/mapel yang diajar, mengelola (`tambah`/`edit`) nilai siswa pada pengajaran miliknya, dan melihat rekap nilai kelas/mapel.
  - `siswa`: Melihat profil & kelasnya, rekap nilai semester 1 & 2, serta nilai akhir & predikat miliknya sendiri.

---

## 2. Struktur Direktori Project

```text
basdat/
├── ARCHITECTURE.md                 # Dokumentasi arsitektur & struktur direktori
├── PROJECT.md                      # Deskripsi singkat & daftar halaman wajib
├── DDL.sql                         # Skema database & tabel siakad_sekolah
├── DML_Progres3.sql                # Data awal & referensi query laporan
├── .gitignore                      # Mengabaikan file konfigurasi lokal (jika pakai Git)
│
├── index.php                       # Halaman Dashboard utama (ringkasan statistik & pintasan)
│
├── config/
│   ├── database.php                # Koneksi PDO ke MySQL (siakad_sekolah)
│   ├── database.example.php        # Contoh template konfigurasi database (aman di-commit)
│   └── app.php                     # Konstanta aplikasi (BASE_URL, nama sekolah, bobot nilai)
│
├── includes/
│   ├── auth.php                    # Manajemen session, cek login, & pembatasan role (RBAC)
│   ├── functions.php               # Helper global (escape XSS, flash message, format predikat)
│   ├── header.php                  # Tag <head>, CSS, & pembuka layout
│   ├── navbar.php                  # Navigasi menu dinamis sesuai role (admin/guru/siswa)
│   └── footer.php                  # Penutup layout & script JS
│
├── auth/
│   ├── login.php                   # Form & proses login (users.username + password_verify)
│   └── logout.php                  # Menghancurkan session & redirect ke login
│
├── modules/
│   ├── siswa/                      # CRUD & Detail Data Siswa
│   │   ├── index.php               # Daftar siswa + filter kelas/status_siswa & pencarian
│   │   ├── create.php              # Tambah siswa (otomatis buat akun users + profil siswa via transaksi)
│   │   ├── edit.php                # Edit data siswa (termasuk status: aktif/lulus/pindah/keluar)
│   │   ├── detail.php              # Detail profil siswa + rekap nilai semester 1 & 2 (Q01)
│   │   └── delete.php              # Hapus akun user siswa (ON DELETE CASCADE ke siswa & nilai)
│   │
│   ├── guru/                       # CRUD & Detail Data Guru
│   │   ├── index.php               # Daftar guru + jumlah beban mengajar (Q07)
│   │   ├── create.php              # Tambah guru (buat akun users + profil guru via transaksi)
│   │   ├── edit.php                # Edit data guru (NIP, nama)
│   │   ├── detail.php              # Detail guru + daftar kelas wali & mapel yang diajar (Q03)
│   │   └── delete.php              # Hapus guru (tangani ON DELETE RESTRICT jika masih wali/mengajar)
│   │
│   ├── kelas/                      # CRUD & Detail Data Kelas
│   │   ├── index.php               # Daftar kelas, tahun ajaran, wali kelas, & jumlah siswa (Q02)
│   │   ├── create.php              # Tambah kelas (validasi format tahun_ajaran YYYY/YYYY)
│   │   ├── edit.php                # Edit kelas & ganti wali kelas
│   │   ├── detail.php              # Detail kelas + daftar siswa & daftar pengajaran di kelas tsb
│   │   └── delete.php              # Hapus kelas (tangani ON DELETE RESTRICT jika ada siswa/pengajaran)
│   │
│   ├── mapel/                      # CRUD Mata Pelajaran
│   │   ├── index.php               # Daftar mata pelajaran
│   │   ├── create.php              # Tambah mapel (kode_mapel unik)
│   │   ├── edit.php                # Edit mapel
│   │   └── delete.php              # Hapus mapel (tangani ON DELETE RESTRICT jika dipakai pengajaran)
│   │
│   ├── pengajaran/                 # CRUD Penugasan Guru Mengajar
│   │   ├── index.php               # Daftar pengajaran (Guru - Mapel - Kelas) (Q03)
│   │   ├── create.php              # Tambah penugasan (validasi unik guru+mapel+kelas)
│   │   ├── edit.php                # Edit penugasan mengajar
│   │   └── delete.php              # Hapus penugasan (tangani ON DELETE RESTRICT jika sudah ada nilai)
│   │
│   ├── nilai/                      # Pengelolaan Nilai Siswa
│   │   ├── index.php               # Daftar nilai (filter kelas, mapel, jenis_penilaian, semester)
│   │   ├── create.php              # Input nilai (validasi skor 0-100 & kelas siswa = kelas pengajaran)
│   │   ├── edit.php                # Edit/koreksi nilai skor
│   │   └── delete.php              # Hapus satu entri nilai
│   │
│   └── laporan/                    # Halaman Laporan & Rekapitulasi (berbasis BAB 5 DML_Progres3.sql)
│       ├── index.php               # Pusat laporan & ringkasan eksekutif
│       ├── nilai_akhir.php         # Rekap nilai akhir (30% Tugas, 30% UTS, 40% UAS) + Predikat A/B/C/D (Q13)
│       ├── statistik_mapel.php     # Statistik COUNT, AVG, MIN, MAX, SUM per mapel (Q05 & Q06)
│       ├── rekap_kelas.php         # Rata-rata per kelas (Q09), Peringkat 5 besar (Q08), kelas kosong (Q12)
│       └── remedial.php            # Daftar kandidat remedial (UAS < 70) & siswa di atas rata-rata (Q10 & Q11)
│
└── assets/
    ├── css/
    │   └── style.css               # Custom styling (tabel, badge status, layout responsif, mode cetak)
    └── js/
        └── app.js                  # Konfirmasi hapus, filter dinamis, & interaksi UI ringan
```

---

## 3. Pemetaan Halaman Wajib (`PROJECT.md`) ke Modul

| Kebutuhan di `PROJECT.md` | Lokasi File / Modul | Keterangan |
| :--- | :--- | :--- |
| **Dashboard** | `index.php` | Ringkasan jumlah siswa, guru, kelas, mapel, rata-rata nilai, dan pintasan sesuai role. |
| **Data Master / Daftar Data** | `modules/{siswa,guru,kelas,mapel,pengajaran,nilai}/index.php` | Tabel daftar data dengan pencarian, filter, dan aksi cepat. |
| **Form Tambah & Edit Data** | `modules/*/create.php` & `modules/*/edit.php` | Form input dengan validasi PHP & penanganan constraint database. |
| **Detail Data** | `modules/{siswa,guru,kelas}/detail.php` | Halaman detail entitas beserta relasi datanya (transkrip siswa, beban guru, anggota kelas). |
| **Laporan & Rekapitulasi** | `modules/laporan/*.php` | Implementasi query agregasi, `GROUP BY`, `HAVING`, `JOIN`, dan `SUBQUERY` dari `DML_Progres3.sql`. |
| **Login (Opsional)** | `auth/login.php` & `auth/logout.php` | Autentikasi berbasis `users.role` (`admin`, `guru`, `siswa`). |

---

## 4. Aturan Integritas & Bisnis yang Dijaga di Aplikasi
Selain constraint DDL (`PRIMARY KEY`, `UNIQUE`, `FOREIGN KEY`, `CHECK`), aplikasi PHP wajib menjaga beberapa aturan berikut:
1. **Sinkronisasi `users` dan Profil (`admin` / `guru` / `siswa`):**
   Penambahan atau penghapusan akun (`create.php` / `delete.php`) dibungkus dalam **database transaction (`$pdo->beginTransaction()`)** agar tidak ada user tanpa profil.
2. **Kesamaan Kelas pada Input Nilai:**
   Saat menambah data di `modules/nilai/create.php`, pilihan `siswa` dan `pengajaran` harus berada pada `id_kelas` yang sama (`siswa.id_kelas = pengajaran.id_kelas`, sesuai pengujian Q14a di `DML_Progres3.sql`).
3. **Penanganan Error Constraint (`ON DELETE RESTRICT` & `CHECK`):**
   Jika user mencoba menghapus data induk yang masih dirujuk (misal `kelas` yang masih punya `siswa`, atau `guru` yang masih menjadi wali kelas) atau memasukkan nilai di luar `0–100`, aplikasi menangkap `PDOException` dan menampilkan pesan ramah ke pengguna, bukan error mentah.
