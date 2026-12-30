<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$data = [
    'species_name' => '',
    'scientific_name' => '',
    'category' => '',
    'sea_area' => '',
    'location' => '',
    'latitude' => '',
    'longitude' => '',
    'observed_at' => date('Y-m-d'),
    'quantity' => 1,
    'conservation_level' => '一般',
    'observer' => current_display_name(),
    'notes' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$data, $errors] = validate_observation($_POST);

    if ($errors === []) {
        $stmt = $pdo->prepare(
            'INSERT INTO observations
                (species_name, scientific_name, category, sea_area, location, latitude, longitude, observed_at, quantity, conservation_level, observer, notes)
             VALUES
                (:species_name, :scientific_name, :category, :sea_area, :location, :latitude, :longitude, :observed_at, :quantity, :conservation_level, :observer, :notes)'
        );
        $stmt->execute($data);
        log_activity($pdo, 'create', '新增觀察紀錄：' . $data['species_name'] . '（' . $data['location'] . '）');
        set_flash('觀察紀錄新增成功。');
        redirect('observations.php');
    }
}

$pageTitle = '新增觀察紀錄';
$submitText = '新增紀錄';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <h1>新增觀察紀錄</h1>
        <p class="muted">填寫這次觀察到的海洋生物資訊。</p>
    </div>
</div>
<?php require __DIR__ . '/includes/observation_form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
