<?php
declare(strict_types=1);

function audio_allowed_mimes(): array
{
    return [
        'audio/mpeg',
        'audio/mp3',
        'audio/mp4',
        'audio/x-m4a',
        'audio/m4a',
        'audio/aac',
        'audio/x-aac',
        'audio/ogg',
        'application/ogg',
        'audio/opus',
        'audio/wav',
        'audio/x-wav',
        'audio/wave',
        'audio/vnd.wave',
        'audio/webm',
        'audio/flac',
        'audio/x-flac',
    ];
}

function audio_max_upload_bytes(): int
{
    return 20 * 1024 * 1024;
}

function secure_upload(array $file, string $targetDir, array $allowedMime, int $maxBytes): ?string
{
    $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($uploadError === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('Ukuran file melebihi batas upload server. Periksa upload_max_filesize dan post_max_size di php.ini.');
    }

    if ($uploadError !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal (kode ' . $uploadError . '). Silakan coba lagi.');
    }

    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0) {
        throw new RuntimeException('File kosong atau tidak valid.');
    }

    if ($size > $maxBytes) {
        throw new RuntimeException('Ukuran file terlalu besar. Maksimal ' . format_bytes_label($maxBytes) . '.');
    }

    $tmp = (string) ($file['tmp_name'] ?? '');
    if (!is_uploaded_file($tmp)) {
        throw new RuntimeException('File upload tidak valid.');
    }

    $blocked = ['php', 'phtml', 'phar', 'html', 'htm', 'js', 'svg', 'exe', 'sh', 'bat', 'cmd'];
    $original = strtolower((string) ($file['name'] ?? 'file'));
    $extension = pathinfo($original, PATHINFO_EXTENSION);
    if (in_array($extension, $blocked, true)) {
        throw new RuntimeException('Tipe file tidak diizinkan.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($tmp);
    if (!in_array($mime, $allowedMime, true)) {
        throw new RuntimeException('Tipe file tidak diizinkan (terdeteksi: ' . ($mime !== '' ? $mime : 'tidak diketahui') . ').');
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
        'audio/aac' => 'aac',
        'audio/x-aac' => 'aac',
        'audio/ogg' => 'ogg',
        'application/ogg' => 'ogg',
        'audio/opus' => 'ogg',
        'audio/wav' => 'wav',
        'audio/x-wav' => 'wav',
        'audio/wave' => 'wav',
        'audio/vnd.wave' => 'wav',
        'audio/webm' => 'webm',
        'audio/flac' => 'flac',
        'audio/x-flac' => 'flac',
    ];
    $safeExtension = $extensionMap[$mime] ?? preg_replace('/[^a-z0-9]/', '', strtolower($extension));
    if ($safeExtension === '') {
        throw new RuntimeException('Ekstensi file tidak dapat ditentukan.');
    }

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

function format_bytes_label(int $bytes): string
{
    if ($bytes >= 1024 * 1024) {
        $megabytes = $bytes / (1024 * 1024);
        return rtrim(rtrim(number_format($megabytes, 1, '.', ''), '0'), '.') . ' MB';
    }

    if ($bytes >= 1024) {
        return (int) round($bytes / 1024) . ' KB';
    }

    return $bytes . ' B';
}

function delete_uploaded_file(?string $filename, string $targetDir): void
{
    $name = basename(trim((string) $filename));
    if ($name === '' || $name === '.' || $name === '..') {
        return;
    }

    $path = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $name;
    if (is_file($path)) {
        @unlink($path);
    }
}
