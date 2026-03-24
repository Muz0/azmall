<?php
/**
 * Shared blog post form partial.
 * Expects: $formData, $errors, $categories, $languages
 */
?>

<!-- Language Tabs -->
<div class="lang-tabs" style="display:flex; gap:0.25rem; margin-bottom:1.5rem; border-bottom:2px solid var(--color-border); padding-bottom:0;">
    <?php foreach ($languages as $code => $label): ?>
        <button type="button"
            class="lang-tab <?= $code === 'az' ? 'is-active' : '' ?>"
            data-lang-tab="<?= $code ?>"
            style="padding:0.6rem 1.25rem; font-weight:600; font-size:0.875rem; border:none; background:transparent; cursor:pointer; color:var(--color-muted); border-bottom:2px solid transparent; margin-bottom:-2px; transition:all 0.2s;"
        >
            <?= strtoupper($code) ?>
            <?= $code === 'az' ? ' *' : '' ?>
        </button>
    <?php endforeach; ?>
</div>

<!-- Language Panels -->
<?php foreach ($languages as $code => $label): ?>
    <div class="lang-panel <?= $code === 'az' ? 'is-active' : '' ?>" data-lang-panel="<?= $code ?>" style="<?= $code !== 'az' ? 'display:none;' : '' ?>">

        <?php if ($code !== 'az'): ?>
            <p style="color:var(--color-muted); font-size:0.85rem; margin-top:0; margin-bottom:1rem; padding:0.5rem 0.75rem; background:#f0f4f9; border-radius:6px;">
                Optional. Empty fields will fall back to the Azerbaijani version.
            </p>
        <?php endif; ?>

        <div class="form__group">
            <label class="form__label" for="title_<?= $code ?>">
                Title <?= $code === 'az' ? '*' : '' ?>
            </label>
            <input class="form__control" id="title_<?= $code ?>" name="title_<?= $code ?>" type="text"
                   <?= $code === 'az' ? 'required data-slug-source' : '' ?>
                   placeholder="<?= $code === 'az' ? 'Enter post title' : 'Leave empty to use AZ title' ?>"
                   value="<?= htmlspecialchars($formData["title_{$code}"]) ?>">
            <?php if ($error = field_error($errors, "title_{$code}")): ?>
                <small style="color:#dc2626;"><?= htmlspecialchars($error) ?></small>
            <?php endif; ?>
        </div>

        <div class="form__group">
            <label class="form__label" for="summary_<?= $code ?>">Summary</label>
            <textarea class="form__control" id="summary_<?= $code ?>" name="summary_<?= $code ?>" rows="2"
                      placeholder="<?= $code === 'az' ? 'Brief description for listing pages' : 'Leave empty to use AZ summary' ?>"><?= htmlspecialchars((string)$formData["summary_{$code}"]) ?></textarea>
            <?php if ($error = field_error($errors, "summary_{$code}")): ?>
                <small style="color:#dc2626; display:block;"><?= htmlspecialchars($error) ?></small>
            <?php endif; ?>
        </div>

        <div class="form__group">
            <label class="form__label" for="content_<?= $code ?>">
                Content <?= $code === 'az' ? '*' : '' ?>
            </label>
            <textarea class="form__control" id="content_<?= $code ?>" name="content_<?= $code ?>"
                      data-editor="<?= $code === 'az' ? 'rich-text' : 'rich-text-optional' ?>" rows="10"><?= htmlspecialchars($formData["content_{$code}"]) ?></textarea>
            <?php if ($code === 'az'): ?>
                <small data-editor-error style="color:#dc2626; display:none;"></small>
            <?php endif; ?>
            <?php if ($error = field_error($errors, "content_{$code}")): ?>
                <small style="color:#dc2626; display:block;"><?= htmlspecialchars($error) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-grid">
            <div class="form__group">
                <label class="form__label" for="cover_image_<?= $code ?>">Cover Image</label>
                <div class="input-with-actions">
                    <input class="form__control" id="cover_image_<?= $code ?>" name="cover_image_<?= $code ?>" type="text"
                           placeholder="<?= $code === 'az' ? 'Upload or paste URL' : 'Uses AZ cover if empty' ?>"
                           value="<?= htmlspecialchars((string)$formData["cover_image_{$code}"]) ?>">
                    <button type="button" class="button button--light" data-open-media-picker="#cover_image_<?= $code ?>">Upload</button>
                </div>
            </div>
            <div class="form__group">
                <label class="form__label" for="graphic_content_<?= $code ?>">Graphic / Video</label>
                <div class="input-with-actions">
                    <input class="form__control" id="graphic_content_<?= $code ?>" name="graphic_content_<?= $code ?>" type="text"
                           placeholder="<?= $code === 'az' ? 'Upload or paste URL' : 'Uses AZ asset if empty' ?>"
                           value="<?= htmlspecialchars((string)$formData["graphic_content_{$code}"]) ?>">
                    <button type="button" class="button button--light" data-open-media-picker="#graphic_content_<?= $code ?>">Upload</button>
                </div>
            </div>
        </div>

    </div>
<?php endforeach; ?>

<!-- Settings -->
<div style="border-top:1px solid var(--color-border); margin-top:1.5rem; padding-top:1.5rem;">
    <h3 style="margin:0 0 1rem; font-size:1rem; color:var(--color-muted); text-transform:uppercase; letter-spacing:0.05em; font-size:0.8rem;">Post Settings</h3>

    <div class="form__group">
        <label class="form__label" for="slug">Slug</label>
        <input class="form__control" id="slug" name="slug" type="text"
               value="<?= htmlspecialchars($formData['slug']) ?>"
               data-slug-target data-slug-source="#title_az"
               placeholder="Auto-generated from title">
        <?php if ($error = field_error($errors, 'slug')): ?>
            <small style="color:#dc2626; display:block;"><?= htmlspecialchars($error) ?></small>
        <?php endif; ?>
    </div>

    <div class="form-grid">
        <div class="form__group">
            <label class="form__label" for="status">Status</label>
            <select class="form__control" id="status" name="status" required>
                <option value="draft" <?= $formData['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= $formData['status'] === 'published' ? 'selected' : '' ?>>Published</option>
            </select>
        </div>
        <div class="form__group">
            <label class="form__label" for="published_at">Publish Date</label>
            <input class="form__control" id="published_at" name="published_at" type="datetime-local"
                   value="<?= htmlspecialchars($formData['published_at']) ?>">
            <?php if ($error = field_error($errors, 'published_at')): ?>
                <small style="color:#dc2626; display:block;"><?= htmlspecialchars($error) ?></small>
            <?php endif; ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="author_name">Author *</label>
            <input class="form__control" id="author_name" name="author_name" type="text" required
                   value="<?= htmlspecialchars((string)$formData['author_name']) ?>">
            <?php if ($error = field_error($errors, 'author_name')): ?>
                <small style="color:#dc2626; display:block;"><?= htmlspecialchars($error) ?></small>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-grid">
        <div class="form__group">
            <label class="form__label">Categories</label>
            <?php if (!empty($categories)): ?>
                <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                    <?php foreach ($categories as $category): ?>
                        <label style="display:flex; align-items:center; gap:0.3rem; cursor:pointer;">
                            <input type="checkbox" name="categories[]" value="<?= (int)$category['id'] ?>"
                                <?= in_array((int)$category['id'], $formData['categories'], true) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color:var(--color-muted); margin:0; font-size:0.9rem;">No categories yet.</p>
            <?php endif; ?>
        </div>
        <div class="form__group">
            <label class="form__label" style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                <input type="checkbox" id="accepts_comments" name="accepts_comments" value="on"
                       <?= !empty($formData['accepts_comments']) ? 'checked' : '' ?>>
                Allow comments
            </label>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var tabs = document.querySelectorAll('[data-lang-tab]');
    var panels = document.querySelectorAll('[data-lang-panel]');

    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            var lang = tab.getAttribute('data-lang-tab');

            tabs.forEach(function(t) {
                t.classList.remove('is-active');
                t.style.color = 'var(--color-muted)';
                t.style.borderBottomColor = 'transparent';
            });
            tab.classList.add('is-active');
            tab.style.color = 'var(--color-primary)';
            tab.style.borderBottomColor = 'var(--color-primary)';

            panels.forEach(function(p) {
                p.style.display = p.getAttribute('data-lang-panel') === lang ? '' : 'none';
                p.classList.toggle('is-active', p.getAttribute('data-lang-panel') === lang);
            });

            if (typeof tinymce !== 'undefined') {
                setTimeout(function() {
                    var editorId = 'content_' + lang;
                    var editor = tinymce.get(editorId);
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
