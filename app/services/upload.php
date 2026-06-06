<?php
declare(strict_types=1);

function secure_upload(array $file, string $targetDir, array $allowedMime, int $maxBytes): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal.');
    }

    if (($file['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('Ukuran file terlalu besar.');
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
