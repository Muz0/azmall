<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/admin/lib/ProductRepository.php';
require_once __DIR__ . '/admin/lib/PostRepository.php';

use Azmall\Admin\ProductRepository;
use Azmall\Admin\PostRepository;

$currentPage = '404';
$l = current_lang();
$pageTitle = lang('page_not_found');

// Get some products to suggest
$productsRepo = new ProductRepository($pdo);
$products = $productsRepo->latest(4);

// Get recent blog posts
$postsRepo = new PostRepository($pdo);
$blogPosts = $postsRepo->latest(3);
?>
<!DOCTYPE html>
<html lang="<?= $l ?>">
<head>
  <title><?= page_title($pageTitle) ?></title>
  <?php include 'includes/head.php'; ?>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>

  <!------------- 404 Section Start ----------->
  <div class="cyc-bgcover" style="text-align:center; padding:6rem 1rem; min-height:50vh; display:flex; align-items:center; justify-content:center;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
          <div style="font-size:8rem; font-weight:700; color:#ff652c; line-height:1; margin-bottom:1rem;">404</div>
          <h1 style="font-size:2rem; margin-bottom:1.5rem; color:#1f2933;"><?= htmlspecialchars(lang('page_not_found')) ?></h1>
          <p style="font-size:1.1rem; color:#797979; margin-bottom:2rem;">
            <?= htmlspecialchars(lang('page_not_found_desc')) ?>
          </p>
          
          <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
            <a href="<?= lang_url('shop.php') ?>" class="cyc-btn" style="display:inline-block; padding:0.75rem 2rem; background:#ff652c; color:#fff; border-radius:6px; text-decoration:none; font-weight:600; transition:all 0.3s;">
              <?= htmlspecialchars(lang('back_to_shop')) ?>
            </a>
            <a href="<?= lang_url('index.php') ?>" class="cyc-btn" style="display:inline-block; padding:0.75rem 2rem; background:#f0f4f9; color:#1f2933; border-radius:6px; text-decoration:none; font-weight:600; transition:all 0.3s;">
              <?= htmlspecialchars(lang('home')) ?>
            </a>
            <a href="<?= lang_url('contact.php') ?>" class="cyc-btn" style="display:inline-block; padding:0.75rem 2rem; background:#f0f4f9; color:#1f2933; border-radius:6px; text-decoration:none; font-weight:600; transition:all 0.3s;">
              <?= htmlspecialchars(lang('contact')) ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!------------- 404 Section End ----------->

  <!-- Suggested Products -->
  <?php if (!empty($products)): ?>
  <div style="background:#fff; padding:4rem 0;">
    <div class="container">
      <h2 style="text-align:center; margin-bottom:2rem; font-size:1.75rem; color:#1f2933;"><?= htmlspecialchars(lang('related')) ?></h2>
      <div class="row">
        <?php foreach ($products as $product): 
          $nameField = lang_field('name');
          $productName = htmlspecialchars($product[$nameField] ?? '');
          $price = (float)($product['price'] ?? 0);
          $salePrice = $product['sale_price'] ? (float)$product['sale_price'] : null;
          $cover = $product['cover'] ?: 'assets/images/placeholder.jpg';
          $slug = htmlspecialchars($product['slug'] ?? '');
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 col-12" style="margin-bottom:1.5rem;">
          <div style="border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; transition:all 0.3s;">
            <a href="<?= lang_url('shop-single.php?slug=' . $slug) ?>">
              <img src="<?= htmlspecialchars($cover) ?>" alt="<?= $productName ?>" style="width:100%; aspect-ratio:1; object-fit:cover;">
            </a>
            <div style="padding:1rem;">
              <h3 style="font-size:0.95rem; margin-bottom:0.5rem; line-height:1.4;">
                <a href="<?= lang_url('shop-single.php?slug=' . $slug) ?>" style="color:#1f2933; text-decoration:none;"><?= $productName ?></a>
              </h3>
              <div style="display:flex; gap:0.5rem; align-items:center;">
                <?php if ($salePrice): ?>
                <span style="color:#ff652c; font-weight:700; font-size:1.1rem;"><?= number_format($salePrice, 2) ?> AZN</span>
                <span style="color:#9ca3af; text-decoration:line-through; font-size:0.9rem;"><?= number_format($price, 2) ?> AZN</span>
                <?php else: ?>
                <span style="color:#ff652c; font-weight:700; font-size:1.1rem;"><?= number_format($price, 2) ?> AZN</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Suggested Blog Posts -->
  <?php if (!empty($blogPosts)): ?>
  <div style="background:#f8fafc; padding:4rem 0;">
    <div class="container">
      <h2 style="text-align:center; margin-bottom:2rem; font-size:1.75rem; color:#1f2933;"><?= htmlspecialchars(lang('recent_blogs')) ?></h2>
      <div class="row">
        <?php foreach ($blogPosts as $post): 
          $titleField = lang_field('title');
          $summaryField = lang_field('summary');
          $coverField = lang_field('cover_image');
          $postTitle = htmlspecialchars($post[$titleField] ?? '');
          $postSummary = htmlspecialchars($post[$summaryField] ?? '');
          $postCover = $post[$coverField] ?: 'assets/images/blog-placeholder.png';
          $postSlug = htmlspecialchars($post['slug'] ?? '');
        ?>
        <div class="col-lg-4 col-md-6 col-12" style="margin-bottom:1.5rem;">
          <div style="border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; background:#fff;">
            <a href="<?= lang_url('blog.php?slug=' . $postSlug) ?>">
              <img src="<?= htmlspecialchars($postCover) ?>" alt="<?= $postTitle ?>" style="width:100%; aspect-ratio:16/9; object-fit:cover;">
            </a>
            <div style="padding:1.25rem;">
              <h3 style="font-size:1.1rem; margin-bottom:0.5rem; line-height:1.4;">
                <a href="<?= lang_url('blog.php?slug=' . $postSlug) ?>" style="color:#1f2933; text-decoration:none;"><?= $postTitle ?></a>
              </h3>
              <p style="color:#6b7280; font-size:0.9rem; line-height:1.6;"><?= $postSummary ?></p>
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
