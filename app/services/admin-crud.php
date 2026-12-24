<?php
declare(strict_types=1);

function admin_modules(): array
{
    return [
        'projects' => [
            'title' => 'Projects',
            'table' => 'projects',
            'path' => 'admin/projects',
            'order' => 'created_at DESC',
            'list' => ['title', 'category', 'status', 'is_published', 'created_at'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'max' => 150],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => false, 'max' => 180, 'slug_from' => 'title'],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'required' => true],
                ['name' => 'tech_stack', 'label' => 'Tech Stack', 'type' => 'text', 'max' => 255, 'help' => 'Pisahkan dengan koma. Contoh: PHP, MySQL, JS'],
                ['name' => 'demo_url', 'label' => 'Demo URL', 'type' => 'url', 'max' => 255],
                ['name' => 'github_url', 'label' => 'GitHub URL', 'type' => 'url', 'max' => 255],
                ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'required' => true, 'options' => ['web' => 'Web', 'security' => 'Security', 'tools' => 'Tools', 'iot' => 'IoT', 'music' => 'Music']],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['planning' => 'Planning', 'development' => 'Development', 'completed' => 'Completed', 'archived' => 'Archived']],
                ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'achievements' => [
            'title' => 'Activities',
            'table' => 'achievements',
            'path' => 'admin/achievements',
            'order' => 'year DESC, created_at DESC',
            'list' => ['title', 'organizer', 'year', 'category', 'is_published'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'max' => 150],
                ['name' => 'organizer', 'label' => 'Organizer', 'type' => 'text', 'max' => 150],
                ['name' => 'year', 'label' => 'Year', 'type' => 'number', 'min' => 1990, 'max' => 2100],
                ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => ['Akademik' => 'Akademik', 'Programming' => 'Programming', 'Organization' => 'Organization', 'Music' => 'Music', 'Competition' => 'Competition']],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'certificate_image', 'label' => 'Certificate Path', 'type' => 'text', 'max' => 255],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'education' => [
            'title' => 'Education',
            'table' => 'education',
            'path' => 'admin/education',
            'order' => 'sort_order ASC, start_year DESC',
            'list' => ['institution_name', 'level', 'major', 'is_current', 'sort_order'],
            'fields' => [
                ['name' => 'institution_name', 'label' => 'Institution Name', 'type' => 'text', 'required' => true, 'max' => 150],
                ['name' => 'level', 'label' => 'Level', 'type' => 'text', 'required' => true, 'max' => 100],
                ['name' => 'major', 'label' => 'Major', 'type' => 'text', 'max' => 150],
                ['name' => 'start_year', 'label' => 'Start Year', 'type' => 'number', 'min' => 1990, 'max' => 2100],
                ['name' => 'end_year', 'label' => 'End Year', 'type' => 'number', 'min' => 1990, 'max' => 2100],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0],
                ['name' => 'is_current', 'label' => 'Current', 'type' => 'checkbox'],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'experiences' => [
            'title' => 'Experience',
            'table' => 'experiences',
            'path' => 'admin/experiences',
            'order' => 'sort_order ASC, id ASC',
            'list' => ['title', 'organization', 'period', 'category', 'is_published'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'max' => 160],
                ['name' => 'organization', 'label' => 'Organization / Context', 'type' => 'text', 'max' => 150],
                ['name' => 'period', 'label' => 'Period / Label', 'type' => 'text', 'max' => 100, 'help' => 'Contoh: 2023/2024 – 2024/2025'],
                ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'required' => true, 'options' => ['Organisasi' => 'Organisasi', 'Teknis' => 'Teknis', 'Kompetisi' => 'Kompetisi', 'Lainnya' => 'Lainnya']],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'help' => 'Satu baris akan ditampilkan sebagai satu poin bullet.'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'skills' => [
            'title' => 'Skills',
            'table' => 'skills',
            'path' => 'admin/skills',
            'order' => 'sort_order ASC, id ASC',
            'list' => ['name', 'category', 'proficiency', 'sort_order', 'is_highlighted'],
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true, 'max' => 100],
                ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'required' => true, 'options' => ['Frontend' => 'Frontend', 'Backend' => 'Backend', 'Database' => 'Database', 'Programming' => 'Programming', 'Fullstack' => 'Fullstack', 'Deployment' => 'Deployment', 'Design' => 'Design', 'Tools' => 'Tools', 'Personal' => 'Personal', 'Language' => 'Language', 'Soft Skill' => 'Soft Skill']],
                ['name' => 'level', 'label' => 'Level (0-100)', 'type' => 'number', 'min' => 0, 'max' => 100, 'default' => 50],
                ['name' => 'proficiency', 'label' => 'Proficiency Label', 'type' => 'text', 'max' => 60, 'help' => 'Contoh: Dasar, Mahir, Pemula–Menengah, atau kosongkan.'],
                ['name' => 'icon', 'label' => 'Icon Key', 'type' => 'text', 'max' => 100],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0],
                ['name' => 'is_highlighted', 'label' => 'Highlight', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'hobbies' => [
            'title' => 'Hobbies',
            'table' => 'hobbies',
            'path' => 'admin/hobbies',
            'order' => 'sort_order ASC, id ASC',
            'list' => ['title', 'accent', 'sort_order', 'is_active', 'created_at'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true, 'max' => 100],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'required' => true],
                ['name' => 'icon', 'label' => 'Icon Text', 'type' => 'text', 'max' => 50],
                ['name' => 'accent', 'label' => 'Accent', 'type' => 'select', 'options' => ['acid' => 'Acid', 'punk' => 'Punk', 'cyan' => 'Cyan']],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'social-links' => [
            'title' => 'Social Links',
            'table' => 'social_links',
            'path' => 'admin/social-links',
            'order' => 'sort_order ASC, id ASC',
            'list' => ['platform', 'label', 'url', 'sort_order', 'is_active'],
            'fields' => [
                ['name' => 'platform', 'label' => 'Platform', 'type' => 'select', 'required' => true, 'options' => ['GitHub' => 'GitHub', 'LinkedIn' => 'LinkedIn', 'Email' => 'Email', 'WhatsApp' => 'WhatsApp', 'Website' => 'Website']],
                ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true, 'max' => 100],
                ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'required' => true, 'max' => 255, 'help' => 'Gunakan URL lengkap (https://...) atau mailto:email untuk platform Email.'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'music' => [
            'title' => 'Music Playlist',
            'table' => 'music_tracks',
            'path' => 'admin/music',
            'order' => 'sort_order ASC, id ASC',
            'list' => ['name', 'artist', 'duration', 'audio_file', 'sort_order', 'is_active'],
            'fields' => [
                ['name' => 'name', 'label' => 'Track Name', 'type' => 'text', 'required' => true, 'max' => 120],
                ['name' => 'artist', 'label' => 'Artist', 'type' => 'text', 'required' => true, 'max' => 120],
                ['name' => 'album', 'label' => 'Album', 'type' => 'text', 'max' => 120],
                ['name' => 'duration', 'label' => 'Duration', 'type' => 'text', 'max' => 10, 'help' => 'Format contoh: 3:52. Akan terisi otomatis saat memilih file audio.'],
                ['name' => 'external_url', 'label' => 'External URL', 'type' => 'url', 'max' => 255],
                ['name' => 'audio_file', 'label' => 'Audio File', 'type' => 'file', 'accept' => '.mp3,.m4a,.ogg,.wav,.webm,.flac,audio/*', 'upload_dir' => 'assets/uploads/music', 'preview' => 'audio', 'allowed_mimes' => audio_allowed_mimes(), 'max_bytes' => audio_max_upload_bytes(), 'help' => 'Upload file audio (MP3, M4A, OGG, WAV, WebM, FLAC) maksimal 20 MB. File ini akan diputar pengunjung di section Music homepage.'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'terminal' => [
            'title' => 'Terminal Lines',
            'table' => 'terminal_lines',
            'path' => 'admin/terminal',
            'order' => 'sort_order ASC, id ASC',
            'list' => ['line_type', 'content', 'sort_order', 'is_active', 'created_at'],
            'fields' => [
                ['name' => 'line_type', 'label' => 'Line Type', 'type' => 'select', 'required' => true, 'options' => ['command' => 'Command', 'output' => 'Output', 'success' => 'Success', 'blank' => 'Blank']],
                ['name' => 'content', 'label' => 'Content', 'type' => 'text', 'max' => 255],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
    ];
}

function admin_music_audio_column_ready(): bool
{
    $pdo = db();
    if (!$pdo) {
        return true;
    }

    try {
        $pdo->query('SELECT audio_file FROM music_tracks LIMIT 0');
        return true;
    } catch (Throwable $exception) {
        return false;
    }
}

function admin_module(string $module): array
{
    $modules = admin_modules();
    if (!isset($modules[$module])) {
        throw new InvalidArgumentException('Module admin tidak dikenal.');
    }

    return $modules[$module];
}

function admin_module_url(string $module, string $file = 'index.php'): string
{
    $config = admin_module($module);
    return $config['path'] . '/' . $file;
}

function admin_rows(string $module): array
{
    $config = admin_module($module);
    $pdo = db_required();
    $sql = 'SELECT * FROM `' . $config['table'] . '` ORDER BY ' . $config['order'];
    return $pdo->query($sql)->fetchAll();
}

function admin_find(string $module, int $id): ?array
{
    $config = admin_module($module);
    $pdo = db_required();
    $stmt = $pdo->prepare('SELECT * FROM `' . $config['table'] . '` WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function admin_extract_input(array $config, array $source, array $existing = []): array
{
    $data = [];
    foreach ($config['fields'] as $field) {
        $name = $field['name'];
        $type = $field['type'] ?? 'text';
        if ($type === 'checkbox') {
            $data[$name] = isset($source[$name]) ? 1 : 0;
            continue;
        }
        if ($type === 'file') {
            $data[$name] = $existing[$name] ?? null;
            continue;
        }

        $data[$name] = trim((string) ($source[$name] ?? ''));
    }

    foreach ($config['fields'] as $field) {
        if (!empty($field['slug_from']) && empty($data[$field['name']])) {
            $data[$field['name']] = slugify($data[$field['slug_from']] ?? '');
        }
    }

    return $data;
}

function admin_validate_input(string $module, array $data, ?int $id = null): array
{
    $config = admin_module($module);
    $errors = [];

    foreach ($config['fields'] as $field) {
        $name = $field['name'];
        $value = $data[$name] ?? '';
        $type = $field['type'] ?? 'text';

        if ($type === 'file') {
            continue;
        }

        if (!empty($field['required']) && $type !== 'checkbox' && trim((string) $value) === '') {
            $errors[] = $field['label'] . ' wajib diisi.';
        }

        if (!empty($field['max']) && text_length((string) $value) > (int) $field['max']) {
            $errors[] = $field['label'] . ' maksimal ' . (int) $field['max'] . ' karakter.';
        }

        if ($type === 'url' && $value !== '' && $value !== '#') {
            if (!filter_var($value, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', (string) $value)) {
                $errors[] = $field['label'] . ' harus URL http(s) yang valid.';
            }
        }

        if ($type === 'number' && $value !== '') {
            if (!is_numeric($value)) {
                $errors[] = $field['label'] . ' harus angka.';
            } else {
                if (isset($field['min']) && (int) $value < (int) $field['min']) {
                    $errors[] = $field['label'] . ' minimal ' . (int) $field['min'] . '.';
                }
                if (isset($field['max']) && (int) $value > (int) $field['max']) {
                    $errors[] = $field['label'] . ' maksimal ' . (int) $field['max'] . '.';
                }
            }
        }

        if ($type === 'select' && $value !== '' && !array_key_exists((string) $value, $field['options'] ?? [])) {
            $errors[] = $field['label'] . ' tidak valid.';
        }
    }

    if ($module === 'projects') {
        if (!preg_match('/^[a-z0-9-]+$/', (string) ($data['slug'] ?? ''))) {
            $errors[] = 'Slug hanya boleh huruf kecil, angka, dan tanda hubung.';
        } elseif (!admin_slug_unique($config['table'], (string) $data['slug'], $id)) {
            $errors[] = 'Slug sudah dipakai.';
        }
    }

    if ($module === 'music' && !empty($data['duration']) && !preg_match('/^\d{1,2}:[0-5]\d$/', (string) $data['duration'])) {
        $errors[] = 'Duration harus memakai format m:ss.';
    }

    if ($module === 'social-links') {
        $url = (string) ($data['url'] ?? '');
        if (($data['platform'] ?? '') === 'Email') {
            if (!str_starts_with($url, 'mailto:') || !filter_var(substr($url, 7), FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'URL Email harus format mailto:alamat@email.com.';
            }
        } elseif ($url !== '' && (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url))) {
            $errors[] = 'URL harus berupa alamat http(s) yang valid.';
        }
    }

    if ($module === 'experiences' && ($data['category'] ?? '') === '') {
        $errors[] = 'Category wajib dipilih.';
    }

    return $errors;
}

function admin_slug_unique(string $table, string $slug, ?int $id): bool
{
    $pdo = db_required();
    $sql = 'SELECT COUNT(*) FROM `' . $table . '` WHERE slug = :slug';
    $params = ['slug' => $slug];
    if ($id !== null) {
        $sql .= ' AND id <> :id';
        $params['id'] = $id;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn() === 0;
}

function admin_save(string $module, array $data, ?int $id = null): int
{
    $config = admin_module($module);
    $pdo = db_required();
    $columns = array_map(static fn($field) => $field['name'], $config['fields']);

    foreach ($columns as $column) {
        if (array_key_exists($column, $data) && $data[$column] === '') {
            $data[$column] = null;
        }
    }

    $bindValue = static function (PDOStatement $statement, string $placeholder, $value): void {
        if ($value === null) {
            $statement->bindValue($placeholder, null, PDO::PARAM_NULL);
        } elseif (is_int($value)) {
            $statement->bindValue($placeholder, $value, PDO::PARAM_INT);
        } else {
            $statement->bindValue($placeholder, (string) $value, PDO::PARAM_STR);
        }
    };

    if ($id) {
        $sets = array_map(static fn($column) => "`{$column}` = :{$column}", $columns);
        $sql = 'UPDATE `' . $config['table'] . '` SET ' . implode(', ', $sets) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        foreach ($columns as $column) {
            $bindValue($stmt, ':' . $column, $data[$column] ?? null);
        }
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        activity_log(admin_id(), 'update_' . $module, 'Mengubah data ID ' . $id);
        return $id;
    }

    $names = array_map(static fn($column) => "`{$column}`", $columns);
    $placeholders = array_map(static fn($column) => ":{$column}", $columns);
    $sql = 'INSERT INTO `' . $config['table'] . '` (' . implode(', ', $names) . ') VALUES (' . implode(', ', $placeholders) . ')';
    $stmt = $pdo->prepare($sql);
    foreach ($columns as $column) {
        $bindValue($stmt, ':' . $column, $data[$column] ?? null);
    }
    $stmt->execute();
    $newId = (int) $pdo->lastInsertId();
    activity_log(admin_id(), 'create_' . $module, 'Membuat data ID ' . $newId);
    return $newId;
}

function admin_delete(string $module, int $id): void
{
    $config = admin_module($module);
    $pdo = db_required();
    $row = admin_find($module, $id);
    $stmt = $pdo->prepare('DELETE FROM `' . $config['table'] . '` WHERE id = :id');
    $stmt->execute(['id' => $id]);

    if ($row) {
        foreach ($config['fields'] as $field) {
            if (($field['type'] ?? 'text') !== 'file') {
                continue;
            }
            $column = $field['name'];
            if (!empty($row[$column])) {
                $uploadDir = BASE_PATH . '/' . trim((string) ($field['upload_dir'] ?? 'assets/uploads'), '/');
                delete_uploaded_file((string) $row[$column], $uploadDir);
            }
        }
    }

    activity_log(admin_id(), 'delete_' . $module, 'Menghapus data ID ' . $id);
}

function admin_value(array $row, array $field)
{
    if (array_key_exists($field['name'], $row)) {
        return $row[$field['name']];
    }

    return $field['default'] ?? '';
}

function admin_dashboard_counts(): array
{
    $pdo = db_required();
    $tables = [
        'projects' => 'projects',
        'achievements' => 'achievements',
        'education' => 'education',
        'experiences' => 'experiences',
        'skills' => 'skills',
        'messages' => 'contact_messages',
        'hobbies' => 'hobbies',
    ];

    $counts = [];
    foreach ($tables as $key => $table) {
        try {
            $counts[$key] = (int) $pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
        } catch (Throwable $exception) {
            error_log('admin_dashboard_counts ' . $table . ' failed: ' . $exception->getMessage());
            $counts[$key] = 0;
        }
    }

    return $counts;
}
