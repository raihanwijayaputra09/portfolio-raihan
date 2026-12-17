<?php
$activeMenu = $activeMenu ?? '';
$admin = admin_user();
$menuItems = [
    'dashboard' => ['Dashboard', 'admin/dashboard.php'],
    'profile' => ['Profile', 'admin/profile/index.php'],
    'projects' => ['Projects', 'admin/projects/index.php'],
    'experiences' => ['Experience', 'admin/experiences/index.php'],
    'education' => ['Education', 'admin/education/index.php'],
    'achievements' => ['Activities', 'admin/achievements/index.php'],
    'skills' => ['Skills', 'admin/skills/index.php'],
    'hobbies' => ['Hobbies', 'admin/hobbies/index.php'],
    'social-links' => ['Social Links', 'admin/social-links/index.php'],
    'music' => ['Music', 'admin/music/index.php'],
    'terminal' => ['Terminal', 'admin/terminal/index.php'],
    'messages' => ['Messages', 'admin/messages/index.php'],
];
?>
<aside class="admin-sidebar">
  <a class="admin-logo" href="<?= e(app_url('admin/dashboard.php')) ?>">RW<span style="color:var(--punk)">.</span></a>
  <div class="admin-user">
    <?= e($admin['name'] ?? 'Admin') ?><br>
    <?= e($admin['email'] ?? '') ?>
  </div>
  <nav class="admin-menu">
    <?php foreach ($menuItems as $key => [$label, $path]): ?>
      <a class="<?= $activeMenu === $key ? 'active' : '' ?>" href="<?= e(app_url($path)) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
    <a href="<?= e(app_url('index.php')) ?>" target="_blank" rel="noopener">View Site</a>
    <a href="<?= e(app_url('admin/logout.php')) ?>">Logout</a>
  </nav>
</aside>
