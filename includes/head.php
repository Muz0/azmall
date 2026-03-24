<meta charset="UTF-8" />
<meta
  name="description"
  content="Bicycle Shop; Sizə uyğun məhsulu tapın; Onlayn alış-veriş mağazası; Tək şəxsiyyət vəsiqəsi ilə kredit"
/>
<meta name="keywords" content="Azmall Az, Velosiped, Uşaq arabası, Yolka" />
<meta name="author" content="Muzaffar Mustafayev" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<?php if (!empty($firstBannerImage)): ?>
<link rel="preload" as="image" href="<?= htmlspecialchars($firstBannerImage) ?>">
<?php elseif (empty($currentPage) || $currentPage !== 'home'): ?>
<link rel="preload" as="image" href="assets/images/breadcrumb-bg.png">
<?php endif; ?>
<!-- preconnect for faster font loading -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link rel="preload"
  href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&amp;display=swap"
  as="style"
  onload="this.onload=null;this.rel='stylesheet'"
/>
<noscript>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&amp;display=swap" rel="stylesheet" />
</noscript>
<!-- css -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css?v=<?= filemtime(__DIR__ . '/../assets/css/bootstrap.min.css') ?>" />
<?php if (!empty($currentPage) && $currentPage === 'home'): ?>
<link rel="stylesheet" href="assets/css/swiper-bundle.min.css?v=<?= filemtime(__DIR__ . '/../assets/css/swiper-bundle.min.css') ?>" />
<?php endif; ?>
<link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>" />
<link rel="stylesheet" href="assets/css/responsive.css?v=<?= filemtime(__DIR__ . '/../assets/css/responsive.css') ?>" />
<!-- favicon -->
<link rel="icon" type="image/png" href="./favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="./favicon.svg" />
<link rel="shortcut icon" href="./favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="./apple-touch-icon.png" />
<meta name="apple-mobile-web-app-title" content="Azmall.az" />
<link rel="manifest" href="./site.webmanifest" />
<meta name="theme-color" content="#ff652c">
