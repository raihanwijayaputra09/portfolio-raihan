<?php
declare(strict_types=1);

function contact_rate_limited(): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM contact_messages
         WHERE ip_address = :ip
           AND created_at >= (NOW() - INTERVAL 10 MINUTE)'
    );
    $stmt->execute(['ip' => current_ip()]);

    return (int) $stmt->fetchColumn() >= 3;
}

function validate_contact_input(array $input): array
{
    $errors = [];
    $name = trim((string) ($input['name'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $subject = trim((string) ($input['subject'] ?? ''));
    $message = trim((string) ($input['message'] ?? ''));

    if (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Nama harus 2 sampai 100 karakter.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = 'Email tidak valid.';
    }

    if ($subject === '' || strlen($subject) > 180) {
        $errors[] = 'Subjek wajib diisi dan maksimal 180 karakter.';
    }

    if (strlen($message) < 10 || strlen($message) > 2000) {
        $errors[] = 'Pesan harus 10 sampai 2000 karakter.';
    }

    return $errors;
}

function save_contact_message(array $input): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, subject, message, ip_address, user_agent)
         VALUES (:name, :email, :subject, :message, :ip_address, :user_agent)'
    );

    return $stmt->execute([
        'name' => trim((string) $input['name']),
        'email' => trim((string) $input['email']),
        'subject' => trim((string) $input['subject']),
        'message' => trim((string) $input['message']),
        'ip_address' => current_ip(),
        'user_agent' => current_user_agent(),
    ]);
}
