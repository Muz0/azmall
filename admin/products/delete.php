<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\ProductRepository;
use Azmall\Admin\CSRF;

$auth = app('auth');
if ($auth) { $auth->requireAuth(); }

if (!is_post()) { redirect(base_url('products/index.php')); }

if (!CSRF::validate($_POST['_token'] ?? null)) {
    flash('error', 'Session expired.');
    redirect(base_url('products/index.php'));
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

/** @var ProductRepository|null $repo */
$repo = app('products');

if (!$repo) {
    flash('error', 'Unable to delete product.');
    redirect(base_url('products/index.php'));
}

try {
    if ($id > 0 && $repo->delete($id)) {
        flash('success', 'Product deleted.');
    } else {
        flash('error', 'Product not found or already deleted.');
    }
} catch (\PDOException $e) {
    flash('error', config('app.debug') ? $e->getMessage() : 'Unable to delete product.');
}

redirect(base_url('products/index.php'));
