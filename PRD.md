# PRD — Web Portfolio Raihan Wijayaputra

## 1. Ringkasan Produk

**Nama proyek:** Portfolio Personal Raihan Wijayaputra  
**Jenis aplikasi:** Web portfolio fullstack (PHP native + MySQL)  
**Target pengguna:** Recruiter, dosen, teman kuliah, komunitas teknologi, dan pengunjung umum  
**Stack utama:** HTML, CSS, JavaScript (vanilla), PHP native, MySQL  
**Sumber kebenaran konten:** `CV_Raihan_Wijayaputra_Updated.pdf`

Website menjadi identitas digital Raihan Wijayaputra, mahasiswa S1 Rekayasa Perangkat Lunak di Universitas Pendidikan Indonesia (UPI) yang berfokus pada pengembangan fullstack web application dengan PHP native dan MySQL, memiliki pengalaman berorganisasi, serta minat pada teknologi, presentasi, dan musik.

## 2. Tujuan Produk

1. Menampilkan profil, pendidikan, pengalaman, project, kompetisi/aktivitas, skill, dan kontak Raihan secara akurat sesuai CV.
2. Menyediakan admin panel untuk mengelola konten tanpa mengubah kode.
3. Menjaga keamanan dasar aplikasi web (prepared statements, escape output, CSRF, rate limiting, session, validasi upload).
4. Mempertahankan estetika cyber-punk/terminal yang responsif dan mudah diakses.

## 3. Konten Sesuai CV

### 3.1 Identitas

- **Nama:** Raihan Wijayaputra
- **Tagline:** Mahasiswa Rekayasa Perangkat Lunak | Aspiring Fullstack Web Developer
- **Lokasi:** Garut, Jawa Barat
- **Telepon/WhatsApp:** 0813-6850-7416 (`081368507416`)
- **Email:** raihanwijayaputra9.0@gmail.com
- **GitHub:** https://github.com/ehandev
- **LinkedIn:** https://www.linkedin.com/in/raihanwijayaputra

### 3.2 Profil

Mahasiswa Program Studi Rekayasa Perangkat Lunak di Universitas Pendidikan Indonesia dengan minat kuat pada pengembangan fullstack web application. Sudah membangun aplikasi web fullstack dengan PHP native dan MySQL, serta berpengalaman men-deploy dan melakukan hosting ke server dengan lingkungan Linux. Menguasai dasar C++, Python, HTML, CSS, JavaScript, PHP, dan MySQL, memahami dasar Git/GitHub dan UI/UX. Berpengalaman sebagai Ketua Smunbay Informatics Technology 19 selama dua periode (± 50 anggota) dan terbiasa melakukan presentasi.

### 3.3 Pendidikan

| Institusi | Jenjang / Program | Periode |
| --- | --- | --- |
| Universitas Pendidikan Indonesia (UPI) | S1 Rekayasa Perangkat Lunak | 2026 – Sekarang |
| SMAN 19 Garut | SMA | 2023 – 2026 |

### 3.4 Project

- **Web Portfolio Fullstack CRUD** — PHP Native, MySQL, demo: https://hnzproject.net
  - Membangun website portfolio fullstack dengan fitur CRUD menggunakan PHP native dan MySQL.
  - Merancang dan mengelola database MySQL untuk menyimpan serta menampilkan data aplikasi.
  - Men-deploy dan melakukan hosting aplikasi ke server hingga dapat diakses online.

### 3.5 Pengalaman Teknis

- **Pengembangan web fullstack:** membuat aplikasi berbasis web dari front-end, logika server (PHP), hingga database (MySQL).
- **Deployment & hosting:** mengoperasikan dan meng-hosting web fullstack (PHP + MySQL) ke server.
- **Linux:** mampu mengoperasikan Linux untuk kebutuhan pengembangan dan pengelolaan server.

### 3.6 Pengalaman Organisasi

- **Ketua — Smunbay Informatics Technology 19**, SMAN 19 Garut, 2023/2024 – 2024/2025.
  - Memimpin dan mengoordinasikan kegiatan ekstrakurikuler di bidang teknologi informasi.
  - Mengelola dan berkoordinasi dengan sekitar 50 anggota.
  - Mengembangkan kemampuan kepemimpinan, komunikasi, kerja sama tim, dan tanggung jawab.
  - Mendorong anggota mengembangkan kemampuan di bidang teknologi informasi.

### 3.7 Pengalaman & Kegiatan

- **Olimpiade Sains Nasional — Informatika/Komputer** (Peserta).
- **Bebras Challenge Indonesia** (Peserta) — pengembangan berpikir komputasional dan pemecahan masalah.

### 3.8 Keterampilan Teknis

HTML (Dasar), CSS (Dasar), JavaScript (Dasar), C++ (Dasar), Python (Dasar), PHP Native (Dasar), MySQL/SQL (Dasar), Web Fullstack (PHP + MySQL), Deployment & Hosting Web, Linux (pengoperasian dasar), Git & GitHub (Dasar), UI/UX (Dasar), Microsoft Office.

### 3.9 Keterampilan Personal

Public Speaking & Presentasi, Leadership, Teamwork, Communication, Problem Solving, Adaptability, Curiosity & Continuous Learning, Responsibility.

### 3.10 Bahasa

Bahasa Indonesia (Mahir), Bahasa Sunda (Mahir), Bahasa Inggris (Pemula–Menengah).

### 3.11 Minat & Tujuan Karier

Fullstack Web Development, Software Development, Technology, Presentation Design, Public Speaking, Music. Pengalaman bermusik sebagai gitaris, pernah tergabung dalam grup musik, dan menciptakan dua lagu saat SMA. Tujuan karier: memperdalam fullstack web development, mengikuti kompetisi dan meraih prestasi di bidang teknologi, memperoleh pengalaman project nyata/freelance selama kuliah, serta membangun karier profesional sebagai Software Engineer.

## 4. Fitur Publik

1. **Homepage (`index.php`)** — hero, about, skills, education, experience, projects dengan filter kategori, activities & competitions, music playlist, terminal, contact.
2. **Versi statis (`index.html`)** — konten dan tampilan setara untuk pratinjau tanpa PHP/MySQL; form kontak memakai `mailto:`.
3. **Detail project (`project-detail.php?slug=...`)** — deskripsi, tech stack, link demo/GitHub, metadata.
4. **Contact form** — nama, email, subjek, pesan; validasi client dan server, CSRF, honeypot, rate limit 3 pesan/10 menit/IP, simpan ke `contact_messages`.
5. **Halaman pendukung** — `blog.php`, `404.php`, `500.php`, serta redirect dari path lama (`about.php`, `projects.php`, `education.php`, `skills.php`, `achievements.php`, `contact.php`) ke section homepage.
6. **Music player** — memutar lagu langsung di landing page dari link YouTube (embed IFrame API) atau file audio yang diunggah lewat admin (MP3, M4A, OGG, WAV, WEBM, AAC, FLAC; maks 15 MB), lengkap dengan progress, seek, prev/next, dan auto-next.
7. **UI/UX** — tema gelap cyber-punk/terminal, mobile navigation, scroll reveal, active nav highlight, dukungan keyboard dan `prefers-reduced-motion`.

## 5. Admin Panel

- Login aman (`admin/login.php`) dengan CSRF, rate limit, session regeneration, dan timeout 30 menit.
- Dashboard menampilkan jumlah project, experience, activities, education, skills, messages, hobbies, serta log aktivitas terbaru.
- CRUD modular: projects, experiences, achievements (Activities), education, skills (termasuk proficiency), hobbies, social links, music playlist (link YouTube atau upload file audio), terminal lines.
- Profile: nama, tagline, eyebrow, about, about extra, email, phone, lokasi, availability, URL GitHub/LinkedIn, years coding, typing phrases, judul section music, dan jumlah anggota organisasi.
- Messages: tandai dibaca dan hapus pesan.
- Semua aksi tercatat di `activity_logs`.

## 6. Arsitektur

```txt
portfolio-raihan/
├── index.php, index.html
├── contact-submit.php, project-detail.php, blog.php, 404.php, 500.php
├── admin/                      # login, dashboard, CRUD per modul, profile, messages
├── app/
│   ├── bootstrap.php
│   ├── config/database.php
│   ├── helpers/functions.php, auth.php
│   ├── includes/               # public/admin head, nav, footer, sidebar, CRUD
│   └── services/homepage.php, contact.php, admin-crud.php, upload.php
├── assets/css, assets/js, assets/img
├── database/schema.sql, seed.sql, schema_appdb.sql, migration_cv_update.sql
├── storage/logs
├── .env.example, .htaccess, README.md
```

- `app_url()` mendeteksi base path secara dinamis agar aplikasi dapat berjalan di root maupun subfolder.
- Data homepage diambil lewat `homepage_data()` dengan fallback aman bila database belum siap atau tabel belum dimigrasi.
- `index.html` berdiri sendiri dengan CSS/JS dan `window.PORTFOLIO_DATA` internal.

## 7. Database

Tabel utama: `admins`, `profile`, `site_settings`, `education`, `experiences`, `projects`, `achievements`, `skills`, `hobbies`, `social_links`, `music_tracks`, `terminal_lines`, `blog_posts`, `contact_messages`, `login_attempts`, `activity_logs`.

Detail lengkap ada di `database/schema.sql`. Untuk database lama gunakan `database/migration_cv_update.sql`.

## 8. Keamanan

1. PDO prepared statements untuk seluruh query.
2. Escape output dengan `e()` (`htmlspecialchars`).
3. CSRF token pada seluruh form POST (login, CRUD, contact, delete).
4. Password admin memakai `password_hash()` dan `password_verify()`.
5. Login rate limit dan log percobaan di `login_attempts`.
6. Session cookie `HttpOnly`, `SameSite=Lax`, `Secure` saat HTTPS, idle timeout admin.
7. Upload: validasi MIME dengan `finfo`, batas ukuran, rename acak, blokir ekstensi berbahaya.
8. Security headers: `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`.
9. `.htaccess`: `Options -Indexes`, blokir file `.env`, `.sql`, dokumentasi, log.

## 9. Kebutuhan Non-Fungsional

1. Responsif untuk mobile, tablet, dan desktop.
2. Aksesibel: skip link, focus-visible, label form, ARIA pada kontrol player dan navigasi.
3. Ringan: tanpa framework CSS/JS eksternal selain font Google.
4. Mudah dikonfigurasi melalui `.env`.
5. Error detail hanya tampil saat `APP_DEBUG=true`; di production pesan umum dan dicatat ke log.

## 10. Acceptance Criteria

1. Seluruh konten publik akurat sesuai CV; tidak ada klaim fiktif.
2. Homepage dinamis dan statis tampil rapi serta responsif.
3. Project, activities, education, experience, skills, social links, playlist, dan terminal berasal dari database pada versi PHP.
4. Filter project, typing animation, counters, music player, scroll reveal, dan mobile nav berfungsi.
5. Contact form menyimpan pesan ke database dan dapat dilihat di admin.
6. Admin dapat login, mengelola seluruh modul, dan logout.
7. Semua query memakai prepared statement dan form POST memakai CSRF.
8. Aplikasi berjalan di XAMPP/subfolder maupun server produksi sesuai README.

## 11. Roadmap

- Blog/catatan belajar yang terhubung ke database.
- Upload foto profil/proyek dari admin dengan preview.
- Sitemap XML dan analitik ringan.
- Role admin multi-user bila diperlukan.
