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

$existingRow = $row;

$hasFileFields = false;
foreach ($config['fields'] as $field) {
    if (($field['type'] ?? 'text') === 'file') {
        $hasFileFields = true;
        break;
    }
}

if (is_post()) {
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        set_flash('error', 'Ukuran file melebihi batas upload server (post_max_size). Perkecil file atau naikkan batas upload PHP.');
        redirect_to(admin_module_url($module, $isEdit ? 'edit.php?id=' . $id : 'create.php'));
    }

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token form tidak valid.';
    }

    $input = admin_extract_input($config, $_POST, $existingRow);
    if (!$errors) {
        try {
            $errors = array_merge($errors, admin_validate_input($module, $input, $isEdit ? $id : null));
        } catch (Throwable $exception) {
            $errors[] = exception_message($exception);
        }
    }

    $uploadedFiles = [];
    $filesToDelete = [];

    if (!$errors) {
        foreach ($config['fields'] as $field) {
            if (($field['type'] ?? 'text') !== 'file') {
                continue;
            }

            $name = $field['name'];
            $uploadDirRel = trim((string) ($field['upload_dir'] ?? 'assets/uploads'), '/');
            $uploadDirAbs = BASE_PATH . '/' . $uploadDirRel;
            $existingFile = trim((string) ($existingRow[$name] ?? ''));
            $removeExisting = $isEdit && !empty($_POST['remove_' . $name]);
            $file = $_FILES[$name] ?? null;
            $hasNewUpload = is_array($file) && (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);

            if ($removeExisting && !$hasNewUpload) {
                $input[$name] = null;
                if ($existingFile !== '') {
                    $filesToDelete[$uploadDirAbs . '|' . $existingFile] = [$existingFile, $uploadDirAbs];
                }
            }

            if ($hasNewUpload) {
                try {
                    $stored = secure_upload(
                        $file,
                        $uploadDirAbs,
                        (array) ($field['allowed_mimes'] ?? []),
                        (int) ($field['max_bytes'] ?? audio_max_upload_bytes())
                    );

                    if ($stored !== null) {
                        $input[$name] = $stored;
                        $uploadedFiles[$uploadDirAbs . '|' . $stored] = [$stored, $uploadDirAbs];
                        if ($existingFile !== '' && $existingFile !== $stored) {
                            $filesToDelete[$uploadDirAbs . '|' . $existingFile] = [$existingFile, $uploadDirAbs];
                        }
                    }
                } catch (Throwable $exception) {
                    $errors[] = $field['label'] . ': ' . exception_message($exception);
                }
            }
        }

        if ($errors) {
            foreach ($uploadedFiles as [$file, $dir]) {
                delete_uploaded_file($file, $dir);
            }
            $uploadedFiles = [];
            foreach ($config['fields'] as $field) {
                if (($field['type'] ?? 'text') === 'file') {
                    $input[$field['name']] = $existingRow[$field['name']] ?? null;
                }
            }
        }
    }

    if (!$errors) {
        try {
            admin_save($module, $input, $isEdit ? $id : null);
            foreach ($filesToDelete as [$file, $dir]) {
                delete_uploaded_file($file, $dir);
            }
            set_flash('success', $config['title'] . ' berhasil disimpan.');
            redirect_to(admin_module_url($module));
        } catch (Throwable $exception) {
            foreach ($uploadedFiles as [$file, $dir]) {
                delete_uploaded_file($file, $dir);
            }
            foreach ($config['fields'] as $field) {
                if (($field['type'] ?? 'text') === 'file') {
                    $input[$field['name']] = $existingRow[$field['name']] ?? null;
                }
            }
            $errors[] = exception_message($exception);
        }
    }

    $row = $input;
}

$adminTitle = ($isEdit ? 'Edit ' : 'Create ') . $config['title'];
$musicColumnWarning = $module === 'music' && !admin_music_audio_column_ready();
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

    <?php if ($musicColumnWarning): ?>
      <div class="alert error">Kolom <strong>music_tracks.audio_file</strong> belum ada di database. Jalankan <strong>database/migration_music_audio.sql</strong> agar upload &amp; pemutaran musik aktif.</div>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
      <div class="alert error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form class="panel" method="post"<?= $hasFileFields ? ' enctype="multipart/form-data"' : '' ?>>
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
            <?php elseif ($type === 'file'): ?>
              <?php
              $currentFile = trim((string) $value);
              $uploadDirRel = trim((string) ($field['upload_dir'] ?? 'assets/uploads'), '/');
              $currentFileUrl = $currentFile !== '' ? app_url($uploadDirRel . '/' . rawurlencode(basename($currentFile))) : '';
              ?>
              <?php if ($currentFile !== '' && ($field['preview'] ?? '') === 'audio'): ?>
                <audio class="audio-preview" controls preload="metadata" src="<?= e($currentFileUrl) ?>"></audio>
              <?php endif; ?>
              <input class="form-control" type="file" id="<?= e($field['name']) ?>" name="<?= e($field['name']) ?>"<?= !empty($field['accept']) ? ' accept="' . e($field['accept']) . '"' : '' ?>>
              <?php if ($currentFile !== ''): ?>
                <div class="file-current">
                  <span><strong>File saat ini:</strong> <?= e(basename($currentFile)) ?></span>
                  <label class="checkbox-row">
                    <input type="checkbox" name="remove_<?= e($field['name']) ?>" value="1">
                    <span>Hapus file saat ini</span>
                  </label>
                </div>
              <?php endif; ?>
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
<?php if ($module === 'music'): ?>
<script>
(function () {
  var fileInput = document.getElementById("audio_file");
  var durationInput = document.getElementById("duration");
  if (!fileInput || !durationInput) return;

  fileInput.addEventListener("change", function () {
    var file = fileInput.files && fileInput.files[0];
    if (!file) return;

    var preview = document.createElement("audio");
    var objectUrl = URL.createObjectURL(file);
    preview.preload = "metadata";
    preview.addEventListener("loadedmetadata", function () {
      URL.revokeObjectURL(objectUrl);
      if (!isFinite(preview.duration) || preview.duration <= 0) return;
      var total = Math.round(preview.duration);
      var minutes = Math.floor(total / 60);
      var seconds = String(total % 60).padStart(2, "0");
      durationInput.value = minutes + ":" + seconds;
    });
    preview.addEventListener("error", function () {
      URL.revokeObjectURL(objectUrl);
    });
    preview.src = objectUrl;
  });
})();
</script>
<?php endif; ?>
<?php require APP_PATH . '/includes/admin-footer.php'; ?>
