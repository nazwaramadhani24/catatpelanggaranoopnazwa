CREATE DATABASE IF NOT EXISTS catatanpelanggaranoop
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catatanpelanggaranoop;

-- Aman dijalankan pada database yang tabelnya sudah ada: tidak menghapus data.
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  foto VARCHAR(255) NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  kelas VARCHAR(30) NOT NULL,
  jk ENUM('L','P') NOT NULL,
  password VARCHAR(255) NULL,
  foto VARCHAR(255) NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL UNIQUE,
  deskripsi VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pelanggaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategoriid INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  poin INT NOT NULL,
  deskripsi TEXT NULL,
  gambar VARCHAR(255) NULL,
  CONSTRAINT fk_pelanggaran_kategori FOREIGN KEY (kategoriid)
    REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS catatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  siswaid INT NOT NULL,
  pelanggaranid INT NOT NULL,
  userid INT NULL,
  tanggal DATE NOT NULL,
  keterangan TEXT NULL,
  poin INT NOT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_catatan_siswa FOREIGN KEY (siswaid)
    REFERENCES siswa(id) ON DELETE CASCADE,
  CONSTRAINT fk_catatan_pelanggaran FOREIGN KEY (pelanggaranid)
    REFERENCES pelanggaran(id) ON DELETE RESTRICT,
  CONSTRAINT fk_catatan_user FOREIGN KEY (userid)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Akun contoh. Password awal seluruh akun contoh: password
-- INSERT IGNORE mencegah data ganda saat SQL dijalankan ulang.
INSERT IGNORE INTO users(nama,username,password,role) VALUES
('Administrator','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Petugas Kesiswaan','petugas','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','petugas');

INSERT IGNORE INTO kategori(nama,deskripsi) VALUES
('Kedisiplinan','Terlambat, bolos, dan hal terkait kehadiran.'),
('Kerapian & Seragam','Pakaian, rambut, dan atribut sekolah.'),
('Etika & Akhlak','Sopan santun terhadap guru dan sesama.'),
('Ketertiban','Menjaga ketertiban kelas dan lingkungan.'),
('Pelanggaran Berat','Pelanggaran serius yang berdampak pada lingkungan sekolah.');

INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Terlambat masuk sekolah',5,'Datang setelah bel masuk berbunyi.' FROM kategori WHERE nama='Kedisiplinan' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Terlambat masuk sekolah');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Tidak masuk tanpa keterangan (alpa)',10,'Tidak hadir tanpa surat/keterangan.' FROM kategori WHERE nama='Kedisiplinan' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Tidak masuk tanpa keterangan (alpa)');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Membolos saat jam pelajaran',20,'Meninggalkan sekolah/kelas tanpa izin.' FROM kategori WHERE nama='Kedisiplinan' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Membolos saat jam pelajaran');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Seragam tidak sesuai ketentuan',5,'Pakaian tidak sesuai jadwal.' FROM kategori WHERE nama='Kerapian & Seragam' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Seragam tidak sesuai ketentuan');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Tidak memakai atribut lengkap',5,'Atribut sekolah tidak lengkap.' FROM kategori WHERE nama='Kerapian & Seragam' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Tidak memakai atribut lengkap');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Berkata kasar kepada teman',10,'Ucapan tidak sopan di lingkungan sekolah.' FROM kategori WHERE nama='Etika & Akhlak' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Berkata kasar kepada teman');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Tidak sopan kepada guru',25,'Bersikap tidak hormat kepada guru.' FROM kategori WHERE nama='Etika & Akhlak' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Tidak sopan kepada guru');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Membuat gaduh saat pembelajaran',5,'Mengganggu proses belajar.' FROM kategori WHERE nama='Ketertiban' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Membuat gaduh saat pembelajaran');
INSERT IGNORE INTO pelanggaran(kategoriid,nama,poin,deskripsi)
SELECT id,'Berkelahi',50,'Perkelahian di lingkungan sekolah.' FROM kategori WHERE nama='Pelanggaran Berat' AND NOT EXISTS (SELECT 1 FROM pelanggaran WHERE nama='Berkelahi');

INSERT IGNORE INTO siswa(nis,nama,kelas,jk,password) VALUES
('1001','Andi Pratama','X RPL 1','L','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('1002','Siti Aisyah','X RPL 1','P','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('1003','Budi Santoso','XI TKJ 2','L','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('1004','Nazwa Ramadhani','XI TKJ 2','P','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

