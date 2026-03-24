<?php
/**
 * Shared product form partial.
 * Expects: $formData, $errors, $categories
 */

$languages = [
    'az' => 'Azerbaijani',
    'ru' => 'Russian',
    'en' => 'English',
];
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
            <label class="form__label" for="name_<?= $code ?>">
                Name <?= $code === 'az' ? '*' : '' ?>
            </label>
            <input class="form__control" id="name_<?= $code ?>" name="name_<?= $code ?>" type="text"
                   <?= $code === 'az' ? 'required data-slug-source' : '' ?>
                   placeholder="<?= $code === 'az' ? 'Enter product name' : 'Leave empty to use AZ name' ?>"
                   value="<?= htmlspecialchars($formData["name_{$code}"]) ?>">
            <?php if ($e = field_error($errors, "name_{$code}")): ?>
                <small style="color:#dc2626;"><?= htmlspecialchars($e) ?></small>
            <?php endif; ?>
        </div>

        <div class="form__group">
            <label class="form__label" for="description_<?= $code ?>">Description</label>
            <textarea class="form__control" id="description_<?= $code ?>" name="description_<?= $code ?>"
                      data-editor="rich-text-optional" rows="8"
                      placeholder="<?= $code === 'az' ? 'Product description' : 'Leave empty to use AZ description' ?>"><?= htmlspecialchars($formData["description_{$code}"]) ?></textarea>
        </div>

    </div>
<?php endforeach; ?>

<!-- Product Settings -->
<div style="border-top:1px solid var(--color-border); margin-top:1.5rem; padding-top:1.5rem;">
    <h3 style="margin:0 0 1rem; text-transform:uppercase; letter-spacing:0.05em; font-size:0.8rem; color:var(--color-muted);">Product Settings</h3>

    <div class="form__group">
        <label class="form__label" for="slug">Slug</label>
        <input class="form__control" id="slug" name="slug" type="text"
               value="<?= htmlspecialchars($formData['slug']) ?>"
               data-slug-target data-slug-source="#name_az"
               placeholder="Auto-generated from name">
        <?php if ($e = field_error($errors, 'slug')): ?>
            <small style="color:#dc2626; display:block;"><?= htmlspecialchars($e) ?></small>
        <?php endif; ?>
    </div>

    <div class="form-grid">
        <div class="form__group">
            <label class="form__label" for="price">Price (AZN) *</label>
            <input class="form__control" id="price" name="price" type="number" step="0.01" min="0" required
                   value="<?= htmlspecialchars((string)$formData['price']) ?>">
            <?php if ($e = field_error($errors, 'price')): ?>
                <small style="color:#dc2626;"><?= htmlspecialchars($e) ?></small>
            <?php endif; ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="sale_price">Sale Price (AZN)</label>
            <input class="form__control" id="sale_price" name="sale_price" type="number" step="0.01" min="0"
                   value="<?= htmlspecialchars((string)$formData['sale_price']) ?>">
        </div>
        <div class="form__group">
            <label class="form__label" for="sku">SKU</label>
            <input class="form__control" id="sku" name="sku" type="text"
                   value="<?= htmlspecialchars($formData['sku']) ?>">
        </div>
        <div class="form__group">
            <label class="form__label" for="brand">Brand</label>
            <input class="form__control" id="brand" name="brand" type="text"
                   value="<?= htmlspecialchars($formData['brand']) ?>">
        </div>
    </div>

    <div class="form__group">
        <label class="form__label" for="tags">Search Tags</label>
        <input class="form__control" id="tags" name="tags" type="text"
               placeholder="e.g. bicycle, mountain bike, 26 inch"
               value="<?= htmlspecialchars($formData['tags'] ?? '') ?>">
        <small style="color:var(--color-muted);">Comma-separated keywords that help customers find this product.</small>
    </div>

    <div class="form-grid">
        <div class="form__group">
            <label class="form__label" for="status">Status</label>
            <select class="form__control" id="status" name="status">
                <option value="draft" <?= $formData['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= $formData['status'] === 'published' ? 'selected' : '' ?>>Published</option>
            </select>
        </div>
        <div class="form__group">
            <label class="form__label" for="stock_status">Stock Status</label>
            <select class="form__control" id="stock_status" name="stock_status">
                <option value="in_stock" <?= $formData['stock_status'] === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                <option value="out_of_stock" <?= $formData['stock_status'] === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                <option value="preorder" <?= $formData['stock_status'] === 'preorder' ? 'selected' : '' ?>>Preorder</option>
            </select>
        </div>
        <div class="form__group">
            <label class="form__label" for="sort_order">Sort Order</label>
            <input class="form__control" id="sort_order" name="sort_order" type="number"
                   value="<?= htmlspecialchars((string)$formData['sort_order']) ?>">
        </div>
    </div>

    <?php if (!empty($categories)): ?>
    <div class="form__group">
        <label class="form__label">Categories</label>
        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
            <?php foreach ($categories as $cat): ?>
                <label style="display:flex; align-items:center; gap:0.3rem; cursor:pointer;">
                    <input type="checkbox" name="categories[]" value="<?= (int)$cat['id'] ?>"
                        <?= in_array($cat['id'], $formData['categories'] ?? []) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($cat['name_az']) ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Media -->
<div style="border-top:1px solid var(--color-border); margin-top:1.5rem; padding-top:1.5rem;">
    <h3 style="margin:0 0 1rem; text-transform:uppercase; letter-spacing:0.05em; font-size:0.8rem; color:var(--color-muted);">Media</h3>

    <div class="form__group">
        <label class="form__label" for="cover">Cover Image</label>
        <div class="input-with-actions">
            <input class="form__control" id="cover" name="cover" type="text"
                   value="<?= htmlspecialchars($formData['cover']) ?>" placeholder="Upload or paste URL">
            <button type="button" class="button button--light" data-open-media-picker="#cover">Upload</button>
        </div>
        <?php if (!empty($formData['cover'])): ?>
            <div style="margin-top:0.5rem;">
                <img src="<?= htmlspecialchars($formData['cover']) ?>" alt="Cover"
                     style="max-width:120px; max-height:80px; border-radius:4px; border:1px solid var(--color-border);">
            </div>
        <?php endif; ?>
    </div>

    <div class="form__group" id="images-section">
        <label class="form__label">Gallery Images</label>
        <div id="images-list">
            <?php foreach (($formData['images'] ?? []) as $i => $imgUrl): ?>
                <div class="input-with-actions" style="margin-bottom:0.5rem;">
                    <input class="form__control" id="gallery_<?= $i ?>" name="images[]" type="text"
                           value="<?= htmlspecialchars(is_array($imgUrl) ? '' : $imgUrl) ?>" placeholder="Upload or paste URL">
                    <button type="button" class="button button--light" data-open-media-picker="#gallery_<?= $i ?>">Upload</button>
                    <button type="button" class="button" style="background:#dc2626;" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button--light" onclick="addImageRow()">+ Add Image</button>
    </div>
</div>

<!-- Variants -->
<div style="border-top:1px solid var(--color-border); margin-top:1.5rem; padding-top:1.5rem;">
    <h3 style="margin:0 0 0.25rem; text-transform:uppercase; letter-spacing:0.05em; font-size:0.8rem; color:var(--color-muted);">Variants</h3>
    <p style="color:var(--color-muted); font-size:0.85rem; margin:0 0 1rem;">Size, color, or other options. Each variant can override price and stock.</p>

    <div id="variants-list">
        <?php foreach (($formData['variants'] ?? []) as $i => $v): ?>
            <div class="variant-card" style="border:1px solid var(--color-border); border-radius:6px; padding:0.75rem; margin-bottom:0.5rem; background:#f8fafc;">
                <div class="form-grid" style="margin-bottom:0.5rem;">
                    <input class="form__control" name="variants[<?= $i ?>][name_az]" placeholder="Name AZ *" value="<?= htmlspecialchars($v['name_az'] ?? '') ?>">
                    <input class="form__control" name="variants[<?= $i ?>][name_ru]" placeholder="Name RU" value="<?= htmlspecialchars($v['name_ru'] ?? '') ?>">
                    <input class="form__control" name="variants[<?= $i ?>][name_en]" placeholder="Name EN" value="<?= htmlspecialchars($v['name_en'] ?? '') ?>">
                </div>
                <div class="form-grid">
                    <input class="form__control" name="variants[<?= $i ?>][sku]" placeholder="SKU" value="<?= htmlspecialchars($v['sku'] ?? '') ?>">
                    <input class="form__control" name="variants[<?= $i ?>][price]" type="number" step="0.01" placeholder="Price (override)" value="<?= htmlspecialchars((string)($v['price'] ?? '')) ?>">
                    <select class="form__control" name="variants[<?= $i ?>][stock_status]">
                        <option value="in_stock" <?= ($v['stock_status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                        <option value="out_of_stock" <?= ($v['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                    </select>
                    <button type="button" class="button" style="background:#dc2626;" onclick="this.closest('.variant-card').remove()">Remove</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="button button--light" onclick="addVariantRow()">+ Add Variant</button>
</div>

<!-- Attributes / Specs -->
<div style="border-top:1px solid var(--color-border); margin-top:1.5rem; padding-top:1.5rem;">
    <h3 style="margin:0 0 0.25rem; text-transform:uppercase; letter-spacing:0.05em; font-size:0.8rem; color:var(--color-muted);">Specifications</h3>
    <p style="color:var(--color-muted); font-size:0.85rem; margin:0 0 1rem;">Key-value pairs displayed on the product page (e.g. Weight — 12 kg).</p>

    <div id="attributes-list">
        <?php foreach (($formData['attributes'] ?? []) as $i => $attr): ?>
            <div class="attr-card" style="border:1px solid var(--color-border); border-radius:6px; padding:0.75rem; margin-bottom:0.5rem; background:#f8fafc;">
                <div class="form-grid" style="margin-bottom:0.5rem;">
                    <input class="form__control" name="attributes[<?= $i ?>][key_az]" placeholder="Key AZ *" value="<?= htmlspecialchars($attr['key_az'] ?? '') ?>">
                    <input class="form__control" name="attributes[<?= $i ?>][value_az]" placeholder="Value AZ *" value="<?= htmlspecialchars($attr['value_az'] ?? '') ?>">
                </div>
                <div class="form-grid" style="margin-bottom:0.5rem;">
                    <input class="form__control" name="attributes[<?= $i ?>][key_ru]" placeholder="Key RU" value="<?= htmlspecialchars($attr['key_ru'] ?? '') ?>">
                    <input class="form__control" name="attributes[<?= $i ?>][value_ru]" placeholder="Value RU" value="<?= htmlspecialchars($attr['value_ru'] ?? '') ?>">
                </div>
                <div class="form-grid">
                    <input class="form__control" name="attributes[<?= $i ?>][key_en]" placeholder="Key EN" value="<?= htmlspecialchars($attr['key_en'] ?? '') ?>">
                    <input class="form__control" name="attributes[<?= $i ?>][value_en]" placeholder="Value EN" value="<?= htmlspecialchars($attr['value_en'] ?? '') ?>">
                    <button type="button" class="button" style="background:#dc2626;" onclick="this.closest('.attr-card').remove()">Remove</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="button button--light" onclick="addAttributeRow()">+ Add Attribute</button>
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
                    var editorId = 'description_' + lang;
                    var editor = tinymce.get(editorId);
                    if (editor) {
                        editor.fire('resize');
                    }
                }, 100);
            }
        });
    });

    var activeTab = document.querySelector('[data-lang-tab].is-active');
    if (activeTab) {
        activeTab.style.color = 'var(--color-primary)';
        activeTab.style.borderBottomColor = 'var(--color-primary)';
    }
});

let imgIdx = <?= count($formData['images'] ?? []) ?>;
let varIdx = <?= count($formData['variants'] ?? []) ?>;
let attrIdx = <?= count($formData['attributes'] ?? []) ?>;

function addImageRow() {
    const id = 'gallery_' + imgIdx++;
    const div = document.createElement('div');
    div.className = 'input-with-actions';
    div.style.marginBottom = '0.5rem';
    div.innerHTML = `<input class="form__control" id="${id}" name="images[]" type="text" placeholder="Upload or paste URL">
        <button type="button" class="button button--light" data-open-media-picker="#${id}">Upload</button>
        <button type="button" class="button" style="background:#dc2626;" onclick="this.parentElement.remove()">×</button>`;
    document.getElementById('images-list').appendChild(div);
}

function addVariantRow() {
    const i = varIdx++;
    const div = document.createElement('div');
    div.className = 'variant-card';
    div.style.cssText = 'border:1px solid var(--color-border); border-radius:6px; padding:0.75rem; margin-bottom:0.5rem; background:#f8fafc;';
    div.innerHTML = `<div class="form-grid" style="margin-bottom:0.5rem;">
        <input class="form__control" name="variants[${i}][name_az]" placeholder="Name AZ *">
        <input class="form__control" name="variants[${i}][name_ru]" placeholder="Name RU">
        <input class="form__control" name="variants[${i}][name_en]" placeholder="Name EN">
    </div>
    <div class="form-grid">
        <input class="form__control" name="variants[${i}][sku]" placeholder="SKU">
        <input class="form__control" name="variants[${i}][price]" type="number" step="0.01" placeholder="Price (override)">
        <select class="form__control" name="variants[${i}][stock_status]">
            <option value="in_stock">In Stock</option><option value="out_of_stock">Out of Stock</option>
        </select>
        <button type="button" class="button" style="background:#dc2626;" onclick="this.closest('.variant-card').remove()">Remove</button>
    </div>`;
    document.getElementById('variants-list').appendChild(div);
}

function addAttributeRow() {
    const i = attrIdx++;
    const div = document.createElement('div');
    div.className = 'attr-card';
    div.style.cssText = 'border:1px solid var(--color-border); border-radius:6px; padding:0.75rem; margin-bottom:0.5rem; background:#f8fafc;';
    div.innerHTML = `<div class="form-grid" style="margin-bottom:0.5rem;">
        <input class="form__control" name="attributes[${i}][key_az]" placeholder="Key AZ *">
        <input class="form__control" name="attributes[${i}][value_az]" placeholder="Value AZ *">
    </div>
    <div class="form-grid" style="margin-bottom:0.5rem;">
        <input class="form__control" name="attributes[${i}][key_ru]" placeholder="Key RU">
        <input class="form__control" name="attributes[${i}][value_ru]" placeholder="Value RU">
    </div>
    <div class="form-grid">
        <input class="form__control" name="attributes[${i}][key_en]" placeholder="Key EN">
        <input class="form__control" name="attributes[${i}][value_en]" placeholder="Value EN">
        <button type="button" class="button" style="background:#dc2626;" onclick="this.closest('.attr-card').remove()">Remove</button>
    </div>`;
    document.getElementById('attributes-list').appendChild(div);
}
</script>
