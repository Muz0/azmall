<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/admin/lib/ProductRepository.php';
require_once __DIR__ . '/admin/lib/ProductCategoryRepository.php';

$productsRepo   = new Azmall\Admin\ProductRepository($pdo);
$categoriesRepo = new Azmall\Admin\ProductCategoryRepository($pdo);

$currentPage = 'shop';
$pageTitle   = lang('shop');
$l           = current_lang();
$nameField   = lang_field('name');

// ── Read query params ──────────────────────────────────
$page          = max(1, (int)($_GET['page'] ?? 1));
$perPageOpts   = [12, 24, 36];
$perPage       = in_array((int)($_GET['per'] ?? 0), $perPageOpts, true) ? (int)$_GET['per'] : 12;
$search      = trim((string)($_GET['search'] ?? ''));
$catSlug     = trim((string)($_GET['category'] ?? ''));
$sort        = trim((string)($_GET['sort'] ?? ''));
$priceMin    = $_GET['price_min'] ?? '';
$priceMax    = $_GET['price_max'] ?? '';
$stockFilter = trim((string)($_GET['stock'] ?? ''));

// ── Sidebar categories (1 query: categories + counts) ──
$categoriesWithCounts = $categoriesRepo->allWithCounts();
$totalPublished = $productsRepo->countPublished();

// Resolve category slug → ID
$activeCategoryId = null;
foreach ($categoriesWithCounts as $cat) {
    if ($cat['slug'] === $catSlug) {
        $activeCategoryId = (int)$cat['id'];
        break;
    }
}

// Build category tree (top-level parents → children)
$_catMap = [];
foreach ($categoriesWithCounts as &$_c) { $_c['children'] = []; $_catMap[$_c['id']] = &$_c; }
unset($_c);
$categoryTree = [];
foreach ($categoriesWithCounts as &$_c) {
    if (!empty($_c['parent_id']) && isset($_catMap[$_c['parent_id']])) {
        $_catMap[$_c['parent_id']]['children'][] = &$_c;
    } else {
        $categoryTree[] = &$_c;
    }
}
unset($_c, $_catMap);

// ── Category tree helpers ───────────────────────────────
function categoryHasActiveDescendant(array $children, ?int $activeId): bool
{
    foreach ($children as $child) {
        if ($activeId === (int)$child['id']) return true;
        if (!empty($child['children']) && categoryHasActiveDescendant($child['children'], $activeId)) return true;
    }
    return false;
}

function renderCategoryItem(array $cat, string $nameField, ?int $activeId, int $depth = 0): void
{
    $name    = $cat[$nameField] ?: $cat['name_az'];
    $isActive = $activeId === (int)$cat['id'];
    $hasKids  = !empty($cat['children']);
    $open     = $hasKids && categoryHasActiveDescendant($cat['children'], $activeId);
    $liClass  = $hasKids ? 'cyc-has-subcats' . ($open ? ' is-open' : '') : '';
    ?>
    <li<?= $liClass ? ' class="' . $liClass . '"' : '' ?>>
      <div class="cyc-cat-row">
        <a href="<?= htmlspecialchars(shopUrl(['category' => $cat['slug'], 'page' => null])) ?>"
           <?= $isActive ? 'class="active"' : '' ?>>
          <?= htmlspecialchars($name) ?>
          <span class="cyc-catnum">(<?= (int)$cat['product_count'] ?>)</span>
        </a>
        <?php if ($hasKids): ?>
          <button class="cyc-cat-toggle" aria-label="Toggle subcategories" aria-expanded="<?= $open ? 'true' : 'false' ?>">
            <svg width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        <?php endif; ?>
      </div>
      <?php if ($hasKids): ?>
        <ul class="cyc-subcats" style="<?= !$open ? 'display:none;' : '' ?><?= $depth > 0 ? 'padding-left:0.75rem' : '' ?>">
          <?php foreach ($cat['children'] as $child): ?>
            <?php renderCategoryItem($child, $nameField, $activeId, $depth + 1); ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </li>
    <?php
}

// ── Build filters ──────────────────────────────────────
$filters = ['status' => 'published'];

if ($search !== '') {
    $filters['search'] = $search;
}
if ($activeCategoryId !== null) {
    $filters['category_id'] = $activeCategoryId;
}
if ($stockFilter === 'in_stock') {
    $filters['stock_status'] = 'in_stock';
}
if ($priceMin !== '') {
    $filters['price_min'] = $priceMin;
}
if ($priceMax !== '') {
    $filters['price_max'] = $priceMax;
}
if ($sort !== '') {
    $filters['sort'] = $sort;
}

// ── Fetch products (2 queries: count + select, lightweight) ─
$paginated     = $productsRepo->paginate($page, $perPage, $filters, lightweight: true);
$products      = $paginated['data'];
$totalProducts = $paginated['total'];
$lastPage      = $paginated['last_page'];

// ── Partial mode (AJAX) — output only products area ────
if (isset($_GET['_partial'])) {
    include __DIR__ . '/includes/shop-products.php';
    exit;
}

// ── Price slider bounds (1 query) ──────────────────────
$priceRange = $productsRepo->priceRange();
$sliderMin  = (int)floor($priceRange['min']);
$sliderMax  = (int)ceil($priceRange['max']);
if ($sliderMax <= $sliderMin) {
    $sliderMax = $sliderMin + 100;
}
$currentMin = $priceMin !== '' ? (int)$priceMin : $sliderMin;
$currentMax = $priceMax !== '' ? (int)$priceMax : $sliderMax;

// ── URL builder (preserves current filters) ────────────
function shopUrl(array $override = []): string
{
    $keys = ['search', 'category', 'sort', 'price_min', 'price_max', 'stock', 'per', 'lang'];
    $params = [];

    foreach ($keys as $key) {
        if (array_key_exists($key, $override)) {
            if ($override[$key] !== null && $override[$key] !== '') {
                $params[$key] = $override[$key];
            }
        } elseif (isset($_GET[$key]) && $_GET[$key] !== '') {
            $params[$key] = $_GET[$key];
        }
    }

    if (isset($override['page']) && (int)$override['page'] > 1) {
        $params['page'] = (int)$override['page'];
    } elseif (!array_key_exists('page', $override) && isset($_GET['page']) && (int)$_GET['page'] > 1) {
        $params['page'] = (int)$_GET['page'];
    }

    $qs = http_build_query($params);
    return 'shop.php' . ($qs ? '?' . $qs : '');
}
?>
<!DOCTYPE html>
<html lang="<?= $l ?>">
<head>
  <title><?= htmlspecialchars($pageTitle) ?> - Azmall</title>
  <?php include 'includes/head.php'; ?>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

  <!------------- Shop Section Start ----------->
  <div class="cyc-bgcover cyc-shop-section">
    <div class="container-fluid">
      <div class="row">

        <!-- ═══ Sidebar ═══ -->
        <div class="col-12 col-md-3">

          <!-- Search -->
          <?php /*
          <form method="get" action="shop.php" class="cyc-shop-search">
            <input type="hidden" name="lang" value="<?= $l ?>">
            <?php if ($catSlug !== ''): ?><input type="hidden" name="category" value="<?= htmlspecialchars($catSlug) ?>"><?php endif; ?>
            <div class="cyc-form-input">
              <button type="submit">
                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="..." fill="#797979"/>
                </svg>
              </button>
              <input type="text" class="form-control require" name="search" id="search"
                    placeholder="<?= htmlspecialchars(lang('search')) ?>"
                    value="<?= htmlspecialchars($search) ?>">
            </div>
          </form>
          */ ?>

          <!-- Categories -->
          <div class="cyc-widgets cyc-categories">
            <h3 class="cyc-widget-toggle"><?= htmlspecialchars(lang('categories')) ?></h3>
            <div class="cyc-widget-body">
              <ul>
                <li>
                  <a href="<?= htmlspecialchars(shopUrl(['category' => null, 'page' => null])) ?>"
                     <?= $activeCategoryId === null ? 'class="active"' : '' ?>>
                    <?= htmlspecialchars(lang('all')) ?>
                    <span class="cyc-catnum">(<?= $totalPublished ?>)</span>
                  </a>
                </li>
                <?php foreach ($categoryTree as $cat): ?>
                  <?php renderCategoryItem($cat, $nameField, $activeCategoryId); ?>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>

          <!-- Price Range -->
          <div class="cyc-widgets cyc-categories">
            <h3 class="cyc-widget-toggle"><?= htmlspecialchars(lang('price')) ?></h3>
            <div class="cyc-widget-body">
              <form method="get" action="shop.php" id="price-filter-form">
                <input type="hidden" name="lang" value="<?= $l ?>">
                <?php if ($search !== ''): ?><input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>"><?php endif; ?>
                <?php if ($catSlug !== ''): ?><input type="hidden" name="category" value="<?= htmlspecialchars($catSlug) ?>"><?php endif; ?>
                <?php if ($sort !== ''): ?><input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>"><?php endif; ?>
                <?php if ($stockFilter !== ''): ?><input type="hidden" name="stock" value="<?= htmlspecialchars($stockFilter) ?>"><?php endif; ?>

                <div class="cyc-range-slider">
                  <span class="full-range"></span>
                  <span class="incl-range"></span>
                  <input name="price_min" value="<?= $currentMin ?>" min="<?= $sliderMin ?>" max="<?= $sliderMax ?>" step="1" type="range" aria-label="<?= htmlspecialchars(lang('price')) ?> min">
                  <input name="price_max" value="<?= $currentMax ?>" min="<?= $sliderMin ?>" max="<?= $sliderMax ?>" step="1" type="range" aria-label="<?= htmlspecialchars(lang('price')) ?> max">
                </div>
                <div class="cyc-range-output">
                  <span class="output outputOne"><?= $currentMin ?> <?= lang('currency') ?></span>
                  <span class="output outputTwo"><?= $currentMax ?> <?= lang('currency') ?></span>
                </div>
                <button type="submit" class="cyc-btn" style="margin-top:0.75rem; width:100%; min-height:0; height:36px; font-size:16px; font-weight:600; padding:0;">
                  <?= htmlspecialchars(lang('apply')) ?>
                </button>
              </form>
            </div>
          </div>

          <!-- Availability -->
          <div class="cyc-widgets cyc-avail">
            <h3><?= htmlspecialchars(lang('availability')) ?></h3>
            <ul>
              <li>
                <a href="<?= htmlspecialchars(shopUrl(['stock' => null, 'page' => null])) ?>"
                   <?= $stockFilter === '' ? 'class="active"' : '' ?>>
                  <?= htmlspecialchars(lang('all_products')) ?>
                  <span class="cyc-catnum">(<?= $totalPublished ?>)</span>
                </a>
              </li>
              <li>
                <a href="<?= htmlspecialchars(shopUrl(['stock' => 'in_stock', 'page' => null])) ?>"
                   <?= $stockFilter === 'in_stock' ? 'class="active"' : '' ?>>
                  <?= htmlspecialchars(lang('in_stock')) ?>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!-- ═══ Products Grid ═══ -->
        <div class="col-12 col-md-9">
          <div class="cyc-shop-right-section" id="shop-products-area">
            <?php include __DIR__ . '/includes/shop-products.php'; ?>
          </div>
        </div>

      </div>
    </div>
  </div>
  <!------------- Shop Section end ----------->

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>

  <script>
  // ── Mobile filter accordions ───────────────────────────
  (function () {
    if (window.innerWidth > 767) return;
    document.querySelectorAll('.cyc-widget-toggle').forEach(function (h3, i) {
      var widget = h3.closest('.cyc-widgets');
      if (i > 0) widget.classList.add('is-collapsed'); // price collapsed by default
      h3.addEventListener('click', function () {
        widget.classList.toggle('is-collapsed');
      });
    });
  })();
  </script>

  <script>
  (function () {
    var area = document.getElementById('shop-products-area');
    if (!area) return;

    // ── Fetch products partial and swap area ──────────────
    function loadProducts(url) {
      var fetchUrl = url + (url.indexOf('?') !== -1 ? '&' : '?') + '_partial=1';
      area.style.opacity = '0.35';
      area.style.pointerEvents = 'none';

      fetch(fetchUrl)
        .then(function(r) { return r.text(); })
        .then(function(html) {
          area.innerHTML = html;
          area.style.opacity = '';
          area.style.pointerEvents = '';
          history.pushState(null, '', url);
          bindAreaLinks();
          // Re-init Bootstrap dropdowns inside the swapped area
          if (window.bootstrap && bootstrap.Dropdown) {
            area.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(function(el) {
              new bootstrap.Dropdown(el);
            });
          }
          // Scroll to top of products area (useful for mobile)
          area.scrollIntoView({ behavior: 'smooth' });
          // pop the loader at scroll position (if visible)
          // Re-init lazy loading for new images (if any)
          if (window.lazyLoadInstance) {
            lazyLoadInstance.update();
          }
        })
        .catch(function() {
          window.location.href = url; // graceful fallback
        });
    }

    // ── Bind pagination + sort + reset links inside the products area ─
    function bindAreaLinks() {
      area.querySelectorAll('.cyc-grid-pagination a:not([href="javascript:void(0);"]), .cyc-sort-menu a').forEach(function(a) {
        a.addEventListener('click', function(e) {
          e.preventDefault();
          loadProducts(this.href);
        });
      });
      area.querySelectorAll('[data-shop-reset]').forEach(function(a) {
        a.addEventListener('click', function(e) {
          e.preventDefault();
          document.querySelectorAll('.cyc-categories a, .cyc-avail a').forEach(function(x) { x.classList.remove('active'); });
          loadProducts(this.href);
        });
      });
    }

    // ── Sidebar: categories + availability ───────────────
    function updateSidebarActive(clickedLink) {
      document.querySelectorAll('.cyc-categories a, .cyc-avail a').forEach(function(a) {
        a.classList.remove('active');
      });
      clickedLink.classList.add('active');
    }

    function expandParent(link) {
      // Walk up and open every ancestor li.cyc-has-subcats
      var el = link;
      while (true) {
        var li = el.closest('.cyc-has-subcats');
        if (!li) break;
        var sub    = li.querySelector('.cyc-subcats');
        var toggle = li.querySelector('.cyc-cat-toggle');
        if (sub && !li.classList.contains('is-open')) {
          li.classList.add('is-open');
          sub.style.display = '';
          if (toggle) toggle.setAttribute('aria-expanded', 'true');
        }
        el = li.parentElement;
      }
    }

    document.querySelectorAll('.cyc-categories a, .cyc-avail a').forEach(function(a) {
      a.addEventListener('click', function(e) {
        e.preventDefault();
        updateSidebarActive(this);
        expandParent(this);
        loadProducts(this.href);
      });
    });

    // ── Toggle arrow (expand only, no navigation) ────────
    document.querySelectorAll('.cyc-cat-toggle').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var li   = btn.closest('.cyc-has-subcats');
        var sub  = li.querySelector('.cyc-subcats');
        var open = li.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        sub.style.display = open ? '' : 'none';
      });
    });

    // ── Price filter form ─────────────────────────────────
    var priceForm = document.getElementById('price-filter-form');
    if (priceForm) {
      priceForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var params = new URLSearchParams(new FormData(priceForm));
        loadProducts('shop.php?' + params.toString());
      });
    }

    // ── Browser back/forward ─────────────────────────────
    window.addEventListener('popstate', function() {
      location.reload();
    });

    bindAreaLinks();
  })();
  </script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      var rangeOne = document.querySelector('input[name="price_min"]');
      var rangeTwo = document.querySelector('input[name="price_max"]');
      if (!rangeOne || !rangeTwo) return;

      var outputOne = document.querySelector(".outputOne");
      var outputTwo = document.querySelector(".outputTwo");
      var inclRange = document.querySelector(".incl-range");
      var currency  = <?= json_encode(lang('currency')) ?>;

      function updateView() {
        var min = parseInt(rangeOne.value);
        var max = parseInt(rangeTwo.value);
        var lo  = Math.min(min, max);
        var hi  = Math.max(min, max);
        var rangeMin = parseInt(rangeOne.getAttribute("min"));
        var rangeMax = parseInt(rangeOne.getAttribute("max"));
        var span = rangeMax - rangeMin || 1;

        outputOne.innerHTML = lo + " " + currency;
        outputTwo.innerHTML = hi + " " + currency;

        var loPercent = ((lo - rangeMin) / span) * 100;
        var hiPercent = ((hi - rangeMin) / span) * 100;
        inclRange.style.left  = loPercent + "%";
        inclRange.style.width = (hiPercent - loPercent) + "%";
      }

      updateView();

      [rangeOne, rangeTwo].forEach(function (el) {
        el.addEventListener("input", updateView);
        el.addEventListener("mouseup", function () { this.blur(); });
      });
    });
  </script>
</body>
</html>
