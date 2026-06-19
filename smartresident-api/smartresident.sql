-- ============================================
-- Database: smartresident
-- Schema Setup for SmartResident
-- ============================================

DROP DATABASE IF EXISTS smartresident;
CREATE DATABASE smartresident;
USE smartresident;

-- ============================================
-- Tabel: users
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'warga', 'petugas') DEFAULT 'warga',
    phone VARCHAR(20) DEFAULT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Tabel: laporan
-- ============================================
CREATE TABLE IF NOT EXISTS laporan (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) DEFAULT NULL,
    kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    lokasi VARCHAR(255) DEFAULT NULL,
    status VARCHAR(50) DEFAULT 'Dikirim',
    assigned_to INT(11) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Tabel: status_history
-- ============================================
CREATE TABLE IF NOT EXISTS status_history (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    laporan_id INT(11) NOT NULL,
    status VARCHAR(50) NOT NULL,
    changed_by INT(11) NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (laporan_id) REFERENCES laporan(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Tabel: fasilitas
-- ============================================
CREATE TABLE IF NOT EXISTS fasilitas (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    kondisi VARCHAR(100) NOT NULL,
    lokasi VARCHAR(255) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Tabel: notifikasi
-- ============================================
CREATE TABLE IF NOT EXISTS notifikasi (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) DEFAULT NULL,
    role VARCHAR(50) DEFAULT NULL,
    pesan TEXT NOT NULL,
    report_id INT(11) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Insert default users (password: admin123 for all demo accounts)
-- ============================================
INSERT INTO users (nama, email, password, role, phone) VALUES
('Administrator', 'admin@smartresident.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '081234567890'),
('Ahmad Warga', 'warga@smartresident.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'warga', '081234567891'),
('Budi Petugas', 'petugas@smartresident.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas', '081234567892');

-- ============================================
-- Insert sample data for laporan
-- ============================================
INSERT INTO laporan (user_id, kategori, deskripsi, lokasi, status, assigned_to) VALUES
(2, 'Kebersihan', 'Sampah menumpuk di area taman bermain RT 04.', 'Taman RT 04', 'Dikirim', NULL),
(2, 'Infrastruktur', 'Jalan berlubang dekat pintu masuk gerbang utama.', 'Gerbang Utama', 'Diproses', 3),
(2, 'Keamanan', 'Lampu jalan mati menyebabkan area parkir belakang gelap.', 'Parkir Belakang', 'Selesai', 3);

-- ============================================
-- Insert sample data for status_history
-- ============================================
INSERT INTO status_history (laporan_id, status, changed_by) VALUES
(1, 'Dikirim', 2),
(2, 'Dikirim', 2),
(2, 'Diproses', 3),
(3, 'Dikirim', 2),
(3, 'Diproses', 3),
(3, 'Selesai', 3);

-- ============================================
-- Insert sample data for fasilitas
-- ============================================
INSERT INTO fasilitas (nama, kategori, kondisi, lokasi) VALUES
('Taman Bermain Anak', 'Sosial', 'Baik', 'RT 04'),
('Lapangan Bulu Tangkis', 'Olahraga', 'Rusak Ringan', 'RT 02'),
('Pos Satpam Utama', 'Keamanan', 'Baik', 'Gerbang Utama');

-- ============================================
-- Insert sample data for notifikasi
-- ============================================
INSERT INTO notifikasi (user_id, role, pesan, report_id) VALUES
(NULL, 'admin', 'Laporan baru: Kebersihan - Sampah menumpuk', 1),
(NULL, 'admin', 'Laporan baru: Infrastruktur - Jalan berlubang', 2),
(2, 'warga', 'Laporan Anda tentang Lampu jalan mati telah Selesai', 3);
