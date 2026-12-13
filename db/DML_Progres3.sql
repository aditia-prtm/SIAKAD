-- =====================================================================
-- PROGRES 3 - IMPLEMENTASI DML DAN QUERY SQL
-- Sistem Informasi Akademik Sekolah (SIAKAD)
-- DBMS : MySQL 8.0.16+ / MariaDB (sintaks kompatibel keduanya)
-- Syarat: jalankan DDL.sql (Progres 2) lebih dulu agar database kosong.
-- Isi   : BAB 1 INSERT | BAB 2 SELECT + WHERE | BAB 3 UPDATE | BAB 4 DELETE
--         BAB 5 Query lanjutan (ORDER BY, LIMIT, agregasi, GROUP BY, HAVING,
--         JOIN, subquery) = 14 query
-- Catatan: password_hash di bawah hanya contoh (dummy). Pada aplikasi nyata
--          isinya dibuat oleh fungsi hash (mis. password_hash() di PHP).
-- =====================================================================

USE siakad_sekolah;


-- =====================================================================
-- BAB 1 - INSERT (urut dari tabel induk ke tabel anak)
-- =====================================================================

-- 1.1 users : 2 admin, 10 guru, 20 siswa = 32 akun
INSERT INTO users (id_user, username, password_hash, role) VALUES
(1,  'admin01', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'admin'),
(2,  'admin02', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'admin'),
(3,  'guru01',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(4,  'guru02',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(5,  'guru03',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(6,  'guru04',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(7,  'guru05',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(8,  'guru06',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(9,  'guru07',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(10, 'guru08',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(11, 'guru09',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(12, 'guru10',  '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'guru'),
(13, 'siswa2026001', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(14, 'siswa2026002', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(15, 'siswa2026003', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(16, 'siswa2026004', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(17, 'siswa2026005', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(18, 'siswa2026006', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(19, 'siswa2026007', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(20, 'siswa2026008', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(21, 'siswa2026009', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(22, 'siswa2026010', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(23, 'siswa2026011', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(24, 'siswa2026012', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(25, 'siswa2025001', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(26, 'siswa2025002', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(27, 'siswa2025003', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(28, 'siswa2025004', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(29, 'siswa2025005', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(30, 'siswa2025006', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(31, 'siswa2025007', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa'),
(32, 'siswa2025008', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'siswa');

-- 1.2 admin : 2 baris (id_user 1-2)
INSERT INTO admin (id_admin, id_user, nama_admin) VALUES
(1, 1, 'Rina Marlina, S.Kom'),
(2, 2, 'Dedi Kurniawan, S.Kom');

-- 1.3 guru : 10 baris (id_user 3-12)
INSERT INTO guru (id_guru, id_user, nip, nama_guru) VALUES
(1,  3,  '198503122010011001', 'Budi Santoso, S.Pd'),
(2,  4,  '198706252011012002', 'Siti Aminah, S.Pd'),
(3,  5,  '199001152015031003', 'Rahmat Hidayat, S.Pd'),
(4,  6,  '198812082012012004', 'Dewi Lestari, S.Si'),
(5,  7,  '198204302008011005', 'Agus Prasetyo, S.Si'),
(6,  8,  '199105172016032006', 'Nurhayati, S.Pd'),
(7,  9,  '198409222009011007', 'Hendra Wijaya, S.Pd'),
(8,  10, '199203112017032008', 'Lina Marlina, S.Pd'),
(9,  11, '198611302013011009', 'Yusuf Ramadhan, S.E'),
(10, 12, '199307052018032010', 'Fitriani, S.Pd');

-- 1.4 kelas : 10 baris, tahun ajaran 2026/2027, tiap kelas punya 1 wali
INSERT INTO kelas (id_kelas, nama_kelas, tahun_ajaran, id_guru_wali) VALUES
(1,  'X-IPA-1',   '2026/2027', 1),
(2,  'X-IPA-2',   '2026/2027', 2),
(3,  'X-IPS-1',   '2026/2027', 3),
(4,  'XI-IPA-1',  '2026/2027', 4),
(5,  'XI-IPA-2',  '2026/2027', 5),
(6,  'XI-IPS-1',  '2026/2027', 6),
(7,  'XII-IPA-1', '2026/2027', 7),
(8,  'XII-IPA-2', '2026/2027', 8),
(9,  'XII-IPS-1', '2026/2027', 9),
(10, 'XII-IPS-2', '2026/2027', 10);

-- 1.5 mapel : 10 baris (tabel referensi)
INSERT INTO mapel (id_mapel, kode_mapel, nama_mapel) VALUES
(1,  'MTK', 'Matematika'),
(2,  'BIN', 'Bahasa Indonesia'),
(3,  'BIG', 'Bahasa Inggris'),
(4,  'FIS', 'Fisika'),
(5,  'KIM', 'Kimia'),
(6,  'BIO', 'Biologi'),
(7,  'SEJ', 'Sejarah'),
(8,  'GEO', 'Geografi'),
(9,  'EKO', 'Ekonomi'),
(10, 'PJK', 'Pendidikan Jasmani');

-- 1.6 siswa : 20 baris (kelas 1-5 masing-masing 4 siswa)
--     status_siswa tidak diisi -> memakai DEFAULT 'aktif'
INSERT INTO siswa (id_siswa, id_user, nis, nama_siswa, id_kelas, tahun_masuk) VALUES
(1,  13, '2026001', 'Aldi Pratama',        1, 2026),
(2,  14, '2026002', 'Bunga Citra Lestari', 1, 2026),
(3,  15, '2026003', 'Cahyo Nugroho',       1, 2026),
(4,  16, '2026004', 'Dina Maharani',       1, 2026),
(5,  17, '2026005', 'Eko Saputra',         2, 2026),
(6,  18, '2026006', 'Farah Nabila',        2, 2026),
(7,  19, '2026007', 'Galih Permana',       2, 2026),
(8,  20, '2026008', 'Hana Salsabila',      2, 2026),
(9,  21, '2026009', 'Indra Gunawan',       3, 2026),
(10, 22, '2026010', 'Jihan Aulia',         3, 2026),
(11, 23, '2026011', 'Kevin Anggara',       3, 2026),
(12, 24, '2026012', 'Lutfi Hakim',         3, 2026),
(13, 25, '2025001', 'Maya Sari',           4, 2025),
(14, 26, '2025002', 'Naufal Ramadhan',     4, 2025),
(15, 27, '2025003', 'Olivia Putri',        4, 2025),
(16, 28, '2025004', 'Putra Mahendra',      4, 2025),
(17, 29, '2025005', 'Qori Ananda',         5, 2025),
(18, 30, '2025006', 'Rizky Fadillah',      5, 2025),
(19, 31, '2025007', 'Salsabila Rahma',     5, 2025),
(20, 32, '2025008', 'Teguh Wibowo',        5, 2025);

-- 1.7 pengajaran : 24 baris (guru, mapel, kelas)
INSERT INTO pengajaran (id_pengajaran, id_guru, id_mapel, id_kelas) VALUES
-- X-IPA-1
(1,  1,  1, 1),   -- Budi    - Matematika        - X-IPA-1
(2,  2,  2, 1),   -- Siti    - B. Indonesia      - X-IPA-1
(3,  3,  3, 1),   -- Rahmat  - B. Inggris        - X-IPA-1
(4,  4,  4, 1),   -- Dewi    - Fisika            - X-IPA-1
-- X-IPA-2
(5,  1,  1, 2),
(6,  2,  2, 2),
(7,  3,  3, 2),
(8,  5,  5, 2),   -- Agus    - Kimia             - X-IPA-2
-- X-IPS-1
(9,  1,  1, 3),
(10, 2,  2, 3),
(11, 3,  3, 3),
(12, 9,  9, 3),   -- Yusuf   - Ekonomi           - X-IPS-1
-- XI-IPA-1
(13, 1,  1, 4),
(14, 2,  2, 4),
(15, 3,  3, 4),
(16, 6,  6, 4),   -- Nurhayati - Biologi         - XI-IPA-1
-- XI-IPA-2
(17, 1,  1, 5),
(18, 2,  2, 5),
(19, 3,  3, 5),
(20, 7,  7, 5),   -- Hendra  - Sejarah           - XI-IPA-2
-- tambahan
(21, 10, 10, 1),  -- Fitriani - Penjas           - X-IPA-1
(22, 8,  8, 3),   -- Lina    - Geografi          - X-IPS-1
(23, 4,  4, 2),   -- Dewi    - Fisika            - X-IPA-2
(24, 1,  1, 6);   -- Budi    - Matematika        - XI-IPS-1

-- 1.8 nilai semester 1 (otomatis, 276 baris)
--     Setiap siswa mendapat nilai tugas, UTS, dan UAS pada SEMUA pengajaran
--     di kelasnya sendiri (JOIN p.id_kelas = s.id_kelas), sehingga aturan
--     "kelas siswa harus sama dengan kelas pengajaran" terpenuhi.
--     Skor dibuat dari rumus deterministik, rentang 55-99.
INSERT INTO nilai (id_siswa, id_pengajaran, jenis_penilaian, skor, semester)
SELECT s.id_siswa,
       p.id_pengajaran,
       j.jenis,
       55 + MOD(s.id_siswa * 7 + p.id_pengajaran * 11 + j.urut * 5, 45),
       1
FROM siswa s
JOIN pengajaran p ON p.id_kelas = s.id_kelas
CROSS JOIN (SELECT 'tugas' AS jenis, 1 AS urut
            UNION ALL SELECT 'UTS', 2
            UNION ALL SELECT 'UAS', 3) j;

-- 1.9 nilai semester 2 (manual, 18 baris) untuk siswa 1, 5, dan 9
INSERT INTO nilai (id_siswa, id_pengajaran, jenis_penilaian, skor, semester) VALUES
-- Aldi Pratama (kelas X-IPA-1): Matematika dan B. Indonesia
(1, 1, 'tugas', 82.50, 2), (1, 1, 'UTS', 78.00, 2), (1, 1, 'UAS', 85.00, 2),
(1, 2, 'tugas', 90.00, 2), (1, 2, 'UTS', 88.50, 2), (1, 2, 'UAS', 91.00, 2),
-- Eko Saputra (kelas X-IPA-2): Matematika dan B. Indonesia
(5, 5, 'tugas', 70.00, 2), (5, 5, 'UTS', 65.50, 2), (5, 5, 'UAS', 72.00, 2),
(5, 6, 'tugas', 80.00, 2), (5, 6, 'UTS', 76.00, 2), (5, 6, 'UAS', 79.50, 2),
-- Indra Gunawan (kelas X-IPS-1): Matematika dan B. Indonesia
(9, 9,  'tugas', 95.00, 2), (9, 9,  'UTS', 92.00, 2), (9, 9,  'UAS', 97.50, 2),
(9, 10, 'tugas', 60.00, 2), (9, 10, 'UTS', 68.00, 2), (9, 10, 'UAS', 64.50, 2);

-- 1.10 Bukti jumlah data tiap tabel
SELECT 'users' AS tabel, COUNT(*) AS jumlah_baris FROM users
UNION ALL SELECT 'admin',      COUNT(*) FROM admin
UNION ALL SELECT 'guru',       COUNT(*) FROM guru
UNION ALL SELECT 'kelas',      COUNT(*) FROM kelas
UNION ALL SELECT 'siswa',      COUNT(*) FROM siswa
UNION ALL SELECT 'mapel',      COUNT(*) FROM mapel
UNION ALL SELECT 'pengajaran', COUNT(*) FROM pengajaran
UNION ALL SELECT 'nilai',      COUNT(*) FROM nilai;
-- Diharapkan: users 32, admin 2, guru 10, kelas 10, siswa 20,
--             mapel 10, pengajaran 24, nilai 294


-- =====================================================================
-- BAB 2 - SELECT DAN KONDISI WHERE
-- =====================================================================

-- 2.1 Seluruh data mapel
SELECT * FROM mapel;

-- 2.2 Siswa yang berada di kelas dengan id_kelas = 1 (X-IPA-1)
SELECT id_siswa, nis, nama_siswa, tahun_masuk
FROM siswa
WHERE id_kelas = 1;

-- 2.3 Siswa angkatan 2025 yang namanya berawalan huruf tertentu (LIKE)
SELECT nis, nama_siswa
FROM siswa
WHERE tahun_masuk = 2025
  AND nama_siswa LIKE 'S%';

-- 2.4 Nilai UAS semester 1 yang skornya 90 ke atas (WHERE + AND + >=)
SELECT id_siswa, id_pengajaran, skor
FROM nilai
WHERE jenis_penilaian = 'UAS'
  AND semester = 1
  AND skor >= 90;

-- 2.5 Nilai yang skornya antara 60 dan 70 (BETWEEN) pada jenis tugas atau UTS (IN)
SELECT id_nilai, id_siswa, id_pengajaran, jenis_penilaian, skor
FROM nilai
WHERE skor BETWEEN 60 AND 70
  AND jenis_penilaian IN ('tugas', 'UTS')
  AND semester = 1;


-- =====================================================================
-- BAB 3 - UPDATE
-- =====================================================================

-- 3.1 Koreksi nilai UTS Matematika (pengajaran 1) milik Aldi (siswa 1)
SELECT id_nilai, skor FROM nilai
WHERE id_siswa = 1 AND id_pengajaran = 1
  AND jenis_penilaian = 'UTS' AND semester = 1;           -- sebelum

UPDATE nilai
SET skor = 88.00
WHERE id_siswa = 1
  AND id_pengajaran = 1
  AND jenis_penilaian = 'UTS'
  AND semester = 1;

SELECT id_nilai, skor FROM nilai
WHERE id_siswa = 1 AND id_pengajaran = 1
  AND jenis_penilaian = 'UTS' AND semester = 1;           -- sesudah

-- 3.2 Remedial: tambah 5 poin (maksimal 100) pada UAS Fisika kelas X-IPA-1
--     (pengajaran 4) bagi siswa yang skornya di bawah 70
UPDATE nilai
SET skor = LEAST(skor + 5, 100)
WHERE id_pengajaran = 4
  AND jenis_penilaian = 'UAS'
  AND semester = 1
  AND skor < 70;

-- 3.3 Siswa pindah sekolah: ubah status_siswa Teguh Wibowo
UPDATE siswa
SET status_siswa = 'pindah'
WHERE nis = '2025008';

SELECT nis, nama_siswa, status_siswa FROM siswa WHERE nis = '2025008';

-- 3.4 Mengganti wali kelas XI-IPS-1 dari guru 6 ke guru 2
UPDATE kelas
SET id_guru_wali = 2
WHERE nama_kelas = 'XI-IPS-1'
  AND tahun_ajaran = '2026/2027';

-- 3.5 (Uji constraint, jalankan manual lalu tangkap layar pesan errornya)
-- UPDATE nilai SET skor = 150 WHERE id_nilai = 1;
-- Diharapkan: ERROR, melanggar CHECK chk_nilai_skor (skor harus 0-100)


-- =====================================================================
-- BAB 4 - DELETE
-- =====================================================================

-- 4.1 Menghapus satu baris nilai tertentu
DELETE FROM nilai
WHERE id_siswa = 9
  AND id_pengajaran = 10
  AND jenis_penilaian = 'tugas'
  AND semester = 2;

-- 4.2 Menghapus kelas yang belum punya siswa dan pengajaran (XII-IPS-2)
--     Berhasil karena tidak ada baris anak yang merujuknya (ON DELETE RESTRICT).
DELETE FROM kelas
WHERE nama_kelas = 'XII-IPS-2'
  AND tahun_ajaran = '2026/2027';

-- 4.3 Uji ON DELETE CASCADE: buat akun admin sementara, lalu hapus akunnya
INSERT INTO users (id_user, username, password_hash, role)
VALUES (33, 'admin_uji', '$2y$10$Zk3Qe1V7wXn0pLmH5tRcOuY8dFgJ2aBsKiN4vCxEzP6qWrTyUhMlS', 'admin');
INSERT INTO admin (id_admin, id_user, nama_admin)
VALUES (3, 33, 'Admin Uji Coba');

SELECT * FROM admin;                         -- 3 baris (termasuk Admin Uji Coba)
DELETE FROM users WHERE id_user = 33;
SELECT * FROM admin;                         -- kembali 2 baris, profil ikut terhapus

-- 4.4 (Uji constraint, jalankan manual lalu tangkap layar pesan errornya)
-- DELETE FROM kelas WHERE id_kelas = 1;
-- Diharapkan: ERROR 1451, kelas X-IPA-1 masih dipakai siswa dan pengajaran
-- (ON DELETE RESTRICT).


-- =====================================================================
-- BAB 5 - QUERY LANJUTAN (14 query sesuai kebutuhan aktor)
-- =====================================================================

-- ---------------------------------------------------------------------
-- Q01 [Siswa] Rekap seluruh nilai semester 1 milik satu siswa (JOIN 5 tabel)
-- ---------------------------------------------------------------------
SELECT s.nama_siswa, k.nama_kelas, m.nama_mapel,
       n.jenis_penilaian, n.skor
FROM nilai n
JOIN siswa      s ON s.id_siswa      = n.id_siswa
JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
JOIN mapel      m ON m.id_mapel      = p.id_mapel
JOIN kelas      k ON k.id_kelas      = s.id_kelas
WHERE s.nis = '2026001'
  AND n.semester = 1
ORDER BY m.nama_mapel, n.jenis_penilaian;

-- ---------------------------------------------------------------------
-- Q02 [Admin] Daftar kelas, wali kelas, dan jumlah siswa
--     (JOIN + LEFT JOIN + COUNT + GROUP BY; kelas tanpa siswa tetap tampil)
-- ---------------------------------------------------------------------
SELECT k.nama_kelas, k.tahun_ajaran,
       g.nama_guru AS wali_kelas,
       COUNT(s.id_siswa) AS jumlah_siswa
FROM kelas k
JOIN guru g       ON g.id_guru  = k.id_guru_wali
LEFT JOIN siswa s ON s.id_kelas = k.id_kelas
GROUP BY k.id_kelas, k.nama_kelas, k.tahun_ajaran, g.nama_guru
ORDER BY k.id_kelas;

-- ---------------------------------------------------------------------
-- Q03 [Guru] Daftar kelas dan mapel yang diajar setiap guru (JOIN 4 tabel, ORDER BY)
-- ---------------------------------------------------------------------
SELECT g.nama_guru, m.nama_mapel, k.nama_kelas
FROM pengajaran p
JOIN guru  g ON g.id_guru  = p.id_guru
JOIN mapel m ON m.id_mapel = p.id_mapel
JOIN kelas k ON k.id_kelas = p.id_kelas
ORDER BY g.nama_guru, k.nama_kelas;

-- ---------------------------------------------------------------------
-- Q04 [Guru] Daftar siswa beserta nilai UAS pada pengajaran milik satu guru
--     (contoh: guru01 / Budi Santoso, semester 1)
-- ---------------------------------------------------------------------
SELECT k.nama_kelas, s.nama_siswa, m.nama_mapel, n.skor AS nilai_uas
FROM nilai n
JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
JOIN guru  g ON g.id_guru  = p.id_guru
JOIN siswa s ON s.id_siswa = n.id_siswa
JOIN kelas k ON k.id_kelas = p.id_kelas
JOIN mapel m ON m.id_mapel = p.id_mapel
JOIN users u ON u.id_user  = g.id_user
WHERE u.username = 'guru01'
  AND n.jenis_penilaian = 'UAS'
  AND n.semester = 1
ORDER BY k.nama_kelas, s.nama_siswa
LIMIT 20;

-- ---------------------------------------------------------------------
-- Q05 Statistik nilai per mapel: COUNT, AVG, MIN, MAX, SUM
--     (fungsi agregasi + GROUP BY, semester 1)
-- ---------------------------------------------------------------------
SELECT m.nama_mapel,
       COUNT(n.id_nilai)    AS jumlah_nilai,
       ROUND(AVG(n.skor),2) AS rata_rata,
       MIN(n.skor)          AS terendah,
       MAX(n.skor)          AS tertinggi,
       SUM(n.skor)          AS total_skor
FROM nilai n
JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
JOIN mapel m      ON m.id_mapel      = p.id_mapel
WHERE n.semester = 1
GROUP BY m.id_mapel, m.nama_mapel
ORDER BY rata_rata DESC;

-- ---------------------------------------------------------------------
-- Q06 GROUP BY + HAVING: mapel dengan rata-rata nilai semester 1 minimal 75
-- ---------------------------------------------------------------------
SELECT m.nama_mapel, ROUND(AVG(n.skor),2) AS rata_rata
FROM nilai n
JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
JOIN mapel m      ON m.id_mapel      = p.id_mapel
WHERE n.semester = 1
GROUP BY m.id_mapel, m.nama_mapel
HAVING AVG(n.skor) >= 75
ORDER BY rata_rata DESC;

-- ---------------------------------------------------------------------
-- Q07 [Admin] Beban mengajar guru: jumlah pengajaran per guru,
--     hanya guru yang mengajar minimal 2 pengajaran (GROUP BY + HAVING)
-- ---------------------------------------------------------------------
SELECT g.nama_guru, COUNT(p.id_pengajaran) AS jumlah_pengajaran
FROM guru g
JOIN pengajaran p ON p.id_guru = g.id_guru
GROUP BY g.id_guru, g.nama_guru
HAVING COUNT(p.id_pengajaran) >= 2
ORDER BY jumlah_pengajaran DESC, g.nama_guru;

-- ---------------------------------------------------------------------
-- Q08 Peringkat 5 siswa dengan rata-rata nilai semester 1 tertinggi
--     (ORDER BY DESC + LIMIT)
-- ---------------------------------------------------------------------
SELECT s.nis, s.nama_siswa, k.nama_kelas,
       ROUND(AVG(n.skor),2) AS rata_rata
FROM siswa s
JOIN kelas k ON k.id_kelas = s.id_kelas
JOIN nilai n ON n.id_siswa = s.id_siswa
WHERE n.semester = 1
GROUP BY s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas
ORDER BY rata_rata DESC
LIMIT 5;

-- ---------------------------------------------------------------------
-- Q09 Rata-rata nilai semester 1 per kelas (JOIN + GROUP BY)
-- ---------------------------------------------------------------------
SELECT k.nama_kelas,
       COUNT(DISTINCT s.id_siswa) AS jumlah_siswa,
       ROUND(AVG(n.skor),2)       AS rata_rata_kelas
FROM kelas k
JOIN siswa s ON s.id_kelas = k.id_kelas
JOIN nilai n ON n.id_siswa = s.id_siswa
WHERE n.semester = 1
GROUP BY k.id_kelas, k.nama_kelas
ORDER BY rata_rata_kelas DESC;

-- ---------------------------------------------------------------------
-- Q10 SUBQUERY: siswa yang rata-ratanya di atas rata-rata seluruh siswa
-- ---------------------------------------------------------------------
SELECT s.nis, s.nama_siswa, ROUND(AVG(n.skor),2) AS rata_rata
FROM siswa s
JOIN nilai n ON n.id_siswa = s.id_siswa
WHERE n.semester = 1
GROUP BY s.id_siswa, s.nis, s.nama_siswa
HAVING AVG(n.skor) > (SELECT AVG(skor) FROM nilai WHERE semester = 1)
ORDER BY rata_rata DESC;

-- ---------------------------------------------------------------------
-- Q11 SUBQUERY (IN): siswa yang pernah mendapat nilai UAS di bawah 70
--     (kandidat remedial)
-- ---------------------------------------------------------------------
SELECT nis, nama_siswa
FROM siswa
WHERE id_siswa IN (SELECT id_siswa
                   FROM nilai
                   WHERE jenis_penilaian = 'UAS'
                     AND semester = 1
                     AND skor < 70)
ORDER BY nama_siswa;

-- ---------------------------------------------------------------------
-- Q12 SUBQUERY (NOT EXISTS): kelas yang belum memiliki pengajaran
-- ---------------------------------------------------------------------
SELECT k.nama_kelas, k.tahun_ajaran
FROM kelas k
WHERE NOT EXISTS (SELECT 1
                  FROM pengajaran p
                  WHERE p.id_kelas = k.id_kelas);

-- ---------------------------------------------------------------------
-- Q13 Nilai akhir per siswa per mapel (tugas 30%, UTS 30%, UAS 40%)
--     dengan predikat; memakai CASE, subquery pada FROM, dan LIMIT
-- ---------------------------------------------------------------------
SELECT t.nama_siswa, t.nama_mapel, t.tugas, t.uts, t.uas,
       ROUND(0.3 * t.tugas + 0.3 * t.uts + 0.4 * t.uas, 2) AS nilai_akhir,
       CASE
           WHEN 0.3 * t.tugas + 0.3 * t.uts + 0.4 * t.uas >= 85 THEN 'A'
           WHEN 0.3 * t.tugas + 0.3 * t.uts + 0.4 * t.uas >= 75 THEN 'B'
           WHEN 0.3 * t.tugas + 0.3 * t.uts + 0.4 * t.uas >= 65 THEN 'C'
           ELSE 'D'
       END AS predikat
FROM (
    SELECT s.nama_siswa, m.nama_mapel,
           MAX(CASE WHEN n.jenis_penilaian = 'tugas' THEN n.skor END) AS tugas,
           MAX(CASE WHEN n.jenis_penilaian = 'UTS'   THEN n.skor END) AS uts,
           MAX(CASE WHEN n.jenis_penilaian = 'UAS'   THEN n.skor END) AS uas
    FROM nilai n
    JOIN siswa s      ON s.id_siswa      = n.id_siswa
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    JOIN mapel m      ON m.id_mapel      = p.id_mapel
    WHERE n.semester = 1
    GROUP BY s.id_siswa, s.nama_siswa, m.id_mapel, m.nama_mapel
) t
ORDER BY t.nama_siswa, t.nama_mapel
LIMIT 20;

-- ---------------------------------------------------------------------
-- Q14 Pengujian integritas (aturan yang tidak dijaga DDL, lihat Progres 2 bab 4.7)
-- ---------------------------------------------------------------------
-- 14a. Nilai yang kelas siswanya TIDAK sama dengan kelas pengajarannya
--      Diharapkan: 0 baris
SELECT n.id_nilai, s.nama_siswa,
       s.id_kelas AS kelas_siswa, p.id_kelas AS kelas_pengajaran
FROM nilai n
JOIN siswa s      ON s.id_siswa      = n.id_siswa
JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
WHERE s.id_kelas <> p.id_kelas;

-- 14b. Akun yang role-nya tidak punya profil yang sesuai
--      Diharapkan: 0 baris
SELECT u.id_user, u.username, u.role
FROM users u
LEFT JOIN guru  g ON g.id_user = u.id_user
LEFT JOIN siswa s ON s.id_user = u.id_user
LEFT JOIN admin a ON a.id_user = u.id_user
WHERE (u.role = 'guru'  AND g.id_guru  IS NULL)
   OR (u.role = 'siswa' AND s.id_siswa IS NULL)
   OR (u.role = 'admin' AND a.id_admin IS NULL);

-- 14c. Jumlah akun per role dan jumlah siswa per status
SELECT role, COUNT(*) AS jumlah_akun FROM users GROUP BY role;
SELECT status_siswa, COUNT(*) AS jumlah_siswa FROM siswa GROUP BY status_siswa;
