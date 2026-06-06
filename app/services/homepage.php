<?php
declare(strict_types=1);

function homepage_data(): array
{
    return [
        'profile' => homepage_profile(),
        'typingPhrases' => homepage_typing_phrases(),
        'skills' => homepage_skills(),
        'hobbies' => homepage_hobbies(),
        'education' => homepage_education(),
        'projects' => homepage_projects(),
        'achievements' => homepage_achievements(),
        'socialLinks' => homepage_social_links(),
        'musicTracks' => homepage_music_tracks(),
        'terminalLines' => homepage_terminal_lines(),
        'heroStats' => homepage_hero_stats(),
        'dbReady' => db() instanceof PDO,
    ];
}

function homepage_profile(): array
{
    $fallback = [
        'full_name' => 'Raihan Wijayaputra',
        'tagline' => 'Software Engineering Student | IT Enthusiast | Cyber Security Learner',
        'eyebrow' => '> /home/raihan - Software Engineer + Cyber Security + Punk',
        'about' => 'Saya Raihan Wijayaputra, mahasiswa Universitas Pendidikan Indonesia jurusan Rekayasa Perangkat Lunak. Saya tertarik pada coding, IT, cyber security, musik punk dengan gitar, futsal, dan sepak bola.',
        'about_extra' => 'Stack saya tumbuh dari rasa penasaran dan proses belajar konsisten.',
        'email' => 'raihanwijayaputraa@gmail.com',
        'availability_status' => 'AVAILABLE_FOR_HIRE',
        'years_coding' => 3,
        'location' => 'Bandung / Garut',
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $row = $pdo->query('SELECT * FROM profile ORDER BY id ASC LIMIT 1')->fetch();
    return $row ?: $fallback;
}

function homepage_setting(string $key, ?string $default = null): ?string
{
    $pdo = db();
    if (!$pdo) {
        return $default;
    }

    $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = :key LIMIT 1');
    $stmt->execute(['key' => $key]);
    $value = $stmt->fetchColumn();
    return $value === false ? $default : (string) $value;
}

function homepage_typing_phrases(): array
{
    $default = 'Software Engineering Student @ UPI|Cyber Security Enthusiast|Punk Guitarist|Futsal Striker|Full-Stack Web Developer|CTF Player & Ethical Hacker';
    $value = homepage_setting('typing_phrases', $default);
    return array_values(array_filter(array_map('trim', explode('|', (string) $value))));
}

function homepage_skills(): array
{
    $fallback = [
        ['name' => 'PHP', 'category' => 'Backend', 'level' => 60],
        ['name' => 'MySQL', 'category' => 'Database', 'level' => 55],
        ['name' => 'HTML/CSS/JS', 'category' => 'Frontend', 'level' => 65],
        ['name' => 'Linux', 'category' => 'Tools', 'level' => 50],
        ['name' => 'Git', 'category' => 'Tools', 'level' => 55],
        ['name' => 'Cyber Security', 'category' => 'Cyber Security', 'level' => 45],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $rows = $pdo->query(
        'SELECT name, category, level, icon
         FROM skills
         WHERE is_highlighted = 1
         ORDER BY sort_order ASC, name ASC
         LIMIT 12'
    )->fetchAll();

    return $rows ?: $fallback;
}

function homepage_hobbies(): array
{
    $fallback = [
        ['title' => 'Software Engineering', 'description' => 'Build web apps full-stack dari desain database sampai frontend responsive.', 'icon' => '</>', 'accent' => 'acid'],
        ['title' => 'Cyber Security', 'description' => 'Belajar attack vectors, CTF, dan network security secara etis.', 'icon' => 'SEC', 'accent' => 'punk'],
        ['title' => 'Punk Guitarist', 'description' => 'Power chords, distorsi, dan musik punk yang raw menjadi energi kreatif.', 'icon' => 'GTR', 'accent' => 'cyan'],
        ['title' => 'Futsal Striker', 'description' => 'Lapangan futsal menjadi tempat latihan visi, kecepatan, dan eksekusi.', 'icon' => 'FTS', 'accent' => 'acid'],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $rows = $pdo->query(
        'SELECT title, description, icon, accent
         FROM hobbies
         WHERE is_active = 1
         ORDER BY sort_order ASC, id ASC
         LIMIT 6'
    )->fetchAll();

    return $rows ?: $fallback;
}

function homepage_education(): array
{
    $fallback = [
        ['institution_name' => 'TK Albayyinah Garut', 'level' => 'TK', 'major' => null, 'start_year' => 2011, 'end_year' => 2014, 'is_current' => 0, 'description' => 'Pendidikan awal di Garut.'],
        ['institution_name' => 'SDN 1 Mangkurakyat', 'level' => 'SD', 'major' => null, 'start_year' => 2014, 'end_year' => 2020, 'is_current' => 0, 'description' => 'Dasar akademik dan kebiasaan belajar.'],
        ['institution_name' => 'SMPN 2 Tarogong Kidul', 'level' => 'SMP', 'major' => null, 'start_year' => 2020, 'end_year' => 2023, 'is_current' => 0, 'description' => 'Mulai mengenal teknologi.'],
        ['institution_name' => 'Universitas Pendidikan Indonesia', 'level' => 'Kuliah', 'major' => 'Rekayasa Perangkat Lunak', 'start_year' => 2023, 'end_year' => null, 'is_current' => 1, 'description' => 'Mahasiswa RPL yang fokus belajar web development dan cyber security.'],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $rows = $pdo->query(
        'SELECT institution_name, level, major, start_year, end_year, is_current, description
         FROM education
         WHERE is_published = 1
         ORDER BY sort_order ASC, start_year ASC'
    )->fetchAll();

    return $rows ?: $fallback;
}

function homepage_projects(int $limit = 6): array
{
    $fallback = [
        ['title' => 'SecureAuth System', 'slug' => 'secureauth-system', 'description' => 'Sistem autentikasi multi-layer dengan password hashing, rate limiting, dan audit login.', 'tech_stack' => 'PHP 8, MySQL, PDO, Security', 'demo_url' => '#', 'github_url' => '#', 'category' => 'security', 'status' => 'development'],
        ['title' => 'RaihanPorto', 'slug' => 'raihanporto', 'description' => 'Portfolio web app dengan admin-managed content dan dark terminal aesthetic.', 'tech_stack' => 'PHP, MySQL, HTML, CSS, JS', 'demo_url' => '#', 'github_url' => '#', 'category' => 'web', 'status' => 'development'],
        ['title' => 'CTF Write-up Blog', 'slug' => 'ctf-write-up-blog', 'description' => 'Platform catatan belajar dan write-up CTF dengan kategori dan slug rapi.', 'tech_stack' => 'PHP, MySQL, Markdown', 'demo_url' => '#', 'github_url' => '#', 'category' => 'security', 'status' => 'planning'],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $stmt = $pdo->prepare(
        'SELECT id, title, slug, description, tech_stack, demo_url, github_url, category, status
         FROM projects
         WHERE is_published = 1
         ORDER BY is_featured DESC, created_at DESC
         LIMIT :limit'
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();

    return $rows ?: $fallback;
}

function homepage_achievements(int $limit = 6): array
{
    $fallback = [
        ['title' => 'Juara 1 Hackathon UPI', 'organizer' => 'UPI', 'year' => 2024, 'category' => 'Programming', 'description' => 'Membangun solusi keamanan web untuk kompetisi internal kampus.'],
        ['title' => 'CTF Top 10 Nasional', 'organizer' => 'Komunitas Cyber Security', 'year' => 2024, 'category' => 'Cyber Security', 'description' => 'Masuk top 10 kompetisi CTF tingkat nasional kategori web exploitation.'],
        ['title' => 'Juara 3 Futsal Antar-Prodi', 'organizer' => 'UPI Cibiru', 'year' => 2023, 'category' => 'Sport', 'description' => 'Menjadi bagian dari tim futsal RPL pada turnamen antar prodi.'],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $stmt = $pdo->prepare(
        'SELECT title, organizer, year, category, description, certificate_image
         FROM achievements
         WHERE is_published = 1
         ORDER BY year DESC, created_at DESC
         LIMIT :limit'
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();

    return $rows ?: $fallback;
}

function homepage_social_links(): array
{
    $profile = homepage_profile();
    $fallback = [
        ['platform' => 'GitHub', 'label' => '@raihanwijayaputra', 'url' => $profile['github_url'] ?? '#'],
        ['platform' => 'Instagram', 'label' => '@ehan9.0', 'url' => $profile['instagram_url'] ?? '#'],
        ['platform' => 'LinkedIn', 'label' => 'Raihan Wijayaputra', 'url' => $profile['linkedin_url'] ?? '#'],
        ['platform' => 'Email', 'label' => $profile['email'] ?? 'Email', 'url' => 'mailto:' . ($profile['email'] ?? '')],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $rows = $pdo->query(
        'SELECT platform, label, url
         FROM social_links
         WHERE is_active = 1
         ORDER BY sort_order ASC, id ASC'
    )->fetchAll();

    return $rows ?: $fallback;
}

function homepage_music_tracks(): array
{
    $fallback = [
        ['name' => 'Holiday', 'artist' => 'Green Day', 'album' => 'American Idiot', 'duration' => '3:52'],
        ['name' => 'Blitzkrieg Bop', 'artist' => 'Ramones', 'album' => 'Ramones', 'duration' => '2:14'],
        ['name' => 'Basket Case', 'artist' => 'Green Day', 'album' => 'Dookie', 'duration' => '3:01'],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $rows = $pdo->query(
        'SELECT name, artist, album, duration, external_url
         FROM music_tracks
         WHERE is_active = 1
         ORDER BY sort_order ASC, id ASC'
    )->fetchAll();

    return $rows ?: $fallback;
}

function homepage_terminal_lines(): array
{
    $fallback = [
        ['line_type' => 'command', 'content' => 'whoami'],
        ['line_type' => 'output', 'content' => 'raihan wijayaputra - software engineer & security enthusiast'],
        ['line_type' => 'blank', 'content' => null],
        ['line_type' => 'command', 'content' => 'cat skills.txt'],
        ['line_type' => 'output', 'content' => 'PHP / MySQL / HTML / CSS / JS / Linux / Git'],
        ['line_type' => 'success', 'content' => 'open to opportunities - based in Bandung/Garut'],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    $rows = $pdo->query(
        'SELECT line_type, content
         FROM terminal_lines
         WHERE is_active = 1
         ORDER BY sort_order ASC, id ASC'
    )->fetchAll();

    return $rows ?: $fallback;
}

function homepage_hero_stats(): array
{
    $profile = homepage_profile();
    $stats = [
        'projects' => count(homepage_projects()),
        'achievements' => count(homepage_achievements()),
        'years_coding' => (int) ($profile['years_coding'] ?? 3),
    ];

    $pdo = db();
    if (!$pdo) {
        return $stats;
    }

    $stats['projects'] = (int) $pdo->query('SELECT COUNT(*) FROM projects WHERE is_published = 1')->fetchColumn();
    $stats['achievements'] = (int) $pdo->query('SELECT COUNT(*) FROM achievements WHERE is_published = 1')->fetchColumn();
    return $stats;
}

function education_year_label(array $item): string
{
    if (!empty($item['is_current'])) {
        return trim((string) ($item['start_year'] ?? '')) . ' - PRESENT';
    }

    if (!empty($item['start_year']) && !empty($item['end_year'])) {
        return $item['start_year'] . ' - ' . $item['end_year'];
    }

    return 'Completed';
}

function project_by_slug(string $slug): ?array
{
    $pdo = db();
    if (!$pdo) {
        foreach (homepage_projects(20) as $project) {
            if (($project['slug'] ?? '') === $slug) {
                return $project;
            }
        }
        return null;
    }

    $stmt = $pdo->prepare(
        'SELECT *
         FROM projects
         WHERE slug = :slug AND is_published = 1
         LIMIT 1'
    );
    $stmt->execute(['slug' => $slug]);
    $project = $stmt->fetch();

    return $project ?: null;
}
