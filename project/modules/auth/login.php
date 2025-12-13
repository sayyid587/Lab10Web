<?php
if (session_status() == PHP_SESSION_NONE) session_start();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u !== '' && $p !== '') {
        $_SESSION['username'] = $u;
        header('Location: index.php');
        exit;
    } else {
        $err = 'Username atau password tidak boleh kosong.';
    }
}
?>

<div class="login-wrapper">
    <div class="login-card">

        <h2>Sign In</h2>
        <p class="login-sub">Masuk ke sistem katalog barang</p>

        <?php if ($err): ?>
            <div class="error"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>

        <form class="form-login" method="post" action="index.php?page=auth/login">

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>

        </form>

    </div>
</div>
