USE portfolio_raihan;

INSERT INTO admins (name, email, password_hash)
VALUES
('Raihan Wijayaputra', 'admin@raihan.test', '$2y$10$jVsPTStcpQxdBYdtNPINqOH/cHEdQYHlgI2ChvXGveiTxggJfKffq');

INSERT INTO profile (
  full_name, tagline, eyebrow, about, about_extra, email, github_url,
  linkedin_url, instagram_url, location, availability_status, years_coding
) VALUES (
  'Raihan Wijayaputra',
  'Software Engineering Student | IT Enthusiast | Cyber Security Learner',
  '> /home/raihan - Software Engineer + Cyber Security + Punk',
  'Saya Raihan Wijayaputra, mahasiswa Universitas Pendidikan Indonesia jurusan Rekayasa Perangkat Lunak. Saya tertarik pada coding, IT, cyber security, musik punk dengan gitar, futsal, dan sepak bola.',
  'Stack saya tumbuh dari rasa penasaran dan proses belajar konsisten. Website ini menjadi portfolio digital untuk project, prestasi, pendidikan, skill, dan dokumentasi aktivitas teknologi.',
  'raihanwijayaputraa@gmail.com',
  'https://github.com/raihanwijayaputra',
  'https://linkedin.com/in/raihanwijayaputra',
  'https://instagram.com/ehan9.0',
  'Bandung / Garut',
  'AVAILABLE_FOR_HIRE',
  3
);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('typing_phrases', 'Software Engineering Student @ UPI|Cyber Security Enthusiast|Punk Guitarist|Futsal Striker|Full-Stack Web Developer|CTF Player & Ethical Hacker'),
('music_section_title', 'PUNK IS NOT DEAD');

INSERT INTO education (institution_name, level, major, start_year, end_year, is_current, description, sort_order) VALUES
('TK Albayyinah Garut', 'TK', NULL, 2011, 2014, FALSE, 'Pendidikan awal di Garut.', 1),
('SDN 1 Mangkurakyat', 'SD', NULL, 2014, 2020, FALSE, 'Membangun dasar akademik dan kebiasaan belajar.', 2),
('SMPN 2 Tarogong Kidul', 'SMP', NULL, 2020, 2023, FALSE, 'Mulai mengenal teknologi dan aktivitas sekolah.', 3),
('SMAN 19 Garut', 'SMA', NULL, 2023, NULL, FALSE, 'Masa sekolah menengah dengan minat teknologi yang semakin kuat.', 4),
('Universitas Pendidikan Indonesia', 'Kuliah', 'Rekayasa Perangkat Lunak', 2023, NULL, TRUE, 'Mahasiswa RPL yang fokus belajar web development, backend, database, dan cyber security.', 5);

INSERT INTO skills (name, category, level, icon, sort_order) VALUES
('HTML', 'Frontend', 70, 'code', 1),
('CSS', 'Frontend', 65, 'palette', 2),
('JavaScript', 'Frontend', 60, 'terminal', 3),
('PHP', 'Backend', 60, 'server', 4),
('MySQL', 'Database', 55, 'database', 5),
('Git & GitHub', 'Tools', 55, 'git', 6),
('Linux Basic', 'Tools', 50, 'linux', 7),
('Cyber Security Basic', 'Cyber Security', 45, 'shield', 8),
('Networking Basic', 'Cyber Security', 45, 'network', 9),
('Problem Solving', 'Soft Skill', 70, 'brain', 10);

INSERT INTO projects (title, slug, description, tech_stack, demo_url, github_url, category, status, is_featured, is_published) VALUES
('SecureAuth System', 'secureauth-system', 'Sistem autentikasi multi-layer dengan password hashing, rate limiting, session security, dan audit login berbasis PHP + MySQL.', 'PHP 8, MySQL, PDO, Security', '#', '#', 'security', 'development', TRUE, TRUE),
('RaihanPorto', 'raihanporto', 'Portfolio web app dengan admin-managed content, dark terminal aesthetic, dan implementasi keamanan dasar sampai menengah.', 'PHP, MySQL, HTML, CSS, JS', '#', '#', 'web', 'development', TRUE, TRUE),
('CTF Write-up Blog', 'ctf-write-up-blog', 'Platform catatan belajar dan write-up CTF dengan kategori, slug rapi, dan halaman detail artikel.', 'PHP, MySQL, Markdown', '#', '#', 'security', 'planning', FALSE, TRUE),
('Network Scanner CLI', 'network-scanner-cli', 'Tool CLI untuk belajar network scanning dan vulnerability assessment pada lingkungan lab pribadi.', 'PHP CLI, Linux, Bash', '#', '#', 'tools', 'planning', FALSE, TRUE),
('Student Portal UPI', 'student-portal-upi', 'Web app manajemen tugas dan jadwal kuliah untuk mahasiswa RPL dengan fitur reminder sederhana.', 'PHP, MySQL, Bootstrap', '#', '#', 'web', 'development', FALSE, TRUE),
('PunkDB Chord Finder', 'punkdb-chord-finder', 'Database chord gitar punk dengan search dan filter berdasarkan band, tuning, dan difficulty.', 'HTML, CSS, Vanilla JS', '#', '#', 'web', 'completed', FALSE, TRUE);

INSERT INTO achievements (title, organizer, year, category, description, is_published) VALUES
('Juara 1 Hackathon UPI', 'UPI', 2024, 'Programming', 'Membangun solusi keamanan web untuk kompetisi internal kampus dalam waktu terbatas.', TRUE),
('CTF Top 10 Nasional', 'Komunitas Cyber Security', 2024, 'Cyber Security', 'Masuk top 10 kompetisi CTF tingkat nasional pada kategori web exploitation.', TRUE),
('Band Showcase Kampus', 'Komunitas Musik Kampus', 2023, 'Music', 'Tampil sebagai gitaris punk rock pada acara showcase musik kampus.', TRUE),
('Juara 3 Futsal Antar-Prodi', 'UPI Cibiru', 2023, 'Sport', 'Menjadi bagian dari tim futsal RPL pada turnamen antar program studi.', TRUE),
('Sertifikasi Web Security', 'Platform Online', 2023, 'Cyber Security', 'Menyelesaikan sertifikasi keamanan web dasar dengan hasil sangat baik.', TRUE);

INSERT INTO hobbies (title, description, icon, accent, sort_order) VALUES
('Software Engineering', 'Build web apps full-stack dari desain database sampai frontend responsive.', 'code', 'acid', 1),
('Cyber Security', 'Belajar attack vectors, web security, CTF, dan network security secara etis.', 'shield', 'punk', 2),
('Punk Guitarist', 'Power chords, distorsi, dan musik punk yang raw menjadi energi kreatif.', 'guitar', 'cyan', 3),
('Futsal Striker', 'Lapangan futsal menjadi tempat latihan visi, kecepatan, dan eksekusi.', 'football', 'acid', 4);

INSERT INTO social_links (platform, label, url, sort_order) VALUES
('GitHub', '@raihanwijayaputra', 'https://github.com/raihanwijayaputra', 1),
('Instagram', '@ehan9.0', 'https://instagram.com/ehan9.0', 2),
('LinkedIn', 'Raihan Wijayaputra', 'https://linkedin.com/in/raihanwijayaputra', 3),
('Email', 'raihanwijayaputraa@gmail.com', 'mailto:raihanwijayaputraa@gmail.com', 4);

INSERT INTO music_tracks (name, artist, album, duration, external_url, sort_order) VALUES
('Holiday', 'Green Day', 'American Idiot', '3:52', NULL, 1),
('Blitzkrieg Bop', 'Ramones', 'Ramones', '2:14', NULL, 2),
('Anarchy in the U.K.', 'Sex Pistols', 'Never Mind the Bollocks', '3:32', NULL, 3),
('Should I Stay or Should I Go', 'The Clash', 'Combat Rock', '3:07', NULL, 4),
('Basket Case', 'Green Day', 'Dookie', '3:01', NULL, 5);

INSERT INTO terminal_lines (line_type, content, sort_order) VALUES
('command', 'whoami', 1),
('output', 'raihan wijayaputra - software engineer & security enthusiast', 2),
('blank', NULL, 3),
('command', 'cat skills.txt', 4),
('output', 'PHP / MySQL / HTML / CSS / JS / Linux / Git', 5),
('output', 'Penetration Testing / CTF / Network Security', 6),
('blank', NULL, 7),
('command', 'cat hobbies.txt', 8),
('output', 'punk guitar / futsal / coding / cyber security', 9),
('blank', NULL, 10),
('command', 'echo $STATUS', 11),
('success', 'open to opportunities - based in Bandung/Garut', 12);
