<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

$activeMenu = 'profile';
$adminTitle = 'Profile';
$errors = [];

try {
    $pdo = db_required();
    $profile = $pdo->query('SELECT * FROM profile ORDER BY id ASC LIMIT 1')->fetch();
    if (!$profile) {
        $pdo->exec("INSERT INTO profile (full_name) VALUES ('Raihan Wijayaputra')");
        $profile = $pdo->query('SELECT * FROM profile ORDER BY id ASC LIMIT 1')->fetch();
    }

    $typing = homepage_setting('typing_phrases', 'Software Engineering Student @ UPI|Cyber Security Enthusiast');

    if (is_post()) {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $errors[] = 'Token form tidak valid.';
        }

        $input = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'tagline' => trim((string) ($_POST['tagline'] ?? '')),
            'eyebrow' => trim((string) ($_POST['eyebrow'] ?? '')),
            'about' => trim((string) ($_POST['about'] ?? '')),
            'about_extra' => trim((string) ($_POST['about_extra'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'github_url' => trim((string) ($_POST['github_url'] ?? '')),
            'linkedin_url' => trim((string) ($_POST['linkedin_url'] ?? '')),
            'instagram_url' => trim((string) ($_POST['instagram_url'] ?? '')),
            'location' => trim((string) ($_POST['location'] ?? '')),
            'availability_status' => trim((string) ($_POST['availability_status'] ?? '')),
            'years_coding' => (int) ($_POST['years_coding'] ?? 0),
            'typing_phrases' => trim((string) ($_POST['typing_phrases'] ?? '')),
        ];

        if ($input['full_name'] === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if ($input['email'] !== '' && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email tidak valid.';
        }
        foreach (['github_url', 'linkedin_url', 'instagram_url'] as $urlField) {
            if ($input[$urlField] !== '' && !filter_var($input[$urlField], FILTER_VALIDATE_URL)) {
                $errors[] = $urlField . ' harus URL valid.';
            }
        }
        if ($input['years_coding'] < 0 || $input['years_coding'] > 99) {
            $errors[] = 'Years coding tidak valid.';
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                'UPDATE profile
                 SET full_name = :full_name, tagline = :tagline, eyebrow = :eyebrow,
                     about = :about, about_extra = :about_extra, email = :email,
                     github_url = :github_url, linkedin_url = :linkedin_url,
                     instagram_url = :instagram_url, location = :location,
                     availability_status = :availability_status, years_coding = :years_coding
                 WHERE id = :id'
            );
            $stmt->execute([
                'full_name' => $input['full_name'],
                'tagline' => $input['tagline'],
                'eyebrow' => $input['eyebrow'],
                'about' => $input['about'],
                'about_extra' => $input['about_extra'],
                'email' => $input['email'],
                'github_url' => $input['github_url'],
                'linkedin_url' => $input['linkedin_url'],
                'instagram_url' => $input['instagram_url'],
                'location' => $input['location'],
                'availability_status' => $input['availability_status'],
                'years_coding' => $input['years_coding'],
                'id' => $profile['id'],
            ]);

            $stmt = $pdo->prepare(
                'INSERT INTO site_settings (setting_key, setting_value)
                 VALUES ("typing_phrases", :value)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
            );
            $stmt->execute(['value' => $input['typing_phrases']]);

            activity_log(admin_id(), 'update_profile', 'Mengubah profil website.');
            set_flash('success', 'Profile berhasil disimpan.');
            redirect_to('admin/profile/index.php');
        }

        $profile = array_merge($profile, $input);
        $typing = $input['typing_phrases'];
    }
} catch (Throwable $exception) {
    $errors[] = $exception->getMessage();
    $profile = homepage_profile();
    $typing = implode('|', homepage_typing_phrases());
}

require APP_PATH . '/includes/admin-head.php';
?>
<div class="admin-shell">
  <?php require APP_PATH . '/includes/admin-sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="admin-eyebrow">// Profile</div>
        <h1 class="admin-title">HERO & ABOUT</h1>
      </div>
    </div>

    <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>

    <form class="panel" method="post">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="form-row"><label for="full_name">Full Name</label><input class="form-control" id="full_name" name="full_name" value="<?= e($profile['full_name'] ?? '') ?>"></div>
        <div class="form-row"><label for="tagline">Tagline</label><input class="form-control" id="tagline" name="tagline" value="<?= e($profile['tagline'] ?? '') ?>"></div>
        <div class="form-row full"><label for="eyebrow">Hero Eyebrow</label><input class="form-control" id="eyebrow" name="eyebrow" value="<?= e($profile['eyebrow'] ?? '') ?>"></div>
        <div class="form-row full"><label for="about">About</label><textarea class="form-control" id="about" name="about"><?= e($profile['about'] ?? '') ?></textarea></div>
        <div class="form-row full"><label for="about_extra">About Extra</label><textarea class="form-control" id="about_extra" name="about_extra"><?= e($profile['about_extra'] ?? '') ?></textarea></div>
        <div class="form-row"><label for="email">Email</label><input class="form-control" id="email" name="email" value="<?= e($profile['email'] ?? '') ?>"></div>
        <div class="form-row"><label for="location">Location</label><input class="form-control" id="location" name="location" value="<?= e($profile['location'] ?? '') ?>"></div>
        <div class="form-row"><label for="github_url">GitHub URL</label><input class="form-control" id="github_url" name="github_url" value="<?= e($profile['github_url'] ?? '') ?>"></div>
        <div class="form-row"><label for="linkedin_url">LinkedIn URL</label><input class="form-control" id="linkedin_url" name="linkedin_url" value="<?= e($profile['linkedin_url'] ?? '') ?>"></div>
        <div class="form-row"><label for="instagram_url">Instagram URL</label><input class="form-control" id="instagram_url" name="instagram_url" value="<?= e($profile['instagram_url'] ?? '') ?>"></div>
        <div class="form-row"><label for="availability_status">Availability</label><input class="form-control" id="availability_status" name="availability_status" value="<?= e($profile['availability_status'] ?? '') ?>"></div>
        <div class="form-row"><label for="years_coding">Years Coding</label><input class="form-control" type="number" id="years_coding" name="years_coding" value="<?= e($profile['years_coding'] ?? 0) ?>"></div>
        <div class="form-row full">
          <label for="typing_phrases">Typing Phrases</label>
          <textarea class="form-control" id="typing_phrases" name="typing_phrases"><?= e($typing) ?></textarea>
          <div class="form-help">Pisahkan phrase dengan tanda |</div>
        </div>
      </div>
      <div style="margin-top:22px"><button class="btn btn-primary" type="submit">Save Profile</button></div>
    </form>
  </main>
</div>
<?php require APP_PATH . '/includes/admin-footer.php'; ?>
