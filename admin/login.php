<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (is_admin_logged_in()) {
    redirect_to('admin/dashboard.php');
}

$errors = [];
if (is_post()) {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token form tidak valid.';
    } else {
        $error = null;
        if (attempt_admin_login($email, $password, $error)) {
            redirect_to('admin/dashboard.php');
        }
        $errors[] = $error ?? 'Username atau password salah.';
    }
}

$adminTitle = 'Login Admin';
require APP_PATH . '/includes/admin-head.php';
?>
<main class="auth-page">
  <section class="auth-card">
    <div class="auth-logo">RW<span style="color:var(--punk)">.</span></div>
    <h1 class="auth-title">ADMIN LOGIN</h1>
    <p class="auth-sub">
      Masuk untuk mengelola project, prestasi, pendidikan, skill, kontak, dan konten homepage.
    </p>

    <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>

    <form method="post" novalidate>
      <?= csrf_field() ?>
      <div class="form-row">
        <label for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" autocomplete="username" required>
      </div>
      <div class="form-row">
        <label for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
      </div>
      <div style="margin-top:22px;display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn btn-primary" type="submit">Login</button>
        <a class="btn" href="<?= e(app_url('index.php')) ?>">Back Site</a>
      </div>
    </form>
   
  </section>
</main>
<?php require APP_PATH . '/includes/admin-footer.php'; ?>
