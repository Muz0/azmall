<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\CategoryRepository;
use Azmall\Admin\CSRF;
use Azmall\Admin\PostRepository;
use Azmall\Admin\Validation;

$auth = app('auth');
$currentUser = $auth?->user();

if ($auth) {
    $auth->requireAuth();
}

/** @var CategoryRepository|null $categoriesRepo */
$categoriesRepo = app('categories');
/** @var PostRepository|null $postsRepo */
$postsRepo = app('posts');

$categories = $categoriesRepo ? $categoriesRepo->all() : [];
$title = 'Create Post';
$errors = [];

$languages = [
    'az' => 'Azerbaijani',
    'ru' => 'Russian',
    'en' => 'English',
];

$formData = [
    'slug' => '',
    'status' => 'draft',
    'published_at' => '',
    'categories' => [],
    'accepts_comments' => true,
    'author_name' => $currentUser['username'] ?? 'Admin',
];

foreach ($languages as $code => $label) {
    $formData["title_{$code}"] = '';
    $formData["summary_{$code}"] = '';
    $formData["content_{$code}"] = '';
    $formData["cover_image_{$code}"] = '';
    $formData["graphic_content_{$code}"] = '';
}

if (is_post()) {
    if (!CSRF::validate($_POST['_token'] ?? null)) {
        flash('error', 'Session expired. Please try again.');
        redirect(base_url('posts/create.php'));
    }

    $input = $_POST;
    $input['categories'] = $input['categories'] ?? [];

    $rules = [
        'slug' => 'nullable|string|slug|max:255',
        'status' => 'required|string|in:draft,published',
        'published_at' => 'nullable|string',
        'categories' => 'nullable|array',
        'accepts_comments' => 'nullable|string|in:on',
        'author_name' => 'required|string|min:2|max:191',
    ];

    foreach ($languages as $code => $label) {
        $rules["title_{$code}"] = $code === 'az'
            ? 'required|string|min:3|max:255'
            : 'nullable|string|max:255';
        $rules["summary_{$code}"] = 'nullable|string|max:500';
        $rules["content_{$code}"] = $code === 'az'
            ? 'required|string|min:10'
            : 'nullable|string|min:10';
        $rules["cover_image_{$code}"] = 'nullable|string|max:255';
        $rules["graphic_content_{$code}"] = 'nullable|string|max:255';
    }

    $validation = Validation::make($input, $rules);
    $data = $validation['data'] ?? [];
    $errors = $validation['errors'] ?? [];

    $data['slug'] = trim((string)($data['slug'] ?? ''));
    $data['status'] = (string)($data['status'] ?? 'draft');
    $data['author_name'] = trim((string)($data['author_name'] ?? ''));

    foreach ($languages as $code => $label) {
        $titleKey = "title_{$code}";
        $summaryKey = "summary_{$code}";
        $contentKey = "content_{$code}";
        $coverKey = "cover_image_{$code}";
        $graphicKey = "graphic_content_{$code}";

        $data[$titleKey] = trim((string)($data[$titleKey] ?? ''));

        $summaryValue = $data[$summaryKey] ?? null;
        if (is_string($summaryValue)) {
            $summaryValue = trim($summaryValue);
        }
        $data[$summaryKey] = $summaryValue === '' ? null : $summaryValue;

        $data[$contentKey] = (string)($data[$contentKey] ?? '');

        $coverValue = $data[$coverKey] ?? null;
        if (is_string($coverValue)) {
            $coverValue = trim($coverValue);
        }
        $data[$coverKey] = $coverValue === '' ? null : $coverValue;

        $graphicValue = $data[$graphicKey] ?? null;
        if (is_string($graphicValue)) {
            $graphicValue = trim($graphicValue);
        }
        $data[$graphicKey] = $graphicValue === '' ? null : $graphicValue;
    }

    foreach (['title', 'summary', 'content', 'cover_image', 'graphic_content'] as $field) {
        $sourceKey = "{$field}_az";
        foreach ($languages as $code => $label) {
            if ($code === 'az') {
                continue;
            }
            $targetKey = "{$field}_{$code}";
            $value = $data[$targetKey];
            $isEmpty = $field === 'content'
                ? ($value === '' || $value === null)
                : ($value === null || $value === '');
            if ($isEmpty) {
                $data[$targetKey] = $data[$sourceKey];
            }
        }
    }

    $data['categories'] = array_values(array_unique(
        array_map(static fn($value) => (int)$value, (array)($data['categories'] ?? []))
    ));
    $data['accepts_comments'] = isset($input['accepts_comments']) && $input['accepts_comments'] === 'on';

    $slug = $data['slug'] ?: slugify((string)$data['title_az']);
    if ($slug === '') {
        $errors['slug'][] = 'Unable to generate slug. Please provide one manually.';
    } elseif ($postsRepo && $postsRepo->existsBySlug($slug)) {
        $errors['slug'][] = 'Slug already exists. Choose a different value.';
    }
    $data['slug'] = $slug;

    $publishedInput = $_POST['published_at'] ?? '';
    $data['published_at'] = null;

    if ($publishedInput !== '') {
        $dateTime = \DateTime::createFromFormat('Y-m-d\TH:i', $publishedInput)
            ?: \DateTime::createFromFormat('Y-m-d H:i:s', $publishedInput);

        if ($dateTime === false) {
            $errors['published_at'][] = 'Invalid date/time format.';
        } else {
            $data['published_at'] = $dateTime->format('Y-m-d H:i:s');
        }
    }

    if (empty($errors) && $postsRepo instanceof PostRepository) {
        try {
            $payload = [
                'slug' => $data['slug'],
                'status' => $data['status'],
                'published_at' => $data['published_at'],
                'categories' => $data['categories'],
                'accepts_comments' => $data['accepts_comments'],
                'author_name' => $data['author_name'] ?: ($currentUser['username'] ?? 'Admin'),
            ];

            foreach ($languages as $code => $label) {
                $payload["title_{$code}"] = $data["title_{$code}"];
                $payload["summary_{$code}"] = $data["summary_{$code}"];
                $payload["content_{$code}"] = $data["content_{$code}"];
                $payload["cover_image_{$code}"] = $data["cover_image_{$code}"];
                $payload["graphic_content_{$code}"] = $data["graphic_content_{$code}"];
            }

            $postsRepo->create($payload);

            flash('success', 'Post created successfully.');
            redirect(base_url('posts/index.php'));
        } catch (\PDOException $exception) {
            $errors['general'][] = config('app.debug', false)
                ? $exception->getMessage()
                : 'Unable to create post. Please try again.';
        }
    }

    $formData = array_merge($formData, [
        'slug' => $data['slug'] ?? '',
        'status' => $data['status'] ?? 'draft',
        'published_at' => $publishedInput,
        'categories' => $data['categories'] ?? [],
        'accepts_comments' => (bool)($data['accepts_comments'] ?? false),
        'author_name' => $data['author_name'] ?? ($currentUser['username'] ?? 'Admin'),
    ]);

    foreach ($languages as $code => $label) {
        $formData["title_{$code}"] = $data["title_{$code}"] ?? '';
        $formData["summary_{$code}"] = $data["summary_{$code}"] ?? '';
        $formData["content_{$code}"] = $data["content_{$code}"] ?? '';
        $formData["cover_image_{$code}"] = $data["cover_image_{$code}"] ?? '';
        $formData["graphic_content_{$code}"] = $data["graphic_content_{$code}"] ?? '';
    }
}

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<section class="card">
    <h1 class="card__title">Create New Post</h1>

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert--error">
            <?= htmlspecialchars(implode(' ', $errors['general'])) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars(base_url('posts/create.php')) ?>">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">

        <?php include __DIR__ . '/_form.php'; ?>

        <div class="form__actions">
            <a class="button button--light" href="<?= htmlspecialchars(base_url('posts/index.php')) ?>">Cancel</a>
            <button class="button" type="submit">Create Post</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../views/partials/media-picker.php'; ?>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
