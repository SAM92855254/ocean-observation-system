<?php
declare(strict_types=1);
// 使用前需先準備 $data（陣列）、$errors（陣列）、$submitText（字串）。
?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <strong>請修正以下問題：</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="card form-card">
    <?= csrf_field() ?>

    <div class="form-grid">
        <label>
            物種名稱 *
            <input type="text" name="species_name" maxlength="100" required
                   value="<?= e((string)($data['species_name'] ?? '')) ?>" placeholder="例如：綠蠵龜">
        </label>

        <label>
            學名
            <input type="text" name="scientific_name" maxlength="150"
                   value="<?= e((string)($data['scientific_name'] ?? '')) ?>" placeholder="例如：Chelonia mydas">
        </label>

        <label>
            生物類別 *
            <select name="category" required>
                <option value="">請選擇</option>
                <?php foreach (categories() as $category): ?>
                    <option value="<?= e($category) ?>" <?= (($data['category'] ?? '') === $category) ? 'selected' : '' ?>>
                        <?= e($category) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            保育等級 *
            <select name="conservation_level" required>
                <option value="">請選擇</option>
                <?php foreach (conservation_levels() as $level): ?>
                    <option value="<?= e($level) ?>" <?= (($data['conservation_level'] ?? '') === $level) ? 'selected' : '' ?>>
                        <?= e($level) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            海域 *
            <select name="sea_area" required>
                <option value="">請選擇</option>
                <?php foreach (sea_areas() as $seaArea): ?>
                    <option value="<?= e($seaArea) ?>" <?= (($data['sea_area'] ?? '') === $seaArea) ? 'selected' : '' ?>>
                        <?= e($seaArea) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            觀察地點 *
            <input type="text" name="location" maxlength="150" required
                   value="<?= e((string)($data['location'] ?? '')) ?>" placeholder="例如：小琉球花瓶岩">
        </label>

        <label>
            緯度（地圖用，可留空）
            <input type="number" name="latitude" step="any" min="-90" max="90"
                   value="<?= e((string)($data['latitude'] ?? '')) ?>" placeholder="例如：22.3490000">
        </label>

        <label>
            經度（地圖用，可留空）
            <input type="number" name="longitude" step="any" min="-180" max="180"
                   value="<?= e((string)($data['longitude'] ?? '')) ?>" placeholder="例如：120.3650000">
        </label>

        <label>
            觀察日期 *
            <input type="date" name="observed_at" required
                   value="<?= e((string)($data['observed_at'] ?? date('Y-m-d'))) ?>">
        </label>

        <label>
            數量 *
            <input type="number" name="quantity" min="1" max="100000" required
                   value="<?= e((string)($data['quantity'] ?? 1)) ?>">
        </label>

        <label>
            觀察者 *
            <input type="text" name="observer" maxlength="100" required
                   value="<?= e((string)($data['observer'] ?? current_display_name())) ?>" placeholder="例如：王小明">
        </label>
    </div>

    <label>
        備註
        <textarea name="notes" rows="4" maxlength="1000" placeholder="記錄行為、環境或特殊狀況"><?= e((string)($data['notes'] ?? '')) ?></textarea>
    </label>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= e($submitText) ?></button>
        <a href="observations.php" class="btn btn-secondary">取消</a>
    </div>
</form>
