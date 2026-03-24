<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\BannerRepository;
use Azmall\Admin\CSRF;

$auth = app('auth');
if ($auth) {
    $auth->requireAuth();
}

/** @var BannerRepository|null $bannerRepo */
$bannerRepo = app('banners');

if (!$bannerRepo) {
    flash('error', 'Banner repository unavailable.');
    header('Location: ' . base_url('index.php'));
    exit;
}

$title   = 'Banner Slides';
$banners = $bannerRepo->all();

include __DIR__ . '/../views/layout/header.php';
?>

<?php include __DIR__ . '/../views/partials/flash.php'; ?>

<section class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
        <h2 class="card__title" style="margin:0;">Banner Slides (<?= count($banners) ?>)</h2>
        <a class="button" href="<?= htmlspecialchars(base_url('banners/create.php')) ?>">New Slide</a>
    </div>

    <?php if (empty($banners)): ?>
        <p style="color:#64748b; margin-top:1.5rem;">No slides yet. <a href="<?= htmlspecialchars(base_url('banners/create.php')) ?>">Add the first one.</a></p>
    <?php else: ?>
        <div class="table-responsive" style="margin-top:1.5rem;">
            <table>
                <thead>
                <tr>
                    <th>Slide</th>
                    <th>Image</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th style="width:140px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($banners as $banner): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($banner['title_az'] ?? '—') ?></strong>
                            <?php if (!empty($banner['title_ru']) && $banner['title_ru'] !== $banner['title_az']): ?>
                                <br><small style="color:#8896a5;"><?= htmlspecialchars($banner['title_ru']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($banner['image_path'])): ?>
                                <?php $imgUrl = site_url($banner['image_path']); ?>
                                <a href="<?= htmlspecialchars($imgUrl) ?>" target="_blank" rel="noopener">
                                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="" style="height:36px; width:64px; object-fit:cover; border-radius:4px; display:block;">
                                </a>
                            <?php else: ?>
                                <span style="color:#94a3b8;">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:#64748b;"><?= (int)$banner['sort_order'] ?></td>
                        <td>
                            <?php if ($banner['is_active']): ?>
                                <span style="font-weight:600; color:#16a34a;">Active</span>
                            <?php else: ?>
                                <span style="color:#94a3b8;">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex; gap:0.5rem;">
                                <a class="button button--light" href="<?= htmlspecialchars(base_url('banners/edit.php?id=' . (int)$banner['id'])) ?>">Edit</a>
                                <form method="post" action="<?= htmlspecialchars(base_url('banners/delete.php')) ?>" onsubmit="return confirm('Delete this slide?');">
                                    <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$banner['id'] ?>">
                                    <button class="button" style="background:#dc2626;" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
