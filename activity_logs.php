<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$rows = $pdo->query(
    'SELECT activity_logs.id, activity_logs.action, activity_logs.description,
            activity_logs.created_at, users.username, users.display_name
     FROM activity_logs
     LEFT JOIN users ON users.id = activity_logs.user_id
     ORDER BY activity_logs.id DESC
     LIMIT 100'
)->fetchAll();

$actionLabels = [
    'login' => '登入',
    'create' => '新增',
    'update' => '修改',
    'delete' => '刪除',
    'export' => '匯出',
];

$pageTitle = '操作紀錄';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <h1>操作紀錄</h1>
        <p class="muted">記錄登入、新增、修改、刪除與匯出，方便追蹤誰做了什麼。</p>
    </div>
    <a href="dashboard.php" class="btn btn-secondary">回到總覽</a>
</div>

<section class="card">
    <?php if ($rows === []): ?>
        <p class="empty-state">目前還沒有操作紀錄。</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>時間</th><th>使用者</th><th>動作</th><th>說明</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['created_at']) ?></td>
                        <td>
                            <strong><?= e($row['display_name'] ?? '已刪除使用者') ?></strong>
                            <?php if (!empty($row['username'])): ?>
                                <br><small><?= e($row['username']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge"><?= e($actionLabels[$row['action']] ?? $row['action']) ?></span></td>
                        <td><?= e($row['description']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
