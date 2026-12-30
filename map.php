<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$rows = $pdo->query(
    'SELECT species_name, category, sea_area, location, latitude, longitude,
            observed_at, quantity, conservation_level
     FROM observations
     WHERE latitude IS NOT NULL AND longitude IS NOT NULL
     ORDER BY observed_at DESC, id DESC'
)->fetchAll();

$points = array_map(static function (array $row): array {
    return [
        'species' => $row['species_name'],
        'category' => $row['category'],
        'seaArea' => $row['sea_area'],
        'location' => $row['location'],
        'lat' => (float)$row['latitude'],
        'lng' => (float)$row['longitude'],
        'date' => $row['observed_at'],
        'quantity' => (int)$row['quantity'],
        'level' => $row['conservation_level'],
    ];
}, $rows);

$pointsJson = json_encode(
    $points,
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

$pageTitle = '觀察地圖';
// Leaflet 概念參考港口系統的地圖頁；地圖圖磚需要網路，核心 CRUD 不受影響。
$extraHead = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <h1>海洋生物觀察地圖</h1>
        <p class="muted">地圖上共有 <?= count($rows) ?> 筆有經緯度的紀錄，點標記可看物種資訊。</p>
    </div>
    <a href="observations.php" class="btn btn-secondary">回到列表</a>
</div>

<section class="card">
    <div id="map" class="map-box" aria-label="海洋生物觀察地點地圖"></div>
    <p class="muted map-note">地圖使用 Leaflet 與 OpenStreetMap，需要網路載入圖磚；如果地圖空白，請先檢查網路，下方列表仍可查看。</p>
</section>

<section class="card section-gap">
    <h2>地圖紀錄列表</h2>
    <?php if ($rows === []): ?>
        <p class="empty-state">目前沒有填寫經緯度的紀錄，新增或修改紀錄時填入經緯度就會出現在地圖上。</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>日期</th><th>物種</th><th>海域／地點</th><th>經緯度</th><th>保育等級</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['observed_at']) ?></td>
                        <td><strong><?= e($row['species_name']) ?></strong><br><small><?= e($row['category']) ?>・<?= e((string)$row['quantity']) ?> 隻／株／個</small></td>
                        <td><?= e($row['sea_area']) ?><br><small><?= e($row['location']) ?></small></td>
                        <td><?= e((string)$row['latitude']) ?>, <?= e((string)$row['longitude']) ?></td>
                        <td><span class="badge"><?= e($row['conservation_level']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const points = <?= $pointsJson ?: '[]' ?>;
const mapElement = document.getElementById('map');

if (window.L) {
    const map = L.map(mapElement).setView([23.7, 120.9], 7);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const bounds = [];
    points.forEach(function (point) {
        const marker = L.marker([point.lat, point.lng]).addTo(map);
        const box = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = point.species;
        box.appendChild(title);
        box.appendChild(document.createElement('br'));
        box.appendChild(document.createTextNode(point.seaArea + '｜' + point.location));
        box.appendChild(document.createElement('br'));
        box.appendChild(document.createTextNode(point.date + '｜數量 ' + point.quantity + '｜' + point.level));
        marker.bindPopup(box);
        bounds.push([point.lat, point.lng]);
    });

    if (bounds.length > 1) {
        map.fitBounds(bounds, {padding: [30, 30]});
    } else if (bounds.length === 1) {
        map.setView(bounds[0], 11);
    }
} else {
    mapElement.textContent = '地圖程式載入失敗，請檢查網路後重新整理。';
    mapElement.classList.add('map-fallback');
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
