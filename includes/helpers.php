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

function server_class(string $host): string
{
    if (preg_match('/(\d+)$/', $host, $m)) {
        if ($m[1] === '1') {
            return 's1';
        }
        if ($m[1] === '2') {
            return 's2';
        }
    }
    return 's0';
}

function server_name(string $host): string
{
    if (preg_match('/(\d+)$/', $host, $m)) {
        return 'Server ' . $m[1];
    }
    return $host;
}

function page_header(string $title): void
{
    $label = server_label();
    $cls   = server_class(server_hostname());
    $ip    = $_SERVER['SERVER_ADDR'] ?? '-';
    $documentTitle = $title === 'Menu Utama'
        ? $title . ' - ' . $label
        : $title;
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($documentTitle) . '</title><style>';
    echo <<<'CSS'
:root {
  --bg:#ffffff; --surface:#ffffff; --ink:#242424; --muted:#616161;
  --line:#e1e5e8; --table-head:#f6f8fa; --pale:#f3f9fd;
  --s1:#0078d4; --s2:#005a9e; --s0:#2b579a;
  --chip-s1:#0078d4; --chip-s2:#005a9e; --chip-s0:#2b579a;
  --danger:#a4262c; --danger-bg:#fdf3f4;
}
@media (prefers-color-scheme: dark) {
  :root {
    --bg:#111820; --surface:#17212b; --ink:#f3f6f8; --muted:#b3c0ca;
    --line:#34434f; --table-head:#202d38; --pale:#1b2b38;
    --s1:#0078d4; --s2:#005a9e; --s0:#2b579a;
    --chip-s1:#55b4ff; --chip-s2:#7abfff; --chip-s0:#b2c8e3;
    --danger:#ffb4ab; --danger-bg:#352326;
  }
}
* { box-sizing:border-box; }
html, body { width:100%; max-width:100%; overflow-x:hidden; }
body {
  margin:0; background:var(--bg); color:var(--ink);
  font-family:"Segoe UI",system-ui,-apple-system,Roboto,Arial,sans-serif;
  font-size:16px; line-height:1.5;
}
.server-strip {
  width:100%; color:#fff; padding:10px 24px;
}
.server-strip.s1 { background:var(--s1); }
.server-strip.s2 { background:var(--s2); }
.server-strip.s0 { background:var(--s0); }
.server-strip-inner {
  max-width:960px; min-height:54px; margin:0 auto; display:flex;
  align-items:center; justify-content:space-between; gap:20px;
}
.server-kicker { display:block; font-size:12px; opacity:.92; }
.server-name { display:block; font-size:26px; line-height:1.2; font-weight:600; }
.server-meta { text-align:right; font-size:13px; }
.server-meta strong { display:block; font-size:14px; }
.container { max-width:960px; margin:0 auto; padding:28px 24px 40px; }
.login-container { max-width:460px; }
h1,h2,h3 { margin:0 0 12px; line-height:1.25; }
h2 { font-size:26px; font-weight:600; } h3 { font-size:18px; font-weight:600; margin-top:30px; }
.subtitle { color:var(--muted); margin:0 0 18px; }
.panel {
  background:var(--surface); border:1px solid var(--line);
  border-radius:3px; padding:22px;
}
.field { margin-bottom:16px; }
.field label { display:block; margin-bottom:6px; font-weight:700; }
.field input {
  width:100%; min-height:44px; padding:10px 12px;
  border:1px solid var(--line); border-radius:2px;
  background:var(--surface); color:var(--ink); font:inherit;
}
.field input:focus-visible, button:focus-visible, a:focus-visible {
  outline:3px solid #66a3ff; outline-offset:2px;
}
.submit-button, .logout-button {
  min-height:40px; border-radius:2px; font-weight:600; font:inherit;
  cursor:pointer;
}
.submit-button {
  width:100%; border:0; color:#fff; padding:10px 16px;
}
.submit-button.s1 { background:var(--s1); }
.submit-button.s2 { background:var(--s2); }
.submit-button.s0 { background:var(--s0); }
.alert-error {
  margin:0 0 18px; padding:12px 14px; border-left:4px solid var(--danger);
  background:var(--danger-bg); color:var(--danger); font-weight:600;
}
.menu-heading {
  display:flex; align-items:center; justify-content:space-between; gap:16px;
}
.menu-heading h2 { margin:0; }
.logout-button {
  display:inline-flex; align-items:center; justify-content:center;
  border:1px solid var(--line); background:var(--surface); color:var(--s1);
  padding:6px 12px; text-decoration:none;
}
.session-line { color:var(--muted); margin:6px 0 12px; }
.summary-grid {
  display:grid; grid-template-columns:repeat(3, minmax(0, 1fr));
  margin:24px 0 8px; border-top:1px solid var(--line);
  border-bottom:1px solid var(--line);
}
.summary-card {
  min-width:0; padding:14px 20px; border-right:1px solid var(--line);
}
.summary-card:first-child { padding-left:0; }
.summary-card:last-child { border-right:0; }
.summary-card span { display:block; color:var(--muted); font-size:13px; }
.summary-card strong { display:block; margin-top:2px; color:var(--s1); font-size:23px; font-weight:600; }
.content-card {
  background:transparent; border:0; border-radius:0;
  padding:0; margin-top:30px; box-shadow:none;
}
.content-card h3 { margin:0 0 14px; color:var(--ink); }
.scroll {
  width:100%; overflow-x:auto; border-top:1px solid var(--line);
  border-bottom:1px solid var(--line); background:var(--surface); margin:0;
}
table { width:100%; border-collapse:collapse; }
th, td { padding:10px 12px; border-bottom:1px solid var(--line); text-align:left; }
th { background:var(--table-head); color:var(--ink); font-weight:600; }
tr:last-child td { border-bottom:0; }
.server-chip {
  display:inline-flex; align-items:center; gap:7px; color:var(--ink);
  font-size:14px; font-weight:600; white-space:nowrap;
}
.server-chip::before {
  content:""; width:7px; height:7px; border-radius:50%; background:currentColor;
}
.server-chip.s1 { color:var(--chip-s1); }
.server-chip.s2 { color:var(--chip-s2); }
.server-chip.s0 { color:var(--chip-s0); }
.request-bars { display:grid; gap:0; margin:4px 0 0; }
.request-row { background:transparent; border-bottom:1px solid var(--line); border-radius:0; padding:12px 0; }
.request-row-head {
  display:flex; align-items:center; justify-content:space-between;
  gap:12px; margin-bottom:7px;
}
.request-track { height:8px; background:var(--pale); border-radius:0; overflow:hidden; }
.request-fill { height:100%; min-width:2px; border-radius:0; }
.request-fill.s1 { background:var(--s1); }
.request-fill.s2 { background:var(--s2); }
.request-fill.s0 { background:var(--s0); }
.empty-state { color:var(--muted); }
@media (max-width:560px) {
  .server-strip { padding:10px 16px; }
  .server-strip-inner { align-items:flex-start; flex-direction:column; gap:4px; }
  .server-name { font-size:23px; }
  .server-meta { text-align:left; }
  .container { padding:22px 16px 32px; }
  .panel { padding:18px; }
  .summary-grid { grid-template-columns:1fr; }
  .summary-card, .summary-card:first-child {
    padding:10px 0; border-right:0; border-bottom:1px solid var(--line);
  }
  .summary-card:last-child { border-bottom:0; }
  .menu-heading { align-items:flex-start; }
  .request-row-head { align-items:flex-start; flex-direction:column; gap:2px; }
  th, td { padding:9px 10px; }
}
@media print {
  .logout-button { display:none; }
}
CSS;
    echo '</style></head><body>';
    echo '<header class="server-strip ' . $cls . '">';
    echo '<div class="server-strip-inner">';
    echo '<div><span class="server-kicker">Halaman ini dilayani oleh</span>';
    echo '<strong class="server-name">' . h($label) . '</strong></div>';
    echo '<div class="server-meta"><strong>' . h(server_hostname()) . '</strong>';
    echo 'IP server: ' . h($ip) . '</div>';
    echo '</div></header>';
    echo '<main class="container';
    if ($title === 'Login' || $title === 'Terjadi masalah') {
        echo ' login-container';
    }
    echo '">';
}

function page_footer(): void
{
    echo '</main></body></html>';
}

function render_error_page(string $message): void
{
    page_header('Terjadi masalah');
    echo '<h2>Terjadi masalah</h2><div class="panel">';
    echo '<p class="alert-error" role="alert">' . h($message) . '</p>';
    echo '</div>';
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
