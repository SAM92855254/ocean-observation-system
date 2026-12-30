<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('observations.php');
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $find = $pdo->prepare('SELECT species_name, location FROM observations WHERE id = :id LIMIT 1');
    $find->execute(['id' => $id]);
    $row = $find->fetch();

    $stmt = $pdo->prepare('DELETE FROM observations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if ($stmt->rowCount() > 0 && $row) {
        log_activity($pdo, 'delete', '刪除觀察紀錄 #' . $id . '：' . $row['species_name'] . '（' . $row['location'] . '）');
    }
    set_flash($stmt->rowCount() > 0 ? '觀察紀錄已刪除。' : '找不到要刪除的紀錄。');
} else {
    set_flash('刪除失敗，紀錄編號不正確。');
}

redirect('observations.php');
