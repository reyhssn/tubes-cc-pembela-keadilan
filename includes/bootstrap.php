<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';

try {
    session_set_save_handler(new DbSessionHandler(db()), true);
    session_name('TUBESSESSID');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
} catch (Throwable $e) {
    error_log('Bootstrap gagal: ' . $e->getMessage());
    http_response_code(503);
    render_error_page(
        'Database Server tidak dapat dihubungi. Periksa config.php dan koneksi jaringan.'
    );
    exit;
}
