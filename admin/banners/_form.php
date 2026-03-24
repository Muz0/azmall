<?php
/**
 * Shared banner form partial.
 * Expected variables:
 *   $input       array  — current field values
 *   $errors      array  — validation errors
 *   $formAction  string — form action URL
 *   $submitLabel string — submit button text
 */

use Azmall\Admin\CSRF;

$langs = ['az' => 'AZ', 'ru' => 'RU', 'en' => 'EN'];
?>

<div class="banner-hint" style="background:#f0f9ff; border:1px solid #bae6fd; border-radius:6px; padding:1rem 1.25rem; margin-bottom:1.5rem; font-size:0.875rem; line-height:1.6; color:#0c4a6e;">
    <strong style="display:block; margin-bottom:0.25rem; font-size:0.9rem;">
        This slide appears in the full-width swiper on the homepage — the first thing visitors see.
    </strong>
    <p style="margin:0 0 0.75rem; color:#0369a1;">
        Each banner is one slide. The left side shows the text + button, the right side shows your product image.
        Fill at least the <strong>AZ</strong> tab. Other languages fall back to AZ if left empty.
    </p>
    <div style="display:grid; grid-template-columns:1fr auto; gap:1.5rem; align-items:start;">
        <table style="border-collapse:collapse; font-size:0.8rem; width:100%;">
            <tr>
                <td style="padding:0.2rem 0.6rem 0.2rem 0; color:#64748b; white-space:nowrap; font-weight:600;">Subtitle</td>
                <td style="padding:0.2rem 0.6rem; color:#0369a1;">→</td>
                <td style="padding:0.2rem 0;">Small tag above the headline — <em>"For A Better Ride"</em></td>
            </tr>
            <tr>
                <td style="padding:0.2rem 0.6rem 0.2rem 0; color:#64748b; white-space:nowrap; font-weight:600;">Title</td>
                <td style="padding:0.2rem 0.6rem; color:#0369a1;">→</td>
                <td style="padding:0.2rem 0;">Large bold headline — <em>"Find your mountain bike"</em></td>
            </tr>
            <tr>
                <td style="padding:0.2rem 0.6rem 0.2rem 0; color:#64748b; white-space:nowrap; font-weight:600;">Description</td>
                <td style="padding:0.2rem 0.6rem; color:#0369a1;">→</td>
                <td style="padding:0.2rem 0;">Short paragraph under the headline</td>
            </tr>
            <tr>
                <td style="padding:0.2rem 0.6rem 0.2rem 0; color:#64748b; white-space:nowrap; font-weight:600;">Button</td>
                <td style="padding:0.2rem 0.6rem; color:#0369a1;">→</td>
                <td style="padding:0.2rem 0;">CTA link (e.g. to the shop). Hidden when URL is empty.</td>
            </tr>
            <tr>
                <td style="padding:0.2rem 0.6rem 0.2rem 0; color:#64748b; white-space:nowrap; font-weight:600;">Image</td>
                <td style="padding:0.2rem 0.6rem; color:#0369a1;">→</td>
                <td style="padding:0.2rem 0;">Hero/product image on the right half of the slide</td>
            </tr>
        </table>
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:4px; padding:0.6rem 0.75rem; font-family:monospace; font-size:0.72rem; white-space:nowrap; line-height:2; color:#475569;">
            ┌────────────────────────────────┐<br>
            │ <span style="color:#94a3b8; font-size:0.68rem;">SUBTITLE</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ╔═══════╗ │<br>
            │ <strong style="color:#1e293b;">Title text here</strong> &nbsp; ║ image ║ │<br>
            │ <span style="color:#64748b; font-size:0.68rem;">Description paragraph…</span> ║ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ║ │<br>
            │ [<span style="color:#0369a1;">Button</span>] &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ╚═══════╝ │<br>
            └────────────────────────────────┘
        </div>
    </div>
</div>

<form method="post" action="<?= htmlspecialchars($formAction) ?>" class="form form--wide">
    <input type="hidden" name="_token" value="<?= htmlspecialchars(CSRF::getToken()) ?>">

    <!-- Image -->
    <section class="card" style="margin-bottom:1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Slide Image</h2>
            <small style="color:#64748b;">The hero image shown on the right side of the slide</small>
        </div>
        <div class="card__body">
            <div class="form__group">
                <label class="form__label" for="image_path">Image Path / URL <span style="color:red">*</span></label>
                <div class="input-with-actions">
                    <input id="image_path" class="form__control" type="text" name="image_path"
                           value="<?= htmlspecialchars($input['image_path'] ?? '') ?>"
                           placeholder="assets/images/banner.jpg" required>
                    <button type="button" class="button button--light" data-open-media-picker="#image_path">Upload / choose</button>
                </div>
                <small class="form__hint">Recommended size: 600 × 600 px, transparent PNG for best results.</small>
                <?php if (isset($errors['image_path'][0])): ?>
                    <small class="form__error"><?= htmlspecialchars($errors['image_path'][0]) ?></small>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Slide Text — language tabs -->
    <section class="card" style="margin-bottom:1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Slide Text</h2>
        </div>
        <div class="card__body">

            <!-- Lang tab nav -->
            <div class="lang-tabs" style="display:flex; gap:0.25rem; margin-bottom:1.5rem; border-bottom:2px solid var(--color-border); padding-bottom:0;">
                <?php foreach ($langs as $code => $label): ?>
                    <button type="button"
                        class="lang-tab <?= $code === 'az' ? 'is-active' : '' ?>"
                        data-lang-tab="<?= $code ?>"
                        style="padding:0.6rem 1.25rem; font-weight:600; font-size:0.875rem; border:none; background:transparent; cursor:pointer; color:var(--color-muted); border-bottom:2px solid transparent; margin-bottom:-2px; transition:all 0.2s;"
                    >
                        <?= $label ?><?= $code === 'az' ? ' *' : '' ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Lang panels -->
            <?php foreach ($langs as $code => $label): ?>
                <div class="lang-panel <?= $code === 'az' ? 'is-active' : '' ?>"
                     data-lang-panel="<?= $code ?>"
                     style="<?= $code !== 'az' ? 'display:none;' : '' ?>">

                    <?php if ($code !== 'az'): ?>
                        <p style="color:var(--color-muted); font-size:0.85rem; margin-top:0; margin-bottom:1rem; padding:0.5rem 0.75rem; background:#f0f4f9; border-radius:6px;">
                            Optional. Empty fields fall back to the Azerbaijani version.
                        </p>
                    <?php endif; ?>

                    <div class="form__group">
                        <label class="form__label" for="subtitle_<?= $code ?>">Subtitle</label>
                        <input id="subtitle_<?= $code ?>" class="form__control" type="text"
                               name="subtitle_<?= $code ?>"
                               value="<?= htmlspecialchars($input["subtitle_$code"] ?? '') ?>"
                               placeholder="<?= $code === 'az' ? 'e.g. For A Better Ride' : 'Leave empty to use AZ subtitle' ?>">
                        <?php if (isset($errors["subtitle_$code"][0])): ?>
                            <small class="form__error"><?= htmlspecialchars($errors["subtitle_$code"][0]) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form__group">
                        <label class="form__label" for="title_<?= $code ?>">
                            Title<?= $code === 'az' ? ' <span style="color:red">*</span>' : '' ?>
                        </label>
                        <input id="title_<?= $code ?>" class="form__control" type="text"
                               name="title_<?= $code ?>"
                               value="<?= htmlspecialchars($input["title_$code"] ?? '') ?>"
                               placeholder="<?= $code === 'az' ? 'e.g. Find your mountain bike' : 'Leave empty to use AZ title' ?>"
                               <?= $code === 'az' ? 'required' : '' ?>>
                        <?php if (isset($errors["title_$code"][0])): ?>
                            <small class="form__error"><?= htmlspecialchars($errors["title_$code"][0]) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form__group">
                        <label class="form__label" for="description_<?= $code ?>">Description</label>
                        <textarea id="description_<?= $code ?>" class="form__control"
                                  name="description_<?= $code ?>"
                                  data-editor="<?= $code === 'az' ? 'rich-text' : 'rich-text-optional' ?>"
                                  rows="6"
                                  placeholder="<?= $code === 'az' ? 'Short supporting text…' : 'Leave empty to use AZ description' ?>"><?= htmlspecialchars($input["description_$code"] ?? '') ?></textarea>
                        <?php if (isset($errors["description_$code"][0])): ?>
                            <small class="form__error"><?= htmlspecialchars($errors["description_$code"][0]) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form__group">
                        <label class="form__label" for="button_text_<?= $code ?>">Button Label</label>
                        <input id="button_text_<?= $code ?>" class="form__control" type="text"
                               name="button_text_<?= $code ?>"
                               value="<?= htmlspecialchars($input["button_text_$code"] ?? '') ?>"
                               placeholder="<?= $code === 'az' ? 'Shop Now' : 'Leave empty — uses AZ label or site default' ?>">
                        <small class="form__hint">Leave empty → uses the AZ label or the site default "Shop Now".</small>
                        <?php if (isset($errors["button_text_$code"][0])): ?>
                            <small class="form__error"><?= htmlspecialchars($errors["button_text_$code"][0]) ?></small>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>
    </section>

    <!-- Button URL (shared) -->
    <section class="card" style="margin-bottom:1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Call-to-Action URL</h2>
            <small style="color:#64748b;">Shared across all languages — leave empty to hide the button</small>
        </div>
        <div class="card__body">
            <div class="form__group">
                <label class="form__label" for="button_url">Button URL</label>
                <input id="button_url" class="form__control" type="text" name="button_url"
                       value="<?= htmlspecialchars($input['button_url'] ?? '') ?>"
                       placeholder="shop.php">
                <small class="form__hint">Relative path (e.g. <code>shop.php</code>) or absolute URL. Leave empty → button hidden.</small>
                <?php if (isset($errors['button_url'][0])): ?>
                    <small class="form__error"><?= htmlspecialchars($errors['button_url'][0]) ?></small>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Display options -->
    <section class="card" style="margin-bottom:1.5rem;">
        <div class="card__head">
            <h2 class="card__title">Display Options</h2>
        </div>
        <div class="card__body">
            <div class="form-grid">
                <div class="form__group">
                    <label class="form__label" for="sort_order">Sort Order</label>
                    <input id="sort_order" class="form__control" type="number" name="sort_order" min="0" max="255"
                           value="<?= htmlspecialchars((string)($input['sort_order'] ?? '0')) ?>">
                    <small class="form__hint">Lower numbers appear first in the slider (0, 1, 2…).</small>
                    <?php if (isset($errors['sort_order'][0])): ?>
                        <small class="form__error"><?= htmlspecialchars($errors['sort_order'][0]) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form__group" style="display:flex; align-items:center; gap:0.5rem; padding-top:1.75rem;">
                    <input id="is_active" type="checkbox" name="is_active" value="1"
                           <?= !empty($input['is_active']) || empty($input) ? 'checked' : '' ?>>
                    <label for="is_active">Active — show this slide on the site</label>
                </div>
            </div>
        </div>
    </section>

    <div class="form__actions">
        <button type="submit" class="button"><?= htmlspecialchars($submitLabel) ?></button>
        <a class="button" href="<?= htmlspecialchars(base_url('banners/index.php')) ?>">Cancel</a>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs   = document.querySelectorAll('[data-lang-tab]');
    var panels = document.querySelectorAll('[data-lang-panel]');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var lang = tab.getAttribute('data-lang-tab');

            tabs.forEach(function (t) {
                t.classList.remove('is-active');
                t.style.color = 'var(--color-muted)';
                t.style.borderBottomColor = 'transparent';
            });
            tab.classList.add('is-active');
            tab.style.color = 'var(--color-primary)';
            tab.style.borderBottomColor = 'var(--color-primary)';

            panels.forEach(function (p) {
                var isActive = p.getAttribute('data-lang-panel') === lang;
                p.style.display = isActive ? '' : 'none';
                p.classList.toggle('is-active', isActive);
            });

            if (typeof tinymce !== 'undefined') {
                setTimeout(function () {
                    var editor = tinymce.get('description_' + lang);
                    if (editor) {
                        editor.fire('resize');
                    }
                }, 100);
            }
        });
    });

    // Set initial active tab style
    var activeTab = document.querySelector('[data-lang-tab].is-active');
    if (activeTab) {
        activeTab.style.color = 'var(--color-primary)';
        activeTab.style.borderBottomColor = 'var(--color-primary)';
    }
});
</script>
