<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/admin/lib/ProductRepository.php';

$productsRepo = new Azmall\Admin\ProductRepository($pdo);

$l         = current_lang();
$nameField = lang_field('name');
$descField = lang_field('description');
$keyField  = lang_field('key');
$valField  = lang_field('value');

// ── Fetch product by slug ────────────────────────────
$slug = trim((string)($_GET['slug'] ?? ''));
$product = $slug !== '' ? $productsRepo->findBySlug($slug) : null;

if (!$product || $product['status'] !== 'published') {
    $currentPage = 'shop';
    $pageTitle   = lang('no_product');
    ?>
    <!DOCTYPE html>
    <html lang="<?= $l ?>">
    <head>
      <title><?= page_title(lang('no_product')) ?></title>
      <?php include 'includes/head.php'; ?>
    </head>
    <body>
      <?php include 'includes/loader.php'; ?>
      <?php include 'includes/header.php'; ?>
      <?php include 'includes/breadcrumb.php'; ?>
      <div class="cyc-bgcover" style="text-align:center; padding:4rem 1rem;">
        <p style="font-size:1.2rem; color:#797979;"><?= htmlspecialchars(lang('no_product')) ?></p>
        <a href="<?= lang_url('shop.php') ?>" class="cyc-btn" style="display:inline-block; margin-top:1rem;">
          <?= htmlspecialchars(lang('back_to_shop')) ?>
        </a>
      </div>
      <?php include 'includes/footer.php'; ?>
      <?php include 'includes/scripts.php'; ?>
    </body>
    </html>
    <?php
    exit;
}

$currentPage = 'shop';
$productName = $product[$nameField] ?: $product['name_az'];
$pageTitle   = $productName;

$price     = (float)$product['price'];
$salePrice = $product['sale_price'] !== null ? (float)$product['sale_price'] : null;
$description = $product[$descField] ?: $product['description_az'] ?: '';

// Build image gallery: cover first, then additional images
$images = [];
if ($product['cover']) {
    $images[] = $product['cover'];
}
foreach ($product['images'] as $img) {
    if ($img['url'] !== $product['cover']) {
        $images[] = $img['url'];
    }
}
$hasImages = !empty($images);

// Categories
$categories = $product['categories'] ?? [];
$categoryIds = array_column($categories, 'id');

// Related products (same categories, max 4)
$related = $productsRepo->related((int)$product['id'], $categoryIds, 4);

// Variants
$variants = $product['variants'] ?? [];

// Attributes/specs
$attributes = $product['attributes'] ?? [];

// WhatsApp order URL
$whatsappMsg = urlencode(lang('wa_greeting') . ": {$productName} — " . ($salePrice ?? $price) . " AZN");
$whatsappUrl = 'https://wa.me/' . site_setting('whatsapp_phone', '994XXXXXXXXX') . '?text=' . $whatsappMsg;
?>
<!DOCTYPE html>
<html lang="<?= $l ?>">
<head>
  <title><?= page_title($productName) ?></title>
  <?php include 'includes/head.php'; ?>
  
  <!-- Schema.org Product Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Product",
    "name": <?= json_encode($productName) ?>,
    "description": <?= json_encode(htmlspecialchars($product[$descField] ?? '')) ?>,
    "image": <?= json_encode(!empty($product['cover']) ? $product['cover'] : 'assets/images/og-default.jpg') ?>,
    "sku": <?= json_encode($product['sku'] ?? '') ?>,
    "brand": {
      "@type": "Brand",
      "name": <?= json_encode($product['brand'] ?? 'Azmall') ?>
    },
    "offers": {
      "@type": "Offer",
      "url": <?= json_encode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . $_SERVER['REQUEST_URI']) ?>,
      "priceCurrency": "AZN",
      "price": <?= json_encode($salePrice ?? $price ?? 0) ?>,
      "priceValidUntil": "<?= date('Y-m-d', strtotime('+1 year')) ?>",
      "availability": <?= json_encode($product['stock_status'] === 'in_stock' ? 'https://schema.org/InStock' : ($product['stock_status'] === 'out_of_stock' ? 'https://schema.org/OutOfStock' : 'https://schema.org/PreOrder')) ?>,
      "seller": {
        "@type": "Organization",
        "name": <?= json_encode(site_setting('og_site_name', 'Azmall')) ?>
      }
    }
  }
  </script>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

  <!------------- Shop single Section Start ----------->
  <div class="cyc-bgcover cyc-shopsing-section">
    <div class="container-fluid">
      <div class="row">

        <!-- ═══ Image Gallery ═══ -->
        <div class="col-lg-5 col-md-5 col-sm-12">
          <div class="cyc-shopsin-tabsec">
            <?php if ($hasImages): ?>
              <div class="tab-content" id="myTabContent1">
                <?php foreach ($images as $i => $imgUrl): ?>
                  <div class="tab-pane fade <?= $i === 0 ? 'show active' : '' ?>"
                       id="pro<?= $i + 1 ?>" role="tabpanel" aria-labelledby="pro<?= $i + 1 ?>-tab">
                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($productName) ?>"
                         style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:6px;">
                  </div>
                <?php endforeach; ?>
              </div>
              <?php if (count($images) > 1): ?>
                <ul class="nav nav-tabs" id="myTab1" role="tablist">
                  <?php foreach ($images as $i => $imgUrl): ?>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link <?= $i === 0 ? 'active' : '' ?>"
                              id="pro<?= $i + 1 ?>-tab" data-bs-toggle="tab"
                              data-bs-target="#pro<?= $i + 1 ?>" type="button" role="tab"
                              aria-controls="pro<?= $i + 1 ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>">
                        <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($productName) ?>">
                      </button>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            <?php else: ?>
              <div style="aspect-ratio:4/3; background:#f5f5f5; border-radius:6px; display:flex; align-items:center; justify-content:center;">
                <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:80px; height:80px; opacity:0.25;">
                  <rect x="8" y="16" width="48" height="32" rx="3" stroke="#999" stroke-width="2"/>
                  <circle cx="22" cy="28" r="5" stroke="#999" stroke-width="2"/>
                  <path d="M8 40l12-10 8 6 14-12 14 16" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- ═══ Product Info ═══ -->
        <div class="col-lg-7 col-md-7 col-sm-12">
          <div class="cyc-shopsingle-content">
            <h3><?= htmlspecialchars($productName) ?></h3>

            <?php if ($product['stock_status'] === 'out_of_stock'): ?>
              <span style="display:inline-block; background:#dc2626; color:#fff; padding:3px 12px; border-radius:4px; font-size:0.85rem; margin-bottom:0.75rem;">
                <?= htmlspecialchars(lang('out_of_stock')) ?>
              </span>
            <?php elseif ($product['stock_status'] === 'preorder'): ?>
              <span style="display:inline-block; background:#f59e0b; color:#fff; padding:3px 12px; border-radius:4px; font-size:0.85rem; margin-bottom:0.75rem;">
                <?= htmlspecialchars(lang('preorder')) ?>
              </span>
            <?php endif; ?>

            <div class="cyc-grid-price-sec">
              <?php if ($salePrice !== null): ?>
                <p><?= number_format($price, 2) ?> <?= lang('currency') ?></p>
                <span><?= number_format($salePrice, 2) ?> <?= lang('currency') ?></span>
              <?php else: ?>
                <span><?= number_format($price, 2) ?> <?= lang('currency') ?></span>
              <?php endif; ?>
            </div>

            <?php if ($description !== ''): ?>
              <div class="cyc-product-short-desc">
                <?= $description ?>
              </div>
            <?php endif; ?>

            <?php if ($product['sku']): ?>
              <div class="cyc-quantity-sec cyc-categories">
                <h4><?= htmlspecialchars(lang('sku')) ?> :</h4>
                <p><?= htmlspecialchars($product['sku']) ?></p>
              </div>
            <?php endif; ?>

            <?php if ($product['brand']): ?>
              <div class="cyc-quantity-sec cyc-categories">
                <h4><?= htmlspecialchars(lang('brand')) ?> :</h4>
                <p><?= htmlspecialchars($product['brand']) ?></p>
              </div>
            <?php endif; ?>

            <?php if (!empty($categories)): ?>
              <div class="cyc-quantity-sec cyc-categories">
                <h4><?= htmlspecialchars(lang('categories')) ?> :</h4>
                <p>
                  <?php foreach ($categories as $ci => $cat):
                    $catName = $cat[$nameField] ?? $cat['name_az'];
                    $catUrl = lang_url('shop.php?category=' . urlencode($cat['slug']));
                  ?>
                    <a href="<?= htmlspecialchars($catUrl) ?>"><?= htmlspecialchars($catName) ?></a><?= $ci < count($categories) - 1 ? ', ' : '' ?>
                  <?php endforeach; ?>
                </p>
              </div>
            <?php endif; ?>

            <?php if (!empty($variants)): ?>
              <div class="cyc-quantity-sec cyc-categories">
                <h4><?= htmlspecialchars(lang('variants')) ?> :</h4>
                <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.25rem;">
                  <?php foreach ($variants as $v):
                    $vName = $v[$nameField] ?? $v['name_az'];
                    $vPrice = $v['price'] !== null ? number_format((float)$v['price'], 2) . ' ' . lang('currency') : '';
                  ?>
                    <span style="border:1px solid #ddd; padding:4px 12px; border-radius:4px; font-size:0.9rem;">
                      <?= htmlspecialchars($vName) ?>
                      <?php if ($vPrice): ?><small style="color:#797979;"> — <?= $vPrice ?></small><?php endif; ?>
                      <?php if ($v['stock_status'] === 'out_of_stock'): ?>
                        <small style="color:#dc2626;"> (<?= htmlspecialchars(lang('out_of_stock')) ?>)</small>
                      <?php endif; ?>
                    </span>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <div class="cyc-quantity-sec cyc-share">
              <h4><?= htmlspecialchars(lang('share')) ?> :</h4>
              <ul>
                <li>
                  <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '')) ?>" target="_blank" rel="noopener">
                    <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6.06741 18V9.78996H8.82208L9.23536 6.58941H6.06741V4.54632C6.06741 3.61998 6.32359 2.98869 7.65347 2.98869L9.34686 2.98799V0.125307C9.05401 0.0872508 8.04877 0 6.87877 0C4.43564 0 2.76302 1.49127 2.76302 4.22934V6.58941H0V9.78996H2.76302V18H6.06741Z" fill="#797979"/>
                    </svg>
                  </a>
                </li>
                <li>
                  <a href="https://twitter.com/intent/tweet?url=<?= urlencode((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '')) ?>&text=<?= urlencode($productName) ?>" target="_blank" rel="noopener">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.4821 7.62177L17.0389 0H15.4852L9.79188 6.61788L5.24467 0H0L6.87627 10.0074L0 18H1.55384L7.5661 11.0113L12.3683 18H17.613L10.4817 7.62177H10.4821ZM8.3539 10.0956L7.65719 9.09906L2.11372 1.16971H4.50033L8.97398 7.56895L9.67069 8.56546L15.4859 16.8835H13.0993L8.3539 10.096V10.0956Z" fill="#797979"/>
                    </svg>
                  </a>
                </li>
              </ul>
            </div>

            <div class="cyc-shop-sinbtn" style="display:flex; gap:10px; flex-wrap:wrap;">
              <a href="<?= htmlspecialchars($whatsappUrl) ?>" class="cyc-btn" target="_blank" rel="noopener">
                <?= htmlspecialchars(lang('order_now')) ?>
              </a>
              <button type="button" class="cyc-btn-outline js-add-to-cart"
                style="min-width:130px; min-height:45px; font-size:16px; padding:0 20px; border:1.5px solid var(--cyc-primary-color); background:var(--cyc-white-color); color:var(--cyc-primary-color); border-radius:5px; cursor:pointer; transition:all .3s ease;"
                data-id="<?= (int)$product['id'] ?>"
                data-name="<?= htmlspecialchars($productName) ?>"
                data-price="<?= $salePrice ?? $price ?>"
                data-cover="<?= htmlspecialchars($images[0]) ?>"
                data-slug="<?= htmlspecialchars($product['slug']) ?>">
                <?= htmlspecialchars(lang('add_to_cart')) ?>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ═══ Description & Specs Tabs ═══ -->
      <?php if ($description !== '' || !empty($attributes)): ?>
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="cyc-shopsin-tablist">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <?php if ($description !== ''): ?>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="nav-desc-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-desc" type="button" role="tab"
                            aria-controls="nav-desc" aria-selected="true">
                      <?= htmlspecialchars(lang('description')) ?>
                    </button>
                  </li>
                <?php endif; ?>
                <?php if (!empty($attributes)): ?>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $description === '' ? 'active' : '' ?>" id="nav-specs-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-specs" type="button" role="tab"
                            aria-controls="nav-specs" aria-selected="<?= $description === '' ? 'true' : 'false' ?>"
                            <?= $description !== '' ? 'tabindex="-1"' : '' ?>>
                      <?= htmlspecialchars(lang('specs')) ?>
                    </button>
                  </li>
                <?php endif; ?>
              </ul>
              <div class="tab-content" id="myTabContent">
                <?php if ($description !== ''): ?>
                  <div class="tab-pane fade show active" id="nav-desc" role="tabpanel"
                       aria-labelledby="nav-desc-tab" tabindex="0">
                    <div class="cyc-product-desc">
                      <?= $description ?>
                    </div>
                  </div>
                <?php endif; ?>
                <?php if (!empty($attributes)): ?>
                  <div class="tab-pane fade <?= $description === '' ? 'show active' : '' ?>" id="nav-specs" role="tabpanel"
                       aria-labelledby="nav-specs-tab" tabindex="0">
                    <div class="cyc-product-desc">
                      <table class="table" style="max-width:600px;">
                        <tbody>
                          <?php foreach ($attributes as $attr):
                            $attrKey = $attr[$keyField] ?? $attr['key_az'];
                            $attrVal = $attr[$valField] ?? $attr['value_az'];
                          ?>
                            <tr>
                              <td style="font-weight:600; width:40%;"><?= htmlspecialchars($attrKey) ?></td>
                              <td><?= htmlspecialchars($attrVal) ?></td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </div>
  <!------------- Shop single Section end ----------->

  <!-- ═══ Related Products ═══ -->
  <?php if (!empty($related)): ?>
    <div class="cyc-bgcover cyc-trending-section">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="cyc-heading-sec">
              <h3><?= htmlspecialchars(lang('related')) ?></h3>
            </div>
          </div>
          <?php foreach ($related as $rp):
            $rpName     = $rp[$nameField] ?: $rp['name_az'];
            $rpPrice    = (float)$rp['price'];
            $rpSale     = $rp['sale_price'] !== null ? (float)$rp['sale_price'] : null;
            $rpCover    = $rp['cover'] ?: '';
            $rpUrl      = lang_url('shop-single.php?slug=' . urlencode($rp['slug']));
          ?>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="cyc-grid-box cyc-pro-sec">
                <div class="cyc-grid-img">
                  <a href="<?= htmlspecialchars($rpUrl) ?>">
                    <?php if ($rpCover): ?>
                      <img src="<?= htmlspecialchars($rpCover) ?>" alt="<?= htmlspecialchars($rpName) ?>">
                    <?php else: ?>
                      <div class="cyc-placeholder"><?php include __DIR__ . '/includes/placeholder-product.svg.php'; ?></div>
                    <?php endif; ?>
                  </a>
                  <div class="cyc-grid-btn">
                    <a href="<?= htmlspecialchars($rpUrl) ?>" class="cyc-btn">
                      <?= htmlspecialchars(lang('order_now')) ?>
                    </a>
                  </div>
                </div>
                <div class="cyc-grid-text">
                  <h3><a href="<?= htmlspecialchars($rpUrl) ?>"><?= htmlspecialchars($rpName) ?></a></h3>
                  <div class="cyc-grid-price">
                    <div class="cyc-grid-price-sec">
                      <?php if ($rpSale !== null): ?>
                        <p><?= number_format($rpPrice, 2) ?> <?= lang('currency') ?></p>
                        <span><?= number_format($rpSale, 2) ?> <?= lang('currency') ?></span>
                      <?php else: ?>
                        <span><?= number_format($rpPrice, 2) ?> <?= lang('currency') ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</body>
</html>
