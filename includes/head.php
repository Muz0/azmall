<!-- Google Tag Manager - MUST BE FIRST -->
<?php if ($gtmId = site_setting('gtm_container_id')): ?>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<script async src="https://www.googletagmanager.com/gtm.js?id=<?= htmlspecialchars($gtmId) ?>"></script>
<?php endif; ?>

<!-- Google Analytics 4 (if not using GTM) -->
<?php if ($ga4Id = site_setting('ga4_measurement_id') && !site_setting('gtm_container_id')): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($ga4Id) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= htmlspecialchars($ga4Id) ?>');
</script>
<?php endif; ?>

<!-- Facebook Pixel -->
<?php if ($fbPixelId = site_setting('fb_pixel_id')): ?>
<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '<?= htmlspecialchars($fbPixelId) ?>');
  fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=<?= htmlspecialchars($fbPixelId) ?>&ev=PageView&noscript=1"
/></noscript>
<?php endif; ?>

<!-- Meta Tags -->
<meta charset="UTF-8" />
<meta
  name="description"
  content="<?= htmlspecialchars(site_setting('meta_description', 'Bicycle Shop; Sizə uyğun məhsulu tapın; Onlayn alış-veriş mağazası; Tək şəxsiyyət vəsiqəsi ilə kredit')) ?>"
/>
<meta name="keywords" content="<?= htmlspecialchars(site_setting('meta_keywords', 'Azmall Az, Velosiped, Uşaq arabası, Yolka')) ?>" />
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

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website" />
<meta property="og:url" content="<?= htmlspecialchars($_SERVER['REQUEST_SCHEME'] ?? 'https') ?>://<?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? '') ?><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>" />
<meta property="og:site_name" content="<?= htmlspecialchars(site_setting('og_site_name', 'Azmall.az')) ?>" />
<meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? site_setting('site_name', 'Azmall')) ?>" />
<meta property="og:description" content="<?= htmlspecialchars(site_setting('meta_description', 'Bicycle Shop; Sizə uyğun məhsulu tapın; Onlayn alış-veriş mağazası')) ?>" />
<meta property="og:image" content="<?= htmlspecialchars(site_setting('og_default_image', '') ?: 'assets/images/og-default.jpg') ?>" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:url" content="<?= htmlspecialchars($_SERVER['REQUEST_SCHEME'] ?? 'https') ?>://<?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? '') ?><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>" />
<meta name="twitter:title" content="<?= htmlspecialchars($pageTitle ?? site_setting('site_name', 'Azmall')) ?>" />
<meta name="twitter:description" content="<?= htmlspecialchars(site_setting('meta_description', 'Bicycle Shop; Sizə uyğun məhsulu tapın; Onlayn alış-veriş mağazası')) ?>" />
<meta name="twitter:image" content="<?= htmlspecialchars(site_setting('og_default_image', '') ?: 'assets/images/og-default.jpg') ?>" />
