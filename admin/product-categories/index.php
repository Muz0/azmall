<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\ProductCategoryRepository;
use Azmall\Admin\CSRF;

$auth = app('auth');
if ($auth) { $auth->requireAuth(); }

/** @var ProductCategoryRepository|null $repo */
$repo = app('product_categories');

$title = 'Product Categories';
$tree  = [];

try {
    if ($repo) {
        // Build tree with product counts
        $flat = $repo->allWithCounts();
        $_map = [];
        foreach ($flat as &$_c) { $_c['children'] = []; $_map[$_c['id']] = &$_c; }
        unset($_c);
        foreach ($flat as &$_c) {
            if (!empty($_c['parent_id']) && isset($_map[$_c['parent_id']])) {
                $_map[$_c['parent_id']]['children'][] = &$_c;
            } else {
                $tree[] = &$_c;
            }
        }
        unset($_c, $_map);
    }
} catch (\PDOException $e) {
    flash('error', config('app.debug') ? $e->getMessage() : 'Unable to load product categories.');
}

$csrfToken = CSRF::getToken();

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<section class="card">
    <div class="card__head">
        <h1 class="card__title">Product Categories</h1>
        <a class="button" href="<?= htmlspecialchars(base_url('product-categories/create.php')) ?>">+ New Category</a>
    </div>

    <?php if (empty($tree)): ?>
        <p style="color:#64748b; margin-top:1.5rem;">No product categories yet.</p>
    <?php else: ?>
        <div class="table-responsive" style="margin-top:1.5rem;">
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th style="text-align:center;">Products</th>
                    <th style="text-align:center;">Sort</th>
                    <th style="width:130px;"></th>
                </tr>
                </thead>
                <tbody>
                <?php
                // Flat render helper — outputs parent then indented children
                function renderCatRow(array $cat, bool $isChild, string $csrfToken): void {
                    $nameAz = htmlspecialchars($cat['name_az']);
                    $nameRu = htmlspecialchars($cat['name_ru'] ?? '');
                    $nameEn = htmlspecialchars($cat['name_en'] ?? '');
                    $editUrl   = htmlspecialchars(base_url('product-categories/edit.php?id=' . $cat['id']));
                    $deleteUrl = htmlspecialchars(base_url('product-categories/delete.php'));
                    $count = (int)($cat['product_count'] ?? 0);
                    ?>
                    <tr>
                        <td>
                            <?php if ($isChild): ?>
                                <span style="color:#94a3b8; margin-right:6px; font-size:13px;">↳</span>
                            <?php endif; ?>
                            <span style="font-weight:500;"><?= $nameAz ?></span>
                            <?php if ($nameRu || $nameEn): ?>
                                <div style="font-size:12px; color:#94a3b8; margin-top:1px; <?= $isChild ? 'padding-left:18px;' : '' ?>">
                                    <?php if ($nameRu): ?><span>RU: <?= $nameRu ?></span><?php endif; ?>
                                    <?php if ($nameRu && $nameEn): ?><span style="margin:0 4px;">·</span><?php endif; ?>
                                    <?php if ($nameEn): ?><span>EN: <?= $nameEn ?></span><?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="color:#64748b; font-size:13px; font-family:monospace;"><?= htmlspecialchars($cat['slug']) ?></td>
                        <td style="text-align:center;">
                            <span style="font-size:13px; <?= $count > 0 ? 'color:#0b8ec1; font-weight:500;' : 'color:#94a3b8;' ?>">
                                <?= $count ?>
                            </span>
                        </td>
                        <td style="text-align:center; color:#94a3b8; font-size:13px;"><?= (int)$cat['sort_order'] ?></td>
                        <td>
                            <div style="display:flex; gap:0.4rem; justify-content:flex-end;">
                                <a class="button button--light" href="<?= $editUrl ?>">Edit</a>
                                <form method="post" action="<?= $deleteUrl ?>" onsubmit="return confirm('Delete this category?');" style="display:contents;">
                                    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                                    <button class="button" style="background:#dc2626;" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php
                    foreach ($cat['children'] as $child) {
                        renderCatRow($child, true, $csrfToken);
                    }
                }

                foreach ($tree as $cat) {
                    renderCatRow($cat, false, $csrfToken);
                }
                ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
