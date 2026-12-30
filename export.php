<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/observation_filters.php';
require_login();

[, , , , $whereSql, $params] = observation_filter_sql($_GET);

$stmt = $pdo->prepare('SELECT * FROM observations' . $whereSql . ' ORDER BY observed_at DESC, id DESC');
$stmt->execute($params);
$rows = $stmt->fetchAll();

log_activity($pdo, 'export', '匯出觀察紀錄 CSV，共 ' . count($rows) . ' 筆');

$filename = 'ocean_observations_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'wb');
// UTF-8 BOM，讓 Excel 開啟中文時比較不容易亂碼。
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, ['編號', '物種名稱', '學名', '生物類別', '海域', '觀察地點', '緯度', '經度', '觀察日期', '數量', '保育等級', '觀察者', '備註']);

foreach ($rows as $row) {
    fputcsv($output, [
        $row['id'],
        $row['species_name'],
        $row['scientific_name'],
        $row['category'],
        $row['sea_area'],
        $row['location'],
        $row['latitude'],
        $row['longitude'],
        $row['observed_at'],
        $row['quantity'],
        $row['conservation_level'],
        $row['observer'],
        $row['notes'],
    ]);
}

fclose($output);
exit;
