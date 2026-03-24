<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\BannerRepository;
use Azmall\Admin\CSRF;

$auth = app('auth');
if ($auth) {
    $auth->requireAuth();
}

if (!is_post()) {
    redirect(base_url('banners/index.php'));
}

if (!CSRF::validate($_POST['_token'] ?? null)) {
    flash('error', 'Session expired. Please try again.');
    redirect(base_url('banners/index.php'));
}

$id = (int)($_POST['id'] ?? 0);

if (!$id) {
    flash('error', 'Invalid banner ID.');
    redirect(base_url('banners/index.php'));
}

/** @var BannerRepository|null $bannerRepo */
$bannerRepo = app('banners');

if ($bannerRepo) {
    $bannerRepo->delete($id);
    flash('success', 'Banner deleted.');
}

redirect(base_url('banners/index.php'));
