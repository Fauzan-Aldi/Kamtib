CREATE DATABASE IF NOT EXISTS razia_rutan;
USE razia_rutan;

CREATE TABLE IF NOT EXISTS laporan_razia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    rupam VARCHAR(100) NOT NULL,
    nama VARCHAR(255),
    kamar VARCHAR(255),
    tanggal_razia DATE NOT NULL,
    waktu_razia TIME NOT NULL,
    tanggal_pemusnahan DATE,
    metode_pemusnahan TEXT,
    hp_elektronik VARCHAR(255),
    senjata_tajam VARCHAR(255),
    plastik_kain VARCHAR(255),
    barang_bernilai VARCHAR(255),
    narkoba VARCHAR(255),
    jenis_razia VARCHAR(50) NOT NULL,
    jumlah_wbp INT NOT NULL,
    hasil_sitaan TEXT NOT NULL,
    tindakan TEXT,
    penanggung_jawab VARCHAR(255) NOT NULL,
    evaluasi TEXT,
    gambar_1 VARCHAR(255),
    gambar_2 VARCHAR(255),
    gambar_3 VARCHAR(255),
    gambar_4 VARCHAR(255),
    gambar_5 VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tanggal (tanggal_razia),
    INDEX idx_jenis (jenis_razia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (password: admin123)
INSERT INTO admin_users (username, password, nama_lengkap)
VALUES ('admin', '$2y$12$0Zj.dFoaQLl1Cud2KsPtb.yo7F25Ap8txWv2t0zSH1SP8tFCXfVUW', 'Administrator');

CREATE TABLE IF NOT EXISTS laporan_foto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    laporan_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_laporan (laporan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
