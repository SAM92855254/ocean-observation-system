<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total_records,
        COALESCE(SUM(quantity), 0) AS total_quantity,
        COUNT(DISTINCT species_name) AS species_count,
        COUNT(DISTINCT location) AS location_count,
        SUM(CASE WHEN conservation_level IN ('瀕危', '極危') THEN 1 ELSE 0 END) AS endangered_records
     FROM observations"
)->fetch();

$recent = $pdo->query(
    'SELECT id, species_name, category, sea_area, location, observed_at, quantity, conservation_level
     FROM observations
     ORDER BY observed_at DESC, id DESC
     LIMIT 5'
)->fetchAll();

$alerts = $pdo->query(
    "SELECT species_name, location, observed_at, conservation_level
     FROM observations
     WHERE conservation_level IN ('瀕危', '極危')
     ORDER BY observed_at DESC, id DESC
     LIMIT 5"
)->fetchAll();

$categoryStats = $pdo->query(
    'SELECT category, COUNT(*) AS total
     FROM observations
     GROUP BY category
     ORDER BY total DESC, category ASC'
)->fetchAll();

$seaAreaStats = $pdo->query(
    'SELECT sea_area, COUNT(*) AS total
     FROM observations
     GROUP BY sea_area
     ORDER BY total DESC, sea_area ASC'
)->fetchAll();

$pageTitle = '總覽';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <h1>總覽</h1>
        <p class="muted">快速查看海洋生物觀察紀錄的整體狀況。</p>
    </div>
    <div class="form-actions">
        <a href="map.php" class="btn btn-secondary">查看地圖</a>
        <a href="analytics.php" class="btn btn-secondary">統計圖表</a>
        <?php if (is_admin()): ?>
            <a href="observation_add.php" class="btn btn-primary">＋ 新增紀錄</a>
        <?php endif; ?>
    </div>
</div>

<section class="stats-grid">
    <article class="card stat-card">
        <span>觀察紀錄</span>
        <strong><?= e((string)$stats['total_records']) ?></strong>
        <small>筆</small>
    </article>
    <article class="card stat-card">
        <span>觀察數量</span>
        <strong><?= e((string)$stats['total_quantity']) ?></strong>
        <small>隻／株／個</small>
    </article>
    <article class="card stat-card">
        <span>物種／地點</span>
        <strong><?= e((string)$stats['species_count']) ?>／<?= e((string)$stats['location_count']) ?></strong>
        <small>種／處</small>
    </article>
    <article class="card stat-card stat-warning">
        <span>瀕危／極危紀錄</span>
        <strong><?= e((string)($stats['endangered_records'] ?? 0)) ?></strong>
        <small>筆</small>
    </article>
</section>

<?php if ($alerts !== []): ?>
    <section class="card alert-panel">
        <h2>⚠️ 保育提醒</h2>
        <p class="muted">以下物種屬於瀕危或極危，展示時可以特別說明需要持續追蹤。</p>
        <ul class="simple-list">
            <?php foreach ($alerts as $row): ?>
                <li>
                    <span><strong><?= e($row['species_name']) ?></strong>｜<?= e($row['location']) ?></span>
                    <strong><?= e($row['conservation_level']) ?>・<?= e($row['observed_at']) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<section class="dashboard-grid">
    <article class="card">
        <div class="card-heading">
            <h2>最近觀察</h2>
            <a href="observations.php">查看全部</a>
        </div>
        <?php if ($recent === []): ?>
            <p class="muted">目前還沒有紀錄。</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>日期</th>
                        <th>物種</th>
                        <th>海域／地點</th>
                        <th>數量</th>
                        <th>保育等級</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recent as $row): ?>
                        <tr>
                            <td><?= e($row['observed_at']) ?></td>
                            <td><strong><?= e($row['species_name']) ?></strong><br><small><?= e($row['category']) ?></small></td>
                            <td><?= e($row['sea_area']) ?><br><small><?= e($row['location']) ?></small></td>
                            <td><?= e((string)$row['quantity']) ?></td>
                            <td><span class="badge"><?= e($row['conservation_level']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>

    <article class="card">
        <h2>類別統計</h2>
        <?php if ($categoryStats === []): ?>
            <p class="muted">尚無資料。</p>
        <?php else: ?>
            <ul class="simple-list">
                <?php foreach ($categoryStats as $row): ?>
                    <li><span><?= e($row['category']) ?></span><strong><?= e((string)$row['total']) ?> 筆</strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <h2 class="section-title">海域統計</h2>
        <?php if ($seaAreaStats === []): ?>
            <p class="muted">尚無資料。</p>
        <?php else: ?>
            <ul class="simple-list">
                <?php foreach ($seaAreaStats as $row): ?>
                    <li><span><?= e($row['sea_area']) ?></span><strong><?= e((string)$row['total']) ?> 筆</strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
