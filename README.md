# Portfolio Raihan Wijayaputra

Web portfolio fullstack **PHP native + MySQL** dengan tampilan cyber-punk/terminal. Konten aplikasi diselaraskan dengan CV terbaru Raihan Wijayaputra (mahasiswa S1 Rekayasa Perangkat Lunak UPI, aspiring fullstack web developer).

## Fitur

- Homepage dinamis (`index.php`): hero, about, skills, education, experience, projects, activities & competitions, music playlist, terminal, dan contact form.
- Versi statis standalone (`index.html`) dengan konten yang sama untuk pratinjau tanpa PHP/MySQL.
- Contact form dengan CSRF, honeypot, validasi backend, rate limit per IP, dan penyimpanan pesan ke database.
- Admin login dengan `password_hash`, `password_verify`, session regeneration, timeout session, dan rate limit login.
- Admin CRUD: profile + site settings, projects, experiences, achievements/activities, education, skills, hobbies, social links, music playlist (dengan upload, ganti, hapus, dan preview file audio), terminal lines, dan inbox pesan kontak.
- Player musik di homepage dapat memutar file audio yang diunggah pemilik web (MP3, M4A, OGG, WAV, WebM, FLAC) lengkap dengan play/pause, prev/next, seek, dan auto-next. Lagu tanpa file audio berjalan dalam mode pratinjau visual.
- Schema, seed, dan migrasi database tersedia di folder `database`.
- Desain responsif dengan mobile navigation, dukungan keyboard/focus, dan `prefers-reduced-motion`.

## Instalasi XAMPP (Windows)

1. Letakkan folder proyek di `C:\xampp\htdocs\portfolio-raihan`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
4. Import `database/schema.sql` (membuat database `portfolio_raihan`).
5. Import `database/seed.sql` (mengisi konten sesuai CV dan akun admin default).
6. Jika perlu, salin `.env.example` menjadi `.env` lalu sesuaikan credential database dan `APP_URL`.
   - Default: host `127.0.0.1`, port `3306`, database `portfolio_raihan`, user `root`, password kosong.
7. Buka `http://localhost/portfolio-raihan/`.
   - Homepage statis juga bisa dibuka langsung tanpa PHP: `http://localhost/portfolio-raihan/index.html`.

### Database yang sudah pernah terpasang

Jalankan `database/migration_cv_update.sql` sekali (menambah tabel `experiences`, kolom `skills.proficiency`, dan kolom `profile.phone`), lalu import ulang `database/seed.sql` untuk memperbarui konten. Kosongkan database lama jika ingin instalasi bersih.

Untuk mengaktifkan upload & pemutaran musik pada database yang sudah terpasang, jalankan juga `database/migration_music_audio.sql` (menambah kolom `music_tracks.audio_file`). Setelah itu buka **Admin > Music**, isi data lagu, dan upload file audionya. Pastikan `upload_max_filesize` dan `post_max_size` PHP minimal 20 MB agar seluruh batas upload aplikasi bisa dipakai.

## Admin Default

- URL: `http://localhost/portfolio-raihan/admin/login.php`
- Email: `admin@raihan.test`
- Password: `AdminRaihan#2026`

Segera ganti password admin setelah proyek dipakai serius.

## Konfigurasi `.env`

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

- `APP_DEBUG=false` di production agar detail error tidak tampil ke pengunjung.
- `APP_URL` dipakai sebagai fallback bila URL dasar tidak bisa dideteksi otomatis; aplikasi tetap berusaha mendeteksi subfolder secara dinamis.
- Jangan commit file `.env` asli.

## Struktur Utama

```txt
portfolio-raihan/
├── index.php / index.html      # Homepage dinamis dan versi statis
├── contact-submit.php          # Proses form kontak
├── project-detail.php          # Detail project berdasarkan slug
├── admin/                      # Panel admin (login, dashboard, CRUD)
├── app/
│   ├── config/database.php     # Koneksi PDO dari environment
│   ├── helpers/                # functions, auth
│   ├── includes/               # Head, nav, footer, sidebar, CRUD admin
│   └── services/               # homepage, contact, admin-crud, upload
├── assets/                     # CSS, JS, gambar OG/favicon
│   └── uploads/music/          # File audio yang diupload dari admin
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   ├── migration_cv_update.sql
│   └── migration_music_audio.sql
├── storage/logs/               # Log error PHP (tidak untuk di-commit)
├── .env.example
├── .htaccess
└── PRD.md
```

## Catatan Keamanan

- Semua query database memakai PDO prepared statements.
- Output dinamis di-escape dengan helper `e()`.
- Form POST memakai CSRF token; contact form menambahkan honeypot dan rate limit.
- Password admin disimpan sebagai hash bcrypt.
- Upload dibatasi tipe MIME dan ekstensi berbahaya; file audio disimpan dengan nama acak di `assets/uploads/music/`.
- Folder `.sql`, `.env`, log, dan file dokumentasi diblokir lewat `.htaccess`.
- `.htaccess` memakai `ErrorDocument` dengan path `/portfolio-raihan/...`; sesuaikan jika nama folder di htdocs berbeda.

## Lisensi / Penggunaan

Proyek personal untuk portfolio Raihan Wijayaputra.
