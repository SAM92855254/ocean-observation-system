<?php
declare(strict_types=1);

/**
 * 列表頁與 CSV 匯出共用同一組搜尋條件，避免兩邊結果不一致。
 * 回傳 [keyword, category, level, seaArea, whereSql, params]。
 */
function observation_filter_sql(array $input): array
{
    $keyword = trim((string)($input['q'] ?? ''));
    $category = trim((string)($input['category'] ?? ''));
    $level = trim((string)($input['level'] ?? ''));
    $seaArea = trim((string)($input['sea_area'] ?? ''));

    $where = [];
    $params = [];

    if ($keyword !== '') {
        // PDO 原生預處理不允許同一個命名參數重複使用，所以每個欄位用不同參數名。
        $where[] = '(species_name LIKE :keyword_species OR scientific_name LIKE :keyword_scientific OR location LIKE :keyword_location OR observer LIKE :keyword_observer)';
        $likeKeyword = '%' . $keyword . '%';
        $params['keyword_species'] = $likeKeyword;
        $params['keyword_scientific'] = $likeKeyword;
        $params['keyword_location'] = $likeKeyword;
        $params['keyword_observer'] = $likeKeyword;
    }

    if (in_array($category, categories(), true)) {
        $where[] = 'category = :category';
        $params['category'] = $category;
    } else {
        $category = '';
    }

    if (in_array($level, conservation_levels(), true)) {
        $where[] = 'conservation_level = :level';
        $params['level'] = $level;
    } else {
        $level = '';
    }

    if (in_array($seaArea, sea_areas(), true)) {
        $where[] = 'sea_area = :sea_area';
        $params['sea_area'] = $seaArea;
    } else {
        $seaArea = '';
    }

    $whereSql = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);

    return [$keyword, $category, $level, $seaArea, $whereSql, $params];
}
