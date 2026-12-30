<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, password_hash, display_name, role FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['display_name'] = $user['display_name'];
        $_SESSION['role'] = $user['role'] ?? 'viewer';
        log_activity($pdo, 'login', $user['username'] . ' 登入系統');
        redirect('dashboard.php');
    }

    $error = '帳號或密碼錯誤，請重新輸入。';
}

$pageTitle = '登入';
require __DIR__ . '/includes/header.php';
?>
<section class="login-wrap">
    <div class="card login-card">
        <div class="login-icon">🐢</div>
        <h1>海洋生物觀察紀錄</h1>
        <p class="muted">登入後即可新增、查詢、修改與刪除觀察紀錄。</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <?= csrf_field() ?>
            <label>
                帳號
                <input type="text" name="username" required autocomplete="username" placeholder="admin">
            </label>
            <label>
                密碼
                <input type="password" name="password" required autocomplete="current-password" placeholder="admin123">
            </label>
            <button type="submit" class="btn btn-primary btn-block">登入</button>
        </form>

        <p class="demo-account">管理員：<strong>admin</strong>／<strong>admin123</strong><br>檢視者：<strong>viewer</strong>／<strong>viewer123</strong>（只能查詢）</p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
