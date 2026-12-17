-- Migrasi untuk database yang sudah terpasang sebelumnya.
-- Jalankan sekali, lalu import ulang database/seed.sql untuk memperbarui konten CV.
USE if0_42030752_ehan;

CREATE TABLE IF NOT EXISTS experiences (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  organization VARCHAR(150) NULL,
  period VARCHAR(100) NULL,
  category VARCHAR(100) DEFAULT 'Teknis',
  description TEXT NULL,
  sort_order INT DEFAULT 0,
  is_published BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_experiences_public (is_published, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE skills
  ADD COLUMN proficiency VARCHAR(60) NULL AFTER level;

ALTER TABLE profile
  ADD COLUMN phone VARCHAR(30) NULL AFTER email;

ALTER TABLE music_tracks
  ADD COLUMN audio_file VARCHAR(255) NULL AFTER external_url;
