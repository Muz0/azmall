<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$allowed = ['az', 'en'];
$lang    = trim((string)($_POST['lang'] ?? $_GET['lang'] ?? 'az'));

if (in_array($lang, $allowed, true)) {
    $_SESSION['admin_ui_lang'] = $lang;
}

$back = $_SERVER['HTTP_REFERER'] ?? base_url('index.php');
header('Location: ' . $back);
exit;
