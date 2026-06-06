<?php
require_once __DIR__ . '/app/bootstrap.php';

if (!is_post()) {
    redirect_to('index.php#contact');
}

$input = [
    'name' => $_POST['name'] ?? '',
    'email' => $_POST['email'] ?? '',
    'subject' => $_POST['subject'] ?? '',
    'message' => $_POST['message'] ?? '',
];

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Token form tidak valid. Muat ulang halaman dan coba lagi.');
    keep_old($input);
    redirect_to('index.php#contact');
}

if (!empty($_POST['website'] ?? '')) {
    set_flash('success', 'Pesan berhasil dikirim.');
    redirect_to('index.php#contact');
}

if (contact_rate_limited()) {
    set_flash('error', 'Terlalu banyak pesan dari IP ini. Coba lagi beberapa menit lagi.');
    keep_old($input);
    redirect_to('index.php#contact');
}

$errors = validate_contact_input($input);
if ($errors) {
    set_flash('error', implode(' ', $errors));
    keep_old($input);
    redirect_to('index.php#contact');
}

if (!save_contact_message($input)) {
    set_flash('error', 'Database belum siap, pesan belum bisa disimpan.');
    keep_old($input);
    redirect_to('index.php#contact');
}

clear_old();
set_flash('success', 'Pesan berhasil dikirim. Terima kasih sudah menghubungi Raihan.');
redirect_to('index.php#contact');
