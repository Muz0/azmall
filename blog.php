<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/admin/lib/PostRepository.php';

$postsRepo = new Azmall\Admin\PostRepository($pdo);

$l            = current_lang();
$titleField   = lang_field('title');
$summaryField = lang_field('summary');
$contentField = lang_field('content');
$coverField   = lang_field('cover_image');

// Fetch post by slug
$slug = trim((string)($_GET['slug'] ?? ''));
$post = $slug !== '' ? $postsRepo->findBySlug($slug) : null;

if (!$post || ($post['status'] ?? '') !== 'published') {
    $currentPage = 'blog';
    $pageTitle   = lang('blog');
    
    // Check if any published blogs exist to decide back button destination
    $hasBlogs = $postsRepo->countPublished() > 0;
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
      <div class="cyc-bgcover" style="text-align:center; padding:4rem 1rem;">
        <p style="font-size:1.2rem; color:#797979;">
          <?= htmlspecialchars(lang('no_blog_post')) ?>
        </p>
        <?php if ($hasBlogs): ?>
          <a href="<?= lang_url('blogs.php') ?>" class="cyc-btn" style="display:inline-block; margin-top:1rem;">
            <?= htmlspecialchars(lang('back_to_blogs')) ?>
          </a>
        <?php else: ?>
          <a href="<?= lang_url('shop.php') ?>" class="cyc-btn" style="display:inline-block; margin-top:1rem;">
            <?= htmlspecialchars(lang('back_to_shop')) ?>
          </a>
        <?php endif; ?>
      </div>
      <?php include 'includes/footer.php'; ?>
      <?php include 'includes/scripts.php'; ?>
    </body>
    </html>
    <?php
    exit;
}

$currentPage = 'blog';
$postTitle   = htmlspecialchars($post[$titleField] ?? '');
$pageTitle   = $postTitle ?: lang('blog');

$postContent = $post[$contentField] ?? '';
$postCover   = $post[$coverField] ?? '';
$postAuthor  = htmlspecialchars($post['author_name'] ?? 'Admin');
$postDate    = $post['published_at'] ?? $post['created_at'] ?? '';

if ($postDate) {
    try {
        $postDate = (new DateTime($postDate))->format('M d, Y');
    } catch (Throwable $e) {
        $postDate = '';
    }
}

if (!$postCover) {
    $postCover = 'assets/images/blog-placeholder.png';
}

// Sidebar: recent blogs
$recentPosts = $postsRepo->latest(4);

// Sidebar: categories from post
$postCategories = $post['categories'] ?? [];
$currentPostUrl = lang_url('blog.php?slug=' . urlencode($post['slug'] ?? ''));
$currentPostTitle = $post[$titleField] ?? '';
?>
<!DOCTYPE html>
<html lang="<?= $l ?>">
<head>
  <title><?= page_title($postTitle) ?></title>
  <?php include 'includes/head.php'; ?>
  
  <!-- Schema.org BlogPosting Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    "headline": <?= json_encode($postTitle) ?>,
    "description": <?= json_encode(htmlspecialchars($post[$summaryField] ?? '')) ?>,
    "image": <?= json_encode($postCover) ?>,
    "datePublished": <?= json_encode($post['published_at'] ?? $post['created_at'] ?? '') ?>,
    "dateModified": <?= json_encode($post['updated_at'] ?? '') ?>,
    "author": {
      "@type": "Person",
      "name": <?= json_encode($postAuthor) ?>
    },
    "publisher": {
      "@type": "Organization",
      "name": <?= json_encode(site_setting('og_site_name', 'Azmall')) ?>,
      "logo": {
        "@type": "ImageObject",
        "url": "<?= htmlspecialchars(site_setting('og_default_image', '') ?: 'assets/images/og-default.jpg') ?>"
      }
    },
    "url": <?= json_encode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . $_SERVER['REQUEST_URI']) ?>
  }
  </script>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

    <!------------- Blog single Section Start ----------->
    <div class="cyc-bgcover cyc-blogsing-section">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-8 col-md-8 col-sm-12">
            <div class="cyc-blogsing-page-wrapper">
              <img src="<?= htmlspecialchars($postCover) ?>" alt="<?= $postTitle ?>" />
            </div>
            <div class="cyc-shopsingle-content cyc-blogsing-content">
              <h3><?= $postTitle ?></h3>
              <div class="cyc-admin-box">
                <ul>
                  <li>By <span><?= $postAuthor ?></span></li>
                  <?php if ($postDate): ?>
                  <li>
                    <span class="cyc-date"><?= $postDate ?></span>
                  </li>
                  <?php endif; ?>
                </ul>
              </div>
              <div class="cyc-blog-content-body">
                <?= $postContent ?>
              </div>
              <div class="cyc-quantity-sec cyc-share">
                <h4><?= htmlspecialchars(lang('share', 'Share')) ?> :</h4>
                <ul>
                  <li>
                    <a href="javascript:void(0);">
                      <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.06741 18V9.78996H8.82208L9.23536 6.58941H6.06741V4.54632C6.06741 3.61998 6.32359 2.98869 7.65347 2.98869L9.34686 2.98799V0.125307C9.05401 0.0872508 8.04877 0 6.87877 0C4.43564 0 2.76302 1.49127 2.76302 4.22934V6.58941H0V9.78996H2.76302V18H6.06741Z" fill="#797979"/>
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.4821 7.62177L17.0389 0H15.4852L9.79188 6.61788L5.24467 0H0L6.87627 10.0074L0 18H1.55384L7.5661 11.0113L12.3683 18H17.613L10.4817 7.62177H10.4821ZM8.3539 10.0956L7.65719 9.09906L2.11372 1.16971H4.50033L8.97398 7.56895L9.67069 8.56546L15.4859 16.8835H13.0993L8.3539 10.096V10.0956Z" fill="#797979"/>
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9825 5.29207C17.9402 4.33563 17.7853 3.67815 17.5633 3.10836C17.3343 2.50359 16.9821 1.96214 16.5206 1.51202C16.0697 1.0549 15.5237 0.699678 14.9249 0.474704C14.3508 0.253175 13.6956 0.0984571 12.7375 0.0563315C11.7722 0.010549 11.4658 0 9.01765 0C6.5695 0 6.26307 0.010549 5.30139 0.0527449C4.3433 0.0949408 3.68462 0.249729 3.11401 0.471117C2.508 0.699678 1.9656 1.05131 1.51468 1.51202C1.05676 1.96211 0.701087 2.50714 0.47554 3.10492C0.253621 3.67815 0.0986658 4.33211 0.0564308 5.28848C0.0106028 6.25206 0 6.55795 0 9.00179C0 11.4456 0.0106028 11.7516 0.0528378 12.7115C0.095108 13.668 0.250169 14.3254 0.472123 14.8952C0.701087 15.5 1.05676 16.0414 1.51468 16.4916C1.9656 16.9487 2.51159 17.3039 3.11042 17.5289C3.68459 17.7504 4.33971 17.9051 5.29797 17.9473C6.25948 17.9896 6.56608 18 9.01423 18C11.4624 18 11.7688 17.9896 12.7305 17.9473C13.6886 17.9051 14.3473 17.7504 14.9179 17.5289C15.5172 17.2976 16.0614 16.9438 16.5158 16.4903C16.9702 16.0368 17.3246 15.4935 17.5563 14.8952C17.7781 14.322 17.9332 13.6679 17.9754 12.7115C18.0177 11.7516 18.0283 11.4456 18.0283 9.00179C18.0283 6.55795 18.0247 6.25203 17.9825 5.29207ZM16.3587 12.6412C16.3199 13.5203 16.172 13.995 16.0487 14.3114C15.7457 15.0956 15.1222 15.718 14.3367 16.0204C14.0196 16.1435 13.5407 16.2912 12.6635 16.3297C11.7124 16.3721 11.4272 16.3825 9.02124 16.3825C6.61532 16.3825 6.32651 16.3721 5.37885 16.3297C4.49822 16.2912 4.02268 16.1435 3.70565 16.0204C3.31476 15.8762 2.95895 15.6476 2.6701 15.3488C2.37069 15.0569 2.14173 14.7053 1.99723 14.315C1.87394 13.9986 1.72603 13.5203 1.68739 12.6448C1.64498 11.6954 1.63455 11.4105 1.63455 9.00879C1.63455 6.60711 1.64498 6.3188 1.68739 5.37298C1.72603 4.4939 1.87394 4.0192 1.99723 3.70273C2.14173 3.31234 2.37069 2.95723 2.6737 2.66882C2.96593 2.36993 3.31818 2.14137 3.70925 1.99731C4.02627 1.87424 4.50541 1.72655 5.38244 1.68784C6.33352 1.64564 6.61892 1.63509 9.02466 1.63509C11.4342 1.63509 11.7194 1.64564 12.667 1.68784C13.5477 1.72659 14.0232 1.8742 14.3402 1.99727C14.7311 2.14137 15.087 2.36993 15.3758 2.66882C15.6752 2.96071 15.9042 3.31234 16.0487 3.70273C16.172 4.0192 16.3199 4.49731 16.3586 5.37298C16.4009 6.32239 16.4115 6.60711 16.4115 9.00879C16.4115 11.4105 16.401 11.6918 16.3587 12.6412Z" fill="#797979"/>
                        <path d="M9.01785 4.37783C6.46058 4.37783 4.38574 6.44888 4.38574 9.0018C4.38574 11.5547 6.46058 13.6258 9.01785 13.6258C11.5752 13.6258 13.65 11.5547 13.65 9.0018C13.65 6.44888 11.5752 4.37783 9.01785 4.37783ZM9.01785 12.0012C7.35882 12.0012 6.01308 10.6581 6.01308 9.0018C6.01308 7.34554 7.35882 6.00237 9.01782 6.00237C10.677 6.00237 12.0226 7.34554 12.0226 9.0018C12.0226 10.6581 10.677 12.0012 9.01785 12.0012ZM14.9146 4.19498C14.9146 4.79114 14.4304 5.27449 13.8331 5.27449C13.2359 5.27449 12.7517 4.79114 12.7517 4.19498C12.7517 3.59875 13.2359 3.11554 13.8331 3.11554C14.4304 3.11554 14.9146 3.59872 14.9146 4.19498Z" fill="#797979"/>
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a href="javascript:void(0);">
                      <svg width="15" height="18" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.55697 0C2.62362 0 0 3.16139 0 6.60855C0 8.20725 0.89329 10.2008 2.32323 10.8331C2.54036 10.931 2.6585 10.8894 2.70687 10.688C2.74962 10.535 2.93751 9.79807 3.02864 9.45043C3.05676 9.33905 3.04214 9.24229 2.95213 9.13766C2.47736 8.58864 2.10047 7.58847 2.10047 6.65018C2.10047 4.24594 4.01193 1.91146 7.26445 1.91146C10.0771 1.91146 12.0448 3.73854 12.0448 6.35204C12.0448 9.3053 10.4821 11.3484 8.45138 11.3484C7.32746 11.3484 6.49042 10.4663 6.75593 9.37505C7.07657 8.07562 7.70547 6.6783 7.70547 5.74114C7.70547 4.90072 7.2307 4.20544 6.26091 4.20544C5.11673 4.20544 4.18856 5.33837 4.18856 6.85944C4.18856 7.82586 4.53058 8.47838 4.53058 8.47838C4.53058 8.47838 3.39878 13.0506 3.18839 13.9045C2.83288 15.3502 3.23677 17.6914 3.27165 17.8928C3.29302 18.0042 3.4179 18.0391 3.48766 17.9479C3.59904 17.8017 4.9671 15.8497 5.35074 14.4389C5.49025 13.9248 6.0629 11.84 6.0629 11.84C6.43979 12.5207 7.52772 13.0911 8.68652 13.0911C12.1337 13.0911 14.6245 10.0613 14.6245 6.30141C14.6122 2.69675 11.5273 0 7.55697 0Z" fill="#797979"/>
                      </svg>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="cyc-blogsin-post">
              <h3 class="post-head">Posted by <?= $postAuthor ?></h3>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="cyc-shop-search">
              <div class="cyc-form-input">
                <span>
                  <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.99528 0.00377948C6.61081 0.00777692 4.32515 0.956774 2.63907 2.64285C0.952995 4.32893 0.00399744 6.61459 0 8.99905C0.00199286 11.3855 0.949866 13.6739 2.63594 15.3628C4.32202 17.0517 6.60881 18.0034 8.99528 18.0094C11.1118 18.0094 13.062 17.2649 14.6041 16.0328L18.3496 19.7783C18.5394 19.9547 18.7901 20.0507 19.0492 20.0462C19.3082 20.0417 19.5554 19.9369 19.7389 19.7539C19.9223 19.571 20.0278 19.324 20.033 19.065C20.0382 18.8059 19.9429 18.5549 19.7669 18.3647L16.0214 14.6154C17.3006 13.0245 17.998 11.0443 17.9981 9.00283C17.9981 4.04409 13.954 0.00377948 8.99528 0.00377948ZM8.99528 2.00693C12.8731 2.00693 15.995 5.12504 15.995 8.99905C15.995 12.8731 12.8731 16.0101 8.99528 16.0101C5.11748 16.0101 1.99937 12.8844 1.99937 9.00661C1.99937 5.12882 5.11748 2.00693 8.99528 2.00693Z" fill="#797979"/>
                  </svg>
                </span>
                <input type="text" class="form-control require" name="search" id="search" placeholder="<?= htmlspecialchars(lang('search', 'Search')) ?>" />
              </div>
            </div>
            <?php if (!empty($postCategories)): ?>
            <div class="cyc-widgets cyc-categories">
              <h3><?= htmlspecialchars(lang('categories', 'Categories')) ?></h3>
              <ul>
                <?php foreach ($postCategories as $cat): ?>
                <li>
                  <a href="javascript:void(0);"><?= htmlspecialchars($cat[lang_field('name')] ?? $cat['name_az'] ?? '') ?></a>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>
            <?php endif; ?>
            <div class="cyc-widgets cyc-categories">
              <h3><?= htmlspecialchars(lang('recent_blogs')) ?></h3>
              <?php foreach ($recentPosts as $recent):
                $recentTitle = htmlspecialchars($recent[$titleField] ?? '');
                $recentSummary = htmlspecialchars($recent[$summaryField] ?? '');
                $recentCover = $recent[$coverField] ?? '';
                if (!$recentCover) $recentCover = 'assets/images/blog-placeholder.png';
                $recentUrl = lang_url('blog.php?slug=' . urlencode($recent['slug'] ?? ''));
              ?>
              <div class="cyc-recblog-box">
                <div class="cyc-recblog-box-img">
                  <img src="<?= htmlspecialchars($recentCover) ?>" alt="<?= $recentTitle ?>" />
                </div>
                <div class="cyc-blog-text cyc-recblog-box-text">
                  <h3>
                    <a href="<?= $recentUrl ?>"><?= $recentTitle ?></a>
                  </h3>
                  <p><?= $recentSummary ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!------------- Blog Section end ----------->
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</body>
</html>
