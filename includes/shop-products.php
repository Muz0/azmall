<?php
/**
 * Shop products partial — toolbar + product grid.
 * Included by shop.php in normal mode, or served standalone for ?_partial=1 AJAX requests.
 * Expects all shop.php variables to be in scope.
 */
?>
<!-- Toolbar -->
<form>
  <div class="cyc-top-view">
    <div class="cyc-sorting">
      <p><?= $totalProducts ?> <?= htmlspecialchars(lang('showing')) ?></p>
      <?php
        $sortOptions = [
          ''           => lang('sort'),
          'price_asc'  => lang('price_asc'),
          'price_desc' => lang('price_desc'),
          'newest'     => lang('newest'),
        ];
        $currentSortLabel = $sortOptions[$sort] ?? lang('sort');
      ?>
      <div class="dropdown">
        <a href="javascript:void(0);" class="dropdown-toggle cyc-sort-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <?= htmlspecialchars($currentSortLabel) ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end cyc-sort-menu">
          <?php foreach ($sortOptions as $val => $label): ?>
            <li>
              <a class="dropdown-item<?= $sort === $val ? ' active' : '' ?>"
                 href="<?= htmlspecialchars(shopUrl(['sort' => $val ?: null, 'page' => null])) ?>">
                <?= htmlspecialchars($label) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</form>

<!-- Product Grid -->
<div class="cyc-gridview-content">
  <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">

      <?php if (empty($products)): ?>
        <div style="text-align:center; padding:3rem 1rem;">
          <p style="font-size:1.1rem; color:#797979;">
            <?= htmlspecialchars(lang('no_products')) ?>
          </p>
          <?php if ($search !== '' || $activeCategoryId !== null || $priceMin !== '' || $stockFilter !== ''): ?>
            <a href="<?= lang_url('shop.php') ?>" class="cyc-btn" style="display:inline-block; margin-top:1rem;" data-shop-reset>
              <?= htmlspecialchars(lang('reset_filters')) ?>
            </a>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="cyc-grid-content">
          <?php foreach ($products as $product):
            $name       = $product[$nameField] ?: $product['name_az'];
            $price      = (float)$product['price'];
            $salePrice  = $product['sale_price'] !== null ? (float)$product['sale_price'] : null;
            $cover      = $product['cover'] ?: '';
            $productUrl = lang_url('shop-single.php?slug=' . urlencode($product['slug']));
          ?>
            <div class="cyc-grid-box cyc-card-link">
              <div class="cyc-grid-img">
                <?php if ($cover): ?>
                  <img src="<?= htmlspecialchars($cover) ?>" alt="<?= htmlspecialchars($name) ?>">
                <?php else: ?>
                  <div class="cyc-no-image">
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect width="80" height="80" rx="8" fill="#f0f0f0"/>
                      <path d="M52 30H28a4 4 0 0 0-4 4v16a4 4 0 0 0 4 4h24a4 4 0 0 0 4-4V34a4 4 0 0 0-4-4Z" stroke="#c0c0c0" stroke-width="2" fill="none"/>
                      <circle cx="40" cy="42" r="5" stroke="#c0c0c0" stroke-width="2" fill="none"/>
                      <path d="M35 30l2-4h6l2 4" stroke="#c0c0c0" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                    <span><?= htmlspecialchars(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
                  </div>
                <?php endif; ?>
                <?php if ($product['stock_status'] === 'out_of_stock'): ?>
                  <span style="position:absolute; top:10px; left:10px; background:#dc2626; color:#fff; padding:2px 8px; border-radius:4px; font-size:0.75rem;">
                    <?= htmlspecialchars(lang('out_of_stock')) ?>
                  </span>
                <?php elseif ($salePrice !== null && $price > 0): ?>
                  <span style="position:absolute; top:10px; left:10px; background:#16a34a; color:#fff; padding:2px 8px; border-radius:4px; font-size:0.75rem;">
                    -<?= round((1 - $salePrice / $price) * 100) ?>%
                  </span>
                <?php endif; ?>
                <?php
                  $waMsg = urlencode(lang('wa_greeting') . ": {$name} — " . ($salePrice ?? $price) . " AZN");
                  $waUrl = 'https://wa.me/' . site_setting('whatsapp_phone', '994XXXXXXXXX') . '?text=' . $waMsg;
                ?>
                <div class="cyc-grid-btn">
                  <a href="<?= htmlspecialchars($waUrl) ?>" class="cyc-btn" target="_blank" rel="noopener">
                    <?= htmlspecialchars(lang('order_now')) ?>
                  </a>
                  <button type="button" class="cyc-btn-outline js-add-to-cart"
                    data-id="<?= (int)$product['id'] ?>"
                    data-name="<?= htmlspecialchars($name) ?>"
                    data-price="<?= $salePrice ?? $price ?>"
                    data-cover="<?= htmlspecialchars($cover) ?>"
                    data-slug="<?= htmlspecialchars($product['slug']) ?>">
                    <?= htmlspecialchars(lang('add_to_cart')) ?>
                  </button>
                </div>
              </div>
              <div class="cyc-grid-text">
                <h3><a href="<?= htmlspecialchars($productUrl) ?>" class="stretched-link"><?= htmlspecialchars($name) ?></a></h3>
                <div class="cyc-grid-price">
                  <div class="cyc-grid-price-sec">
                    <?php if ($salePrice !== null): ?>
                      <p><?= number_format($price, 2) ?> <?= lang('currency') ?></p>
                      <span><?= number_format($salePrice, 2) ?> <?= lang('currency') ?></span>
                    <?php else: ?>
                      <span><?= number_format($price, 2) ?> <?= lang('currency') ?></span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($lastPage > 1): ?>
          <div class="cyc-grid-pagination">
            <?php for ($p = 1; $p <= $lastPage; $p++): ?>
              <?php if ($p === $page): ?>
                <a href="javascript:void(0);" class="active"><?= $p ?></a>
              <?php else: ?>
                <a href="<?= htmlspecialchars(shopUrl(['page' => $p])) ?>"><?= $p ?></a>
              <?php endif; ?>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>

    </div>
  </div>
</div>
