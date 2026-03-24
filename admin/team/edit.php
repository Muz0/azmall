<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use Azmall\Admin\CSRF;
use Azmall\Admin\TeamRepository;
use Azmall\Admin\Validation;

$auth = app('auth');
if ($auth) {
    $auth->requireAuth();
}

/** @var TeamRepository|null $teamRepo */
$teamRepo = app('team');

if (!$teamRepo) {
    echo "Team repository unavailable.";
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$member = $id ? $teamRepo->find($id) : null;

if (!$member) {
    flash('error', 'Team member not found.');
    redirect(base_url('team/index.php'));
}

$title = 'Edit team member';
$errors = [];

if (is_post()) {
    if (!CSRF::validate($_POST['_token'] ?? null)) {
        flash('error', 'Session expired. Please try again.');
        redirect(base_url('team/edit.php?id=' . $id));
    }

    $input = $_POST;
    $rules = [
        'name_az' => 'required|string|min:2|max:191',
        'name_ru' => 'nullable|string|max:191',
        'name_en' => 'nullable|string|max:191',
        'role_az' => 'required|string|min:2|max:191',
        'role_ru' => 'nullable|string|max:191',
        'role_en' => 'nullable|string|max:191',
        'description' => 'nullable|string|max:500',
        'photo_url' => 'required|string|min:5|max:255',
        'position' => 'nullable|integer|min:0|max:1000',
    ];

    $validation = Validation::make($input, $rules);
    $errors = $validation['errors'] ?? [];

    if (!empty($errors)) {
        flash('error', 'Please correct the errors below.');
    } else {
        $teamRepo->update($id, [
            'name_az'     => trim((string)$input['name_az']),
            'name_ru'     => trim((string)($input['name_ru'] ?? '')),
            'name_en'     => trim((string)($input['name_en'] ?? '')),
            'role_az'     => trim((string)$input['role_az']),
            'role_ru'     => trim((string)($input['role_ru'] ?? '')),
            'role_en'     => trim((string)($input['role_en'] ?? '')),
            'description' => trim((string)($input['description'] ?? '')),
            'photo_url'   => trim((string)$input['photo_url']),
            'position'    => isset($input['position']) && $input['position'] !== '' ? (int)$input['position'] : 0,
        ]);

        flash('success', 'Team member updated.');
        redirect(base_url('team/index.php'));
    }
}

include __DIR__ . '/../views/layout/header.php';
?>

<div class="page-head">
    <h1>Edit team member</h1>
</div>

<?php if ($message = flash('success')): ?>
    <div class="alert alert--success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if ($message = flash('error')): ?>
    <div class="alert alert--danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<section class="card">
    <div class="card__head">
        <h2 class="card__title">Details</h2>
    </div>
    <div class="card__body">
        <form method="post" action="<?= htmlspecialchars(base_url('team/edit.php?id=' . $id)) ?>" class="form form--wide">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">
            <div class="form-grid">
                <!-- Name — 3-lang tabs -->
                <div class="form__group" style="grid-column: 1 / -1;">
                    <label class="form__label">Name</label>
                    <div class="lang-tabs" style="display:flex;gap:0.25rem;border-bottom:2px solid var(--color-border);margin-bottom:0.75rem;">
                        <?php foreach (['az' => 'AZ', 'ru' => 'RU', 'en' => 'EN'] as $lc => $ll): ?>
                            <button type="button" class="lang-tab <?= $lc === 'az' ? 'is-active' : '' ?>"
                                data-lang-tab="<?= $lc ?>-name"
                                style="padding:0.5rem 1rem;font-weight:600;font-size:0.875rem;border:none;background:transparent;cursor:pointer;color:var(--color-muted);border-bottom:2px solid transparent;margin-bottom:-2px;">
                                <?= $ll ?><?= $lc === 'az' ? ' *' : '' ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <?php foreach (['az' => 'AZ', 'ru' => 'RU', 'en' => 'EN'] as $lc => $ll): ?>
                        <?php $dbVal = $member["name_$lc"] ?? ($lc === 'az' ? $member['name'] : ''); ?>
                        <div data-lang-panel="<?= $lc ?>-name" <?= $lc !== 'az' ? 'style="display:none;"' : '' ?>>
                            <?php if ($lc !== 'az'): ?>
                                <p style="color:var(--color-muted);font-size:0.82rem;margin:0 0 0.5rem;padding:0.4rem 0.75rem;background:#f0f4f9;border-radius:5px;">Optional — falls back to AZ if empty.</p>
                            <?php endif; ?>
                            <input class="form__control" type="text"
                                   id="team-name-<?= $lc ?>" name="name_<?= $lc ?>"
                                   value="<?= htmlspecialchars($_POST["name_$lc"] ?? $dbVal) ?>"
                                   placeholder="<?= $lc === 'az' ? '' : 'Leave empty to use AZ name' ?>"
                                   <?= $lc === 'az' ? 'required' : '' ?>>
                            <?php if (isset($errors["name_$lc"][0])): ?>
                                <small class="form__error"><?= htmlspecialchars($errors["name_$lc"][0]) ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- Role — 3-lang tabs -->
                <div class="form__group" style="grid-column: 1 / -1;">
                    <label class="form__label">Role / Position</label>
                    <div class="lang-tabs" style="display:flex;gap:0.25rem;border-bottom:2px solid var(--color-border);margin-bottom:0.75rem;">
                        <?php foreach (['az' => 'AZ', 'ru' => 'RU', 'en' => 'EN'] as $lc => $ll): ?>
                            <button type="button" class="lang-tab <?= $lc === 'az' ? 'is-active' : '' ?>"
                                data-lang-tab="<?= $lc ?>-role"
                                style="padding:0.5rem 1rem;font-weight:600;font-size:0.875rem;border:none;background:transparent;cursor:pointer;color:var(--color-muted);border-bottom:2px solid transparent;margin-bottom:-2px;">
                                <?= $ll ?><?= $lc === 'az' ? ' *' : '' ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <?php foreach (['az' => 'AZ', 'ru' => 'RU', 'en' => 'EN'] as $lc => $ll): ?>
                        <?php $dbVal = $member["role_$lc"] ?? ($lc === 'az' ? $member['role'] : ''); ?>
                        <div data-lang-panel="<?= $lc ?>-role" <?= $lc !== 'az' ? 'style="display:none;"' : '' ?>>
                            <?php if ($lc !== 'az'): ?>
                                <p style="color:var(--color-muted);font-size:0.82rem;margin:0 0 0.5rem;padding:0.4rem 0.75rem;background:#f0f4f9;border-radius:5px;">Optional — falls back to AZ if empty.</p>
                            <?php endif; ?>
                            <input class="form__control" type="text"
                                   id="team-role-<?= $lc ?>" name="role_<?= $lc ?>"
                                   value="<?= htmlspecialchars($_POST["role_$lc"] ?? $dbVal) ?>"
                                   placeholder="<?= $lc === 'az' ? '' : 'Leave empty to use AZ role' ?>"
                                   <?= $lc === 'az' ? 'required' : '' ?>>
                            <?php if (isset($errors["role_$lc"][0])): ?>
                                <small class="form__error"><?= htmlspecialchars($errors["role_$lc"][0]) ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="form__group" style="grid-column: 1 / -1;">
                    <label class="form__label" for="team-description">Description (optional)</label>
                    <textarea id="team-description" class="form__control" name="description" rows="3" data-editor="rich-text-optional"><?= htmlspecialchars($_POST['description'] ?? ($member['description'] ?? '')) ?></textarea>
                    <?php if (isset($errors['description'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['description'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group">
                    <label class="form__label" for="team-photo">Photo URL</label>
                    <div class="input-with-actions">
                        <input id="team-photo" class="form__control" type="text" name="photo_url" value="<?= htmlspecialchars($_POST['photo_url'] ?? $member['photo_url']) ?>" required>
                        <button type="button" class="button button--light" data-open-media-picker="#team-photo">Upload / choose</button>
                    </div>
                    <small class="form__hint">Use the Media Library picker to upload or choose an existing image.</small>
                    <?php if (isset($errors['photo_url'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['photo_url'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group">
                    <label class="form__label" for="team-position">Position</label>
                    <input id="team-position" class="form__control" type="number" name="position" min="0" max="1000" value="<?= htmlspecialchars($_POST['position'] ?? $member['position']) ?>">
                    <small class="form__hint">Lower numbers appear first. Leave empty to auto-place.</small>
                    <?php if (isset($errors['position'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['position'][0]) ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form__actions">
                <button type="submit" class="button button--primary">Save changes</button>
                <a class="button" href="<?= htmlspecialchars(base_url('team/index.php')) ?>">Back</a>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
<?php include __DIR__ . '/../views/partials/media-picker.php'; ?>
