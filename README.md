# Portfolio Raihan Wijayaputra

Web portfolio fullstack PHP native + MySQL dengan UI cyber-punk/terminal seperti `index.html`.

## Fitur

- Homepage dinamis: hero, about, education, projects, achievements, playlist, contact.
- Contact form dengan CSRF, honeypot, validasi backend, dan rate limit.
- Admin login dengan `password_hash`, `password_verify`, session regeneration, dan login rate limit.
- Admin CRUD: projects, achievements, education, skills, hobbies, social links, music playlist, terminal lines.
- Inbox pesan kontak.
- Schema dan seed MySQL tersedia di folder `database`.

## Instalasi XAMPP

1. Pastikan folder berada di `C:\xampp\htdocs\portfolio-ehan`.
2. Buka phpMyAdmin.
3. Import `database/schema.sql`.
4. Import `database/seed.sql`.
5. Jika perlu, salin `.env.example` menjadi `.env` dan sesuaikan credential database.
6. Buka `http://localhost/portfolio-ehan`.

## Admin Default

- URL: `http://localhost/portfolio-ehan/admin/login.php`
- Email: `admin@raihan.test`
- Password: `AdminRaihan#2026`

Segera ganti password admin setelah proyek dipakai serius.
