CREATE DATABASE IF NOT EXISTS db_praktikum;
USE db_praktikum;

CREATE TABLE matakuliah (
    kode_mk        VARCHAR(10) PRIMARY KEY,
    nama_mk        VARCHAR(100) NOT NULL,
    sks            INT CHECK (sks BETWEEN 1 AND 4),
    semester       INT CHECK (semester BETWEEN 1 AND 8),
    jenis          ENUM('Wajib','Pilihan') NOT NULL,
    dosen_pengampu VARCHAR(50)
);

INSERT INTO matakuliah (kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu) VALUES
('IF101', 'Pengantar Teknologi Informasi', 3, 1, 'Wajib',   'jokowi dodo, M.Kom'),
('IF102', 'Algoritma dan Pemrograman',     4, 1, 'Wajib',   'ganjar, M.T.'),
('IF201', 'Basis Data',                    3, 2, 'Wajib',   'listyo sigit prabowo, M.Kom'),
('IF202', 'Matematika Diskrit',            3, 2, 'Wajib',   'ahmad ludfi, M.Si'),
('IF401', 'Pemrograman Web',               3, 4, 'Wajib',   'gibran rakabumingraka, M.Kom'),
('IF402', 'Interaksi Manusia dan Komputer',2, 4, 'Pilihan', 'kaesang, M.Kom'),
('IF403', 'Sistem Operasi',                3, 4, 'Wajib',   'prabowo subianto, M.T.'),
('IF404', 'Jaringan Komputer',             2, 4, 'Pilihan', 'anies baswedan, M.Kom');
SELECT * FROM matakuliah;