<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\ProductRepository;
use Azmall\Admin\ProductCategoryRepository;
use Azmall\Admin\CSRF;
use Azmall\Admin\Validation;

$auth = app('auth');
if ($auth) { $auth->requireAuth(); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/** @var ProductRepository|null $productsRepo */
$productsRepo = app('products');
/** @var ProductCategoryRepository|null $catRepo */
$catRepo = app('product_categories');

if (!$productsRepo) {
    flash('error', 'Product repository unavailable.');
    redirect(base_url('products/index.php'));
}

$product = $productsRepo->find($id);
if (!$product) {
    flash('error', 'Product not found.');
    redirect(base_url('products/index.php'));
}

$title = 'Edit Product';
$errors = [];
$categories = $catRepo ? $catRepo->all() : [];
$formData = [
    'name_az' => $product['name_az'], 'name_ru' => $product['name_ru'] ?? '',
    'name_en' => $product['name_en'] ?? '', 'slug' => $product['slug'],
    'description_az' => $product['description_az'] ?? '',
    'description_ru' => $product['description_ru'] ?? '',
    'description_en' => $product['description_en'] ?? '',
    'price' => $product['price'], 'sale_price' => $product['sale_price'] ?? '',
    'sku' => $product['sku'] ?? '', 'brand' => $product['brand'] ?? '', 'tags' => $product['tags'] ?? '',
    'stock_status' => $product['stock_status'], 'status' => $product['status'],
    'cover' => $product['cover'] ?? '', 'sort_order' => $product['sort_order'] ?? 0,
    'categories' => array_map(fn($c) => $c['id'], $product['categories'] ?? []),
    'images' => array_map(fn($img) => $img['url'], $product['images'] ?? []),
    'variants' => $product['variants'] ?? [],
    'attributes' => $product['attributes'] ?? [],
];

if (is_post()) {
    if (!CSRF::validate($_POST['_token'] ?? null)) {
        flash('error', 'Session expired.');
        redirect(base_url('products/edit.php?id=' . $id));
    }

    $validation = Validation::make($_POST, [
        'name_az' => 'required|string|min:2|max:255',
        'name_ru' => 'nullable|string|max:255',
        'name_en' => 'nullable|string|max:255',
        'slug' => 'required|string|slug|max:255',
        'description_az' => 'nullable|string',
        'description_ru' => 'nullable|string',
        'description_en' => 'nullable|string',
        'price' => 'required|numeric',
        'sale_price' => 'nullable|numeric',
        'sku' => 'nullable|string|max:100',
        'brand' => 'nullable|string|max:255',
        'tags' => 'nullable|string|max:500',
        'stock_status' => 'required|string',
        'status' => 'required|string',
        'cover' => 'nullable|string|max:500',
        'sort_order' => 'nullable|integer',
    ]);
    $data = $validation['data'] ?? [];
    $errors = $validation['errors'] ?? [];

    $slug = trim((string)($data['slug'] ?? '')) ?: slugify((string)($data['name_az'] ?? ''));
    if ($slug === '') {
        $errors['slug'][] = 'Unable to generate slug.';
    } elseif ($productsRepo->existsBySlug($slug, $id)) {
        $errors['slug'][] = 'Slug already exists.';
    }
    $data['slug'] = $slug;

    $data['categories'] = $_POST['categories'] ?? [];
    $data['images'] = array_values(array_filter($_POST['images'] ?? [], fn($v) => trim($v) !== ''));
    $data['variants'] = $_POST['variants'] ?? [];
    $data['attributes'] = $_POST['attributes'] ?? [];

    if (empty($errors)) {
        try {
            $productsRepo->update($id, $data);
            flash('success', 'Product updated.');
            redirect(base_url('products/index.php'));
        } catch (\PDOException $e) {
            $errors['general'][] = config('app.debug') ? $e->getMessage() : 'Unable to update product.';
        }
    }

    $formData = array_merge($formData, $data);
}

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<section class="card">
    <h1 class="card__title">Edit Product</h1>

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert--error"><?= htmlspecialchars(implode(' ', $errors['general'])) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars(base_url('products/edit.php?id=' . $id)) ?>">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">

        <?php include __DIR__ . '/_form.php'; ?>

        <div class="form__actions">
            <a class="button button--light" href="<?= htmlspecialchars(base_url('products/index.php')) ?>">Cancel</a>
            <button class="button" type="submit">Save Changes</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../views/partials/media-picker.php'; ?>
<?php include __DIR__ . '/../views/layout/footer.php'; ?>
