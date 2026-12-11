<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user'])) {
    header('Location: menu.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $st = db()->prepare('SELECT username, password_hash FROM users WHERE username = ?');
    $st->execute([$username]);
    $row = $st->fetch();

    if ($row && password_verify($password, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $row['username'];
        header('Location: menu.php');
        exit;
    }
    $error = 'Username atau password salah.';
}

catat_akses('login');
page_header('Login');
?>
<h2>Masuk</h2>
<p class="subtitle">Masukkan username dan password untuk membuka Menu Utama.</p>
<div class="panel">
    <?php if ($error !== ''): ?>
    <p class="alert-error" role="alert"><?= h($error) ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="username" required autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <?php $cls = server_class(server_hostname()); ?>
        <button class="submit-button <?= h($cls) ?>" type="submit">Masuk</button>
    </form>
</div>
<?php page_footer();
