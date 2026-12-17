<?php
declare(strict_types=1);

function audio_upload_mimes(): array
{
    return [
        'audio/mpeg',
        'audio/mp3',
        'audio/mp4',
        'audio/x-m4a',
        'audio/m4a',
        'audio/ogg',
        'audio/wav',
        'audio/x-wav',
        'audio/wave',
        'audio/webm',
        'audio/aac',
        'audio/flac',
        'audio/x-flac',
        'application/ogg',
        'video/mp4',
        'video/webm',
    ];
}

function audio_upload_max_bytes(): int
{
    return 15 * 1024 * 1024;
}

function secure_upload(array $file, string $targetDir, array $allowedMime, int $maxBytes): ?string
{
    $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('Ukuran file melebihi batas upload PHP. Periksa upload_max_filesize dan post_max_size.');
    }

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal.');
    }

    if ((int) ($file['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('Ukuran file terlalu besar. Maksimal ' . (int) round($maxBytes / 1048576) . ' MB.');
    }

    $tmp = (string) ($file['tmp_name'] ?? '');
    if (!is_uploaded_file($tmp)) {
        throw new RuntimeException('File upload tidak valid.');
    }

    $blocked = ['php', 'phtml', 'phar', 'html', 'js', 'svg', 'exe', 'sh', 'bat', 'cmd'];
    $original = strtolower((string) ($file['name'] ?? 'file'));
    $extension = pathinfo($original, PATHINFO_EXTENSION);
    if (in_array($extension, $blocked, true)) {
        throw new RuntimeException('Tipe file tidak diizinkan.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    if (!in_array($mime, $allowedMime, true)) {
        throw new RuntimeException('MIME type tidak diizinkan.');
    }

    $extensionMap = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
        'audio/mpeg' => 'mp3',
        'audio/mp3' => 'mp3',
        'audio/mp4' => 'm4a',
        'audio/x-m4a' => 'm4a',
        'audio/m4a' => 'm4a',
        'audio/ogg' => 'ogg',
        'audio/wav' => 'wav',
        'audio/x-wav' => 'wav',
        'audio/wave' => 'wav',
        'audio/webm' => 'webm',
        'audio/aac' => 'aac',
        'audio/flac' => 'flac',
        'audio/x-flac' => 'flac',
        'application/ogg' => 'ogg',
        'video/mp4' => 'm4a',
        'video/webm' => 'webm',
    ];
    $safeExtension = $extensionMap[$mime] ?? $extension;
    $filename = bin2hex(random_bytes(16)) . '.' . $safeExtension;

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        throw new RuntimeException('Folder upload tidak bisa dibuat.');
    }

    $target = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($tmp, $target)) {
        throw new RuntimeException('File upload tidak bisa disimpan.');
    }

    return $filename;
}

function delete_uploaded_file(string $filename, string $targetDir): void
{
    $filename = basename(trim($filename));
    if ($filename === '' || $filename === '.' || $filename === '..') {
        return;
    }

    $path = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}
