-- =====================================================================
-- PROGRES 2 - IMPLEMENTASI DDL
-- Sistem Informasi Akademik Sekolah (SIAKAD)
-- DBMS : MySQL 8.0.16 atau lebih baru (CHECK baru ditegakkan mulai versi ini)
-- Isi  : CREATE DATABASE, CREATE TABLE, ALTER TABLE, query pembuktian struktur
-- Catatan: file ini TIDAK berisi INSERT. Pengisian data ada di Progres 3.
-- PERINGATAN: baris DROP DATABASE di bawah menghapus seluruh data.
--             Jangan jalankan ulang file ini setelah data Progres 3 diisi.
-- =====================================================================


-- =====================================================================
-- BAB 2 - PEMBUATAN DATABASE
-- =====================================================================
DROP DATABASE IF EXISTS siakad_sekolah;

CREATE DATABASE siakad_sekolah
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE siakad_sekolah;


-- =====================================================================
-- BAB 3 - PEMBUATAN TABEL (urut dari tabel induk ke tabel anak)
-- =====================================================================

-- 3.2 Tabel users
CREATE TABLE users (
    id_user        INT AUTO_INCREMENT,
    username       VARCHAR(50)  NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    role           ENUM('siswa','guru','admin') NOT NULL DEFAULT 'siswa',
    CONSTRAINT pk_users          PRIMARY KEY (id_user),
    CONSTRAINT uq_users_username UNIQUE (username)
) ENGINE = InnoDB;

-- 3.3 Tabel guru
CREATE TABLE guru (
    id_guru    INT AUTO_INCREMENT,
    id_user    INT          NOT NULL,
    nip        VARCHAR(20)  NOT NULL,
    nama_guru  VARCHAR(100) NOT NULL,
    CONSTRAINT pk_guru         PRIMARY KEY (id_guru),
    CONSTRAINT uq_guru_id_user UNIQUE (id_user),
    CONSTRAINT uq_guru_nip     UNIQUE (nip),
    CONSTRAINT fk_guru_users   FOREIGN KEY (id_user)
        REFERENCES users (id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE = InnoDB;

-- 3.4 Tabel admin
CREATE TABLE admin (
    id_admin    INT AUTO_INCREMENT,
    id_user     INT          NOT NULL,
    nama_admin  VARCHAR(100) NOT NULL,
    CONSTRAINT pk_admin         PRIMARY KEY (id_admin),
    CONSTRAINT uq_admin_id_user UNIQUE (id_user),
    CONSTRAINT fk_admin_users   FOREIGN KEY (id_user)
        REFERENCES users (id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE = InnoDB;

-- 3.5 Tabel kelas
CREATE TABLE kelas (
    id_kelas      INT AUTO_INCREMENT,
    nama_kelas    VARCHAR(20) NOT NULL,
    tahun_ajaran  VARCHAR(9)  NOT NULL,
    id_guru_wali  INT         NOT NULL,
    CONSTRAINT pk_kelas PRIMARY KEY (id_kelas),
    CONSTRAINT uq_kelas_nama_tahun UNIQUE (nama_kelas, tahun_ajaran),
    CONSTRAINT fk_kelas_guru_wali  FOREIGN KEY (id_guru_wali)
        REFERENCES guru (id_guru)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE = InnoDB;

-- 3.6 Tabel siswa
CREATE TABLE siswa (
    id_siswa     INT AUTO_INCREMENT,
    id_user      INT          NOT NULL,
    nis          VARCHAR(20)  NOT NULL,
    nama_siswa   VARCHAR(100) NOT NULL,
    id_kelas     INT          NOT NULL,
    tahun_masuk  YEAR         NOT NULL,
    CONSTRAINT pk_siswa          PRIMARY KEY (id_siswa),
    CONSTRAINT uq_siswa_id_user  UNIQUE (id_user),
    CONSTRAINT uq_siswa_nis      UNIQUE (nis),
    CONSTRAINT fk_siswa_users    FOREIGN KEY (id_user)
        REFERENCES users (id_user)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_siswa_kelas    FOREIGN KEY (id_kelas)
        REFERENCES kelas (id_kelas)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE = InnoDB;

-- 3.7 Tabel mapel
CREATE TABLE mapel (
    id_mapel    INT AUTO_INCREMENT,
    kode_mapel  VARCHAR(10)  NOT NULL,
    nama_mapel  VARCHAR(100) NOT NULL,
    CONSTRAINT pk_mapel            PRIMARY KEY (id_mapel),
    CONSTRAINT uq_mapel_kode_mapel UNIQUE (kode_mapel)
) ENGINE = InnoDB;

-- 3.8 Tabel pengajaran
CREATE TABLE pengajaran (
    id_pengajaran  INT AUTO_INCREMENT,
    id_guru        INT NOT NULL,
    id_mapel       INT NOT NULL,
    id_kelas       INT NOT NULL,
    CONSTRAINT pk_pengajaran PRIMARY KEY (id_pengajaran),
    CONSTRAINT uq_pengajaran_guru_mapel_kelas
        UNIQUE (id_guru, id_mapel, id_kelas),
    CONSTRAINT fk_pengajaran_guru  FOREIGN KEY (id_guru)
        REFERENCES guru (id_guru)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_pengajaran_mapel FOREIGN KEY (id_mapel)
        REFERENCES mapel (id_mapel)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_pengajaran_kelas FOREIGN KEY (id_kelas)
        REFERENCES kelas (id_kelas)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE = InnoDB;

-- 3.9 Tabel nilai
CREATE TABLE nilai (
    id_nilai         INT AUTO_INCREMENT,
    id_siswa         INT NOT NULL,
    id_pengajaran    INT NOT NULL,
    jenis_penilaian  ENUM('tugas','UTS','UAS') NOT NULL,
    skor             DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    semester         TINYINT      NOT NULL DEFAULT 1,
    CONSTRAINT pk_nilai PRIMARY KEY (id_nilai),
    CONSTRAINT uq_nilai_siswa_pengajaran_jenis_semester
        UNIQUE (id_siswa, id_pengajaran, jenis_penilaian, semester),
    CONSTRAINT chk_nilai_skor     CHECK (skor BETWEEN 0 AND 100),
    CONSTRAINT chk_nilai_semester CHECK (semester IN (1, 2)),
    CONSTRAINT fk_nilai_siswa      FOREIGN KEY (id_siswa)
        REFERENCES siswa (id_siswa)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_nilai_pengajaran FOREIGN KEY (id_pengajaran)
        REFERENCES pengajaran (id_pengajaran)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE = InnoDB;


-- =====================================================================
-- BAB 5 - PERUBAHAN STRUKTUR DENGAN ALTER TABLE
-- =====================================================================

-- 5.1 Menambah CHECK format tahun ajaran (contoh: 2026/2027)
ALTER TABLE kelas
    ADD CONSTRAINT chk_kelas_tahun_ajaran
    CHECK (tahun_ajaran REGEXP '^[0-9]{4}/[0-9]{4}$');

-- 5.2 Menambah CHECK tahun masuk
ALTER TABLE siswa
    ADD CONSTRAINT chk_siswa_tahun_masuk
    CHECK (tahun_masuk >= 2000);

-- 5.3 Menambah kolom status_siswa (default 'aktif')
ALTER TABLE siswa
    ADD COLUMN status_siswa ENUM('aktif','lulus','pindah','keluar')
        NOT NULL DEFAULT 'aktif'
    AFTER tahun_masuk;

-- 5.4 Menambah index nama siswa
ALTER TABLE siswa
    ADD INDEX idx_siswa_nama (nama_siswa);

-- 5.5 Memperlebar kolom nama_kelas dari VARCHAR(20) menjadi VARCHAR(30)
ALTER TABLE kelas
    MODIFY COLUMN nama_kelas VARCHAR(30) NOT NULL;


-- =====================================================================
-- BAB 6 - PEMBUKTIAN STRUKTUR DATABASE
-- =====================================================================

-- 6.1 Menampilkan database
SHOW DATABASES LIKE 'siakad_sekolah';

-- 6.2 Menampilkan daftar tabel (diharapkan 8 tabel)
SHOW TABLES;

-- 6.3 Menampilkan struktur setiap tabel
DESCRIBE users;
DESCRIBE guru;
DESCRIBE admin;
DESCRIBE kelas;
DESCRIBE siswa;
DESCRIBE mapel;
DESCRIBE pengajaran;
DESCRIBE nilai;

-- 6.4 Menampilkan perintah DDL lengkap
SHOW CREATE TABLE nilai;
SHOW CREATE TABLE siswa;

-- 6.5 Membuktikan relasi antartabel (diharapkan 10 baris foreign key)
SELECT
    TABLE_NAME             AS tabel_anak,
    COLUMN_NAME            AS kolom_fk,
    CONSTRAINT_NAME        AS nama_constraint,
    REFERENCED_TABLE_NAME  AS tabel_induk,
    REFERENCED_COLUMN_NAME AS kolom_induk
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'siakad_sekolah'
  AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, CONSTRAINT_NAME;

-- 6.6 Membuktikan seluruh constraint
SELECT
    TABLE_NAME      AS tabel,
    CONSTRAINT_NAME AS nama_constraint,
    CONSTRAINT_TYPE AS jenis
FROM information_schema.TABLE_CONSTRAINTS
WHERE TABLE_SCHEMA = 'siakad_sekolah'
ORDER BY TABLE_NAME, CONSTRAINT_TYPE;

-- 6.7 Membuktikan CHECK (diharapkan 4 CHECK)
SELECT tc.TABLE_NAME, cc.CONSTRAINT_NAME, cc.CHECK_CLAUSE
FROM information_schema.CHECK_CONSTRAINTS cc
JOIN information_schema.TABLE_CONSTRAINTS tc
  ON  tc.CONSTRAINT_SCHEMA = cc.CONSTRAINT_SCHEMA
  AND tc.CONSTRAINT_NAME   = cc.CONSTRAINT_NAME
WHERE cc.CONSTRAINT_SCHEMA = 'siakad_sekolah';

-- 6.7 Membuktikan DEFAULT (role, skor, semester, status_siswa)
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_DEFAULT
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = 'siakad_sekolah'
  AND COLUMN_DEFAULT IS NOT NULL
ORDER BY TABLE_NAME;
