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
        'experiences' => homepage_experiences(),
        'projects' => homepage_projects(),
        'achievements' => homepage_achievements(),
        'socialLinks' => homepage_social_links(),
        'musicTracks' => homepage_music_tracks(),
        'terminalLines' => homepage_terminal_lines(),
        'heroStats' => homepage_hero_stats(),
        'musicSectionTitle' => homepage_setting('music_section_title', "MUSIC\nIS NOT\nDEAD") ?? "MUSIC\nIS NOT\nDEAD",
        'dbReady' => db() instanceof PDO,
    ];
}

function homepage_profile(): array
{
    $fallback = [
        'full_name' => 'Raihan Wijayaputra',
        'tagline' => 'Mahasiswa Rekayasa Perangkat Lunak | Aspiring Fullstack Web Developer',
        'eyebrow' => '> /home/raihan — Aspiring Fullstack Web Developer',
        'about' => 'Mahasiswa Program Studi Rekayasa Perangkat Lunak di Universitas Pendidikan Indonesia dengan minat kuat pada pengembangan fullstack web application. Sudah membangun aplikasi web fullstack dengan PHP native dan MySQL, serta berpengalaman men-deploy dan melakukan hosting ke server dengan lingkungan Linux.',
        'about_extra' => 'Menguasai dasar C++, Python, HTML, CSS, JavaScript, PHP, dan MySQL, serta memahami dasar Git/GitHub dan UI/UX. Berpengalaman sebagai Ketua Smunbay Informatics Technology 19 selama dua periode (± 50 anggota) dan terbiasa melakukan presentasi, sehingga dapat berkontribusi pada pekerjaan teknis maupun penyusunan materi presentasi.',
        'email' => 'raihanwijayaputra9.0@gmail.com',
        'phone' => '081368507416',
        'github_url' => 'https://github.com/ehandev',
        'linkedin_url' => 'https://www.linkedin.com/in/raihanwijayaputra',
        'instagram_url' => '',
        'location' => 'Garut, Jawa Barat',
        'availability_status' => 'OPEN_TO_OPPORTUNITIES',
        'years_coding' => 3,
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $row = $pdo->query('SELECT * FROM profile ORDER BY id ASC LIMIT 1')->fetch();
        if (!$row) {
            return $fallback;
        }

        return array_merge($fallback, array_filter($row, static fn($value): bool => $value !== null));
    } catch (Throwable $exception) {
        error_log('homepage_profile failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_setting(string $key, ?string $default = null): ?string
{
    $pdo = db();
    if (!$pdo) {
        return $default;
    }

    try {
        $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = :key LIMIT 1');
        $stmt->execute(['key' => $key]);
        $value = $stmt->fetchColumn();
        return $value === false ? $default : (string) $value;
    } catch (Throwable $exception) {
        error_log('homepage_setting failed: ' . $exception->getMessage());
        return $default;
    }
}

function homepage_typing_phrases(): array
{
    $default = 'Mahasiswa Rekayasa Perangkat Lunak @ UPI|Aspiring Fullstack Web Developer|PHP Native + MySQL|Linux & Web Deployment|Gitaris & Pencipta Lagu';
    $value = homepage_setting('typing_phrases', $default);
    $phrases = array_values(array_filter(array_map('trim', explode('|', (string) $value)), static fn(string $item): bool => $item !== ''));

    return $phrases ?: array_map('trim', explode('|', $default));
}

function homepage_skills(): array
{
    $fallback = homepage_fallback_skills();

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $rows = $pdo->query(
            'SELECT name, category, level, icon, proficiency
             FROM skills
             ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
        return $rows;
    } catch (Throwable $exception) {
        try {
            $rows = $pdo->query(
                'SELECT name, category, level, icon
                 FROM skills
                 ORDER BY sort_order ASC, id ASC'
            )->fetchAll();
            foreach ($rows as &$row) {
                $row['proficiency'] = '';
            }
            unset($row);
            return $rows;
        } catch (Throwable $fallbackException) {
            error_log('homepage_skills failed: ' . $fallbackException->getMessage());
            return $fallback;
        }
    }
}

function homepage_fallback_skills(): array
{
    $technical = [
        ['HTML', 'Frontend', 'Dasar'],
        ['CSS', 'Frontend', 'Dasar'],
        ['JavaScript', 'Frontend', 'Dasar'],
        ['C++', 'Programming', 'Dasar'],
        ['Python', 'Programming', 'Dasar'],
        ['PHP (Native)', 'Backend', 'Dasar'],
        ['MySQL / SQL', 'Database', 'Dasar'],
        ['Web Fullstack (PHP + MySQL)', 'Fullstack', ''],
        ['Deployment & Hosting Web', 'Deployment', ''],
        ['Linux', 'Tools', 'Pengoperasian dasar'],
        ['Git & GitHub', 'Tools', 'Dasar'],
        ['UI/UX', 'Design', 'Dasar'],
        ['Microsoft Office', 'Tools', ''],
    ];

    $personal = [
        'Public Speaking & Presentasi',
        'Leadership',
        'Teamwork',
        'Communication',
        'Problem Solving',
        'Adaptability',
        'Curiosity & Continuous Learning',
        'Responsibility',
    ];

    $languages = [
        ['Bahasa Indonesia', 'Mahir'],
        ['Bahasa Sunda', 'Mahir'],
        ['Bahasa Inggris', 'Pemula–Menengah'],
    ];

    $skills = [];
    $order = 1;
    foreach ($technical as [$name, $category, $proficiency]) {
        $skills[] = [
            'name' => $name,
            'category' => $category,
            'level' => 50,
            'icon' => '',
            'proficiency' => $proficiency,
            'is_highlighted' => 1,
            'sort_order' => $order++,
        ];
    }
    foreach ($personal as $name) {
        $skills[] = [
            'name' => $name,
            'category' => 'Personal',
            'level' => 50,
            'icon' => '',
            'proficiency' => '',
            'is_highlighted' => 0,
            'sort_order' => $order++,
        ];
    }
    foreach ($languages as [$name, $proficiency]) {
        $skills[] = [
            'name' => $name,
            'category' => 'Language',
            'level' => 50,
            'icon' => '',
            'proficiency' => $proficiency,
            'is_highlighted' => 0,
            'sort_order' => $order++,
        ];
    }

    return $skills;
}

function homepage_hobbies(): array
{
    $fallback = [
        [
            'title' => 'Fullstack Web Development',
            'description' => 'Membangun aplikasi web dari tampilan front-end, logika server PHP, hingga database MySQL.',
            'icon' => '</>',
            'accent' => 'acid',
        ],
        [
            'title' => 'Music & Guitar',
            'description' => 'Pernah tergabung dalam grup musik sebagai gitaris dan menciptakan dua lagu saat SMA.',
            'icon' => 'GTR',
            'accent' => 'punk',
        ],
        [
            'title' => 'Public Speaking',
            'description' => 'Terbiasa melakukan presentasi dan menyusun materi presentasi untuk kebutuhan teknis maupun non-teknis.',
            'icon' => 'PRS',
            'accent' => 'cyan',
        ],
        [
            'title' => 'Career Goal',
            'description' => 'Memperdalam fullstack web development, mengikuti kompetisi, memperoleh pengalaman project nyata/freelance, serta membangun karier profesional sebagai Software Engineer.',
            'icon' => 'GOAL',
            'accent' => 'acid',
        ],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $rows = $pdo->query(
            'SELECT title, description, icon, accent
             FROM hobbies
             WHERE is_active = 1
             ORDER BY sort_order ASC, id ASC
             LIMIT 6'
        )->fetchAll();
        return $rows;
    } catch (Throwable $exception) {
        error_log('homepage_hobbies failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_education(): array
{
    $fallback = [
        [
            'institution_name' => 'Universitas Pendidikan Indonesia',
            'level' => 'S1',
            'major' => 'Rekayasa Perangkat Lunak',
            'start_year' => 2026,
            'end_year' => null,
            'is_current' => 1,
            'description' => 'Mahasiswa Program Studi Rekayasa Perangkat Lunak dengan minat kuat pada pengembangan fullstack web application.',
        ],
        [
            'institution_name' => 'SMAN 19 Garut',
            'level' => 'SMA',
            'major' => '',
            'start_year' => 2023,
            'end_year' => 2026,
            'is_current' => 0,
            'description' => 'Pendidikan menengah.',
        ],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $rows = $pdo->query(
            'SELECT institution_name, level, major, start_year, end_year, is_current, description
             FROM education
             WHERE is_published = 1
             ORDER BY sort_order ASC, start_year DESC'
        )->fetchAll();
        return $rows;
    } catch (Throwable $exception) {
        error_log('homepage_education failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_experiences(): array
{
    $fallback = [
        [
            'title' => 'Ketua — Smunbay Informatics Technology 19',
            'organization' => 'SMAN 19 Garut',
            'period' => '2023/2024 – 2024/2025',
            'category' => 'Organisasi',
            'description' => "Memimpin dan mengoordinasikan kegiatan ekstrakurikuler di bidang teknologi informasi.\nMengelola dan berkoordinasi dengan sekitar 50 anggota.\nMengembangkan kemampuan kepemimpinan, komunikasi, kerja sama tim, dan tanggung jawab.\nMendorong anggota mengembangkan kemampuan di bidang teknologi informasi.",
        ],
        [
            'title' => 'Fullstack Web Development',
            'organization' => 'Pengalaman Teknis',
            'period' => 'Pengembangan Aplikasi Web',
            'category' => 'Teknis',
            'description' => 'Membuat aplikasi berbasis web dari sisi tampilan (front-end), logika server (PHP), hingga database (MySQL).',
        ],
        [
            'title' => 'Deployment & Hosting',
            'organization' => 'Pengalaman Teknis',
            'period' => 'Server & Hosting',
            'category' => 'Teknis',
            'description' => 'Mengoperasikan dan meng-hosting web fullstack (PHP + MySQL) ke server.',
        ],
        [
            'title' => 'Linux',
            'organization' => 'Pengalaman Teknis',
            'period' => 'Pengembangan & Pengelolaan Server',
            'category' => 'Teknis',
            'description' => 'Mampu mengoperasikan Linux untuk kebutuhan pengembangan dan pengelolaan server.',
        ],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $rows = $pdo->query(
            'SELECT title, organization, period, category, description
             FROM experiences
             WHERE is_published = 1
             ORDER BY sort_order ASC, id ASC
             LIMIT 12'
        )->fetchAll();
        return $rows;
    } catch (Throwable $exception) {
        error_log('homepage_experiences failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_projects(int $limit = 6): array
{
    $fallback = [
        [
            'title' => 'Web Portfolio Fullstack CRUD',
            'slug' => 'web-portfolio-fullstack-crud',
            'description' => "Membangun website portfolio fullstack dengan fitur CRUD (Create, Read, Update, Delete) menggunakan PHP native dan MySQL.\nMerancang dan mengelola database MySQL untuk menyimpan serta menampilkan data pada aplikasi.\nMen-deploy dan melakukan hosting aplikasi ke server hingga dapat diakses secara online.",
            'tech_stack' => 'PHP Native, MySQL, CRUD, Linux, Deployment & Hosting',
            'demo_url' => 'https://hnzproject.net',
            'github_url' => '',
            'category' => 'web',
            'status' => 'completed',
            'updated_at' => null,
        ],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $stmt = $pdo->prepare(
            'SELECT id, title, slug, description, tech_stack, demo_url, github_url, category, status, updated_at
             FROM projects
             WHERE is_published = 1
             ORDER BY is_featured DESC, created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $exception) {
        error_log('homepage_projects failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_achievements(int $limit = 6): array
{
    $fallback = [
        [
            'title' => 'Olimpiade Sains Nasional — Informatika/Komputer',
            'organizer' => 'OSN',
            'year' => null,
            'category' => 'Programming',
            'description' => 'Peserta Olimpiade Sains Nasional bidang Informatika/Komputer.',
            'certificate_image' => null,
        ],
        [
            'title' => 'Bebras Challenge Indonesia',
            'organizer' => 'Bebras Indonesia',
            'year' => null,
            'category' => 'Akademik',
            'description' => 'Peserta Bebras Challenge Indonesia — pengembangan berpikir komputasional dan pemecahan masalah.',
            'certificate_image' => null,
        ],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $stmt = $pdo->prepare(
            'SELECT title, organizer, year, category, description, certificate_image
             FROM achievements
             WHERE is_published = 1
             ORDER BY year DESC, created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $exception) {
        error_log('homepage_achievements failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_social_links(): array
{
    $profile = homepage_profile();
    $email = (string) ($profile['email'] ?? 'raihanwijayaputra9.0@gmail.com');
    $phone = preg_replace('/\D+/', '', (string) ($profile['phone'] ?? '081368507416')) ?: '081368507416';
    $waNumber = str_starts_with($phone, '0') ? '62' . substr($phone, 1) : $phone;
    $phoneLabel = preg_replace('/^(\d{4})(\d{4})(\d+)$/', '$1-$2-$3', $phone) ?: $phone;

    $fallback = [
        ['platform' => 'GitHub', 'label' => '@ehandev', 'url' => $profile['github_url'] ?? 'https://github.com/ehandev'],
        ['platform' => 'LinkedIn', 'label' => 'Raihan Wijayaputra', 'url' => $profile['linkedin_url'] ?? 'https://www.linkedin.com/in/raihanwijayaputra'],
        ['platform' => 'Email', 'label' => $email, 'url' => 'mailto:' . $email],
        ['platform' => 'WhatsApp', 'label' => $phoneLabel, 'url' => 'https://wa.me/' . $waNumber],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $rows = $pdo->query(
            'SELECT platform, label, url
             FROM social_links
             WHERE is_active = 1
             ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
        return $rows;
    } catch (Throwable $exception) {
        error_log('homepage_social_links failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_music_tracks(): array
{
    $fallback = [
        ['name' => 'Holiday', 'artist' => 'Green Day', 'album' => 'American Idiot', 'duration' => '3:52', 'external_url' => null],
        ['name' => 'Blitzkrieg Bop', 'artist' => 'Ramones', 'album' => 'Ramones', 'duration' => '2:14', 'external_url' => null],
        ['name' => 'Anarchy in the U.K.', 'artist' => 'Sex Pistols', 'album' => 'Never Mind the Bollocks', 'duration' => '3:32', 'external_url' => null],
        ['name' => 'Should I Stay or Should I Go', 'artist' => 'The Clash', 'album' => 'Combat Rock', 'duration' => '3:07', 'external_url' => null],
        ['name' => 'Basket Case', 'artist' => 'Green Day', 'album' => 'Dookie', 'duration' => '3:01', 'external_url' => null],
    ];
    foreach ($fallback as &$fallbackTrack) {
        $fallbackTrack['audio_file'] = null;
        $fallbackTrack['audio_url'] = '';
    }
    unset($fallbackTrack);

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        try {
            $rows = $pdo->query(
                'SELECT name, artist, album, duration, external_url, audio_file
                 FROM music_tracks
                 WHERE is_active = 1
                 ORDER BY sort_order ASC, id ASC'
            )->fetchAll();
        } catch (Throwable $exception) {
            // Database lama yang belum menjalankan database/migration_music_audio.sql.
            $rows = $pdo->query(
                'SELECT name, artist, album, duration, external_url, NULL AS audio_file
                 FROM music_tracks
                 WHERE is_active = 1
                 ORDER BY sort_order ASC, id ASC'
            )->fetchAll();
        }

        foreach ($rows as &$row) {
            $file = basename(trim((string) ($row['audio_file'] ?? '')));
            $row['audio_file'] = $file !== '' ? $file : null;
            $row['audio_url'] = $file !== '' ? app_url('assets/uploads/music/' . rawurlencode($file)) : '';
        }
        unset($row);

        return $rows;
    } catch (Throwable $exception) {
        error_log('homepage_music_tracks failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_terminal_lines(): array
{
    $fallback = [
        ['line_type' => 'command', 'content' => 'whoami'],
        ['line_type' => 'output', 'content' => 'raihan wijayaputra — mahasiswa RPL UPI | aspiring fullstack web developer'],
        ['line_type' => 'blank', 'content' => null],
        ['line_type' => 'command', 'content' => 'cat skills.txt'],
        ['line_type' => 'output', 'content' => 'PHP Native · MySQL · HTML · CSS · JS · C++ · Python'],
        ['line_type' => 'output', 'content' => 'Linux · Git & GitHub · UI/UX · Deployment & Hosting'],
        ['line_type' => 'blank', 'content' => null],
        ['line_type' => 'command', 'content' => 'cat org.txt'],
        ['line_type' => 'output', 'content' => 'Ketua Smunbay Informatics Technology 19 (2023/2024 – 2024/2025)'],
        ['line_type' => 'output', 'content' => '±50 anggota · Public Speaking · Presentasi'],
        ['line_type' => 'blank', 'content' => null],
        ['line_type' => 'command', 'content' => 'cat minat.txt'],
        ['line_type' => 'output', 'content' => 'Fullstack Web · Technology · Music · Presentation Design'],
        ['line_type' => 'blank', 'content' => null],
        ['line_type' => 'command', 'content' => 'echo $STATUS'],
        ['line_type' => 'success', 'content' => 'open to opportunities · Garut, Jawa Barat'],
    ];

    $pdo = db();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $rows = $pdo->query(
            'SELECT line_type, content
             FROM terminal_lines
             WHERE is_active = 1
             ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
        return $rows;
    } catch (Throwable $exception) {
        error_log('homepage_terminal_lines failed: ' . $exception->getMessage());
        return $fallback;
    }
}

function homepage_hero_stats(): array
{
    $profile = homepage_profile();
    $stats = [
        'projects' => count(homepage_projects()),
        'activities' => count(homepage_achievements()),
        'achievements' => count(homepage_achievements()),
        'members' => max(0, (int) (homepage_setting('organization_members', '50') ?? 50)),
        'years_coding' => (int) ($profile['years_coding'] ?? 3),
    ];

    $pdo = db();
    if (!$pdo) {
        return $stats;
    }

    try {
        $stats['projects'] = (int) $pdo->query('SELECT COUNT(*) FROM projects WHERE is_published = 1')->fetchColumn();
    } catch (Throwable $exception) {
        error_log('homepage_hero_stats projects failed: ' . $exception->getMessage());
    }

    try {
        $stats['activities'] = (int) $pdo->query('SELECT COUNT(*) FROM achievements WHERE is_published = 1')->fetchColumn();
        $stats['achievements'] = $stats['activities'];
    } catch (Throwable $exception) {
        error_log('homepage_hero_stats activities failed: ' . $exception->getMessage());
    }

    return $stats;
}

function education_year_label(array $item): string
{
    $start = trim((string) ($item['start_year'] ?? ''));
    $end = trim((string) ($item['end_year'] ?? ''));

    if (!empty($item['is_current'])) {
        return ($start !== '' ? $start : 'Sekarang') . ' – Sekarang';
    }

    if ($start !== '' && $end !== '') {
        return $start . ' – ' . $end;
    }

    if ($start !== '') {
        return $start;
    }

    return 'Selesai';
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

    try {
        $stmt = $pdo->prepare(
            'SELECT *
             FROM projects
             WHERE slug = :slug AND is_published = 1
             LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $project = $stmt->fetch();

        return $project ?: null;
    } catch (Throwable $exception) {
        error_log('project_by_slug failed: ' . $exception->getMessage());
        foreach (homepage_projects(20) as $project) {
            if (($project['slug'] ?? '') === $slug) {
                return $project;
            }
        }
        return null;
    }
}
