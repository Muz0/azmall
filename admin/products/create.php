<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\ProductRepository;
use Azmall\Admin\ProductCategoryRepository;
use Azmall\Admin\CSRF;
use Azmall\Admin\Validation;

$auth = app('auth');
if ($auth) { $auth->requireAuth(); }

/** @var ProductRepository|null $productsRepo */
$productsRepo = app('products');
/** @var ProductCategoryRepository|null $catRepo */
$catRepo = app('product_categories');

if (!$productsRepo) {
    flash('error', 'Product repository unavailable.');
    redirect(base_url('products/index.php'));
}

$title = 'New Product';
$errors = [];
$categories = $catRepo ? $catRepo->all() : [];
$formData = [
    'name_az' => '', 'name_ru' => '', 'name_en' => '',
    'slug' => '',
    'description_az' => '', 'description_ru' => '', 'description_en' => '',
    'price' => '', 'sale_price' => '', 'sku' => '', 'brand' => '', 'tags' => '',
    'stock_status' => 'in_stock', 'status' => 'draft',
    'cover' => '', 'sort_order' => '0',
    'categories' => [], 'images' => [], 'variants' => [], 'attributes' => [],
];

if (is_post()) {
    if (!CSRF::validate($_POST['_token'] ?? null)) {
        flash('error', 'Session expired.');
        redirect(base_url('products/create.php'));
    }

    $validation = Validation::make($_POST, [
        'name_az' => 'required|string|min:2|max:255',
        'name_ru' => 'nullable|string|max:255',
        'name_en' => 'nullable|string|max:255',
        'slug' => 'nullable|string|slug|max:255',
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
    } elseif ($productsRepo->existsBySlug($slug)) {
        $errors['slug'][] = 'Slug already exists.';
    }
    $data['slug'] = $slug;

    $data['categories'] = $_POST['categories'] ?? [];
    $data['images'] = array_values(array_filter($_POST['images'] ?? [], fn($v) => trim($v) !== ''));
    $data['variants'] = $_POST['variants'] ?? [];
    $data['attributes'] = $_POST['attributes'] ?? [];

    if (empty($errors)) {
        try {
            $productsRepo->create($data);
            flash('success', 'Product created.');
            redirect(base_url('products/index.php'));
        } catch (\PDOException $e) {
            $errors['general'][] = config('app.debug') ? $e->getMessage() : 'Unable to create product.';
        }
    }

    $formData = array_merge($formData, $data);
}

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<section class="card">
    <h1 class="card__title">New Product</h1>

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert--error"><?= htmlspecialchars(implode(' ', $errors['general'])) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars(base_url('products/create.php')) ?>">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">

        <?php include __DIR__ . '/_form.php'; ?>

        <div class="form__actions">
            <a class="button button--light" href="<?= htmlspecialchars(base_url('products/index.php')) ?>">Cancel</a>
            <button class="button" type="submit">Create Product</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../views/partials/media-picker.php'; ?>
<?php include __DIR__ . '/../views/layout/footer.php'; ?>
