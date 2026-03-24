<!------------- Header Section start ----------->
<?php if (!function_exists('lang')) { require_once __DIR__ . '/lang.php'; } ?>
<!-- Google Tag Manager (noscript) -->
<?php if ($gtmId = site_setting('gtm_container_id')): ?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= htmlspecialchars($gtmId) ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="cyc-menu-wrapper">
  <div class="container-fluid">
    <div class="row align-items-center">

      <!-- Left: Logo + phone + socials (socials desktop-only) -->
      <div class="col-lg-5 col-md-4 col-sm-4 col-8">
        <div class="cyc-menu-left">
          <div class="cyc-menu-logo">
            <a href="<?= lang_url('index.php') ?>"><img src="assets/images/Logo.png" alt="Azmall" width="150" height="65" /></a>
          </div>
          <div class="cyc-header-info d-none d-lg-flex">
            <?php $phone = site_setting('contact_phone'); if ($phone !== ''): ?>
            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>" class="cyc-header-phone">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.61 4.38 2 2 0 0 1 3.61 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.07 6.07l.95-.95a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
              <?= htmlspecialchars($phone) ?>
            </a>
            <?php endif; ?>
            <?php
              require_once __DIR__ . '/social_icons.php';
              $waRaw = site_setting('whatsapp_phone') !== '' ? site_setting('whatsapp_phone') : site_setting('contact_phone');
              $waDigits = preg_replace('/[^\d]/', '', $waRaw);
              $waMsg = urlencode(lang('wa_greeting_contact'));
              $waUrl = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . $waMsg : '';
              $headerSocials = [
                ['label' => 'WhatsApp',  'url' => $waUrl,                       'icon' => social_icon('whatsapp',  20)],
                ['label' => 'Instagram', 'url' => site_setting('instagram_url'), 'icon' => social_icon('instagram', 20)],
                ['label' => 'Facebook',  'url' => site_setting('facebook_url'),  'icon' => social_icon('facebook',  20)],
                ['label' => 'TikTok',    'url' => site_setting('tiktok_url'),    'icon' => social_icon('tiktok',    20)],
                ['label' => 'YouTube',   'url' => site_setting('youtube_url'),   'icon' => social_icon('youtube',   20)],
              ];
            ?>
            <div class="cyc-header-socials">
              <?php foreach ($headerSocials as $social):
                if ($social['url'] === '') continue; ?>
              <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener" class="cyc-header-social-link" aria-label="<?= htmlspecialchars($social['label']) ?>"><?= $social['icon'] ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Nav + cart + lang + hamburger -->
      <div class="col-lg-7 col-md-8 col-sm-8 col-4">
        <div class="cyc-navmenu-wrapper">
          <div class="cyc-navmenu">
            <ul>
              <li<?php if($currentPage == 'home') echo ' class="active"'; ?>><a href="<?= lang_url('index.php') ?>"><?= lang('home') ?></a></li>
              <li<?php if($currentPage == 'about') echo ' class="active"'; ?>><a href="<?= lang_url('about.php') ?>"><?= lang('about') ?></a></li>
              <li<?php if($currentPage == 'shop') echo ' class="active"'; ?>><a href="<?= lang_url('shop.php') ?>"><?= lang('shop') ?></a></li>
              <li<?php if($currentPage == 'blog') echo ' class="active"'; ?>><a href="<?= lang_url('blogs.php') ?>"><?= lang('blog') ?></a></li>
              <li<?php if($currentPage == 'contact') echo ' class="active"'; ?>><a href="<?= lang_url('contact.php') ?>"><?= lang('contact') ?></a></li>
            </ul>
          </div>
          <div class="cyc-toggle-btn">
            <span></span>
            <span></span>
            <span></span>
          </div>
          <div class="cyc-cart-icon" style="padding-right:0; position:relative;">
            <a href="<?= lang_url('cart.php') ?>" aria-label="Cart">
              <span>
                <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.02066 3.48001H17L15.0083 10.48H6.01235M6.01235 10.48L5.73822 11.0328C5.4071 11.6978 5.8886 12.48 6.62901 12.48H15.0083M6.01235 10.48L3.45177 1.48001H1M8.99994 14.48C8.99994 14.6778 8.94154 14.8711 8.83211 15.0356C8.72269 15.2 8.56716 15.3282 8.38519 15.4039C8.20323 15.4796 8.00299 15.4994 7.80982 15.4608C7.61664 15.4222 7.4392 15.327 7.29993 15.1871C7.16066 15.0473 7.06581 14.8691 7.02739 14.6751C6.98896 14.4811 7.00868 14.2801 7.08406 14.0973C7.15943 13.9146 7.28707 13.7584 7.45084 13.6485C7.6146 13.5387 7.80714 13.48 8.0041 13.48C8.26821 13.48 8.52151 13.5854 8.70827 13.7729C8.89502 13.9604 8.99994 14.2148 8.99994 14.48ZM14.0125 14.48C14.0125 14.6778 13.9541 14.8711 13.8447 15.0356C13.7353 15.2 13.5797 15.3282 13.3978 15.4039C13.2158 15.4796 13.0156 15.4994 12.8224 15.4608C12.6292 15.4222 12.4518 15.327 12.3125 15.1871C12.1732 15.0473 12.0784 14.8691 12.04 14.6751C12.0016 14.4811 12.0213 14.2801 12.0966 14.0973C12.172 13.9146 12.2997 13.7584 12.4634 13.6485C12.6272 13.5387 12.8197 13.48 13.0167 13.48C13.2808 13.48 13.5341 13.5854 13.7209 13.7729C13.9076 13.9604 14.0125 14.2148 14.0125 14.48Z"
                    stroke="#222222" stroke-width="1.00714" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
              <span class="js-cart-badge" style="display:none; position:absolute; top:-6px; right:-8px; background:var(--cyc-primary-color); color:#fff; font-size:10px; font-weight:600; width:16px; height:16px; border-radius:50%; text-align:center; line-height:16px;"></span>
            </a>
          </div>
          <div class="cyc-lang-switcher dropdown" style="margin-left:15px;">
            <?php $langLinks = lang_switcher_links(); ?>
            <a href="javascript:void(0);" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
               style="font-size:14px; font-weight:500; color:var(--cyc-heading-color); text-decoration:none; display:flex; align-items:center; gap:4px;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
              </svg>
              <?= strtoupper(current_lang()) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" style="min-width:auto; padding:4px 0;">
              <?php foreach ($langLinks as $link): ?>
                <li>
                  <a class="dropdown-item<?= $link['active'] ? ' active' : '' ?>" href="<?= htmlspecialchars($link['url']) ?>"
                     style="padding:4px 16px; font-size:14px;">
                    <?= $link['label'] ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!------------- Header Section End ----------->
<main>
