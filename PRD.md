# PRD.md — Web Fullstack Portfolio Raihan Wijayaputra

## 1. Ringkasan Produk

**Nama proyek:** Portfolio Personal Raihan Wijayaputra  
**Jenis aplikasi:** Web fullstack portfolio personal  
**Target pengguna:** Recruiter, dosen, teman kuliah, komunitas IT, komunitas musik, komunitas cyber security, dan pengunjung umum  
**Stack utama:** HTML, CSS, JavaScript, PHP, MySQL  
**Fokus utama:** Menampilkan identitas, pendidikan, project portfolio, prestasi, skill, aktivitas, dan menyediakan panel admin untuk mengelola konten secara aman.

Website ini menjadi identitas digital Raihan Wijayaputra sebagai mahasiswa Rekayasa Perangkat Lunak yang memiliki minat pada coding, IT enthusiasm, cyber security, musik punk dengan gitar, futsal, dan sepak bola.

---

## 2. Tujuan Produk

### 2.1 Tujuan Utama

Membangun web portfolio personal yang:

1. Menampilkan profil Raihan Wijayaputra secara profesional dan menarik.
2. Menjadi tempat dokumentasi project, prestasi, pendidikan, skill, pengalaman, dan aktivitas.
3. Memiliki admin panel untuk mengelola konten tanpa mengubah kode manual.
4. Dibangun dengan struktur fullstack sederhana, rapi, aman, dan mudah dikembangkan.
5. Menerapkan praktik keamanan dasar sampai menengah untuk mengurangi risiko serangan cyber.

### 2.2 Tujuan Teknis

1. Menggunakan frontend HTML, CSS, dan JavaScript tanpa framework berat.
2. Menggunakan backend PHP native atau PHP sederhana berbasis struktur MVC ringan.
3. Menggunakan MySQL sebagai database utama.
4. Menggunakan PDO prepared statements untuk semua query database.
5. Memiliki autentikasi admin yang aman.
6. Memiliki validasi input, sanitasi output, proteksi CSRF, proteksi XSS, proteksi SQL Injection, proteksi upload file, rate limiting login, dan session security.

---

## 3. Identitas Landing Page

### 3.1 Nama Utama

**Raihan Wijayaputra**

### 3.2 Tagline Opsional

Beberapa opsi tagline:

1. `Software Engineering Student | IT Enthusiast | Cyber Security Learner`
2. `Coding, Cyber Security, Punk Guitar, Futsal, and Football`
3. `Building digital products with code, curiosity, and security mindset`
4. `Mahasiswa RPL yang suka coding, cyber security, musik punk, dan sepak bola`

### 3.3 Deskripsi Singkat

Raihan Wijayaputra adalah mahasiswa Universitas Pendidikan Indonesia jurusan Rekayasa Perangkat Lunak yang memiliki minat besar pada coding, IT, cyber security, musik punk dengan gitar, futsal, dan sepak bola. Website ini menampilkan perjalanan pendidikan, project, prestasi, skill, serta dokumentasi aktivitas teknologi dan kreatif.

### 3.4 Hobi dan Minat

1. Coding
2. IT enthusiasm
3. Cyber security
4. Musik, khususnya gitar dan punk
5. Futsal
6. Sepak bola

### 3.5 Pendidikan

1. TK Albayyinah Garut
2. SDN 1 Mangkurakyat
3. SMPN 2 Tarogong Kidul
4. SMAN 19 Garut
5. Universitas Pendidikan Indonesia — Rekayasa Perangkat Lunak

---

## 4. Target Pengguna

### 4.1 Pengunjung Umum

Pengunjung yang ingin melihat profil, pendidikan, skill, project, prestasi, dan kontak Raihan.

### 4.2 Recruiter atau Calon Partner

Pengguna yang ingin melihat kemampuan teknis, project, pengalaman, dan kontak profesional.

### 4.3 Dosen atau Teman Kuliah

Pengguna yang ingin melihat dokumentasi akademik, project kuliah, prestasi, dan perkembangan skill.

### 4.4 Admin

Raihan sebagai pemilik website yang dapat login ke admin panel untuk mengelola konten website.

---

## 5. Fitur Utama Website Publik

### 5.1 Landing Page

Landing page harus berisi:

1. Hero section dengan nama Raihan Wijayaputra.
2. Foto profil atau avatar.
3. Tagline singkat.
4. Tombol CTA:
   - Lihat Portfolio
   - Hubungi Saya
   - Download CV, opsional untuk versi berikutnya
5. Ringkasan minat:
   - Coding
   - Cyber Security
   - IT Enthusiast
   - Punk Guitar
   - Futsal
   - Football

### 5.2 About Me

Berisi deskripsi personal, minat, tujuan, dan identitas singkat.

Konten awal:

> Saya Raihan Wijayaputra, mahasiswa Universitas Pendidikan Indonesia jurusan Rekayasa Perangkat Lunak. Saya tertarik pada dunia coding, IT, cyber security, musik punk dengan gitar, futsal, dan sepak bola. Saya membangun website ini sebagai portfolio digital untuk menampilkan project, prestasi, pendidikan, dan proses belajar saya di bidang teknologi.

### 5.3 Pendidikan

Menampilkan timeline pendidikan:

1. TK Albayyinah Garut
2. SDN 1 Mangkurakyat
3. SMPN 2 Tarogong Kidul
4. SMAN 19 Garut
5. Universitas Pendidikan Indonesia — Rekayasa Perangkat Lunak

Setiap item pendidikan dapat memiliki:

1. Nama institusi
2. Jenjang
3. Tahun masuk
4. Tahun lulus atau status sekarang
5. Deskripsi singkat
6. Logo atau gambar opsional

### 5.4 Portfolio Project

Menampilkan daftar project yang pernah dibuat.

Data project minimal:

1. Judul project
2. Deskripsi singkat
3. Teknologi yang digunakan
4. Gambar thumbnail
5. Link demo
6. Link GitHub
7. Status project:
   - Planning
   - Development
   - Completed
   - Archived
8. Kategori project:
   - Web Development
   - Cyber Security
   - IoT
   - School/College Project
   - Personal Experiment
   - Music/Creative

### 5.5 Prestasi

Menampilkan prestasi akademik, non-akademik, lomba, sertifikat, atau pencapaian personal.

Data prestasi minimal:

1. Judul prestasi
2. Penyelenggara
3. Tahun
4. Deskripsi
5. Bukti atau gambar sertifikat opsional
6. Kategori:
   - Akademik
   - Cyber Security
   - Programming
   - Music
   - Sport
   - Organization

### 5.6 Skill

Menampilkan skill teknis dan non-teknis.

Contoh skill teknis:

1. HTML
2. CSS
3. JavaScript
4. PHP
5. MySQL
6. Git dan GitHub
7. Linux basic
8. Cyber security basic
9. Networking basic
10. IoT basic

Contoh skill non-teknis:

1. Problem solving
2. Teamwork
3. Konsistensi belajar
4. Komunikasi
5. Kreativitas

### 5.7 Aktivitas dan Hobi

Menampilkan bagian khusus untuk sisi personal:

1. Coding dan eksperimen teknologi
2. Belajar cyber security
3. Bermain gitar dan musik punk
4. Futsal
5. Sepak bola

### 5.8 Blog atau Catatan Belajar

Fitur opsional tetapi direkomendasikan.

Isi dapat berupa:

1. Catatan belajar coding
2. Catatan cyber security dasar
3. Dokumentasi project
4. Pengalaman kuliah RPL
5. Review tools IT
6. Cerita musik punk/gitar

### 5.9 Contact

Form kontak publik:

1. Nama
2. Email
3. Subjek
4. Pesan

Form kontak harus memakai:

1. Validasi input
2. CSRF token
3. Rate limit
4. CAPTCHA sederhana atau honeypot field
5. Sanitasi output

Kontak opsional yang dapat ditampilkan:

1. Email
2. GitHub
3. LinkedIn
4. Instagram
5. WhatsApp, opsional dan sebaiknya tidak ditampilkan langsung jika ingin mengurangi spam

---

## 6. Fitur Admin Panel

### 6.1 Login Admin

Admin dapat login menggunakan username/email dan password.

Kebutuhan keamanan:

1. Password disimpan menggunakan `password_hash()`.
2. Login diverifikasi menggunakan `password_verify()`.
3. Gunakan prepared statement PDO.
4. Tambahkan rate limit login.
5. Tambahkan session regeneration setelah login.
6. Tambahkan CSRF token pada form login.
7. Jangan menampilkan pesan error terlalu detail.

Contoh pesan aman:

> Username atau password salah.

Bukan:

> Username ditemukan tetapi password salah.

### 6.2 Dashboard Admin

Menampilkan ringkasan:

1. Jumlah project
2. Jumlah prestasi
3. Jumlah data pendidikan
4. Jumlah skill
5. Jumlah pesan masuk
6. Aktivitas login terakhir

### 6.3 Manage Project Portfolio

Admin dapat:

1. Menambah project
2. Mengedit project
3. Menghapus project
4. Mengaktifkan atau menyembunyikan project
5. Upload thumbnail project
6. Mengatur kategori dan status project

### 6.4 Manage Prestasi

Admin dapat:

1. Menambah prestasi
2. Mengedit prestasi
3. Menghapus prestasi
4. Upload bukti/sertifikat
5. Mengatur kategori prestasi

### 6.5 Manage Pendidikan

Admin dapat:

1. Menambah data pendidikan
2. Mengedit data pendidikan
3. Menghapus data pendidikan
4. Mengatur urutan timeline
5. Upload logo/gambar institusi opsional

### 6.6 Manage Skill

Admin dapat:

1. Menambah skill
2. Mengedit skill
3. Menghapus skill
4. Mengatur level skill
5. Mengatur kategori skill

Kategori skill:

1. Frontend
2. Backend
3. Database
4. Cyber Security
5. Tools
6. Soft Skill

### 6.7 Manage About/Profile

Admin dapat mengubah:

1. Nama lengkap
2. Tagline
3. Deskripsi about
4. Foto profil
5. Hobi dan minat
6. Link sosial media

### 6.8 Manage Blog/Catatan

Admin dapat:

1. Membuat artikel
2. Mengedit artikel
3. Menghapus artikel
4. Menyimpan draft
5. Publish/unpublish artikel
6. Mengatur slug artikel
7. Mengatur kategori artikel

### 6.9 Manage Pesan Kontak

Admin dapat:

1. Melihat pesan masuk
2. Menandai sudah dibaca
3. Menghapus pesan
4. Melihat detail pengirim
5. Memblokir spam sederhana berdasarkan email/IP, opsional

### 6.10 Logout

Admin dapat logout dengan aman.

Kebutuhan:

1. Hapus session server.
2. Hapus cookie session.
3. Redirect ke login.

---

## 7. Role dan Hak Akses

### 7.1 Public User

Dapat:

1. Melihat halaman portfolio
2. Melihat project
3. Melihat prestasi
4. Melihat pendidikan
5. Membaca blog
6. Mengirim pesan kontak

Tidak dapat:

1. Mengakses `/admin`
2. Mengubah data
3. Upload file
4. Melihat data internal admin

### 7.2 Admin

Dapat:

1. Login ke dashboard
2. CRUD semua konten
3. Upload gambar sesuai aturan keamanan
4. Melihat pesan kontak
5. Mengubah profil website

---

## 8. Struktur Halaman

### 8.1 Halaman Publik

1. `/` — Home/Landing Page
2. `/about.php` — Tentang saya
3. `/projects.php` — Daftar project
4. `/project-detail.php?slug=nama-project` — Detail project
5. `/achievements.php` — Prestasi
6. `/education.php` — Timeline pendidikan
7. `/skills.php` — Skill
8. `/blog.php` — Blog/catatan belajar
9. `/blog-detail.php?slug=judul-artikel` — Detail blog
10. `/contact.php` — Kontak

### 8.2 Halaman Admin

1. `/admin/login.php`
2. `/admin/dashboard.php`
3. `/admin/projects/index.php`
4. `/admin/projects/create.php`
5. `/admin/projects/edit.php?id=1`
6. `/admin/achievements/index.php`
7. `/admin/education/index.php`
8. `/admin/skills/index.php`
9. `/admin/blog/index.php`
10. `/admin/messages/index.php`
11. `/admin/profile/index.php`
12. `/admin/logout.php`

---

## 9. Desain UI/UX

### 9.1 Gaya Visual

Konsep desain:

1. Modern personal portfolio
2. Clean dan responsive
3. Sedikit nuansa cyber/terminal futuristik
4. Tetap profesional untuk recruiter dan akademik
5. Bisa memakai aksen warna gelap, biru neon, hijau terminal, atau merah punk

### 9.2 Warna Rekomendasi

Opsi tema utama:

1. Background: `#0B0F14`
2. Card: `#111827`
3. Text utama: `#F9FAFB`
4. Text secondary: `#9CA3AF`
5. Accent cyber blue: `#38BDF8`
6. Accent green terminal: `#22C55E`
7. Accent punk red: `#EF4444`

### 9.3 Font

Rekomendasi:

1. Heading: Poppins, Inter, atau Montserrat
2. Body: Inter, system-ui, atau Arial
3. Code/terminal accent: JetBrains Mono atau monospace

### 9.4 Responsive Design

Website harus nyaman di:

1. Mobile kecil
2. Tablet
3. Laptop
4. Desktop

Gunakan pendekatan mobile-first.

### 9.5 Komponen UI

1. Navbar sticky
2. Hero section
3. Card project
4. Timeline pendidikan
5. Badge skill
6. Modal detail opsional
7. Form kontak
8. Footer
9. Admin sidebar
10. Admin table
11. Alert success/error
12. Pagination

---

## 10. Arsitektur Teknis

### 10.1 Struktur Folder Rekomendasi

```txt
portfolio-raihan/
├── public/
│   ├── index.php
│   ├── about.php
│   ├── projects.php
│   ├── project-detail.php
│   ├── achievements.php
│   ├── education.php
│   ├── skills.php
│   ├── blog.php
│   ├── blog-detail.php
│   ├── contact.php
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   ├── js/
│   │   │   └── app.js
│   │   ├── img/
│   │   └── uploads/
│   └── admin/
│       ├── login.php
│       ├── dashboard.php
│       ├── logout.php
│       ├── projects/
│       ├── achievements/
│       ├── education/
│       ├── skills/
│       ├── blog/
│       ├── messages/
│       └── profile/
├── app/
│   ├── config/
│   │   ├── database.php
│   │   └── app.php
│   ├── helpers/
│   │   ├── auth.php
│   │   ├── csrf.php
│   │   ├── sanitize.php
│   │   ├── upload.php
│   │   └── security.php
│   ├── includes/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── navbar.php
│   │   ├── admin-header.php
│   │   └── admin-sidebar.php
│   └── middleware/
│       └── admin-only.php
├── storage/
│   ├── logs/
│   └── private_uploads/
├── database/
│   ├── schema.sql
│   └── seed.sql
├── .env.example
├── .htaccess
└── README.md
```

### 10.2 Catatan Penting Struktur Folder

1. File konfigurasi sensitif jangan diletakkan sembarangan di folder publik.
2. Gunakan `.env` untuk credential database.
3. Upload publik hanya untuk file yang benar-benar aman ditampilkan.
4. File private sebaiknya disimpan di luar web root.
5. Folder admin harus dilindungi dengan session dan middleware.

---

## 11. Database Design

### 11.1 Tabel `admins`

```sql
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin') DEFAULT 'admin',
  last_login_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 11.2 Tabel `profile`

```sql
CREATE TABLE profile (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  tagline VARCHAR(255),
  about TEXT,
  photo VARCHAR(255),
  email VARCHAR(150),
  github_url VARCHAR(255),
  linkedin_url VARCHAR(255),
  instagram_url VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 11.3 Tabel `education`

```sql
CREATE TABLE education (
  id INT AUTO_INCREMENT PRIMARY KEY,
  institution_name VARCHAR(150) NOT NULL,
  level VARCHAR(100) NOT NULL,
  major VARCHAR(150) NULL,
  start_year YEAR NULL,
  end_year YEAR NULL,
  is_current BOOLEAN DEFAULT FALSE,
  description TEXT NULL,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 11.4 Tabel `projects`

```sql
CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  slug VARCHAR(180) NOT NULL UNIQUE,
  description TEXT NOT NULL,
  tech_stack VARCHAR(255),
  thumbnail VARCHAR(255),
  demo_url VARCHAR(255),
  github_url VARCHAR(255),
  category VARCHAR(100),
  status ENUM('planning', 'development', 'completed', 'archived') DEFAULT 'development',
  is_featured BOOLEAN DEFAULT FALSE,
  is_published BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 11.5 Tabel `achievements`

```sql
CREATE TABLE achievements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  organizer VARCHAR(150),
  year YEAR NULL,
  category VARCHAR(100),
  description TEXT,
  certificate_image VARCHAR(255),
  is_published BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 11.6 Tabel `skills`

```sql
CREATE TABLE skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(100),
  level TINYINT DEFAULT 50,
  icon VARCHAR(100),
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 11.7 Tabel `blog_posts`

```sql
CREATE TABLE blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  content LONGTEXT NOT NULL,
  excerpt TEXT,
  category VARCHAR(100),
  cover_image VARCHAR(255),
  status ENUM('draft', 'published') DEFAULT 'draft',
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 11.8 Tabel `contact_messages`

```sql
CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  ip_address VARCHAR(45),
  user_agent VARCHAR(255),
  is_read BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 11.9 Tabel `login_attempts`

```sql
CREATE TABLE login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150),
  ip_address VARCHAR(45) NOT NULL,
  success BOOLEAN DEFAULT FALSE,
  attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 11.10 Tabel `activity_logs`

```sql
CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NULL,
  action VARCHAR(150) NOT NULL,
  description TEXT,
  ip_address VARCHAR(45),
  user_agent VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);
```

---

## 12. Seed Data Awal

### 12.1 Profile

```sql
INSERT INTO profile (full_name, tagline, about, email)
VALUES (
  'Raihan Wijayaputra',
  'Software Engineering Student | IT Enthusiast | Cyber Security Learner',
  'Saya Raihan Wijayaputra, mahasiswa Universitas Pendidikan Indonesia jurusan Rekayasa Perangkat Lunak. Saya tertarik pada coding, IT, cyber security, musik punk dengan gitar, futsal, dan sepak bola.',
  NULL
);
```

### 12.2 Education

```sql
INSERT INTO education (institution_name, level, major, is_current, sort_order) VALUES
('TK Albayyinah Garut', 'TK', NULL, FALSE, 1),
('SDN 1 Mangkurakyat', 'SD', NULL, FALSE, 2),
('SMPN 2 Tarogong Kidul', 'SMP', NULL, FALSE, 3),
('SMAN 19 Garut', 'SMA', NULL, FALSE, 4),
('Universitas Pendidikan Indonesia', 'Kuliah', 'Rekayasa Perangkat Lunak', TRUE, 5);
```

### 12.3 Skills

```sql
INSERT INTO skills (name, category, level, sort_order) VALUES
('HTML', 'Frontend', 70, 1),
('CSS', 'Frontend', 65, 2),
('JavaScript', 'Frontend', 60, 3),
('PHP', 'Backend', 60, 4),
('MySQL', 'Database', 55, 5),
('Git & GitHub', 'Tools', 55, 6),
('Linux Basic', 'Tools', 50, 7),
('Cyber Security Basic', 'Cyber Security', 45, 8),
('Networking Basic', 'Cyber Security', 45, 9),
('Guitar', 'Music', 60, 10),
('Futsal', 'Sport', 60, 11),
('Football', 'Sport', 60, 12);
```

---

## 13. Keamanan Aplikasi

Bagian ini wajib diprioritaskan karena website memiliki admin panel dan database.

### 13.1 Prinsip Keamanan Utama

1. Jangan percaya input dari user.
2. Semua query database wajib menggunakan prepared statements.
3. Semua output dari database wajib di-escape sebelum ditampilkan.
4. Semua form penting wajib memakai CSRF token.
5. Password tidak boleh disimpan dalam bentuk plain text.
6. Upload file wajib dibatasi dan divalidasi.
7. Session admin harus dilindungi.
8. Error detail tidak boleh ditampilkan di production.
9. Credential database tidak boleh di-commit ke GitHub.
10. Admin panel harus memiliki proteksi brute force.

---

## 14. Proteksi SQL Injection

### 14.1 Requirement

Semua query database wajib menggunakan PDO prepared statements.

### 14.2 Contoh Aman

```php
$stmt = $pdo->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$admin = $stmt->fetch();
```

### 14.3 Yang Dilarang

```php
$query = "SELECT * FROM admins WHERE email = '$email'";
```

Query seperti ini rawan SQL Injection dan tidak boleh digunakan.

---

## 15. Proteksi XSS

### 15.1 Requirement

Semua output dari database atau input user harus di-escape menggunakan `htmlspecialchars()`.

### 15.2 Helper Escape

```php
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
```

### 15.3 Contoh Pemakaian

```php
<h1><?= e($project['title']) ?></h1>
<p><?= e($project['description']) ?></p>
```

---

## 16. Proteksi CSRF

### 16.1 Requirement

Semua form POST wajib memiliki CSRF token.

Berlaku untuk:

1. Login admin
2. Create data
3. Update data
4. Delete data
5. Contact form
6. Upload file

### 16.2 Contoh Helper CSRF

```php
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
```

---

## 17. Password Security

### 17.1 Requirement

1. Password admin minimal 12 karakter.
2. Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.
3. Password disimpan dengan `password_hash()`.
4. Verifikasi password menggunakan `password_verify()`.

### 17.2 Contoh Hash Password

```php
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
```

### 17.3 Contoh Verifikasi

```php
if (password_verify($password, $admin['password_hash'])) {
    // login berhasil
}
```

---

## 18. Session Security

### 18.1 Requirement

1. Gunakan `session_regenerate_id(true)` setelah login.
2. Set cookie session `HttpOnly`.
3. Set cookie session `SameSite=Lax` atau `Strict`.
4. Gunakan `Secure` jika sudah HTTPS.
5. Tambahkan timeout session admin.
6. Logout harus menghancurkan session sepenuhnya.

### 18.2 Konfigurasi Session

```php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
```

---

## 19. Rate Limiting Login

### 19.1 Requirement

Batasi percobaan login berdasarkan email dan IP.

Contoh aturan:

1. Maksimal 5 percobaan gagal dalam 15 menit.
2. Setelah melewati batas, login ditolak sementara.
3. Semua percobaan dicatat di tabel `login_attempts`.

### 19.2 Pesan Aman

> Terlalu banyak percobaan login. Coba lagi beberapa menit lagi.

---

## 20. Upload File Security

### 20.1 Requirement

Upload hanya diperbolehkan untuk:

1. JPG
2. JPEG
3. PNG
4. WEBP
5. PDF, hanya jika diperlukan untuk sertifikat/CV

### 20.2 Batasan Upload

1. Maksimal ukuran gambar: 2 MB.
2. Maksimal ukuran PDF: 5 MB.
3. Rename file otomatis menggunakan random name.
4. Jangan memakai nama file asli dari user.
5. Validasi MIME type menggunakan `finfo_file()`.
6. Simpan file di folder khusus.
7. Jangan izinkan upload PHP, HTML, JS, SVG, EXE, SH, atau file executable lain.

### 20.3 Ekstensi Berbahaya yang Dilarang

1. `.php`
2. `.phtml`
3. `.phar`
4. `.html`
5. `.js`
6. `.svg`
7. `.exe`
8. `.sh`
9. `.bat`
10. `.cmd`

---

## 21. Validasi Input

### 21.1 General Rule

Semua input harus divalidasi di backend, bukan hanya di frontend.

### 21.2 Contoh Validasi

1. Email harus valid menggunakan `filter_var($email, FILTER_VALIDATE_EMAIL)`.
2. URL harus valid menggunakan `filter_var($url, FILTER_VALIDATE_URL)`.
3. Nama maksimal 100 karakter.
4. Judul project maksimal 150 karakter.
5. Slug hanya boleh huruf kecil, angka, dan tanda hubung.
6. Level skill hanya angka 0 sampai 100.
7. Field wajib tidak boleh kosong.

---

## 22. Security Headers

Tambahkan header keamanan di PHP atau konfigurasi server.

```php
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
```

Untuk Content Security Policy, gunakan secara bertahap agar tidak merusak tampilan.

Contoh awal:

```php
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self';");
```

Catatan: `unsafe-inline` sebaiknya dikurangi jika struktur CSS/JS sudah rapi.

---

## 23. Error Handling

### 23.1 Development

Saat development, error boleh ditampilkan untuk debugging.

```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### 23.2 Production

Saat production:

```php
ini_set('display_errors', 0);
error_reporting(0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../storage/logs/php-error.log');
```

### 23.3 Requirement

1. Error detail jangan ditampilkan ke user.
2. Error harus dicatat ke log.
3. Buat halaman error umum seperti `500.php` dan `404.php`.

---

## 24. HTTPS

Website harus menggunakan HTTPS saat dipublikasikan.

Rekomendasi:

1. Gunakan Cloudflare Tunnel, Nginx Proxy Manager, atau reverse proxy lain.
2. Gunakan sertifikat SSL/TLS.
3. Paksa redirect HTTP ke HTTPS.
4. Aktifkan Secure Cookie setelah HTTPS aktif.

---

## 25. Admin URL Hardening

Rekomendasi tambahan:

1. Jangan memakai URL admin yang terlalu umum jika website sudah publik.
2. Bisa gunakan path admin custom, misalnya `/raihan-admin`.
3. Tetap jangan mengandalkan hidden URL saja.
4. Autentikasi dan rate limit tetap wajib.

---

## 26. Backup dan Recovery

### 26.1 Backup Database

Minimal backup:

1. Backup database mingguan.
2. Backup sebelum update besar.
3. Simpan file backup di lokasi aman.
4. Jangan simpan backup SQL di folder publik.

### 26.2 Backup File Upload

Backup folder upload:

1. Foto profile
2. Thumbnail project
3. Sertifikat/prestasi
4. Cover blog

---

## 27. Logging dan Audit

Catat aktivitas penting:

1. Login berhasil
2. Login gagal
3. Tambah project
4. Edit project
5. Hapus project
6. Upload file
7. Hapus pesan kontak
8. Update profile

Data log:

1. Admin ID
2. Aksi
3. Deskripsi
4. IP address
5. User agent
6. Waktu

---

## 28. SEO Requirement

Setiap halaman publik harus memiliki:

1. Title unik
2. Meta description
3. Heading H1 yang jelas
4. URL/slug rapi
5. Alt text untuk gambar
6. Sitemap XML opsional
7. Open Graph meta untuk share ke sosial media

Contoh title:

```txt
Raihan Wijayaputra — Portfolio
Project — Raihan Wijayaputra
Prestasi — Raihan Wijayaputra
```

---

## 29. Performance Requirement

1. CSS dan JS dibuat ringan.
2. Gambar dikompres sebelum upload.
3. Gunakan lazy loading untuk gambar.
4. Query database diberi limit dan pagination.
5. Gunakan index database pada field penting seperti slug dan email.
6. Hindari script eksternal berlebihan.

---

## 30. Accessibility Requirement

1. Gunakan kontras warna yang cukup.
2. Semua gambar penting memiliki alt text.
3. Form memiliki label.
4. Navigasi bisa digunakan dengan keyboard.
5. Tombol memiliki teks yang jelas.
6. Struktur heading rapi.

---

## 31. Functional Requirement Detail

### 31.1 Project CRUD

Admin dapat membuat project dengan field:

1. Title
2. Slug otomatis/manual
3. Description
4. Tech stack
5. Thumbnail
6. Demo URL
7. GitHub URL
8. Category
9. Status
10. Featured
11. Published

Validasi:

1. Title wajib.
2. Slug unik.
3. URL harus valid.
4. Thumbnail wajib gambar valid.

### 31.2 Achievement CRUD

Admin dapat membuat prestasi dengan field:

1. Title
2. Organizer
3. Year
4. Category
5. Description
6. Certificate image
7. Published status

### 31.3 Education CRUD

Admin dapat membuat data pendidikan dengan field:

1. Institution name
2. Level
3. Major
4. Start year
5. End year
6. Current status
7. Description
8. Sort order

### 31.4 Skill CRUD

Admin dapat membuat skill dengan field:

1. Name
2. Category
3. Level
4. Icon
5. Sort order

### 31.5 Contact Form

Pengunjung dapat mengirim pesan.

Field:

1. Name
2. Email
3. Subject
4. Message

Proteksi:

1. CSRF token
2. Honeypot field
3. Rate limit per IP
4. Validasi email
5. Escape output di admin panel

---

## 32. Non-Functional Requirement

### 32.1 Security

Aplikasi harus tahan terhadap serangan umum:

1. SQL Injection
2. XSS
3. CSRF
4. Brute force login
5. Session hijacking dasar
6. File upload abuse
7. Directory listing
8. Error information leakage

### 32.2 Maintainability

1. Kode dipisah antara config, helper, public page, dan admin page.
2. Hindari duplikasi kode.
3. Gunakan include untuk header, footer, navbar, dan sidebar.
4. Gunakan komentar secukupnya.

### 32.3 Scalability

Untuk versi awal cukup PHP native, tetapi struktur harus memungkinkan pengembangan ke:

1. REST API
2. Framework Laravel
3. Admin multi-user
4. Role permission lebih lengkap
5. Dashboard analytics

---

## 33. API/Internal Endpoint Rekomendasi

Jika menggunakan AJAX JavaScript, endpoint internal dapat dibuat seperti:

1. `POST /admin/api/project-delete.php`
2. `POST /admin/api/message-read.php`
3. `POST /admin/api/upload-image.php`
4. `GET /api/projects.php`
5. `GET /api/skills.php`

Semua endpoint admin harus memeriksa session admin dan CSRF token.

---

## 34. Halaman Admin: UX Requirement

Admin panel harus memiliki:

1. Sidebar menu
2. Topbar dengan nama admin
3. Table data dengan tombol edit/delete
4. Search sederhana
5. Pagination
6. Alert sukses/gagal
7. Konfirmasi sebelum hapus
8. Form yang mudah diisi
9. Preview gambar setelah upload
10. Logout button jelas

---

## 35. Deployment Requirement

### 35.1 Local Development

Gunakan salah satu:

1. XAMPP
2. Laragon
3. Docker PHP Apache + MySQL
4. Server Linux dengan Apache/Nginx, PHP, dan MariaDB/MySQL

### 35.2 Production

Server minimal:

1. PHP 8.1+
2. MySQL 8 atau MariaDB 10+
3. Apache/Nginx
4. HTTPS aktif
5. File permission aman
6. Database user khusus dengan hak akses terbatas

### 35.3 Permission Folder

Rekomendasi:

1. Folder upload bisa ditulis oleh web server.
2. File config tidak bisa diakses publik.
3. Directory listing dimatikan.
4. `.env` tidak boleh bisa di-download.

---

## 36. .htaccess Rekomendasi Awal

```apache
Options -Indexes

<FilesMatch "^(\.env|composer\.json|composer\.lock|README\.md|PRD\.md)$">
    Require all denied
</FilesMatch>

<FilesMatch "\.(php|phtml|phar)$">
    <If "%{REQUEST_URI} =~ m#^/assets/uploads/#">
        Require all denied
    </If>
</FilesMatch>

ErrorDocument 404 /404.php
ErrorDocument 500 /500.php
```

Catatan: konfigurasi bisa berbeda tergantung Apache versi dan hosting.

---

## 37. Environment Variable

Buat file `.env.example`:

```env
APP_NAME="Portfolio Raihan Wijayaputra"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_raihan
DB_USERNAME=root
DB_PASSWORD=

SESSION_NAME=raihan_portfolio_session
```

File `.env` asli tidak boleh masuk GitHub.

---

## 38. Acceptance Criteria

Website dianggap selesai versi 1 jika:

1. Landing page tampil rapi dan responsive.
2. Identitas Raihan Wijayaputra tampil jelas.
3. Data pendidikan tampil dalam timeline.
4. Project portfolio tampil dari database.
5. Prestasi tampil dari database.
6. Skill tampil dari database.
7. Contact form dapat menyimpan pesan ke database.
8. Admin dapat login dan logout.
9. Admin dapat CRUD project.
10. Admin dapat CRUD prestasi.
11. Admin dapat CRUD pendidikan.
12. Admin dapat CRUD skill.
13. Admin dapat mengubah profile/about.
14. Semua query memakai prepared statement.
15. Form penting memakai CSRF token.
16. Password admin memakai hash.
17. Upload file divalidasi.
18. Error detail tidak tampil di production.
19. Website bisa berjalan di localhost/server.
20. Struktur folder rapi dan mudah dikembangkan.

---

## 39. Roadmap Pengembangan

### 39.1 Versi 1 — MVP

1. Landing page
2. About
3. Education
4. Projects
5. Achievements
6. Skills
7. Contact form
8. Admin login
9. Admin CRUD dasar
10. Security dasar

### 39.2 Versi 2 — Enhanced Portfolio

1. Blog/catatan belajar
2. Download CV
3. Featured project
4. Filter project berdasarkan kategori
5. Search project
6. Upload profile photo
7. Dashboard statistik sederhana

### 39.3 Versi 3 — Advanced Security & Professional

1. Two-factor authentication admin
2. Backup otomatis
3. Audit log detail
4. Admin multi-user
5. Role permission
6. API endpoint publik
7. Dark/light mode
8. SEO sitemap otomatis
9. Security monitoring sederhana

---

## 40. Risiko dan Mitigasi

### 40.1 Risiko: SQL Injection

Mitigasi:

1. Gunakan PDO prepared statements.
2. Jangan gabungkan input user langsung ke SQL.

### 40.2 Risiko: XSS

Mitigasi:

1. Escape output menggunakan `htmlspecialchars()`.
2. Validasi input.
3. Gunakan CSP.

### 40.3 Risiko: Brute Force Login

Mitigasi:

1. Rate limit login.
2. Catat percobaan login.
3. Gunakan password kuat.

### 40.4 Risiko: Upload Shell PHP

Mitigasi:

1. Blokir ekstensi PHP dan executable.
2. Validasi MIME type.
3. Rename file.
4. Matikan eksekusi PHP di folder uploads.

### 40.5 Risiko: Credential Bocor

Mitigasi:

1. Gunakan `.env`.
2. Jangan upload `.env` ke GitHub.
3. Batasi hak akses database user.

---

## 41. Checklist Implementasi Developer

### 41.1 Setup Awal

- [ ] Buat struktur folder.
- [ ] Buat database `portfolio_raihan`.
- [ ] Import `schema.sql`.
- [ ] Import `seed.sql`.
- [ ] Buat file `.env`.
- [ ] Buat koneksi database PDO.

### 41.2 Frontend Publik

- [ ] Buat landing page.
- [ ] Buat about section.
- [ ] Buat education timeline.
- [ ] Buat project cards.
- [ ] Buat achievement cards.
- [ ] Buat skill badges/progress.
- [ ] Buat contact form.
- [ ] Buat responsive navbar.
- [ ] Buat footer.

### 41.3 Backend Admin

- [ ] Buat login admin.
- [ ] Buat middleware admin-only.
- [ ] Buat logout.
- [ ] Buat dashboard.
- [ ] Buat CRUD project.
- [ ] Buat CRUD prestasi.
- [ ] Buat CRUD pendidikan.
- [ ] Buat CRUD skill.
- [ ] Buat manage profile.
- [ ] Buat manage pesan kontak.

### 41.4 Security

- [ ] Semua query memakai prepared statements.
- [ ] Semua output memakai escape helper.
- [ ] Semua form POST memakai CSRF.
- [ ] Password memakai `password_hash()`.
- [ ] Login memakai rate limit.
- [ ] Session regenerate setelah login.
- [ ] Upload file divalidasi.
- [ ] Error production disembunyikan.
- [ ] Security headers ditambahkan.
- [ ] Directory listing dimatikan.

### 41.5 Testing

- [ ] Test responsive mobile.
- [ ] Test CRUD project.
- [ ] Test CRUD prestasi.
- [ ] Test CRUD pendidikan.
- [ ] Test CRUD skill.
- [ ] Test contact form.
- [ ] Test login salah lebih dari 5 kali.
- [ ] Test upload file selain gambar harus ditolak.
- [ ] Test input script `<script>alert(1)</script>` tidak tereksekusi.
- [ ] Test SQL Injection sederhana tidak berhasil.

---

## 42. Contoh User Flow

### 42.1 Pengunjung Melihat Portfolio

1. Pengunjung membuka homepage.
2. Pengunjung melihat hero section Raihan Wijayaputra.
3. Pengunjung scroll ke about, skill, project, prestasi, dan pendidikan.
4. Pengunjung membuka detail project.
5. Pengunjung mengirim pesan lewat contact form.

### 42.2 Admin Mengelola Project

1. Admin membuka `/admin/login.php`.
2. Admin login dengan email dan password.
3. Sistem validasi CSRF dan rate limit.
4. Sistem membuat session admin.
5. Admin masuk dashboard.
6. Admin membuka menu Projects.
7. Admin menambah project baru.
8. Sistem validasi input dan upload gambar.
9. Project tampil di halaman publik.

---

## 43. Definition of Done

Sebuah fitur dianggap selesai jika:

1. Fitur berjalan sesuai requirement.
2. Validasi backend sudah ada.
3. Query aman menggunakan prepared statement.
4. Output sudah di-escape.
5. Form POST memakai CSRF.
6. UI responsive.
7. Tidak ada error PHP yang tampil ke user.
8. Sudah diuji dengan input normal dan input berbahaya sederhana.
9. Kode rapi dan mudah dibaca.

---

## 44. Prioritas Pengerjaan

Urutan pengerjaan yang disarankan:

1. Setup database dan koneksi PDO.
2. Buat helper keamanan: escape, CSRF, auth, upload.
3. Buat layout publik.
4. Buat halaman landing page.
5. Buat admin login/logout.
6. Buat dashboard admin.
7. Buat CRUD pendidikan.
8. Buat CRUD skill.
9. Buat CRUD project.
10. Buat CRUD prestasi.
11. Buat contact form.
12. Tambahkan blog jika waktu cukup.
13. Hardening security.
14. Testing.
15. Deployment.

---

## 45. Catatan untuk AI Coding Agent

Jika PRD ini diberikan ke AI coding agent, instruksi tambahan:

1. Buat aplikasi PHP native sederhana tetapi rapi.
2. Jangan gunakan framework berat kecuali diminta.
3. Gunakan PDO untuk database.
4. Buat file `schema.sql` dan `seed.sql`.
5. Buat helper keamanan reusable.
6. Terapkan CSRF di semua form.
7. Terapkan escape output.
8. Buat admin panel responsive.
9. Buat tampilan portfolio modern dark cyber-punk style.
10. Jangan menyimpan password plain text.
11. Jangan membuat fitur upload yang bisa menjalankan file PHP.
12. Jangan menampilkan error detail di production.
13. Sertakan README instalasi lokal.

---

## 46. Detail Backend Sesuai Frontend `index.html`

Bagian ini menjelaskan kebutuhan backend yang langsung mengikuti struktur frontend pada file `index.html`. Tujuannya adalah mengubah portfolio statis menjadi aplikasi PHP dan MySQL yang datanya bisa dikelola dari admin panel, tanpa menghilangkan gaya visual cyber-punk yang sudah ada.

### 46.1 Kondisi Frontend Saat Ini

Frontend `index.html` sudah memiliki section utama berikut:

1. `#hero` untuk nama, tagline, typing text, CTA, dan counter.
2. `#about` untuk bio, tag skill/minat, dan kartu hobi.
3. `#education` untuk timeline pendidikan.
4. `#portfolio` untuk filter project dan grid project.
5. `#achievements` untuk daftar prestasi.
6. `#music` untuk playlist punk dan player visual.
7. `#contact` untuk social links dan terminal contact.
8. Footer untuk identitas singkat website.

Data yang masih hardcoded di HTML/JavaScript harus dipindahkan ke database:

1. Data profile hero dan about.
2. Daftar education.
3. Daftar projects.
4. Daftar achievements.
5. Daftar hobby cards.
6. Daftar social links.
7. Daftar music tracks.
8. Terminal lines/contact copy.
9. Counter hero seperti total projects, achievements, dan years coding.

### 46.2 Strategi Migrasi Frontend ke PHP

Untuk MVP, file `index.html` direkomendasikan dipindah menjadi `public/index.php`.

Prinsip migrasi:

1. CSS utama dapat tetap memakai style dari `index.html`, lalu dipindah bertahap ke `public/assets/css/style.css`.
2. JavaScript animasi, cursor, typing, filter, reveal, dan music player dipindah ke `public/assets/js/app.js`.
3. Data statis pada array JavaScript diganti dengan data dari PHP atau endpoint JSON.
4. Template HTML tetap dipertahankan agar tampilan tidak berubah drastis.
5. Output database wajib memakai helper `e()` untuk mencegah XSS.
6. Query data homepage dilakukan di satu file loader, misalnya `app/controllers/HomeController.php` atau `app/services/homepage.php`.

Struktur render yang direkomendasikan:

```txt
Browser
  -> GET /
  -> public/index.php
  -> app/config/database.php
  -> app/services/homepage.php
  -> MySQL
  -> include partial section
  -> HTML final
```

### 46.3 Mapping Frontend ke Backend

| Frontend `index.html` | Data Backend | Tabel Utama | Admin Menu |
| --- | --- | --- | --- |
| `.hero-name`, `.hero-tagline`, `.hero-eyebrow` | Nama, tagline, eyebrow, status | `profile`, `site_settings` | Profile |
| `#typingText` | Daftar kalimat typing | `site_settings` atau `profile_highlights` | Profile |
| `#projCount`, `#achCount`, `#yearCount` | Counter otomatis/manual | `projects`, `achievements`, `site_settings` | Dashboard/Profile |
| `.about-bio` | Bio utama dan bio tambahan | `profile` | Profile |
| `.about-tags` | Tag minat/skill singkat | `skills` atau `profile_tags` | Skills/Profile |
| `.hobby-card` | Kartu hobi/minat | `hobbies` | Profile |
| `#eduTimeline` | Timeline pendidikan | `education` | Education |
| `#portfolioGrid` | Project card dan filter | `projects`, `project_techs` opsional | Projects |
| `#achGrid` | Achievement cards | `achievements` | Achievements |
| `#playlist` | Playlist music player | `music_tracks` | Music |
| `.social-links` | Link GitHub, Instagram, LinkedIn, email | `social_links` | Profile/Social Links |
| `#terminalBody` | Baris terminal contact | `terminal_lines` atau `site_settings` | Profile |
| Contact form versi backend | Pesan pengunjung | `contact_messages` | Messages |

### 46.4 Data Homepage yang Wajib Diambil

`public/index.php` minimal membutuhkan data berikut:

```php
$profile = get_profile($pdo);
$typingPhrases = get_typing_phrases($pdo);
$hobbies = get_published_hobbies($pdo);
$education = get_published_education($pdo);
$projects = get_published_projects($pdo, limit: 6);
$achievements = get_published_achievements($pdo, limit: 6);
$skills = get_highlighted_skills($pdo);
$socialLinks = get_active_social_links($pdo);
$musicTracks = get_active_music_tracks($pdo);
$terminalLines = get_terminal_lines($pdo);
$heroStats = get_hero_stats($pdo);
```

Jika PHP versi yang digunakan belum mendukung named argument, gunakan parameter biasa.

### 46.5 Pola Render Project dari Database

Data project pada JavaScript:

```js
const projects = [
  {
    title: 'SecureAuth System',
    desc: '...',
    stack: ['PHP 8.2', 'MySQL', 'PDO', '2FA'],
    link: '#',
    category: 'security'
  }
];
```

Harus menjadi query backend:

```php
$stmt = $pdo->prepare(
    'SELECT id, title, slug, description, tech_stack, demo_url, github_url, category, status
     FROM projects
     WHERE is_published = 1
     ORDER BY is_featured DESC, created_at DESC
     LIMIT :limit'
);
$stmt->bindValue(':limit', 6, PDO::PARAM_INT);
$stmt->execute();
$projects = $stmt->fetchAll();
```

Render card:

```php
<?php foreach ($projects as $index => $project): ?>
  <div class="project-card" data-category="<?= e($project['category']) ?>">
    <span class="project-num">
      <?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>_<?= e(strtoupper($project['category'])) ?>
    </span>
    <div class="project-title"><?= e($project['title']) ?></div>
    <div class="project-desc"><?= e($project['description']) ?></div>
    <div class="project-stack">
      <?php foreach (explode(',', $project['tech_stack'] ?? '') as $tech): ?>
        <?php if (trim($tech) !== ''): ?>
          <span class="stack-badge"><?= e(trim($tech)) ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <div class="project-links">
      <a href="/project-detail.php?slug=<?= e($project['slug']) ?>" class="project-link">View Project</a>
      <?php if (!empty($project['github_url'])): ?>
        <a href="<?= e($project['github_url']) ?>" class="project-link" target="_blank" rel="noopener">GitHub</a>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
```

Catatan:

1. Filter category tetap boleh dilakukan di JavaScript memakai atribut `data-category`.
2. Untuk MVP, `tech_stack` boleh tetap berupa string dipisah koma.
3. Untuk versi lebih rapi, buat tabel relasi `project_technologies`.

### 46.6 Pola Render Achievement dari Database

Data achievement pada JavaScript harus diganti dengan tabel `achievements`.

Query:

```php
$stmt = $pdo->prepare(
    'SELECT title, organizer, year, category, description, certificate_image
     FROM achievements
     WHERE is_published = 1
     ORDER BY year DESC, created_at DESC
     LIMIT :limit'
);
$stmt->bindValue(':limit', 6, PDO::PARAM_INT);
$stmt->execute();
$achievements = $stmt->fetchAll();
```

Render:

```php
<?php foreach ($achievements as $achievement): ?>
  <div class="ach-card reveal" data-year="<?= e($achievement['year']) ?>">
    <div class="ach-icon"><?= e(category_icon($achievement['category'])) ?></div>
    <div class="ach-year"><?= e($achievement['year']) ?></div>
    <div class="ach-title"><?= e($achievement['title']) ?></div>
    <div class="ach-desc"><?= e($achievement['description']) ?></div>
  </div>
<?php endforeach; ?>
```

`category_icon()` harus mengembalikan ikon teks aman dari daftar internal, bukan dari input bebas user.

### 46.7 Pola Render Education dari Database

Timeline education di `#eduTimeline` harus memakai tabel `education`.

Query:

```php
$stmt = $pdo->query(
    'SELECT institution_name, level, major, start_year, end_year, is_current, description
     FROM education
     ORDER BY sort_order ASC, start_year ASC'
);
$education = $stmt->fetchAll();
```

Label tahun:

```php
function education_year_label(array $item): string {
    if (!empty($item['is_current'])) {
        return trim(($item['start_year'] ?? '') . ' - PRESENT');
    }

    if (!empty($item['start_year']) && !empty($item['end_year'])) {
        return $item['start_year'] . ' - ' . $item['end_year'];
    }

    return 'Completed';
}
```

### 46.8 Backend untuk Contact Section

Frontend saat ini hanya menampilkan link sosial dan terminal contact. Untuk memenuhi PRD, backend harus menambahkan form kontak yang menyimpan pesan ke `contact_messages`.

Field form:

1. `name`
2. `email`
3. `subject`
4. `message`
5. `csrf_token`
6. `website` sebagai honeypot tersembunyi

Flow submit:

```txt
User submit contact form
  -> POST /contact-submit.php
  -> verify CSRF
  -> cek honeypot
  -> rate limit berdasarkan IP
  -> validasi field
  -> insert ke contact_messages
  -> redirect kembali ke /#contact dengan flash message
```

Validasi:

1. `name` wajib, 2 sampai 100 karakter.
2. `email` wajib dan valid.
3. `subject` wajib, maksimal 180 karakter.
4. `message` wajib, 10 sampai 2000 karakter.
5. Jika honeypot terisi, request dianggap spam dan tidak disimpan.
6. Maksimal 3 pesan per IP dalam 10 menit.

### 46.9 Backend untuk Social Links

Social links tidak boleh hardcoded agar bisa diganti dari admin.

Tabel:

```sql
CREATE TABLE social_links (
  id INT AUTO_INCREMENT PRIMARY KEY,
  platform VARCHAR(50) NOT NULL,
  label VARCHAR(100) NOT NULL,
  url VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

Validasi admin:

1. `platform` wajib dari daftar: GitHub, Instagram, LinkedIn, Email, WhatsApp, Website.
2. `label` maksimal 100 karakter.
3. `url` wajib valid.
4. Untuk email, URL harus memakai format `mailto:alamat@email.com`.
5. Link eksternal saat render wajib memakai `rel="noopener"` jika `target="_blank"`.

### 46.10 Backend untuk Hobby Cards

Kartu hobi pada section about harus bisa dikelola dari admin.

Tabel:

```sql
CREATE TABLE hobbies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  icon VARCHAR(50) NULL,
  accent VARCHAR(30) DEFAULT 'acid',
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

Aturan:

1. `accent` hanya boleh `acid`, `punk`, atau `cyan`.
2. `icon` harus dipilih dari daftar aman di admin, bukan input HTML bebas.
3. Maksimal 6 hobby cards tampil di homepage.

### 46.11 Backend untuk Music Player

Section `#music` adalah bagian identitas personal pada frontend. Untuk backend, playlist dapat dikelola dari admin tanpa upload audio.

Tabel:

```sql
CREATE TABLE music_tracks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  artist VARCHAR(120) NOT NULL,
  album VARCHAR(120) NULL,
  duration VARCHAR(10) NULL,
  external_url VARCHAR(255) NULL,
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

Scope MVP:

1. Music player bersifat visual/interaktif, bukan streaming audio penuh.
2. Admin dapat menambah, mengedit, menghapus, dan mengurutkan track.
3. `external_url` opsional untuk link Spotify/YouTube resmi.
4. Tidak menyimpan file audio untuk menghindari isu ukuran file dan hak cipta.

### 46.12 Backend untuk Terminal Lines

Terminal contact pada `#terminalBody` bisa dibuat dinamis agar teks seperti skills, hobbies, status, dan lokasi bisa diganti.

Tabel opsional:

```sql
CREATE TABLE terminal_lines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  line_type ENUM('command', 'output', 'success', 'blank') DEFAULT 'output',
  content VARCHAR(255) NULL,
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

Aturan render:

1. `command` diberi prefix prompt `raihan@porto:~$`.
2. `output` tampil sebagai hasil terminal.
3. `success` tampil dengan class success.
4. `blank` menghasilkan baris kosong.
5. Semua `content` wajib di-escape.

### 46.13 Backend untuk Hero Stats

Counter hero saat ini statis:

1. Projects.
2. Awards.
3. Years Coding.

Aturan backend:

1. `Projects` dihitung dari `projects WHERE is_published = 1`.
2. `Awards` dihitung dari `achievements WHERE is_published = 1`.
3. `Years Coding` boleh manual dari `site_settings` agar fleksibel.

Tabel setting sederhana:

```sql
CREATE TABLE site_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

Contoh seed:

```sql
INSERT INTO site_settings (setting_key, setting_value) VALUES
('hero_eyebrow', '> /home/raihan - Software Engineer + Cyber Security + Punk'),
('years_coding', '3'),
('availability_status', 'AVAILABLE_FOR_HIRE'),
('music_section_title', 'PUNK IS NOT DEAD');
```

### 46.14 Admin Menu Tambahan Sesuai Frontend

Selain menu admin utama pada section 6, tambahkan menu:

1. `Hero & About`
   - Ubah hero eyebrow.
   - Ubah tagline.
   - Ubah daftar typing phrases.
   - Ubah about bio.
   - Ubah years coding.
2. `Hobbies`
   - CRUD hobby card.
   - Ubah urutan tampil.
   - Aktif/nonaktif.
3. `Social Links`
   - CRUD link sosial.
   - Ubah urutan tampil.
   - Aktif/nonaktif.
4. `Music Playlist`
   - CRUD track playlist.
   - Ubah urutan tampil.
   - Aktif/nonaktif.
5. `Terminal Contact`
   - CRUD terminal lines.
   - Ubah urutan tampil.

### 46.15 File Backend yang Direkomendasikan

Tambahan file untuk menghubungkan frontend dengan backend:

```txt
public/
  index.php
  contact-submit.php
  project-detail.php
  assets/
    css/style.css
    js/app.js
admin/
  profile/index.php
  hobbies/index.php
  hobbies/create.php
  hobbies/edit.php
  social-links/index.php
  music/index.php
  terminal/index.php
app/
  services/
    homepage.php
    contact.php
    upload.php
  helpers/
    escape.php
    csrf.php
    flash.php
    validation.php
database/
  schema.sql
  seed.sql
```

Catatan:

1. `index.html` boleh disimpan sebagai backup referensi desain.
2. Entry point produksi harus `index.php` jika data sudah dinamis.
3. Jangan menyimpan helper atau config sensitif di folder publik.

### 46.16 Endpoint JSON Opsional

Jika ingin mempertahankan pola JavaScript render pada frontend, gunakan endpoint JSON publik.

Endpoint publik:

1. `GET /api/homepage.php`
2. `GET /api/projects.php?category=web`
3. `GET /api/achievements.php`
4. `GET /api/music-tracks.php`

Contoh response `GET /api/projects.php`:

```json
{
  "data": [
    {
      "title": "RaihanPorto",
      "slug": "raihanporto",
      "description": "Portfolio web app dengan admin-managed content.",
      "tech_stack": ["PHP", "MySQL", "HTML/CSS", "JS"],
      "category": "web",
      "demo_url": "https://example.com",
      "github_url": "https://github.com/example/repo"
    }
  ]
}
```

Aturan endpoint publik:

1. Hanya mengembalikan data yang `is_published` atau `is_active`.
2. Tidak mengembalikan data admin, IP, user agent, email pengirim pesan, atau log.
3. Tetap validasi parameter query seperti `category` dan `slug`.
4. Tetap batasi jumlah data dengan `LIMIT`.

### 46.17 Detail Validasi Admin per Modul

Project:

1. `title` wajib dan maksimal 150 karakter.
2. `slug` unik, lowercase, angka, dan hyphen.
3. `description` wajib.
4. `category` wajib dari daftar yang diizinkan.
5. `status` wajib dari enum.
6. `demo_url` dan `github_url` harus valid jika diisi.

Achievement:

1. `title` wajib dan maksimal 150 karakter.
2. `year` harus angka 4 digit.
3. `category` wajib dari daftar yang diizinkan.
4. `certificate_image` harus lolos validasi upload jika diisi.

Hobby:

1. `title` wajib dan maksimal 100 karakter.
2. `description` wajib dan maksimal 500 karakter.
3. `accent` wajib dari whitelist.
4. `sort_order` wajib angka.

Music track:

1. `name` wajib dan maksimal 120 karakter.
2. `artist` wajib dan maksimal 120 karakter.
3. `duration` format `m:ss` atau kosong.
4. `external_url` harus valid jika diisi.

Social link:

1. `platform` wajib dari whitelist.
2. `label` wajib.
3. `url` wajib.
4. `sort_order` wajib angka.

### 46.18 Acceptance Criteria Tambahan Backend-Frontend

Backend portfolio dianggap sesuai dengan `index.html` jika:

1. Homepage bisa tampil dari `index.php` dengan layout sama seperti `index.html`.
2. Project pada `#portfolioGrid` berasal dari database.
3. Filter project tetap berjalan setelah data berasal dari database.
4. Achievement pada `#achGrid` berasal dari database.
5. Education timeline berasal dari database.
6. Social links berasal dari database.
7. Playlist music berasal dari database.
8. Hero counter menghitung project dan achievement aktif.
9. Contact form menyimpan pesan ke database.
10. Admin bisa CRUD semua data yang tampil di homepage.
11. Semua output dinamis memakai escape helper.
12. Semua form POST memakai CSRF.
13. Data hardcoded di JavaScript hanya tersisa untuk animasi/UI, bukan konten utama.

---

## 47. Ringkasan MVP Final

MVP website portfolio Raihan Wijayaputra harus menjadi web portfolio fullstack berbasis HTML, CSS, JS, PHP, dan MySQL yang menampilkan profil, pendidikan, project, prestasi, skill, hobi, dan kontak. Admin dapat login untuk mengelola semua konten utama. Keamanan menjadi prioritas dengan prepared statements, password hashing, CSRF protection, XSS protection, upload validation, rate limiting, session security, dan konfigurasi server dasar yang aman.
