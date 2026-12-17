<?php
require_admin();
require_once APP_PATH . '/services/admin-crud.php';

$config = admin_module($module);
$activeMenu = $module;
$isEdit = ($mode ?? 'create') === 'edit';
$id = (int) ($_GET['id'] ?? 0);
$row = [];
$errors = [];

if ($isEdit) {
    if ($id <= 0) {
        set_flash('error', 'ID tidak valid.');
        redirect_to(admin_module_url($module));
    }

    try {
        $row = admin_find($module, $id);
    } catch (Throwable $exception) {
        set_flash('error', exception_message($exception));
        redirect_to(admin_module_url($module));
    }

    if (!$row) {
        set_flash('error', 'Data tidak ditemukan.');
        redirect_to(admin_module_url($module));
    }
}

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token form tidak valid.';
    }

    $input = admin_extract_input($config, $_POST);
    if (!$errors) {
        try {
            $errors = array_merge($errors, admin_validate_input($module, $input, $isEdit ? $id : null));
        } catch (Throwable $exception) {
            $errors[] = exception_message($exception);
        }
    }

    if (!$errors) {
        try {
            admin_save($module, $input, $isEdit ? $id : null);
            set_flash('success', $config['title'] . ' berhasil disimpan.');
            redirect_to(admin_module_url($module));
        } catch (Throwable $exception) {
            $errors[] = exception_message($exception);
        }
    }

    $row = $input;
}

$adminTitle = ($isEdit ? 'Edit ' : 'Create ') . $config['title'];
require APP_PATH . '/includes/admin-head.php';
?>
<div class="admin-shell">
  <?php require APP_PATH . '/includes/admin-sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="admin-eyebrow">// <?= $isEdit ? 'Edit' : 'Create' ?></div>
        <h1 class="admin-title"><?= e($config['title']) ?></h1>
      </div>
      <div class="admin-actions">
        <a class="btn" href="<?= e(app_url(admin_module_url($module))) ?>">Back</a>
      </div>
    </div>

    <?php foreach ($errors as $error): ?>
      <div class="alert error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form class="panel" method="post">
      <?= csrf_field() ?>
      <div class="form-grid">
        <?php foreach ($config['fields'] as $field): ?>
          <?php
          $type = $field['type'] ?? 'text';
          $value = admin_value($row, $field);
          $isFull = in_array($type, ['textarea'], true);
          ?>
          <div class="form-row <?= $isFull ? 'full' : '' ?>">
            <label for="<?= e($field['name']) ?>"><?= e($field['label']) ?></label>

            <?php if ($type === 'textarea'): ?>
              <textarea class="form-control" id="<?= e($field['name']) ?>" name="<?= e($field['name']) ?>"><?= e($value) ?></textarea>
            <?php elseif ($type === 'select'): ?>
              <select class="form-control" id="<?= e($field['name']) ?>" name="<?= e($field['name']) ?>">
                <option value="">- pilih -</option>
                <?php foreach (($field['options'] ?? []) as $optionValue => $optionLabel): ?>
                  <option value="<?= e($optionValue) ?>" <?= selected($value, $optionValue) ?>><?= e($optionLabel) ?></option>
                <?php endforeach; ?>
              </select>
            <?php elseif ($type === 'checkbox'): ?>
              <label class="checkbox-row">
                <input type="checkbox" id="<?= e($field['name']) ?>" name="<?= e($field['name']) ?>" value="1" <?= checked($value) ?>>
                <span>Aktif</span>
              </label>
            <?php else: ?>
              <input class="form-control" type="<?= $type === 'number' ? 'number' : 'text' ?>" id="<?= e($field['name']) ?>" name="<?= e($field['name']) ?>" value="<?= e($value) ?>">
            <?php endif; ?>

            <?php if (!empty($field['help'])): ?>
              <div class="form-help"><?= e($field['help']) ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <div style="margin-top:22px;display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn" href="<?= e(app_url(admin_module_url($module))) ?>">Cancel</a>
      </div>
    </form>
  </main>
</div>
<?php require APP_PATH . '/includes/admin-footer.php'; ?>
