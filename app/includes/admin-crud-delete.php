<?php
require_admin();
require_once APP_PATH . '/services/admin-crud.php';

if (!is_post()) {
    redirect_to(admin_module_url($module));
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Token form tidak valid.');
    redirect_to(admin_module_url($module));
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'ID tidak valid.');
    redirect_to(admin_module_url($module));
}

try {
    admin_delete($module, $id);
    set_flash('success', 'Data berhasil dihapus.');
} catch (Throwable $exception) {
    set_flash('error', $exception->getMessage());
}

redirect_to(admin_module_url($module));
