<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

function chart_data(array $rows, string $labelKey): array
{
    return [
        'labels' => array_map(static fn(array $row): string => (string)$row[$labelKey], $rows),
        'values' => array_map(static fn(array $row): int => (int)$row['total'], $rows),
    ];
}

$categoryRows = $pdo->query(
    'SELECT category, COUNT(*) AS total FROM observations GROUP BY category ORDER BY total DESC'
)->fetchAll();
$levelRows = $pdo->query(
    'SELECT conservation_level, COUNT(*) AS total FROM observations GROUP BY conservation_level ORDER BY total DESC'
)->fetchAll();
$seaAreaRows = $pdo->query(
    'SELECT sea_area, COUNT(*) AS total FROM observations GROUP BY sea_area ORDER BY total DESC'
)->fetchAll();
$monthRows = $pdo->query(
    "SELECT DATE_FORMAT(observed_at, '%Y-%m') AS month, COUNT(*) AS total
     FROM observations
     GROUP BY month
     ORDER BY month ASC"
)->fetchAll();

$chartJson = json_encode([
    'category' => chart_data($categoryRows, 'category'),
    'level' => chart_data($levelRows, 'conservation_level'),
    'seaArea' => chart_data($seaAreaRows, 'sea_area'),
    'month' => chart_data($monthRows, 'month'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

$pageTitle = '統計圖表';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <h1>統計圖表</h1>
        <p class="muted">用圖表快速看出物種、保育等級、海域與月份分布。</p>
    </div>
    <a href="observations.php" class="btn btn-secondary">回到列表</a>
</div>

<section class="chart-grid">
    <article class="card">
        <h2>生物類別</h2>
        <canvas id="categoryChart" height="240"></canvas>
    </article>
    <article class="card">
        <h2>保育等級</h2>
        <canvas id="levelChart" height="240"></canvas>
    </article>
    <article class="card">
        <h2>海域分布</h2>
        <canvas id="seaAreaChart" height="240"></canvas>
    </article>
    <article class="card">
        <h2>每月觀察紀錄</h2>
        <canvas id="monthChart" height="240"></canvas>
    </article>
</section>

<section class="card section-gap">
    <h2>統計數字備援表</h2>
    <p class="muted">圖表程式需要網路載入 Chart.js；如果圖表空白，下面的數字仍然可以展示。</p>
    <div class="summary-columns">
        <div>
            <h3>生物類別</h3>
            <ul class="simple-list">
                <?php foreach ($categoryRows as $row): ?>
                    <li><span><?= e($row['category']) ?></span><strong><?= e((string)$row['total']) ?> 筆</strong></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h3>海域分布</h3>
            <ul class="simple-list">
                <?php foreach ($seaAreaRows as $row): ?>
                    <li><span><?= e($row['sea_area']) ?></span><strong><?= e((string)$row['total']) ?> 筆</strong></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h3>保育等級</h3>
            <ul class="simple-list">
                <?php foreach ($levelRows as $row): ?>
                    <li><span><?= e($row['conservation_level']) ?></span><strong><?= e((string)$row['total']) ?> 筆</strong></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const data = <?= $chartJson ?: '{}' ?>;
const colors = ['#0096c7', '#00b4d8', '#48cae4', '#90e0ef', '#0077b6', '#023e8a', '#f59e0b'];

function makeChart(id, type, dataset, label) {
    const canvas = document.getElementById(id);
    if (!window.Chart || !canvas || !dataset) return;
    new Chart(canvas, {
        type: type,
        data: {
            labels: dataset.labels,
            datasets: [{
                label: label,
                data: dataset.values,
                backgroundColor: colors,
                borderColor: '#0077a8',
                borderWidth: type === 'line' ? 3 : 1,
                tension: 0.3,
                fill: false
            }]
        },
        options: {
            responsive: true,
            plugins: {legend: {display: type === 'doughnut'}},
            scales: type === 'doughnut' ? {} : {y: {beginAtZero: true, ticks: {precision: 0}}}
        }
    });
}

makeChart('categoryChart', 'bar', data.category, '紀錄筆數');
makeChart('levelChart', 'doughnut', data.level, '紀錄筆數');
makeChart('seaAreaChart', 'bar', data.seaArea, '紀錄筆數');
makeChart('monthChart', 'line', data.month, '紀錄筆數');
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
