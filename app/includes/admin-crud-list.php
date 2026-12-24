<?php
require_admin();
require_once APP_PATH . '/services/admin-crud.php';

$config = admin_module($module);
$activeMenu = $module;
$adminTitle = $config['title'];
$rows = [];
$dbError = null;
$musicColumnWarning = false;

try {
    $rows = admin_rows($module);
    $musicColumnWarning = $module === 'music' && !admin_music_audio_column_ready();
} catch (Throwable $exception) {
    $dbError = exception_message($exception);
}

require APP_PATH . '/includes/admin-head.php';

$booleanColumns = ['is_published', 'is_current', 'is_highlighted', 'is_active'];
?>
<div class="admin-shell">
  <?php require APP_PATH . '/includes/admin-sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="admin-eyebrow">// Manage Content</div>
        <h1 class="admin-title"><?= e($config['title']) ?></h1>
      </div>
      <div class="admin-actions">
        <a class="btn btn-primary" href="<?= e(app_url(admin_module_url($module, 'create.php'))) ?>">Create</a>
      </div>
    </div>

    <?php if ($musicColumnWarning): ?>
      <div class="alert error">Kolom <strong>music_tracks.audio_file</strong> belum ada di database. Jalankan <strong>database/migration_music_audio.sql</strong> agar upload &amp; pemutaran musik aktif.</div>
    <?php endif; ?>
    <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
    <?php if ($dbError): ?><div class="alert error"><?= e($dbError) ?></div><?php endif; ?>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <?php foreach ($config['list'] as $column): ?>
              <th><?= e(str_replace('_', ' ', $column)) ?></th>
            <?php endforeach; ?>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="<?= e((string) (count($config['list']) + 2)) ?>">Belum ada data.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= e($row['id']) ?></td>
              <?php foreach ($config['list'] as $column): ?>
                <?php $value = $row[$column] ?? ''; ?>
                <td>
                  <?php if (in_array($column, $booleanColumns, true)): ?>
                    <?= !empty($value) ? 'Yes' : 'No' ?>
                  <?php elseif (in_array($column, ['audio_file'], true)): ?>
                    <?= trim((string) $value) !== '' ? 'Uploaded' : '-' ?>
                  <?php elseif (in_array($column, ['title', 'name', 'institution_name', 'platform'], true)): ?>
                    <strong><?= e($value) ?></strong>
                  <?php else: ?>
                    <?= e((string) $value) ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
              <td>
                <div class="table-actions">
                  <a class="btn" href="<?= e(app_url(admin_module_url($module, 'edit.php') . '?id=' . (int) $row['id'])) ?>">Edit</a>
                  <form action="<?= e(app_url(admin_module_url($module, 'delete.php'))) ?>" method="post" onsubmit="return confirm('Hapus data ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                    <button class="btn btn-danger" type="submit">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php require APP_PATH . '/includes/admin-footer.php'; ?>
