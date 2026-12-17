<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'app');
define('STORAGE_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');
define('UPLOADS_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads');

require_once APP_PATH . '/helpers/functions.php';

load_env_file(BASE_PATH . '/.env');
if (!env_value('APP_NAME')) {
    load_env_file(BASE_PATH . '/.env.example');
}

date_default_timezone_set((string) env_value('APP_TIMEZONE', 'Asia/Jakarta'));
configure_error_handling();
start_secure_session();
send_security_headers();

require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helpers/auth.php';
require_once APP_PATH . '/services/homepage.php';
require_once APP_PATH . '/services/contact.php';
require_once APP_PATH . '/services/upload.php';
