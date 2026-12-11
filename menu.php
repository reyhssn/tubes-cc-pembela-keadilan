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
<div class="menu-heading">
    <h2>Menu Utama</h2>
    <a class="logout-button" href="logout.php">Keluar</a>
</div>
<p class="session-line">Masuk sebagai <strong><?= h($_SESSION['user']) ?></strong></p>

<?php
$total = 0;
foreach ($stat as $s) {
    $total += (int) $s['jumlah'];
}
$jumlahAnggota = count($anggota);
$jumlahServer = count($stat);
?>
<div class="summary-grid" aria-label="Ringkasan aktivitas">
    <div class="summary-card">
        <span>Anggota kelompok</span>
        <strong><?= (int) $jumlahAnggota ?></strong>
    </div>
    <div class="summary-card">
        <span>Total request</span>
        <strong><?= (int) $total ?></strong>
    </div>
    <div class="summary-card">
        <span>Server tercatat</span>
        <strong><?= (int) $jumlahServer ?></strong>
    </div>
</div>

<section class="content-card">
    <h3>Anggota kelompok</h3>
    <div class="scroll">
        <table>
            <tr><th>No</th><th>Nama</th><th>NIM</th><th>Peran</th></tr>
            <?php if (empty($anggota)): ?>
            <tr><td colspan="4" class="empty-state">Belum ada anggota tercatat.</td></tr>
            <?php else: ?>
            <?php foreach ($anggota as $i => $a): ?>
            <tr>
                <td><?= (int) ($i + 1) ?></td><td><?= h($a['nama']) ?></td>
                <td><?= h($a['nim']) ?></td><td><?= h($a['peran']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</section>

<section class="content-card">
    <h3>Pembagian request per server</h3>
    <?php if ($total === 0): ?>
    <p class="empty-state">Belum ada request tercatat.</p>
    <?php else: ?>
    <div class="request-bars">
        <?php foreach ($stat as $s):
            $jumlah = (int) $s['jumlah'];
            $persentase = round(($jumlah / $total) * 100, 1);
            $serverHost = (string) $s['server'];
            $serverCls = server_class($serverHost);
        ?>
        <div class="request-row">
            <div class="request-row-head">
                <strong><?= h(server_name($serverHost)) ?></strong>
                <span><?= (int) $jumlah ?> request &middot; <?= h(number_format($persentase, 1, '.', '')) ?>%</span>
            </div>
            <div class="request-track" role="img" aria-label="<?= h(server_name($serverHost) . ': ' . number_format($persentase, 1, '.', '') . '%') ?>">
                <div class="request-fill <?= h($serverCls) ?>" style="width: <?= h(number_format($persentase, 1, '.', '')) ?>%"></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<section class="content-card">
    <h3>10 Request Terakhir</h3>
    <div class="scroll">
        <table>
            <tr><th>Server</th><th>Halaman</th><th>IP klien</th><th>Waktu (UTC)</th></tr>
            <?php if (empty($log)): ?>
            <tr><td colspan="4" class="empty-state">Belum ada request tercatat.</td></tr>
            <?php else: ?>
            <?php foreach ($log as $l):
                $logServer = (string) $l['server'];
                $logCls = server_class($logServer);
            ?>
            <tr>
                <td><span class="server-chip <?= h($logCls) ?>"><?= h(server_name($logServer)) ?></span></td>
                <td><?= h($l['halaman']) ?></td>
                <td><?= h($l['ip_klien']) ?></td>
                <td><?= h($l['waktu']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</section>
<?php page_footer();
