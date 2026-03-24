<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\BannerRepository;
use Azmall\Admin\CSRF;
use Azmall\Admin\Validation;

$auth = app('auth');
if ($auth) {
    $auth->requireAuth();
}

/** @var BannerRepository|null $bannerRepo */
$bannerRepo = app('banners');

if (!$bannerRepo) {
    echo "Banner repository unavailable.";
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$banner = $id ? $bannerRepo->find($id) : null;

if (!$banner) {
    flash('error', 'Banner not found.');
    redirect(base_url('banners/index.php'));
}

$title = 'Edit Banner';
$errors = [];
$input = $banner;

if (is_post()) {
    if (!CSRF::validate($_POST['_token'] ?? null)) {
        flash('error', 'Session expired. Please try again.');
        redirect(base_url('banners/edit.php?id=' . $id));
    }

    $input = [
        'subtitle_az'    => $_POST['subtitle_az'] ?? '',
        'subtitle_ru'    => $_POST['subtitle_ru'] ?? '',
        'subtitle_en'    => $_POST['subtitle_en'] ?? '',
        'title_az'       => $_POST['title_az'] ?? '',
        'title_ru'       => $_POST['title_ru'] ?? '',
        'title_en'       => $_POST['title_en'] ?? '',
        'description_az' => $_POST['description_az'] ?? '',
        'description_ru' => $_POST['description_ru'] ?? '',
        'description_en' => $_POST['description_en'] ?? '',
        'button_url'     => $_POST['button_url'] ?? '',
        'button_text_az' => $_POST['button_text_az'] ?? '',
        'button_text_ru' => $_POST['button_text_ru'] ?? '',
        'button_text_en' => $_POST['button_text_en'] ?? '',
        'image_path'     => $_POST['image_path'] ?? '',
        'sort_order'     => $_POST['sort_order'] ?? '0',
        'is_active'      => isset($_POST['is_active']) ? '1' : '0',
    ];

    $rules = [
        'subtitle_az'    => 'nullable|string|max:255',
        'subtitle_ru'    => 'nullable|string|max:255',
        'subtitle_en'    => 'nullable|string|max:255',
        'title_az'       => 'required|string|max:255',
        'title_ru'       => 'nullable|string|max:255',
        'title_en'       => 'nullable|string|max:255',
        'description_az' => 'nullable|string',
        'description_ru' => 'nullable|string',
        'description_en' => 'nullable|string',
        'button_url'     => 'nullable|string|max:255',
        'button_text_az' => 'nullable|string|max:100',
        'button_text_ru' => 'nullable|string|max:100',
        'button_text_en' => 'nullable|string|max:100',
        'image_path'     => 'required|string|max:500',
        'sort_order'     => 'nullable|integer|min:0|max:255',
    ];

    $validation = Validation::make($input, $rules);
    $errors = $validation['errors'] ?? [];

    if (!empty($errors)) {
        flash('error', 'Please correct the errors below.');
    } else {
        $bannerRepo->update($id, $input);
        flash('success', 'Banner updated.');
        redirect(base_url('banners/index.php'));
    }
}

$formAction  = base_url('banners/edit.php?id=' . $id);
$submitLabel = 'Save Changes';

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<?php include __DIR__ . '/_form.php'; ?>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
<?php include __DIR__ . '/../views/partials/media-picker.php'; ?>
