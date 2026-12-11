<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

catat_akses('menu');

$pdo = db();
$anggota = $pdo->query('SELECT nama, nim, peran FROM anggota ORDER BY id')->fetchAll();
$stat = $pdo->query(
    'SELECT server, COUNT(*) AS jumlah FROM log_akses GROUP BY server ORDER BY server'
)->fetchAll();
$log = $pdo->query(
    'SELECT server, halaman, ip_klien, waktu FROM log_akses ORDER BY id DESC LIMIT 10'
)->fetchAll();

page_header('Menu Utama');
?>
<h2>Menu Utama</h2>
<p>Login sebagai <b><?= h($_SESSION['user']) ?></b> | <a href="logout.php">Keluar</a></p>

<h3>Data Anggota Kelompok</h3>
<table>
    <tr><th>No</th><th>Nama</th><th>NIM</th><th>Peran</th></tr>
    <?php foreach ($anggota as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td><td><?= h($a['nama']) ?></td>
        <td><?= h($a['nim']) ?></td><td><?= h($a['peran']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Jumlah Request per Server</h3>
<table>
    <tr><th>Server (hostname)</th><th>Jumlah request</th></tr>
    <?php foreach ($stat as $s): ?>
    <tr><td><?= h($s['server']) ?></td><td><?= (int) $s['jumlah'] ?></td></tr>
    <?php endforeach; ?>
</table>

<h3>10 Request Terakhir</h3>
<table>
    <tr><th>Server</th><th>Halaman</th><th>IP klien</th><th>Waktu (UTC)</th></tr>
    <?php foreach ($log as $l): ?>
    <tr>
        <td><?= h($l['server']) ?></td><td><?= h($l['halaman']) ?></td>
        <td><?= h($l['ip_klien']) ?></td><td><?= h($l['waktu']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php page_footer();
