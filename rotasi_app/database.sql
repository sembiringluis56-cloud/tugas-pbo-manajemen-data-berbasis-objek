-- ============================================================
--  Setup Database: rotasi_staff
--  Jalankan: mysql -u root < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS rotasi_staff
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE rotasi_staff;

-- Tabel staff
CREATE TABLE IF NOT EXISTS staff (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama        VARCHAR(150) NOT NULL,
    departemen  VARCHAR(150) NOT NULL,
    posisi      VARCHAR(150) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel rotasi
CREATE TABLE IF NOT EXISTS rotasi (
    id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    staff_id            INT UNSIGNED NOT NULL,
    departemen_tujuan   VARCHAR(150) NOT NULL,
    posisi_tujuan       VARCHAR(150) NOT NULL,
    tanggal_mulai       DATE         NOT NULL,
    tanggal_selesai     DATE         NOT NULL,
    keterangan          TEXT,
    status              ENUM('aktif','selesai','dijadwalkan') NOT NULL DEFAULT 'aktif',
    PRIMARY KEY (id),
    CONSTRAINT fk_rotasi_staff
        FOREIGN KEY (staff_id) REFERENCES staff(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh staff
INSERT INTO staff (nama, departemen, posisi) VALUES
    ('Andi Pratama',    'Keuangan',        'Staf Akuntansi'),
    ('Siti Rahayu',     'SDM',             'Officer Rekrutmen'),
    ('Budi Santoso',    'Operasional',     'Supervisor Lapangan'),
    ('Dewi Lestari',    'Pemasaran',       'Staf Digital Marketing'),
    ('Rizki Maulana',   'Teknologi',       'Junior Developer');

-- Data contoh rotasi
INSERT INTO rotasi (staff_id, departemen_tujuan, posisi_tujuan, tanggal_mulai, tanggal_selesai, keterangan, status) VALUES
    (1, 'Operasional',  'Koordinator Keuangan Lapangan', '2026-01-01', '2026-06-30', 'Rotasi lintas divisi semester I', 'selesai'),
    (2, 'Pemasaran',    'Officer Branding & Event',       '2026-03-01', '2026-08-31', 'Penguatan kemampuan komunikasi',   'aktif'),
    (3, 'SDM',          'Analis Beban Kerja',             '2026-04-01', '2026-09-30', '',                                 'aktif'),
    (4, 'Keuangan',     'Staf Anggaran Kampanye',         '2026-06-01', '2026-11-30', 'Pengembangan kompetensi lintas divisi', 'dijadwalkan'),
    (5, 'Operasional',  'IT Support Lapangan',            '2026-02-01', '2026-07-31', 'Rotasi teknis ke lapangan',        'aktif');
