<?php
declare(strict_types=1);

function admin_user(): ?array
{
    return $_SESSION['admin_user'] ?? null;
}

function admin_id(): ?int
{
    $admin = admin_user();
    return $admin ? (int) $admin['id'] : null;
}

function is_admin_logged_in(): bool
{
    return admin_user() !== null;
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect_to('admin/login.php');
    }

    $last = (int) ($_SESSION['admin_last_activity'] ?? time());
    if (time() - $last > 1800) {
        logout_admin(false);
        set_flash('error', 'Session berakhir. Silakan login ulang.');
        redirect_to('admin/login.php');
    }

    $_SESSION['admin_last_activity'] = time();
}

function login_rate_limited(string $email): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM login_attempts
         WHERE success = 0
           AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)
           AND (email = :email OR ip_address = :ip)'
    );
    $stmt->execute([
        'email' => $email,
        'ip' => current_ip(),
    ]);

    return (int) $stmt->fetchColumn() >= 5;
}

function record_login_attempt(string $email, bool $success): void
{
    $pdo = db();
    if (!$pdo) {
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO login_attempts (email, ip_address, success)
         VALUES (:email, :ip_address, :success)'
    );
    $stmt->execute([
        'email' => $email,
        'ip_address' => current_ip(),
        'success' => $success ? 1 : 0,
    ]);
}

function activity_log(?int $adminId, string $action, string $description = ''): void
{
    $pdo = db();
    if (!$pdo) {
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO activity_logs (admin_id, action, description, ip_address, user_agent)
         VALUES (:admin_id, :action, :description, :ip_address, :user_agent)'
    );
    $stmt->execute([
        'admin_id' => $adminId,
        'action' => $action,
        'description' => $description,
        'ip_address' => current_ip(),
        'user_agent' => current_user_agent(),
    ]);
}

function attempt_admin_login(string $email, string $password, ?string &$error = null): bool
{
    $email = strtolower(trim($email));
    $error = 'Username atau password salah.';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        record_login_attempt($email, false);
        return false;
    }

    if (login_rate_limited($email)) {
        $error = 'Terlalu banyak percobaan login. Coba lagi beberapa menit lagi.';
        return false;
    }

    $pdo = db();
    if (!$pdo) {
        $error = 'Database belum siap. Import schema dan seed terlebih dahulu.';
        return false;
    }

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        record_login_attempt($email, false);
        activity_log(null, 'login_failed', 'Login gagal untuk email ' . $email);
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_user'] = [
        'id' => (int) $admin['id'],
        'name' => $admin['name'],
        'email' => $admin['email'],
        'role' => $admin['role'],
    ];
    $_SESSION['admin_last_activity'] = time();

    $pdo->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = :id')
        ->execute(['id' => $admin['id']]);

    $pdo->prepare('DELETE FROM login_attempts WHERE success = 0 AND (email = :email OR ip_address = :ip)')
        ->execute(['email' => $email, 'ip' => current_ip()]);

    record_login_attempt($email, true);
    activity_log((int) $admin['id'], 'login_success', 'Admin login berhasil.');
    clear_old();
    return true;
}

function logout_admin(bool $redirect = true): void
{
    $id = admin_id();
    if ($id) {
        activity_log($id, 'logout', 'Admin logout.');
    }

    unset($_SESSION['admin_user'], $_SESSION['admin_last_activity']);
    session_regenerate_id(true);

    if ($redirect) {
        set_flash('success', 'Logout berhasil.');
        redirect_to('admin/login.php');
    }
}
