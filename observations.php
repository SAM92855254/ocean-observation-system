<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/observation_filters.php';
require_login();

[$keyword, $category, $level, $seaArea, $whereSql, $params] = observation_filter_sql($_GET);

$stmt = $pdo->prepare('SELECT * FROM observations' . $whereSql . ' ORDER BY observed_at DESC, id DESC');
$stmt->execute($params);
$rows = $stmt->fetchAll();

$exportQuery = http_build_query(array_filter([
    'q' => $keyword,
    'category' => $category,
    'level' => $level,
    'sea_area' => $seaArea,
], static fn(string $value): bool => $value !== ''));

$pageTitle = '觀察紀錄';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <h1>海洋生物觀察紀錄</h1>
        <p class="muted">共 <?= count($rows) ?> 筆，可用關鍵字、類別、海域或保育等級篩選。</p>
    </div>
    <div class="form-actions">
        <a href="export.php<?= $exportQuery !== '' ? '?' . e($exportQuery) : '' ?>" class="btn btn-secondary">匯出 CSV</a>
        <?php if (is_admin()): ?>
            <a href="observation_add.php" class="btn btn-primary">＋ 新增紀錄</a>
        <?php endif; ?>
    </div>
</div>

<form method="get" class="card filter-bar">
    <label>
        關鍵字
        <input type="search" name="q" value="<?= e($keyword) ?>" placeholder="物種、地點或觀察者">
    </label>
    <label>
        生物類別
        <select name="category">
            <option value="">全部類別</option>
            <?php foreach (categories() as $item): ?>
                <option value="<?= e($item) ?>" <?= $category === $item ? 'selected' : '' ?>><?= e($item) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        海域
        <select name="sea_area">
            <option value="">全部海域</option>
            <?php foreach (sea_areas() as $item): ?>
                <option value="<?= e($item) ?>" <?= $seaArea === $item ? 'selected' : '' ?>><?= e($item) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        保育等級
        <select name="level">
            <option value="">全部等級</option>
            <?php foreach (conservation_levels() as $item): ?>
                <option value="<?= e($item) ?>" <?= $level === $item ? 'selected' : '' ?>><?= e($item) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <div class="filter-actions">
        <button type="submit" class="btn btn-primary">搜尋</button>
        <a href="observations.php" class="btn btn-secondary">清除</a>
    </div>
</form>

<section class="card">
    <?php if ($rows === []): ?>
        <p class="empty-state">查無符合條件的紀錄。</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>觀察日期</th>
                    <th>物種</th>
                    <th>類別</th>
                    <th>海域／地點</th>
                    <th>數量</th>
                    <th>保育等級</th>
                    <th>觀察者</th>
                    <th>備註</th>
                    <?php if (is_admin()): ?><th>操作</th><?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['observed_at']) ?></td>
                        <td>
                            <strong><?= e($row['species_name']) ?></strong>
                            <?php if (!empty($row['scientific_name'])): ?>
                                <br><em class="muted"><?= e($row['scientific_name']) ?></em>
                            <?php endif; ?>
                        </td>
                        <td><?= e($row['category']) ?></td>
                        <td>
                            <?= e($row['sea_area']) ?><br>
                            <small><?= e($row['location']) ?></small>
                            <?php if ($row['latitude'] !== null && $row['longitude'] !== null): ?>
                                <br><a href="map.php">在地圖查看</a>
                            <?php endif; ?>
                        </td>
                        <td><?= e((string)$row['quantity']) ?></td>
                        <td><span class="badge"><?= e($row['conservation_level']) ?></span></td>
                        <td><?= e($row['observer']) ?></td>
                        <td class="notes-cell"><?= e($row['notes'] ?? '') ?></td>
                        <?php if (is_admin()): ?>
                            <td>
                                <div class="row-actions">
                                    <a href="observation_edit.php?id=<?= e((string)$row['id']) ?>" class="btn btn-secondary btn-small">修改</a>
                                    <form method="post" action="observation_delete.php" class="inline-form"
                                          onsubmit="return confirm('確定要刪除這筆觀察紀錄嗎？');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e((string)$row['id']) ?>">
                                        <button type="submit" class="btn btn-danger btn-small">刪除</button>
                                    </form>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
