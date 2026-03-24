<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use Azmall\Admin\PostRepository;
use Azmall\Admin\ProductRepository;
use Azmall\Admin\ProductCategoryRepository;

$auth = app('auth');

if ($auth) {
    $auth->requireAuth();
}

$title = 'Dashboard';
/** @var PostRepository|null $postsRepo */
$postsRepo = app('posts');
/** @var ProductRepository|null $productsRepo */
$productsRepo = app('products');
/** @var ProductCategoryRepository|null $catRepo */
$catRepo = app('product_categories');

$postStats    = ['total' => 0, 'published' => 0, 'drafts' => 0];
$productStats = ['total' => 0, 'published' => 0, 'drafts' => 0, 'categories' => 0];
$recentProducts = [];

try {
    if ($postsRepo instanceof PostRepository) {
        $postStats['total']     = $postsRepo->countAll();
        $postStats['published'] = $postsRepo->countPublished();
        $postStats['drafts']    = $postsRepo->countDrafts();
    }
    if ($productsRepo instanceof ProductRepository) {
        $productStats['total']     = $productsRepo->countAll();
        $productStats['published'] = $productsRepo->countPublished();
        $productStats['drafts']    = $productsRepo->countDrafts();
        $recentProducts            = $productsRepo->latest(8);
    }
    if ($catRepo instanceof ProductCategoryRepository) {
        $productStats['categories'] = $catRepo->countAll();
    }
} catch (\PDOException $exception) {
    if (config('app.debug', false)) {
        flash('error', 'Database error: ' . $exception->getMessage());
    } else {
        flash('error', 'Unable to load statistics.');
    }
}

include __DIR__ . '/views/layout/header.php';
?>

<?php include __DIR__ . '/views/partials/flash.php'; ?>

<!-- Store stats -->
<section class="stats" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat">
        <span class="stat__label">All Products</span>
        <span class="stat__value"><?= htmlspecialchars((string)$productStats['total']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">Published</span>
        <span class="stat__value"><?= htmlspecialchars((string)$productStats['published']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">Drafts</span>
        <span class="stat__value"><?= htmlspecialchars((string)$productStats['drafts']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">Categories</span>
        <span class="stat__value"><?= htmlspecialchars((string)$productStats['categories']) ?></span>
    </div>
</section>

<!-- Content stats (secondary) -->
<section style="display:grid; grid-template-columns: repeat(3, 1fr); gap:0.75rem; margin-bottom:1.5rem;">
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:0.85rem 1rem;">
        <span style="display:block; font-size:0.75rem; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:0.04em;">Blog Posts</span>
        <span style="display:block; font-size:1.4rem; font-weight:700; color:#334155; margin-top:0.2rem;"><?= htmlspecialchars((string)$postStats['total']) ?></span>
    </div>
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:0.85rem 1rem;">
        <span style="display:block; font-size:0.75rem; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:0.04em;">Published Posts</span>
        <span style="display:block; font-size:1.4rem; font-weight:700; color:#334155; margin-top:0.2rem;"><?= htmlspecialchars((string)$postStats['published']) ?></span>
    </div>
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:0.85rem 1rem;">
        <span style="display:block; font-size:0.75rem; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:0.04em;">Draft Posts</span>
        <span style="display:block; font-size:1.4rem; font-weight:700; color:#334155; margin-top:0.2rem;"><?= htmlspecialchars((string)$postStats['drafts']) ?></span>
    </div>
</section>

<!-- Quick actions -->
<section class="card">
    <h2 class="card__title" style="margin:0 0 0.85rem;">Quick Actions</h2>
    <div style="display:flex; gap:0.6rem; flex-wrap:wrap; align-items:center;">
        <a class="button" href="<?= htmlspecialchars(base_url('products/create.php')) ?>">+ New Product</a>
        <a class="button button--light" href="<?= htmlspecialchars(base_url('products/index.php')) ?>">All Products</a>
        <a class="button button--light" href="<?= htmlspecialchars(base_url('product-categories/index.php')) ?>">Categories</a>
        <a class="button button--light" href="<?= htmlspecialchars(base_url('banners/index.php')) ?>">Banners</a>
        <span style="width:1px; height:1.5rem; background:#e2e8f0; margin:0 0.2rem;"></span>
        <a class="button button--light" href="<?= htmlspecialchars(base_url('posts/create.php')) ?>">+ New Post</a>
        <a class="button button--light" href="<?= htmlspecialchars(base_url('posts/index.php')) ?>">All Posts</a>
    </div>
</section>

<!-- Recent products -->
<section class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 class="card__title" style="margin:0;">Recent Products</h2>
        <a class="button" href="<?= htmlspecialchars(base_url('products/create.php')) ?>">+ New Product</a>
    </div>

    <?php if (empty($recentProducts)): ?>
        <p style="color:#64748b; margin-top:1rem;">No products yet. Add your first product to get started.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Added</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentProducts as $product): ?>
                    <?php
                        $cats = array_column($product['categories'] ?? [], 'name_az');
                        $catLabel = $cats ? implode(', ', $cats) : '—';
                        $price = isset($product['price']) ? number_format((float)$product['price'], 2) . ' ₼' : '—';
                        $status = $product['status'] ?? 'draft';
                        $statusColor = $status === 'published' ? '#16a34a' : '#94a3b8';
                    ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($product['name_az'] ?? '') ?></strong><br>
                            <small style="color:#8896a5;"><?= htmlspecialchars($product['slug'] ?? '') ?></small>
                        </td>
                        <td><?= htmlspecialchars($price) ?></td>
                        <td style="color:#64748b;"><?= htmlspecialchars($catLabel) ?></td>
                        <td>
                            <span style="font-weight:600; color:<?= $statusColor ?>; text-transform:capitalize;"><?= htmlspecialchars($status) ?></span>
                        </td>
                        <td style="white-space:nowrap; color:#64748b;"><?= htmlspecialchars(substr($product['created_at'] ?? '', 0, 10)) ?></td>
                        <td>
                            <a href="<?= htmlspecialchars(base_url('products/edit.php?id=' . (int)$product['id'])) ?>" style="font-size:0.85rem;">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
