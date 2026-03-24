<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\ProductCategoryRepository;
use Azmall\Admin\CSRF;
use Azmall\Admin\Validation;

$auth = app('auth');
if ($auth) { $auth->requireAuth(); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/** @var ProductCategoryRepository|null $repo */
$repo = app('product_categories');

if (!$repo) {
    flash('error', 'Repository unavailable.');
    redirect(base_url('product-categories/index.php'));
}

$category = $repo->find($id);
if (!$category) {
    flash('error', 'Category not found.');
    redirect(base_url('product-categories/index.php'));
}

$title = 'Edit Product Category';
$errors = [];
$allCategories = $repo->all();
$formData = [
    'name_az' => $category['name_az'], 'name_ru' => $category['name_ru'] ?? '',
    'name_en' => $category['name_en'] ?? '', 'slug' => $category['slug'],
    'parent_id' => $category['parent_id'] ?? '', 'sort_order' => $category['sort_order'] ?? 0,
];

if (is_post()) {
    if (!CSRF::validate($_POST['_token'] ?? null)) {
        flash('error', 'Session expired.');
        redirect(base_url('product-categories/edit.php?id=' . $id));
    }

    $validation = Validation::make($_POST, [
        'name_az' => 'required|string|min:2|max:255',
        'name_ru' => 'nullable|string|max:255',
        'name_en' => 'nullable|string|max:255',
        'slug' => 'required|string|slug|max:255',
        'parent_id' => 'nullable|integer',
        'sort_order' => 'nullable|integer',
    ]);
    $data = $validation['data'] ?? [];
    $errors = $validation['errors'] ?? [];

    $slug = trim((string)($data['slug'] ?? '')) ?: slugify((string)($data['name_az'] ?? ''));
    if ($slug === '') {
        $errors['slug'][] = 'Unable to generate slug.';
    } elseif ($repo->existsBySlug($slug, $id)) {
        $errors['slug'][] = 'Slug already exists.';
    }
    $data['slug'] = $slug;

    if (empty($errors)) {
        try {
            $repo->update($id, $data);
            flash('success', 'Product category updated.');
            redirect(base_url('product-categories/index.php'));
        } catch (\PDOException $e) {
            $errors['general'][] = config('app.debug') ? $e->getMessage() : 'Unable to update category.';
        }
    }

    $formData = array_merge($formData, $data);
}

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<section class="card">
    <h1 class="card__title">Edit Product Category</h1>

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert--error"><?= htmlspecialchars(implode(' ', $errors['general'])) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars(base_url('product-categories/edit.php?id=' . $id)) ?>">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">

        <div class="form__group">
            <label class="form__label" for="name_az">Name (AZ) *</label>
            <input class="form__control" id="name_az" name="name_az" type="text" required value="<?= htmlspecialchars($formData['name_az']) ?>">
            <?php if ($e = field_error($errors, 'name_az')): ?><small style="color:#dc2626;"><?= htmlspecialchars($e) ?></small><?php endif; ?>
        </div>

        <div class="form-grid">
            <div class="form__group">
                <label class="form__label" for="name_ru">Name (RU)</label>
                <input class="form__control" id="name_ru" name="name_ru" type="text" value="<?= htmlspecialchars($formData['name_ru']) ?>">
            </div>
            <div class="form__group">
                <label class="form__label" for="name_en">Name (EN)</label>
                <input class="form__control" id="name_en" name="name_en" type="text" value="<?= htmlspecialchars($formData['name_en']) ?>">
            </div>
        </div>

        <div class="form__group">
            <label class="form__label" for="slug">Slug</label>
            <input class="form__control" id="slug" name="slug" type="text" value="<?= htmlspecialchars($formData['slug']) ?>">
            <?php if ($e = field_error($errors, 'slug')): ?><small style="color:#dc2626; display:block;"><?= htmlspecialchars($e) ?></small><?php endif; ?>
        </div>

        <div class="form-grid">
            <div class="form__group">
                <label class="form__label" for="parent_id">Parent Category</label>
                <select class="form__control" id="parent_id" name="parent_id">
                    <option value="">— None (top-level) —</option>
                    <?= category_tree_options($allCategories, $formData['parent_id'] ?? '', $id) ?>
                </select>
            </div>
            <div class="form__group">
                <label class="form__label" for="sort_order">Sort Order</label>
                <input class="form__control" id="sort_order" name="sort_order" type="number" value="<?= htmlspecialchars((string)$formData['sort_order']) ?>">
            </div>
        </div>

        <div class="form__actions">
            <a class="button button--light" href="<?= htmlspecialchars(base_url('product-categories/index.php')) ?>">Cancel</a>
            <button class="button" type="submit">Save Changes</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
