# Roadmap Pengembangan Web SIAKAD Sekolah

Dokumen ini membagi pengerjaan aplikasi web **SIAKAD Sekolah** ke dalam beberapa *phase* bertahap agar pengembangan terstruktur, mudah diuji di setiap tahap, dan selaras dengan [ARCHITECTURE.md](ARCHITECTURE.md), [PROJECT.md](PROJECT.md), [DDL.sql](DDL.sql), serta [DML_Progres3.sql](DML_Progres3.sql).

---

## Ringkasan Phase

| Phase | Fokus Utama | Output / Target Selesai |
| :--- | :--- | :--- |
| **Phase 0** | Environment & Database | XAMPP jalan, `DDL.sql` & `DML_Progres3.sql` ter-import |
| **Phase 1** | Fondasi, Koneksi DB & Dashboard | Koneksi PDO, layout global, dan `index.php` tampil |
| **Phase 2** | Autentikasi & Hak Akses (Role) | Login/logout & pembatasan akses `admin`, `guru`, `siswa` |
| **Phase 3** | Data Master Inti (`guru`, `mapel`, `kelas`) | CRUD & detail untuk guru, mata pelajaran, dan kelas |
| **Phase 4** | Data Siswa & Pengajaran (`siswa`, `pengajaran`) | CRUD + detail siswa (transkrip) dan penugasan mengajar |
| **Phase 5** | Pengelolaan Nilai (`nilai`) | Input, edit, filter, dan validasi nilai siswa |
| **Phase 6** | Laporan & Rekapitulasi (`laporan`) | Seluruh laporan & analitik berbasis `Q01`–`Q13` |
| **Phase 7** | Pengujian Integritas, Keamanan & Polish UI | Uji constraint, cek XSS/SQLi, dan siap cetak/demo |

---

## Detail Setiap Phase

### Phase 0: Persiapan Environment & Database
**Tujuan:** Memastikan web server, PHP, dan database `siakad_sekolah` siap digunakan.
- Menyalakan service **Apache** dan **MySQL** di XAMPP.
- Mengimpor [DDL.sql](DDL.sql) untuk membentuk 8 tabel beserta constraint-nya.
- Mengimpor [DML_Progres3.sql](DML_Progres3.sql) untuk mengisi data awal (32 users, 2 admin, 10 guru, 10 kelas, 10 mapel, 20 siswa, 24 pengajaran, 294 nilai).

---

### Phase 1: Fondasi Aplikasi, Koneksi DB & Dashboard
**Tujuan:** Membangun kerangka dasar PHP agar seluruh halaman punya koneksi database, helper, dan tampilan yang seragam.
- **File yang dibuat:**
  - `.gitignore`
  - `config/database.php`, `config/database.example.php`, `config/app.php`
  - `includes/functions.php` (escape HTML, flash message, helper predikat)
  - `includes/header.php`, `includes/navbar.php`, `includes/footer.php`
  - `assets/css/style.css`, `assets/js/app.js`
  - `index.php` (Dashboard utama: kartu statistik jumlah siswa aktif, guru, kelas, mapel, serta pintasan menu)
- **Kriteria selesai:** `index.php` bisa dibuka di browser dan menampilkan jumlah data langsung dari database `siakad_sekolah`.

---

### Phase 2: Autentikasi & Hak Akses Peran (`admin`, `guru`, `siswa`)
**Tujuan:** Mengaktifkan sistem login opsional agar setiap peran melihat fitur sesuai hak aksesnya.
- **File yang dibuat:**
  - `includes/auth.php` (session management, `requireLogin()`, `requireRole()`)
  - `auth/login.php` & `auth/logout.php`
  - Update `includes/navbar.php` dan `index.php` agar menu menyesuaikan role login
- **Catatan teknis:** Karena `password_hash` pada [DML_Progres3.sql](DML_Progres3.sql) masih dummy, siapkan cara update/reset password akun demo menggunakan `password_hash()` PHP agar bisa langsung diuji login.
- **Kriteria selesai:** User bisa login sebagai `admin`, `guru`, atau `siswa`, dan halaman terproteksi menolak akses role yang tidak berhak.

---

### Phase 3: Modul Data Master Inti (`guru`, `mapel`, `kelas`)
**Tujuan:** Menyediakan halaman daftar, tambah, edit, detail, dan hapus untuk data referensi utama.
- **File yang dibuat:**
  - `modules/guru/` (`index.php`, `create.php`, `edit.php`, `detail.php`, `delete.php`)
  - `modules/mapel/` (`index.php`, `create.php`, `edit.php`, `delete.php`)
  - `modules/kelas/` (`index.php`, `create.php`, `edit.php`, `detail.php`, `delete.php`)
- **Hal yang dijaga:**
  - Tambah guru memakai transaksi (`users` + `guru`).
  - Validasi format `tahun_ajaran` (`YYYY/YYYY`) pada kelas.
  - Penanganan error `ON DELETE RESTRICT` (misal kelas yang masih memiliki siswa tidak bisa dihapus, tampilkan pesan ramah).
- **Kriteria selesai:** Admin dapat mengelola guru, mapel, dan kelas secara penuh, serta melihat detail kelas beserta wali kelasnya (`Q02`).

---

### Phase 4: Modul Siswa & Penugasan Pengajaran (`siswa`, `pengajaran`)
**Tujuan:** Mengelola data siswa beserta status akademiknya dan memetakan guru–mapel–kelas.
- **File yang dibuat:**
  - `modules/siswa/` (`index.php`, `create.php`, `edit.php`, `detail.php`, `delete.php`)
  - `modules/pengajaran/` (`index.php`, `create.php`, `edit.php`, `delete.php`)
- **Hal yang dijaga:**
  - Tambah siswa memakai transaksi (`users` + `siswa`), edit mendukung perubahan `status_siswa` (`aktif`, `lulus`, `pindah`, `keluar`), hapus akun siswa memicu `ON DELETE CASCADE`.
  - Halaman `modules/siswa/detail.php` menampilkan profil siswa + rekap nilai semester 1 & 2 (`Q01`).
  - Halaman `modules/pengajaran/` mencegah duplikasi kombinasi `(id_guru, id_mapel, id_kelas)`.
- **Kriteria selesai:** Data siswa dan jadwal/penugasan mengajar guru dapat dikelola dan saling terhubung.

---

### Phase 5: Modul Pengelolaan Nilai (`nilai`)
**Tujuan:** Memungkinkan input dan koreksi nilai `tugas`, `UTS`, dan `UAS` untuk semester 1 dan 2.
- **File yang dibuat:**
  - `modules/nilai/` (`index.php`, `create.php`, `edit.php`, `delete.php`)
- **Hal yang dijaga:**
  - Filter berdasarkan kelas, mapel, jenis penilaian, dan semester.
  - Validasi `skor` (`0–100`) dan keunikan `(id_siswa, id_pengajaran, jenis_penilaian, semester)`.
  - Validasi integritas aplikasi (`Q14a`): `siswa.id_kelas` harus sama dengan `pengajaran.id_kelas`.
  - Role `guru` hanya bisa mengelola nilai pada pengajaran yang dia ampu (`Q04`).
- **Kriteria selesai:** Nilai siswa dapat dicatat, diubah, dan divalidasi tanpa melanggar aturan database.

---

### Phase 6: Modul Laporan & Rekapitulasi (`laporan`)
**Tujuan:** Menghadirkan seluruh laporan analitik yang dibutuhkan sekolah berdasarkan query di [DML_Progres3.sql](DML_Progres3.sql).
- **File yang dibuat:**
  - `modules/laporan/index.php` — Pusat navigasi laporan
  - `modules/laporan/nilai_akhir.php` — Perhitungan Nilai Akhir (`30% Tugas + 30% UTS + 40% UAS`) & Predikat `A/B/C/D` (`Q13`)
  - `modules/laporan/statistik_mapel.php` — `COUNT`, `AVG`, `MIN`, `MAX`, `SUM` per mapel & mapel rata-rata >= 75 (`Q05`, `Q06`)
  - `modules/laporan/rekap_kelas.php` — Rata-rata nilai per kelas (`Q09`), Peringkat 5 besar (`Q08`), dan kelas tanpa pengajaran (`Q12`)
  - `modules/laporan/remedial.php` — Kandidat remedial UAS < 70 (`Q11`), siswa di atas rata-rata (`Q10`), dan beban mengajar guru (`Q07`)
- **Kriteria selesai:** Semua laporan tampil akurat dengan filter semester dan siap dicetak.

---

### Phase 7: Pengujian Akhir, Keamanan & Polish UI
**Tujuan:** Memastikan aplikasi stabil, aman, dan siap dipresentasikan.
- **Checklist:**
  - Uji semua alur CRUD dan tangkap error constraint (`CHECK`, `UNIQUE`, `ON DELETE RESTRICT`, `ON DELETE CASCADE`).
  - Jalankan pengecekan integritas (`Q14a` & `Q14b` di [DML_Progres3.sql](DML_Progres3.sql)) untuk memastikan 0 data yatim/tidak sinkron.
  - Pastikan semua output HTML menggunakan `htmlspecialchars()` (anti-XSS) dan seluruh query memakai PDO *prepared statements* (anti-SQL Injection).
  - Rapikan tampilan tabel, pesan validasi, responsivitas layar, dan CSS `@media print` untuk halaman laporan.
