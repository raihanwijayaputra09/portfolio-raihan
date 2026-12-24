# 👨‍💻 Portfolio Raihan Wijayaputra

\<p align="center">   \<strong>A Personal Fullstack Developer Portfolio\</strong>   \<br>   Built with Native PHP, MySQL, HTML, CSS, and JavaScript. \</p>

\<p align="center">   \<img src="[https://img.shields.io/badge/PHP-Native-777BB4?style=for-the-badge&logo=php&logoColor=white](https://img.shields.io/badge/PHP-Native-777BB4?style=for-the-badge\&logo=php\&logoColor=white)" alt="PHP Native">   \<img src="[https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge\&logo=mysql\&logoColor=white)" alt="MySQL">   \<img src="[https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge\&logo=javascript\&logoColor=black)" alt="JavaScript">   \<img src="[https://img.shields.io/badge/Status-In%20Development-orange?style=for-the-badge](https://img.shields.io/badge/Status-In%20Development-orange?style=for-the-badge)" alt="Development Status"> \</p>

\<p align="center">
&#x20; \<em>Building digital experiences, exploring technology, and turning ideas into functional applications.\</em>
\</p>

---

## 🚀 About The Project


**Portfolio Raihan Wijayaputra** adalah website personal portfolio yang dikembangkan menggunakan PHP Native dan MySQL, dengan pendekatan fullstack development.

Website ini dirancang sebagai representasi perjalanan, kemampuan, pengalaman, serta proyek pengembangan perangkat lunak.

Tidak hanya berfungsi sebagai website portfolio biasa, proyek ini juga memiliki sistem administrasi backend yang memungkinkan pengelolaan seluruh konten website secara dinamis tanpa perlu mengubah source code secara manual.

Dengan desain bertema **Cyberpunk / Terminal Interface**, proyek ini menggabungkan pengalaman visual modern dengan fungsionalitas backend yang terstruktur.

Proyek ini dikembangkan sebagai bagian dari perjalanan belajar dan pengembangan kemampuan dalam bidang Software Engineering.

## ✨ Features

### 🌐 Public Portfolio

- Dynamic homepage dengan konten yang terintegrasi database.
- Hero section dan personal introduction.
- About me dan developer profile.
- Technical skills dan proficiency.
- Education history.
- Work experience.
- Projects showcase.
- Activities and competitions.
- Hobbies and interests.
- Social media integration.
- Interactive terminal interface.
- Music playlist dengan audio player.
- Contact form untuk komunikasi pengunjung.

### 🎵 Interactive Music Player

- Upload audio melalui admin dashboard.
- Mendukung MP3, M4A, OGG, WAV, WebM, dan FLAC.
- Play / Pause.
- Previous / Next track.
- Audio seeking.
- Automatic next track.
- Visual preview untuk lagu tanpa file audio.

### 🔐 Admin Dashboard

Sistem administrasi untuk mengelola konten portfolio.

| Module        | Features                     |
| ------------- | ---------------------------- |
| Profile       | Edit informasi personal      |
| Site Settings | Pengaturan website           |
| Projects      | Create, Read, Update, Delete |
| Experiences   | Mengelola pengalaman         |
| Achievements  | Mengelola pencapaian         |
| Education     | Mengelola pendidikan         |
| Skills        | Mengelola kemampuan          |
| Hobbies       | Mengelola minat              |
| Social Links  | Mengelola tautan sosial      |
| Music         | Mengelola playlist dan audio |
| Terminal      | Mengelola terminal commands  |
| Inbox         | Melihat pesan pengunjung     |

### 🛡️ Security Features

Keamanan menjadi salah satu pertimbangan utama dalam pengembangan aplikasi.

- PDO prepared statements untuk query database.
- Password hashing menggunakan `password_hash()`.
- Password verification menggunakan `password_verify()`.
- CSRF protection.
- Honeypot pada contact form.
- Rate limiting untuk login dan contact form.
- Session regeneration setelah autentikasi.
- Session timeout.
- Server-side validation.
- Output escaping menggunakan helper `e()`.
- Upload validation berdasarkan ekstensi dan MIME type.
- Randomized filename untuk file upload.
- Perlindungan file sensitif melalui konfigurasi `.htaccess`.

**Important:** Fitur keamanan tersebut merupakan lapisan perlindungan aplikasi, bukan jaminan bahwa aplikasi bebas dari seluruh kerentanan. Deployment production tetap memerlukan konfigurasi server yang benar dan pengujian keamanan.

---

## 🖥️ Preview

> Tambahkan screenshot website dan dashboard admin di folder `docs/screenshots/` agar pengunjung GitHub dapat melihat tampilan aplikasi secara langsung.

Contoh dokumentasi screenshot:

```text
docs/
└── screenshots/
    ├── homepage.png
    ├── about-section.png
    ├── projects-section.png
    ├── music-player.png
    └── admin-dashboard.png
```

Setelah screenshot tersedia, kamu dapat menampilkannya menggunakan Markdown:

```markdown
![Portfolio Homepage](docs/screenshots/homepage.png)
```

---

## 🛠️ Tech Stack

| Technology | Usage                         |
| ---------- | ----------------------------- |
| PHP Native | Backend development           |
| MySQL      | Relational database           |
| PDO        | Database connectivity         |
| HTML5      | Website structure             |
| CSS3       | Styling and responsive layout |
| JavaScript | Interactive functionality     |
| Apache     | Local web server              |
| XAMPP      | Local development environment |

**Development Approach:**

- Native PHP without a fullstack framework.
- Modular application structure.
- Database-driven content management.
- Server-side validation.
- Responsive user interface.

---

## 📂 Project Structure

```text
portfolio-raihan/
│
├── index.php
├── index.html
├── contact-submit.php
├── project-detail.php
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   └── ...
│
├── app/
│   ├── config/
│   │   └── database.php
│   │
│   ├── helpers/
│   │   ├── functions.php
│   │   └── auth.php
│   │
│   ├── includes/
│   │   ├── head.php
│   │   ├── nav.php
│   │   ├── footer.php
│   │   └── ...
│   │
│   └── services/
│       ├── homepage.php
│       ├── contact.php
│       ├── admin-crud.php
│       └── upload.php
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── uploads/
│
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   ├── migration_cv_update.sql
│   └── migration_music_audio.sql
│
├── storage/
│   └── logs/
│
├── .env.example
├── .gitignore
├── .htaccess
└── README.md
```

---

## ⚙️ Installation & Setup

### Requirements

Pastikan perangkat sudah memiliki:

- PHP 8.x atau versi yang kompatibel dengan source code.
- MySQL 8.x atau versi yang kompatibel.
- Apache Web Server.
- XAMPP atau lingkungan pengembangan PHP lainnya.
- Git (opsional).

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/portfolio-raihan.git
```

Masuk ke direktori proyek:

```bash
cd portfolio-raihan
```

### 2. Setup XAMPP

Pindahkan folder proyek ke:

```text
C:\xampp\htdocs\portfolio-raihan
```

Jalankan Apache dan MySQL melalui XAMPP Control Panel.

### 3. Create Database

Buka phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Import file berikut secara berurutan:

1. `database/schema.sql`
2. `database/seed.sql`

Database yang digunakan:

```text
portfolio_raihan
```

### 4. Environment Configuration

Salin file `.env.example` menjadi `.env`.

Contoh konfigurasi lokal:

```env
APP_NAME="Portfolio Raihan Wijayaputra"
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost/portfolio-raihan

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_raihan
DB_USERNAME=root
DB_PASSWORD=

SESSION_NAME=raihan_portfolio_session
```

Sesuaikan konfigurasi dengan lingkungan lokal masing-masing.

**Security Notice:**

- Jangan mengunggah `.env` ke GitHub.
- Jangan membagikan kredensial database.
- Gunakan `.env.example` sebagai template konfigurasi.
- Pastikan `.env` masuk ke `.gitignore`.

### 5. Run Application

Buka browser:

```text
http://localhost/portfolio-raihan/
```

Versi statis:

```text
http://localhost/portfolio-raihan/index.html
```

Versi statis dapat digunakan untuk melihat tampilan dasar tanpa koneksi PHP dan MySQL. Fitur yang membutuhkan backend tidak tersedia pada versi ini.

---

## 🗄️ Database Migration

Untuk database yang sudah pernah terpasang, tersedia migration berikut:

**CV Update**

```text
database/migration_cv_update.sql
```

Migration ini menambahkan:

- Tabel experiences.
- Kolom proficiency pada skills.
- Kolom phone pada profile.

**Music Audio Update**

```text
database/migration_music_audio.sql
```

Migration ini menambahkan:

- Kolom audio_file pada music_tracks.

Jalankan migration sesuai kebutuhan dan jangan menjalankannya berulang kali apabila script belum dirancang untuk mendukung eksekusi berulang.

---

## 🔒 Security & Privacy

Proyek ini menggunakan pendekatan **Security First**, khususnya untuk memisahkan source code publik dari data dan konfigurasi pribadi.

### What Is Public?

Repository ini ditujukan untuk membagikan komponen pengembangan aplikasi, bukan data pribadi atau konfigurasi server production.

| Component              | Public |
| ---------------------- | ------ |
| PHP source code        | Yes    |
| HTML, CSS, JavaScript  | Yes    |
| Database schema        | Yes    |
| Sanitized demo seed    | Yes    |
| `.env.example`         | Yes    |
| `.env`                 | No     |
| Production database    | No     |
| Database credentials   | No     |
| Admin passwords        | No     |
| User messages          | No     |
| Server logs            | No     |
| Private backups        | No     |
| Uploaded private files | No     |

### Files That Must Never Be Committed

Pastikan file dan direktori berikut masuk ke `.gitignore`:

```gitignore
# Environment
.env
.env.*
!.env.example

# Dependencies and temporary files
/vendor/
/node_modules/

# Logs
/storage/logs/*
!/storage/logs/.gitkeep
*.log

# Uploaded files
/assets/uploads/*
!/assets/uploads/.gitkeep

# Database backups and dumps
*.sql.backup
*.sql.gz
*.dump
*.bak

# Temporary files
*.tmp
*.temp

# Operating system
.DS_Store
Thumbs.db
desktop.ini
```

**Important:** Jangan mengabaikan seluruh file `.sql` jika `schema.sql`, `seed.sql`, dan migration memang sengaja dipublikasikan sebagai bagian dari proyek.

### Production Security Checklist

Sebelum melakukan deployment:

- [ ] Ganti seluruh password default.
- [ ] Gunakan password database yang kuat.
- [ ] Buat database user khusus dengan hak akses minimum.
- [ ] Nonaktifkan debug dengan `APP_DEBUG=false`.
- [ ] Gunakan HTTPS.
- [ ] Jangan gunakan akun MySQL root untuk production.
- [ ] Jangan menyimpan file rahasia di direktori publik.
- [ ] Nonaktifkan eksekusi PHP pada direktori upload.
- [ ] Batasi akses terhadap file konfigurasi dan log.
- [ ] Pastikan backup database disimpan secara privat.
- [ ] Gunakan data dummy untuk demonstrasi publik.
- [ ] Periksa repository sebelum setiap push.

**Additional recommendation:** Untuk production, simpan `.env`, database backup, dan log di luar web root. Konfigurasi Apache harus benar-benar mencegah akses langsung ke file sensitif. `.htaccess` hanya merupakan perlindungan tambahan dan tidak menggantikan konfigurasi server.

---

## 🤝 Contributing

Contributions are welcome!

Proyek ini dapat digunakan sebagai bahan pembelajaran dan pengembangan lebih lanjut bagi developer yang ingin memahami implementasi PHP Native dan MySQL.

Jika ingin berkontribusi:

1. Fork repository ini.
2. Buat branch baru.

```bash
git checkout -b feature/new-feature
```

3. Lakukan perubahan pada source code.
4. Test fitur yang dikembangkan.
5. Commit perubahan.

```bash
git add .
git commit -m "feat: add new feature"
```

6. Push branch.

```bash
git push origin feature/new-feature
```

7. Buat Pull Request.

### Contribution Guidelines

- Pertahankan struktur kode yang sudah ada.
- Gunakan PDO prepared statements untuk query database.
- Jangan memasukkan credential atau data pribadi.
- Validasi seluruh input dari pengguna.
- Pastikan fitur baru tidak mengurangi keamanan aplikasi.
- Sertakan dokumentasi apabila menambahkan fitur baru.

---

## 🗺️ Future Development

Beberapa kemungkinan pengembangan berikutnya:

- [ ] Improved admin dashboard analytics.
- [ ] Enhanced SEO optimization.
- [ ] Better image optimization.
- [ ] Improved accessibility.
- [ ] More comprehensive security testing.
- [ ] Automated testing.
- [ ] API integration.
- [ ] Improved content management experience.

---

## 👨‍🎓 About The Developer

**Raihan Wijayaputra**

Software Engineering Student | Aspiring Fullstack Web Developer

Mahasiswa S1 Rekayasa Perangkat Lunak di Universitas Pendidikan Indonesia (UPI).

Memiliki ketertarikan pada:

- Fullstack Web Development.
- Software Engineering.
- Database Management.
- Backend Development.
- Application Security.
- SaaS Development.

Proyek ini merupakan salah satu bentuk eksplorasi dan implementasi kemampuan dalam membangun aplikasi web secara end-to-end.

---

## 📬 Contact

Jika ingin berdiskusi, memberikan saran, atau berkolaborasi:

- **GitHub:** [Your GitHub Profile](https://github.com/raihanwijayaputra09)
- **Portfolio:** [Your Portfolio URL](https://hnzproject.net)
- **Email:** [Your Public Contact Email](mailto\:raihanwijayaputra9.0@gmail.com)

---

## 📄 License & Usage

This project is a personal portfolio project developed by Raihan Wijayaputra.

The source code is publicly available for educational purposes, code review, and technical reference.

Public visibility does not automatically grant permission to redistribute, modify, or use the project commercially.

Jika ingin mengizinkan penggunaan dan modifikasi secara legal oleh komunitas, tentukan lisensi open-source seperti MIT License dan sertakan file `LICENSE` di repository.

---

\<p align="center">
&#x20; \<strong>Built with curiosity, developed with passion.\</strong>
&#x20; \<br>
&#x20; \<em>© 2026 Raihan Wijayaputra\</em>
\</p>
