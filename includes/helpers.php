<?php
declare(strict_types=1);

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function server_hostname(): string
{
    return gethostname() ?: 'unknown';
}

/** "vm-web1" -> "Server 1", "vm-web2" -> "Server 2" (angka di akhir hostname). */
function server_label(): string
{
    if (preg_match('/(\d+)$/', server_hostname(), $m)) {
        return 'Server ' . $m[1];
    }
    return server_hostname();
}

function page_header(string $title): void
{
    $label = server_label();
    $cls   = preg_match('/(\d+)$/', server_hostname(), $m) ? 's' . $m[1] : 's0';
    $ip    = $_SERVER['SERVER_ADDR'] ?? '-';
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . '</title><style>';
    echo <<<'CSS'
body{font-family:Arial,sans-serif;max-width:760px;margin:30px auto;padding:0 16px}
.badge{display:inline-block;padding:10px 18px;border-radius:8px;color:#fff;
font-size:22px;font-weight:bold}
.s1{background:#1565c0}.s2{background:#2e7d32}.s0,.s3,.s4{background:#6a1b9a}
.info{color:#555;font-size:13px;margin:6px 0 22px}
table{border-collapse:collapse;width:100%;margin:10px 0 24px}
th,td{border:1px solid #bbb;padding:7px 10px;text-align:left}th{background:#eee}
input{padding:8px;width:100%;box-sizing:border-box;margin:4px 0 12px}
button{padding:9px 18px;cursor:pointer}.err{color:#b71c1c;font-weight:bold}
CSS;
    echo '</style></head><body>';
    echo '<div class="badge ' . $cls . '">' . h($label) . '</div>';
    echo '<div class="info">Hostname: ' . h(server_hostname());
    echo ' | IP server: ' . h($ip) . '</div>';
}

function page_footer(): void
{
    echo '</body></html>';
}

function render_error_page(string $message): void
{
    page_header('Terjadi masalah');
    echo '<h2>Terjadi masalah</h2><p class="err">' . h($message) . '</p>';
    page_footer();
}

/** Catat tiap kunjungan, supaya pembagian beban bisa dihitung di laporan. */
function catat_akses(string $halaman): void
{
    $st = db()->prepare(
        'INSERT INTO log_akses (server, halaman, ip_klien, waktu) VALUES (?, ?, ?, NOW())'
    );
    $st->execute([server_hostname(), $halaman, $_SERVER['REMOTE_ADDR'] ?? '-']);
}

function require_login(): void
{
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}
