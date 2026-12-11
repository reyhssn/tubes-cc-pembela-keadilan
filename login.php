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
<h2>Login</h2>
<?php if ($error !== ''): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
<form method="post" action="login.php">
    <label>Username</label>
    <input type="text" name="username" required autofocus>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Masuk</button>
</form>
<?php page_footer();
