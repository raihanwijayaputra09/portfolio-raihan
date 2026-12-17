<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

$activeMenu = 'messages';
$adminTitle = 'Messages';
$errors = [];

try {
    $pdo = db_required();

    if (is_post()) {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $errors[] = 'Token form tidak valid.';
        } else {
            $id = (int) ($_POST['id'] ?? 0);
            $action = (string) ($_POST['action'] ?? '');

            if ($id <= 0) {
                $errors[] = 'ID pesan tidak valid.';
            } elseif ($action === 'read') {
                $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id')->execute(['id' => $id]);
                activity_log(admin_id(), 'read_message', 'Menandai pesan ID ' . $id . ' sebagai dibaca.');
                set_flash('success', 'Pesan ditandai sudah dibaca.');
                redirect_to('admin/messages/index.php');
            } elseif ($action === 'delete') {
                $pdo->prepare('DELETE FROM contact_messages WHERE id = :id')->execute(['id' => $id]);
                activity_log(admin_id(), 'delete_message', 'Menghapus pesan ID ' . $id);
                set_flash('success', 'Pesan berhasil dihapus.');
                redirect_to('admin/messages/index.php');
            } else {
                $errors[] = 'Aksi tidak dikenal.';
            }
        }
    }

    $messages = $pdo->query(
        'SELECT *
         FROM contact_messages
         ORDER BY is_read ASC, created_at DESC'
    )->fetchAll();
} catch (Throwable $exception) {
    $errors[] = exception_message($exception);
    $messages = [];
}

require APP_PATH . '/includes/admin-head.php';
?>
<div class="admin-shell">
  <?php require APP_PATH . '/includes/admin-sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="admin-eyebrow">// Inbox</div>
        <h1 class="admin-title">MESSAGES</h1>
      </div>
    </div>

    <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Status</th>
            <th>Sender</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Meta</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$messages): ?><tr><td colspan="6">Belum ada pesan.</td></tr><?php endif; ?>
          <?php foreach ($messages as $msg): ?>
            <tr>
              <td><?= !empty($msg['is_read']) ? 'Read' : 'New' ?></td>
              <td><strong><?= e($msg['name']) ?></strong><br><?= e($msg['email']) ?></td>
              <td><?= e($msg['subject']) ?></td>
              <td class="message-body"><?= e($msg['message']) ?></td>
              <td><?= e($msg['ip_address']) ?><br><?= e($msg['created_at']) ?></td>
              <td>
                <div class="table-actions">
                  <?php if (empty($msg['is_read'])): ?>
                    <form method="post">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= e($msg['id']) ?>">
                      <input type="hidden" name="action" value="read">
                      <button class="btn" type="submit">Read</button>
                    </form>
                  <?php endif; ?>
                  <form method="post" onsubmit="return confirm('Hapus pesan ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= e($msg['id']) ?>">
                    <input type="hidden" name="action" value="delete">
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
