<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        exit('表單驗證失敗，請回到上一頁重新操作。');
    }
}

function set_flash(string $message): void
{
    $_SESSION['flash_message'] = $message;
}

function categories(): array
{
    return ['魚類', '海龜', '珊瑚', '海洋哺乳類', '甲殼類', '軟體動物', '其他'];
}

function conservation_levels(): array
{
    return ['一般', '易危', '瀕危', '極危', '資料不足'];
}

function sea_areas(): array
{
    return ['北部海域', '東部海域', '南部海域', '西部海域', '離島海域', '其他'];
}

/**
 * 記錄登入與 CRUD 操作，概念參考大型港口系統的 audit_logs，
 * 但簡化成適合課堂專案的一張 activity_logs 資料表。
 */
function log_activity(PDO $pdo, string $action, string $description): void
{
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO activity_logs (user_id, action, description)
             VALUES (:user_id, :action, :description)'
        );
        $stmt->execute([
            'user_id' => $_SESSION['user_id'] ?? null,
            'action' => $action,
            'description' => mb_substr($description, 0, 255),
        ]);
    } catch (PDOException $e) {
        // 操作紀錄失敗不應讓主要功能失敗，只寫入伺服器錯誤紀錄。
        error_log('activity log failed: ' . $e->getMessage());
    }
}

/**
 * 驗證並整理觀察紀錄表單。
 * 回傳 [整理後的資料, 錯誤訊息陣列]。
 */
function validate_observation(array $input): array
{
    $data = [
        'species_name' => trim((string)($input['species_name'] ?? '')),
        'scientific_name' => trim((string)($input['scientific_name'] ?? '')),
        'category' => trim((string)($input['category'] ?? '')),
        'sea_area' => trim((string)($input['sea_area'] ?? '')),
        'location' => trim((string)($input['location'] ?? '')),
        'latitude' => trim((string)($input['latitude'] ?? '')),
        'longitude' => trim((string)($input['longitude'] ?? '')),
        'observed_at' => trim((string)($input['observed_at'] ?? '')),
        'quantity' => trim((string)($input['quantity'] ?? '')),
        'conservation_level' => trim((string)($input['conservation_level'] ?? '')),
        'observer' => trim((string)($input['observer'] ?? '')),
        'notes' => trim((string)($input['notes'] ?? '')),
    ];

    $errors = [];

    if ($data['species_name'] === '') {
        $errors[] = '請輸入物種名稱。';
    } elseif (mb_strlen($data['species_name']) > 100) {
        $errors[] = '物種名稱不可超過 100 個字。';
    }

    if (mb_strlen($data['scientific_name']) > 150) {
        $errors[] = '學名不可超過 150 個字。';
    }

    if (!in_array($data['category'], categories(), true)) {
        $errors[] = '請選擇正確的生物類別。';
    }

    if (!in_array($data['sea_area'], sea_areas(), true)) {
        $errors[] = '請選擇正確的海域。';
    }

    if ($data['location'] === '') {
        $errors[] = '請輸入觀察地點。';
    } elseif (mb_strlen($data['location']) > 150) {
        $errors[] = '觀察地點不可超過 150 個字。';
    }

    // 經緯度可留空；若填寫，兩者必須同時填寫且在合理範圍內。
    if (($data['latitude'] === '') !== ($data['longitude'] === '')) {
        $errors[] = '緯度與經度必須同時填寫，或同時留空。';
    } elseif ($data['latitude'] !== '') {
        $latitude = filter_var($data['latitude'], FILTER_VALIDATE_FLOAT);
        $longitude = filter_var($data['longitude'], FILTER_VALIDATE_FLOAT);
        if ($latitude === false || $latitude < -90 || $latitude > 90) {
            $errors[] = '緯度必須介於 -90 到 90 之間。';
        } else {
            $data['latitude'] = $latitude;
        }
        if ($longitude === false || $longitude < -180 || $longitude > 180) {
            $errors[] = '經度必須介於 -180 到 180 之間。';
        } else {
            $data['longitude'] = $longitude;
        }
    } else {
        $data['latitude'] = null;
        $data['longitude'] = null;
    }

    $date = DateTime::createFromFormat('Y-m-d', $data['observed_at']);
    if (!$date || $date->format('Y-m-d') !== $data['observed_at']) {
        $errors[] = '請輸入正確的觀察日期。';
    }

    $quantity = filter_var($data['quantity'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 100000],
    ]);
    if ($quantity === false) {
        $errors[] = '數量必須是 1 以上的整數。';
    } else {
        $data['quantity'] = $quantity;
    }

    if (!in_array($data['conservation_level'], conservation_levels(), true)) {
        $errors[] = '請選擇正確的保育等級。';
    }

    if ($data['observer'] === '') {
        $errors[] = '請輸入觀察者。';
    } elseif (mb_strlen($data['observer']) > 100) {
        $errors[] = '觀察者不可超過 100 個字。';
    }

    if (mb_strlen($data['notes']) > 1000) {
        $errors[] = '備註不可超過 1000 個字。';
    }

    if ($data['scientific_name'] === '') {
        $data['scientific_name'] = null;
    }
    if ($data['notes'] === '') {
        $data['notes'] = null;
    }

    return [$data, $errors];
}
