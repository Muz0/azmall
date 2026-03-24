<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/admin/lib/PostRepository.php';

$postsRepo = new Azmall\Admin\PostRepository($pdo);

$currentPage = 'blog';
$pageTitle   = lang('blog');
$l           = current_lang();
$titleField  = lang_field('title');
$summaryField = lang_field('summary');
$coverField  = lang_field('cover_image');

// Pagination
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;

$paginated = $postsRepo->paginate($page, $perPage, ['status' => 'published'], lightweight: true);
$posts     = $paginated['data'];
$lastPage  = $paginated['last_page'];
?>
<!DOCTYPE html>
<html lang="<?= $l ?>">
<head>
  <title><?= htmlspecialchars($pageTitle) ?> - Azmall Az</title>
  <?php include 'includes/head.php'; ?>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

    <!------------- Blog Section Start ----------->
    <div class="cyc-bgcover cyc-blog-section">
      <div class="container-fluid">
        <div class="row">
          <?php if (empty($posts)): ?>
            <div class="col-12" style="text-align:center; padding:4rem 1rem;">
              <p style="font-size:1.2rem; color:#797979;">
                <?= htmlspecialchars(lang('no_blogs')) ?>
              </p>
              <a href="<?= lang_url('shop.php') ?>" class="cyc-btn" style="display:inline-block; margin-top:1rem;">
                <?= htmlspecialchars(lang('back_to_shop')) ?>
              </a>
            </div>
          <?php else: ?>
            <?php foreach ($posts as $post):
              $title   = htmlspecialchars($post[$titleField] ?? '');
              $summary = htmlspecialchars($post[$summaryField] ?? '');
              $cover   = $post[$coverField] ?? '';
              $author  = htmlspecialchars($post['author_name'] ?? 'Admin');
              $date    = $post['published_at'] ?? $post['created_at'] ?? '';
              $slug    = htmlspecialchars($post['slug'] ?? '');

              if ($date) {
                  try {
                      $date = (new DateTime($date))->format('M d, Y');
                  } catch (Throwable $e) {
                      $date = '';
                  }
              }

              if (!$cover) {
                  $cover = 'assets/images/blog-placeholder.png';
              }

              $blogUrl = lang_url('blog.php?slug=' . urlencode($post['slug'] ?? ''));
            ?>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <a href="<?= $blogUrl ?>" class="cyc-blog-sec cyc-card-link">
                <div class="cyc-blog-img">
                  <img src="<?= htmlspecialchars($cover) ?>" alt="<?= $title ?>" />
                </div>
                <div class="cyc-blog-text">
                  <div class="cyc-admin-box">
                    <ul>
                      <li>By <span><?= $author ?></span></li>
                      <?php if ($date): ?>
                      <li>
                        <span class="cyc-date"><?= $date ?></span>
                      </li>
                      <?php endif; ?>
                    </ul>
                  </div>
                  <h3><?= $title ?></h3>
                  <p><?= $summary ?></p>
                </div>
              </a>
            </div>
            <?php endforeach; ?>

            <?php if ($lastPage > 1): ?>
              <div class="col-12">
                <div class="cyc-grid-pagination" style="text-align:center; padding:2rem 0;">
                  <?php for ($p = 1; $p <= $lastPage; $p++): ?>
                    <?php
                      $params = $_GET;
                      $params['page'] = $p;
                      $pageUrl = 'blogs.php?' . http_build_query($params);
                    ?>
                    <?php if ($p === $page): ?>
                      <a href="javascript:void(0);" class="active"><?= $p ?></a>
                    <?php else: ?>
                      <a href="<?= htmlspecialchars($pageUrl) ?>"><?= $p ?></a>
                    <?php endif; ?>
                  <?php endfor; ?>
                </div>
              </div>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <!------------- Blog Section end ----------->
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</body>
</html>
