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
    $existingRow = $row;
    $uploadedFileFields = [];
    $filesToDelete = [];

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token form tidak valid.';
    }

    $input = admin_extract_input($config, $_POST, $existingRow);

    if (!$errors) {
        foreach ($config['fields'] as $field) {
            if (($field['type'] ?? 'text') !== 'file') {
                continue;
            }

            $name = $field['name'];
            $current = (string) ($existingRow[$name] ?? '');

            if ($name === 'audio_file' && !empty($_POST['remove_audio'])) {
                $input[$name] = '';
                if ($current !== '') {
                    $filesToDelete[] = $current;
                }
            }

            $file = $_FILES[$name] ?? null;
            if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                try {
                    $uploaded = secure_upload($file, admin_music_upload_dir(), audio_upload_mimes(), audio_upload_max_bytes());
                    if ($uploaded !== null) {
                        if ($current !== '' && !in_array($current, $filesToDelete, true)) {
                            $filesToDelete[] = $current;
                        }
                        $input[$name] = $uploaded;
                        $uploadedFileFields[] = $uploaded;
                    }
                } catch (Throwable $exception) {
                    $errors[] = $field['label'] . ': ' . $exception->getMessage();
                }
            }
        }
    }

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
            foreach (array_unique($filesToDelete) as $oldFile) {
                delete_uploaded_file($oldFile, admin_music_upload_dir());
            }
            set_flash('success', $config['title'] . ' berhasil disimpan.');
            redirect_to(admin_module_url($module));
        } catch (Throwable $exception) {
            $errors[] = exception_message($exception);
        }
    }

    foreach ($uploadedFileFields as $uploadedFile) {
        delete_uploaded_file($uploadedFile, admin_music_upload_dir());
    }
    foreach ($config['fields'] as $field) {
        if (($field['type'] ?? 'text') === 'file') {
            $name = $field['name'];
            $input[$name] = (string) ($existingRow[$name] ?? '');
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

    <form class="panel" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-grid">
        <?php foreach ($config['fields'] as $field): ?>
          <?php
          $type = $field['type'] ?? 'text';
          $value = admin_value($row, $field);
          $isFull = in_array($type, ['textarea', 'file'], true);
          ?>
          <div class="form-row <?= $isFull ? 'full' : '' ?>">
            <label for="<?= e($field['name']) ?>"><?= e($field['label']) ?></label>

            <?php if ($type === 'textarea'): ?>
              <textarea class="form-control" id="<?= e($field['name']) ?>" name="<?= e($field['name']) ?>"><?= e($value) ?></textarea>
            <?php elseif ($type === 'file'): ?>
              <?php $currentFile = trim((string) $value); ?>
              <?php if ($currentFile !== '' && $module === 'music'): ?>
                <div class="current-file">
                  <div class="current-file-name">File saat ini: <strong><?= e($currentFile) ?></strong></div>
                  <audio class="audio-preview" controls preload="metadata" src="<?= e(asset_url('uploads/music/' . rawurlencode($currentFile))) ?>"></audio>
                  <?php if ($isEdit): ?>
                    <label class="checkbox-row">
                      <input type="checkbox" name="remove_audio" value="1">
                      <span>Hapus file audio saat ini</span>
                    </label>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
              <input class="form-control" type="file" id="<?= e($field['name']) ?>" name="<?= e($field['name']) ?>" accept="<?= e($field['accept'] ?? '') ?>">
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
