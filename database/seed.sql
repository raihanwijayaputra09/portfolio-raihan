USE if0_42030752_ehan;

-- Seed ini mereset konten utama (bukan akun admin, pesan kontak, atau log).
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE profile;
TRUNCATE TABLE site_settings;
TRUNCATE TABLE education;
TRUNCATE TABLE experiences;
TRUNCATE TABLE projects;
TRUNCATE TABLE achievements;
TRUNCATE TABLE skills;
TRUNCATE TABLE hobbies;
TRUNCATE TABLE social_links;
TRUNCATE TABLE music_tracks;
TRUNCATE TABLE terminal_lines;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO admins (name, email, password_hash)
VALUES
('Raihan Wijayaputra', 'admin@raihan.test', '$2y$10$jVsPTStcpQxdBYdtNPINqOH/cHEdQYHlgI2ChvXGveiTxggJfKffq')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password_hash = VALUES(password_hash);

INSERT INTO profile (
  full_name, tagline, eyebrow, about, about_extra, email, phone, github_url,
  linkedin_url, instagram_url, location, availability_status, years_coding
) VALUES (
  'Raihan Wijayaputra',
  'Mahasiswa Rekayasa Perangkat Lunak | Aspiring Fullstack Web Developer',
  '> /home/raihan — Aspiring Fullstack Web Developer',
  'Mahasiswa Program Studi Rekayasa Perangkat Lunak di Universitas Pendidikan Indonesia dengan minat kuat pada pengembangan fullstack web application. Sudah membangun aplikasi web fullstack dengan PHP native dan MySQL, serta berpengalaman men-deploy dan melakukan hosting ke server dengan lingkungan Linux.',
  'Menguasai dasar C++, Python, HTML, CSS, JavaScript, PHP, dan MySQL, serta memahami dasar Git/GitHub dan UI/UX. Berpengalaman sebagai Ketua Smunbay Informatics Technology 19 selama dua periode (± 50 anggota) dan terbiasa melakukan presentasi, sehingga dapat berkontribusi pada pekerjaan teknis maupun penyusunan materi presentasi. Aktif mengembangkan kemampuan coding dan mengikuti kompetisi teknologi.',
  'raihanwijayaputra9.0@gmail.com',
  '081368507416',
  'https://github.com/ehandev',
  'https://www.linkedin.com/in/raihanwijayaputra',
  NULL,
  'Garut, Jawa Barat',
  'OPEN_TO_OPPORTUNITIES',
  3
);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('typing_phrases', 'Mahasiswa Rekayasa Perangkat Lunak @ UPI|Aspiring Fullstack Web Developer|PHP Native + MySQL|Linux & Web Deployment|Gitaris & Pencipta Lagu'),
('music_section_title', 'MUSIC\nIS NOT\nDEAD'),
('organization_members', '50');

INSERT INTO education (institution_name, level, major, start_year, end_year, is_current, description, sort_order) VALUES
('Universitas Pendidikan Indonesia', 'S1', 'Rekayasa Perangkat Lunak', 2026, NULL, TRUE, 'Mahasiswa Program Studi Rekayasa Perangkat Lunak dengan minat kuat pada pengembangan fullstack web application.', 1),
('SMAN 19 Garut', 'SMA', NULL, 2023, 2026, FALSE, 'Pendidikan menengah.', 2);

INSERT INTO experiences (title, organization, period, category, description, sort_order, is_published) VALUES
('Ketua — Smunbay Informatics Technology 19', 'SMAN 19 Garut', '2023/2024 – 2024/2025', 'Organisasi', 'Memimpin dan mengoordinasikan kegiatan ekstrakurikuler di bidang teknologi informasi.
Mengelola dan berkoordinasi dengan sekitar 50 anggota.
Mengembangkan kemampuan kepemimpinan, komunikasi, kerja sama tim, dan tanggung jawab.
Mendorong anggota mengembangkan kemampuan di bidang teknologi informasi.', 1, TRUE),
('Fullstack Web Development', 'Pengalaman Teknis', 'Pengembangan Aplikasi Web', 'Teknis', 'Membuat aplikasi berbasis web dari sisi tampilan (front-end), logika server (PHP), hingga database (MySQL).', 2, TRUE),
('Deployment & Hosting', 'Pengalaman Teknis', 'Server & Hosting', 'Teknis', 'Mengoperasikan dan meng-hosting web fullstack (PHP + MySQL) ke server.', 3, TRUE),
('Linux', 'Pengalaman Teknis', 'Pengembangan & Pengelolaan Server', 'Teknis', 'Mampu mengoperasikan Linux untuk kebutuhan pengembangan dan pengelolaan server.', 4, TRUE);

INSERT INTO projects (title, slug, description, tech_stack, demo_url, github_url, category, status, is_featured, is_published) VALUES
('Web Portfolio Fullstack CRUD', 'web-portfolio-fullstack-crud', 'Membangun website portfolio fullstack dengan fitur CRUD (Create, Read, Update, Delete) menggunakan PHP native dan MySQL.
Merancang dan mengelola database MySQL untuk menyimpan serta menampilkan data pada aplikasi.
Men-deploy dan melakukan hosting aplikasi ke server hingga dapat diakses secara online.', 'PHP Native, MySQL, CRUD, Linux, Deployment & Hosting', 'https://hnzproject.net', NULL, 'web', 'completed', TRUE, TRUE);

INSERT INTO achievements (title, organizer, year, category, description, is_published) VALUES
('Olimpiade Sains Nasional — Informatika/Komputer', 'OSN', NULL, 'Programming', 'Peserta Olimpiade Sains Nasional bidang Informatika/Komputer.', TRUE),
('Bebras Challenge Indonesia', 'Bebras Indonesia', NULL, 'Akademik', 'Peserta Bebras Challenge Indonesia — pengembangan berpikir komputasional dan pemecahan masalah.', TRUE);

INSERT INTO skills (name, category, level, proficiency, icon, sort_order, is_highlighted) VALUES
('HTML', 'Frontend', 50, 'Dasar', 'code', 1, TRUE),
('CSS', 'Frontend', 50, 'Dasar', 'palette', 2, TRUE),
('JavaScript', 'Frontend', 50, 'Dasar', 'terminal', 3, TRUE),
('C++', 'Programming', 50, 'Dasar', 'code', 4, TRUE),
('Python', 'Programming', 50, 'Dasar', 'terminal', 5, TRUE),
('PHP (Native)', 'Backend', 50, 'Dasar', 'server', 6, TRUE),
('MySQL / SQL', 'Database', 50, 'Dasar', 'database', 7, TRUE),
('Web Fullstack (PHP + MySQL)', 'Fullstack', 50, NULL, 'layers', 8, TRUE),
('Deployment & Hosting Web', 'Deployment', 50, NULL, 'cloud', 9, TRUE),
('Linux', 'Tools', 50, 'Pengoperasian dasar', 'linux', 10, TRUE),
('Git & GitHub', 'Tools', 50, 'Dasar', 'git', 11, TRUE),
('UI/UX', 'Design', 50, 'Dasar', 'pen', 12, TRUE),
('Microsoft Office', 'Tools', 50, NULL, 'file', 13, TRUE),
('Public Speaking & Presentasi', 'Personal', 50, NULL, 'mic', 14, FALSE),
('Leadership', 'Personal', 50, NULL, 'users', 15, FALSE),
('Teamwork', 'Personal', 50, NULL, 'team', 16, FALSE),
('Communication', 'Personal', 50, NULL, 'chat', 17, FALSE),
('Problem Solving', 'Personal', 50, NULL, 'brain', 18, FALSE),
('Adaptability', 'Personal', 50, NULL, 'refresh', 19, FALSE),
('Curiosity & Continuous Learning', 'Personal', 50, NULL, 'search', 20, FALSE),
('Responsibility', 'Personal', 50, NULL, 'check', 21, FALSE),
('Bahasa Indonesia', 'Language', 50, 'Mahir', 'flag', 22, FALSE),
('Bahasa Sunda', 'Language', 50, 'Mahir', 'flag', 23, FALSE),
('Bahasa Inggris', 'Language', 50, 'Pemula–Menengah', 'flag', 24, FALSE);

INSERT INTO hobbies (title, description, icon, accent, sort_order) VALUES
('Fullstack Web Development', 'Membangun aplikasi web dari tampilan front-end, logika server PHP, hingga database MySQL.', '</>', 'acid', 1),
('Music & Guitar', 'Pernah tergabung dalam grup musik sebagai gitaris dan menciptakan dua lagu saat SMA.', 'GTR', 'punk', 2),
('Public Speaking', 'Terbiasa melakukan presentasi dan menyusun materi presentasi untuk kebutuhan teknis maupun non-teknis.', 'PRS', 'cyan', 3),
('Career Goal', 'Memperdalam fullstack web development, mengikuti kompetisi, memperoleh pengalaman project nyata/freelance, serta membangun karier profesional sebagai Software Engineer.', 'GOAL', 'acid', 4);

INSERT INTO social_links (platform, label, url, sort_order) VALUES
('GitHub', '@ehandev', 'https://github.com/ehandev', 1),
('LinkedIn', 'Raihan Wijayaputra', 'https://www.linkedin.com/in/raihanwijayaputra', 2),
('Email', 'raihanwijayaputra9.0@gmail.com', 'mailto:raihanwijayaputra9.0@gmail.com', 3),
('WhatsApp', '0813-6850-7416', 'https://wa.me/6281368507416', 4);

INSERT INTO music_tracks (name, artist, album, duration, external_url, sort_order) VALUES
('Holiday', 'Green Day', 'American Idiot', '3:52', NULL, 1),
('Blitzkrieg Bop', 'Ramones', 'Ramones', '2:14', NULL, 2),
('Anarchy in the U.K.', 'Sex Pistols', 'Never Mind the Bollocks', '3:32', NULL, 3),
('Should I Stay or Should I Go', 'The Clash', 'Combat Rock', '3:07', NULL, 4),
('Basket Case', 'Green Day', 'Dookie', '3:01', NULL, 5);

INSERT INTO terminal_lines (line_type, content, sort_order) VALUES
('command', 'whoami', 1),
('output', 'raihan wijayaputra — mahasiswa RPL UPI | aspiring fullstack web developer', 2),
('blank', NULL, 3),
('command', 'cat skills.txt', 4),
('output', 'PHP Native · MySQL · HTML · CSS · JS · C++ · Python', 5),
('output', 'Linux · Git & GitHub · UI/UX · Deployment & Hosting', 6),
('blank', NULL, 7),
('command', 'cat org.txt', 8),
('output', 'Ketua Smunbay Informatics Technology 19 (2023/2024 – 2024/2025)', 9),
('output', '±50 anggota · Public Speaking · Presentasi', 10),
('blank', NULL, 11),
('command', 'cat minat.txt', 12),
('output', 'Fullstack Web · Technology · Music · Presentation Design', 13),
('blank', NULL, 14),
('command', 'echo $STATUS', 15),
('success', 'open to opportunities · Garut, Jawa Barat', 16);
