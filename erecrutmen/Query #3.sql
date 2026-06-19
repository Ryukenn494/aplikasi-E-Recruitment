CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS pelamar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    posisi_dilamar VARCHAR(100) NOT NULL,
    status_seleksi ENUM('Review', 'Wawancara', 'Diterima', 'Ditolak') DEFAULT 'Review',
    nilai_tes INT DEFAULT 0,
    catatan_wawancara TEXT NULL,
    ttd_interview TEXT NULL, 
    video_resume VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS dokumen_pelamar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelamar_id INT,
    nama_file VARCHAR(255) NOT NULL,
    tipe_file ENUM('CV', 'Portofolio', 'Sertifikat') NOT NULL,
    FOREIGN KEY (pelamar_id) REFERENCES pelamar(id) ON DELETE CASCADE
);

INSERT INTO users (username, password, nama_lengkap) 
VALUES ('root', '$2y$10$wK87V28M6Jz7gL0wMkbP5O7BvG9lD2B3FmYgXfe5E8m8c8tqWaeWi', 'Tim HRD Utama');
ON DUPLICATE KEY UPDATE id=id;erecruitmentusersusers