<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\ProductRepository;
use Azmall\Admin\ProductCategoryRepository;
use Azmall\Admin\CSRF;

$auth = app('auth');
if ($auth) { $auth->requireAuth(); }

/** @var ProductRepository|null $productsRepo */
$productsRepo = app('products');
/** @var ProductCategoryRepository|null $catRepo */
$catRepo = app('product_categories');

$title = 'Products';

$page = max(1, (int)($_GET['page'] ?? 1));
$filters = [
    'search' => $_GET['search'] ?? '',
    'status' => $_GET['status'] ?? '',
    'category_id' => $_GET['category_id'] ?? '',
];

$result = ['data' => [], 'total' => 0, 'page' => 1, 'last_page' => 1];
$categories = [];

try {
    if ($productsRepo) { $result = $productsRepo->paginate($page, 15, $filters); }
    if ($catRepo) { $categories = $catRepo->all(); }
} catch (\PDOException $e) {
    flash('error', config('app.debug') ? $e->getMessage() : 'Unable to load products.');
}

$csrfToken = CSRF::getToken();

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<section class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
        <h1 class="card__title" style="margin:0;">Products (<?= $result['total'] ?>)</h1>
        <a class="button" href="<?= htmlspecialchars(base_url('products/create.php')) ?>">New Product</a>
    </div>

    <form method="get" style="display:flex; gap:0.75rem; margin-top:1rem; flex-wrap:wrap; align-items:end;">
        <div>
            <input class="form__control" name="search" type="text" placeholder="Search..." value="<?= htmlspecialchars($filters['search']) ?>" style="width:200px;">
        </div>
        <div>
            <select class="form__control" name="status">
                <option value="">All statuses</option>
                <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= $filters['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </div>
        <div>
            <select class="form__control" name="category_id">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)$filters['category_id'] === (int)$c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name_az']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="button" type="submit">Filter</button>
        <?php if ($filters['search'] || $filters['status'] || $filters['category_id']): ?>
            <a class="button button--light" href="<?= htmlspecialchars(base_url('products/index.php')) ?>">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($result['data'])): ?>
        <p style="color:#64748b; margin-top:1.5rem;">No products found.</p>
    <?php else: ?>
        <div class="table-responsive" style="margin-top:1.5rem;">
            <table>
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>SKU</th>
                    <th>Status</th>
                    <th>Stock</th>
                    <th style="width:160px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($result['data'] as $product): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($product['name_az']) ?></strong><br>
                            <small style="color:#8896a5;"><?= htmlspecialchars($product['slug']) ?></small>
                        </td>
                        <td>
                            <?php if ($product['sale_price']): ?>
                                <span style="text-decoration:line-through; color:#8896a5;"><?= number_format((float)$product['price'], 2) ?></span>
                                <strong style="color:#dc2626;"><?= number_format((float)$product['sale_price'], 2) ?> AZN</strong>
                            <?php else: ?>
                                <?= number_format((float)$product['price'], 2) ?> AZN
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($product['sku'] ?? '-') ?></td>
                        <td><span style="text-transform:capitalize; font-weight:600;"><?= htmlspecialchars($product['status']) ?></span></td>
                        <td><span style="text-transform:capitalize;"><?= str_replace('_', ' ', $product['stock_status']) ?></span></td>
                        <td>
                            <div style="display:flex; gap:0.5rem;">
                                <a class="button button--light" href="<?= htmlspecialchars(base_url('products/edit.php?id=' . $product['id'])) ?>">Edit</a>
                                <form method="post" action="<?= htmlspecialchars(base_url('products/delete.php')) ?>" onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                    <button class="button" style="background:#dc2626;" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($result['last_page'] > 1): ?>
            <div style="display:flex; gap:0.5rem; margin-top:1rem; justify-content:center;">
                <?php for ($p = 1; $p <= $result['last_page']; $p++): ?>
                    <?php
                    $qs = http_build_query(array_merge($filters, ['page' => $p]));
                    $isActive = $p === $result['page'];
                    ?>
                    <a href="<?= htmlspecialchars(base_url('products/index.php?' . $qs)) ?>"
                       class="button <?= $isActive ? '' : 'button--light' ?>"
                       style="min-width:2.5rem;"><?= $p ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
