<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? '海洋生物觀察紀錄管理系統';
$extraHead = $extraHead ?? '';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?>｜海洋生物觀察紀錄</title>
    <link rel="stylesheet" href="assets/style.css">
    <?= $extraHead ?>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= is_logged_in() ? 'dashboard.php' : 'login.php' ?>">
            <span class="brand-icon">🌊</span>
            <span>海洋生物觀察紀錄</span>
        </a>
        <?php if (is_logged_in()): ?>
            <nav class="main-nav">
                <a href="dashboard.php">總覽</a>
                <a href="observations.php">觀察紀錄</a>
                <a href="map.php">地圖</a>
                <a href="analytics.php">統計圖表</a>
                <?php if (is_admin()): ?>
                    <a href="observation_add.php">新增紀錄</a>
                    <a href="activity_logs.php">操作紀錄</a>
                <?php endif; ?>
                <span class="user-name"><?= e(current_display_name()) ?>（<?= e(role_label()) ?>）</span>
                <form method="post" action="logout.php" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-light btn-small">登出</button>
                </form>
            </nav>
        <?php endif; ?>
    </div>
</header>
<main class="container page">
    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="alert alert-success"><?= e((string)$_SESSION['flash_message']) ?></div>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>
