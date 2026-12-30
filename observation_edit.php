<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('找不到要修改的紀錄。');
    redirect('observations.php');
}

$stmt = $pdo->prepare('SELECT * FROM observations WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    set_flash('找不到要修改的紀錄。');
    redirect('observations.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$data, $errors] = validate_observation($_POST);
    $data['id'] = $id;

    if ($errors === []) {
        $stmt = $pdo->prepare(
            'UPDATE observations SET
                species_name = :species_name,
                scientific_name = :scientific_name,
                category = :category,
                sea_area = :sea_area,
                location = :location,
                latitude = :latitude,
                longitude = :longitude,
                observed_at = :observed_at,
                quantity = :quantity,
                conservation_level = :conservation_level,
                observer = :observer,
                notes = :notes
             WHERE id = :id'
        );
        $stmt->execute($data);
        log_activity($pdo, 'update', '修改觀察紀錄 #' . $id . '：' . $data['species_name']);
        set_flash('觀察紀錄修改成功。');
        redirect('observations.php');
    }
}

$pageTitle = '修改觀察紀錄';
$submitText = '儲存修改';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <h1>修改觀察紀錄</h1>
        <p class="muted">更新後按「儲存修改」即可。</p>
    </div>
</div>
<?php require __DIR__ . '/includes/observation_form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
