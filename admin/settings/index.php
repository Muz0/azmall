<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\CSRF;
use Azmall\Admin\SiteSettingsRepository;
use Azmall\Admin\Validation;

$auth = app('auth');
if ($auth) {
    $auth->requireAuth();
}

/** @var SiteSettingsRepository|null $settingsRepo */
$settingsRepo = app('site_settings');

if (!$settingsRepo) {
    echo "Site settings repository unavailable.";
    exit;
}

$title = 'Site Settings';
$errors = [];
$settings = $settingsRepo->all();

if (is_post()) {
    if (!CSRF::validate($_POST['_token'] ?? null)) {
        flash('error', 'Session expired. Please try again.');
        redirect(base_url('settings/index.php'));
    }

    $input = [
        'site_name'        => $_POST['site_name'] ?? '',
        'video_thumbnail'  => $_POST['video_thumbnail'] ?? '',
        'facebook_url'     => $_POST['facebook_url'] ?? '',
        'instagram_url'    => $_POST['instagram_url'] ?? '',
        'twitter_url'      => $_POST['twitter_url'] ?? '',
        'linkedin_url'     => $_POST['linkedin_url'] ?? '',
        'tiktok_url'       => $_POST['tiktok_url'] ?? '',
        'telegram_url'     => $_POST['telegram_url'] ?? '',
        'youtube_url'      => $_POST['youtube_url'] ?? '',
        'whatsapp_phone'   => $_POST['whatsapp_phone'] ?? '',
        'contact_phone'    => $_POST['contact_phone'] ?? '',
        'contact_email'    => $_POST['contact_email'] ?? '',
        'contact_address'  => $_POST['contact_address'] ?? '',
        'youtube_video_id' => $_POST['youtube_video_id'] ?? '',
        'google_maps_embed' => $_POST['google_maps_embed'] ?? '',
    ];

    $rules = [
        'site_name'        => 'nullable|string|max:100',
        'video_thumbnail'  => 'nullable|string|max:500',
        'facebook_url'     => 'nullable|string|max:255',
        'instagram_url'    => 'nullable|string|max:255',
        'twitter_url'      => 'nullable|string|max:255',
        'linkedin_url'     => 'nullable|string|max:255',
        'tiktok_url'       => 'nullable|string|max:255',
        'telegram_url'     => 'nullable|string|max:255',
        'youtube_url'      => 'nullable|string|max:255',
        'whatsapp_phone'   => 'nullable|string|max:20',
        'contact_phone'    => 'nullable|string|max:50',
        'contact_email'    => 'nullable|string|max:255',
        'contact_address'  => 'nullable|string|max:500',
        'youtube_video_id' => 'nullable|string|max:100',
        'google_maps_embed' => 'nullable|string',
    ];

    $validation = Validation::make($input, $rules);
    $errors = $validation['errors'] ?? [];

    if (!empty($errors)) {
        flash('error', 'Please correct the errors below.');
        $settings = $input;
    } else {
        $settingsRepo->save($input);
        flash('success', 'Site settings updated.');
        redirect(base_url('settings/index.php'));
    }
}

include __DIR__ . '/../views/layout/header.php';
?>

<?php if ($message = flash('success')): ?>
    <div class="alert alert--success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if ($message = flash('error')): ?>
    <div class="alert alert--danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars(base_url('settings/index.php')) ?>" class="form form--wide">
    <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">

    <section class="card" style="margin-bottom: 1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Site Settings</h2>
        </div>
        <div class="card__body">
            <div class="form-grid">
                <div class="form__group">
                    <label class="form__label" for="site_name">Site Name</label>
                    <input id="site_name" class="form__control" type="text" name="site_name"
                           value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>"
                           placeholder="Azmall">
                    <small class="form__hint">Shown in the browser tab title.</small>
                    <?php if (isset($errors['site_name'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['site_name'][0]) ?></small>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Social Media Links</h2>
        </div>
        <div class="card__body">
            <div class="form-grid">
                <?php
                $socialFields = [
                    'facebook_url'  => ['Facebook URL', 'https://facebook.com/yourpage'],
                    'instagram_url' => ['Instagram URL', 'https://instagram.com/yourpage'],
                    'twitter_url'   => ['X (Twitter) URL', 'https://x.com/yourpage'],
                    'linkedin_url'  => ['LinkedIn URL', 'https://linkedin.com/company/yourpage'],
                    'tiktok_url'    => ['TikTok URL', 'https://tiktok.com/@yourpage'],
                    'telegram_url'  => ['Telegram URL', 'https://t.me/yourpage'],
                    'youtube_url'   => ['YouTube URL', 'https://youtube.com/@yourchannel'],
                ];
                foreach ($socialFields as $field => [$label, $placeholder]):
                ?>
                <div class="form__group">
                    <label class="form__label" for="<?= $field ?>"><?= $label ?></label>
                    <input id="<?= $field ?>" class="form__control" type="url" name="<?= $field ?>"
                           value="<?= htmlspecialchars($settings[$field] ?? '') ?>"
                           placeholder="<?= htmlspecialchars($placeholder) ?>">
                    <?php if (isset($errors[$field][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors[$field][0]) ?></small>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Contact Information</h2>
        </div>
        <div class="card__body">
            <div class="form-grid">
                <div class="form__group">
                    <label class="form__label" for="whatsapp_phone">WhatsApp Phone</label>
                    <input id="whatsapp_phone" class="form__control" type="text" name="whatsapp_phone"
                           value="<?= htmlspecialchars($settings['whatsapp_phone'] ?? '') ?>"
                           placeholder="994XXXXXXXXX">
                    <small class="form__hint">International format without + sign (e.g. 994501234567)</small>
                    <?php if (isset($errors['whatsapp_phone'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['whatsapp_phone'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group">
                    <label class="form__label" for="contact_phone">Contact Phone</label>
                    <input id="contact_phone" class="form__control" type="text" name="contact_phone"
                           value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>"
                           placeholder="+994 50 123 45 67">
                    <?php if (isset($errors['contact_phone'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['contact_phone'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group">
                    <label class="form__label" for="contact_email">Contact Email</label>
                    <input id="contact_email" class="form__control" type="email" name="contact_email"
                           value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>"
                           placeholder="info@example.com">
                    <?php if (isset($errors['contact_email'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['contact_email'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group" style="grid-column: 1 / -1;">
                    <label class="form__label" for="contact_address">Contact Address</label>
                    <textarea id="contact_address" class="form__control" name="contact_address" rows="2"
                              placeholder="Your business address"><?= htmlspecialchars($settings['contact_address'] ?? '') ?></textarea>
                    <?php if (isset($errors['contact_address'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['contact_address'][0]) ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Embeds</h2>
        </div>
        <div class="card__body">
            <div class="form-grid">
                  <div class="form__group"  style="grid-column: 1 / -1;">
                    <label class="form__label" for="video_thumbnail">YouTube Video Thumbnail (Homepage)</label>
                    <div class="input-with-actions">
                        <input id="video_thumbnail" class="form__control" type="text" name="video_thumbnail"
                               value="<?= htmlspecialchars($settings['video_thumbnail'] ?? '') ?>"
                               placeholder="assets/images/banner-video.png">
                        <button type="button" class="button button--light" data-open-media-picker="#video_thumbnail">Upload / choose</button>
                    </div>
                    <small class="form__hint">Thumbnail shown next to the banner slider. Leave empty to use the default image.</small>
                    <?php if (isset($errors['video_thumbnail'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['video_thumbnail'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group"  style="grid-column: 1 / -1;">
                    <label class="form__label" for="youtube_video_id">YouTube Video ID (Homepage)</label>
                    <input id="youtube_video_id" class="form__control" type="text" name="youtube_video_id"
                           value="<?= htmlspecialchars($settings['youtube_video_id'] ?? '') ?>"
                           placeholder="bRkCaokU3tA">
                    <small class="form__hint">The ID from the YouTube URL (e.g. youtube.com/watch?v=<strong>bRkCaokU3tA</strong>)</small>
                    <?php if (isset($errors['youtube_video_id'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['youtube_video_id'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group"  style="grid-column: 1 / -1;">
                    <label class="form__label" for="google_maps_embed">Google Maps Embed URL (Contact Page)</label>
                    <input id="google_maps_embed" class="form__control" type="url" name="google_maps_embed"
                           value="<?= htmlspecialchars($settings['google_maps_embed'] ?? '') ?>"
                           placeholder="https://www.google.com/maps/embed?pb=...">
                    <small class="form__hint">Paste the full embed URL from Google Maps (Share &rarr; Embed a map &rarr; copy the src URL)</small>
                    <?php if (isset($errors['google_maps_embed'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['google_maps_embed'][0]) ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <div class="form__actions">
        <button type="submit" class="button button--primary">Save Settings</button>
    </div>
</form>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
<?php include __DIR__ . '/../views/partials/media-picker.php'; ?>
