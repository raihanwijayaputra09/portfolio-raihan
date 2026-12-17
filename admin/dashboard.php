<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_admin();
require_once APP_PATH . '/services/admin-crud.php';

$activeMenu = 'dashboard';
$adminTitle = 'Dashboard';
$dbError = null;
$counts = [];
$logs = [];

try {
    $counts = admin_dashboard_counts();
    $pdo = db_required();
    $logs = $pdo->query(
        'SELECT action, description, created_at
         FROM activity_logs
         ORDER BY created_at DESC
         LIMIT 8'
    )->fetchAll();
} catch (Throwable $exception) {
    $dbError = exception_message($exception);
}

require APP_PATH . '/includes/admin-head.php';
?>
<div class="admin-shell">
  <?php require APP_PATH . '/includes/admin-sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="admin-eyebrow">// Admin</div>
        <h1 class="admin-title">DASHBOARD</h1>
      </div>
      <div class="admin-actions">
        <a class="btn" href="<?= e(app_url('index.php')) ?>" target="_blank" rel="noopener">View Site</a>
      </div>
    </div>

    <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
    <?php if ($dbError): ?><div class="alert error"><?= e($dbError) ?></div><?php endif; ?>

    <div class="grid-stats">
      <?php foreach (['projects' => 'Projects', 'experiences' => 'Experience', 'achievements' => 'Activities', 'education' => 'Education', 'skills' => 'Skills', 'messages' => 'Messages', 'hobbies' => 'Hobbies'] as $key => $label): ?>
        <div class="stat-card">
          <div class="stat-num"><?= e((string) ($counts[$key] ?? 0)) ?></div>
          <div class="stat-label"><?= e($label) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <section class="panel">
      <div class="admin-eyebrow">// Recent Activity</div>
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Action</th>
              <th>Description</th>
              <th>Time</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$logs): ?>
              <tr><td colspan="3">Belum ada aktivitas.</td></tr>
            <?php endif; ?>
            <?php foreach ($logs as $log): ?>
              <tr>
                <td><strong><?= e($log['action']) ?></strong></td>
                <td><?= e($log['description']) ?></td>
                <td><?= e($log['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
<?php require APP_PATH . '/includes/admin-footer.php'; ?>
