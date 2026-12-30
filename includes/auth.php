<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function current_role(): string
{
    return (string)($_SESSION['role'] ?? 'viewer');
}

function is_admin(): bool
{
    return is_logged_in() && current_role() === 'admin';
}

/** 新增、修改、刪除只允許管理員；一般檢視者只能查詢。 */
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        set_flash('你的帳號是檢視者權限，只能查詢，不能新增、修改或刪除紀錄。');
        redirect('observations.php');
    }
}

function current_display_name(): string
{
    return (string)($_SESSION['display_name'] ?? $_SESSION['username'] ?? '');
}

function role_label(): string
{
    return current_role() === 'admin' ? '管理員' : '檢視者';
}
