-- Migrasi fitur upload & pemutaran musik.
-- Jalankan sekali pada database yang sudah terpasang sebelum memakai upload audio di menu Music.
USE if0_42030752_ehan;

ALTER TABLE music_tracks
  ADD COLUMN audio_file VARCHAR(255) NULL AFTER external_url;
