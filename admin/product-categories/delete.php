<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\ProductCategoryRepository;
use Azmall\Admin\CSRF;

$auth = app('auth');
if ($auth) { $auth->requireAuth(); }

if (!is_post()) { redirect(base_url('product-categories/index.php')); }

if (!CSRF::validate($_POST['_token'] ?? null)) {
    flash('error', 'Session expired.');
    redirect(base_url('product-categories/index.php'));
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

/** @var ProductCategoryRepository|null $repo */
$repo = app('product_categories');

if (!$repo) {
    flash('error', 'Unable to delete category.');
    redirect(base_url('product-categories/index.php'));
}

try {
    if ($id > 0 && $repo->delete($id)) {
        flash('success', 'Product category deleted.');
    } else {
        flash('error', 'Category not found or already deleted.');
    }
} catch (\PDOException $e) {
    flash('error', config('app.debug') ? $e->getMessage() : 'Unable to delete category.');
}

redirect(base_url('product-categories/index.php'));
