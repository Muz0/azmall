<?php if (!function_exists('lang')) { require_once __DIR__ . '/lang.php'; } ?>
<?php
$sidebarPhone = site_setting('contact_phone');
$sidebarPhoneTel = preg_replace('/[^\d+]/', '', $sidebarPhone);
require_once __DIR__ . '/social_icons.php';
$waRaw = site_setting('whatsapp_phone') !== '' ? site_setting('whatsapp_phone') : site_setting('contact_phone');
$waDigits = preg_replace('/[^\d]/', '', $waRaw);
$waMsg = urlencode(lang('wa_greeting_contact'));
$waUrl = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . $waMsg : '';
$sidebarSocials = [
  ['label' => 'WhatsApp',  'url' => $waUrl,                       'icon' => social_icon('whatsapp',  16)],
  ['label' => 'Instagram', 'url' => site_setting('instagram_url'), 'icon' => social_icon('instagram', 16)],
  ['label' => 'Facebook',  'url' => site_setting('facebook_url'),  'icon' => social_icon('facebook',  16)],
  ['label' => 'TikTok',    'url' => site_setting('tiktok_url'),    'icon' => social_icon('tiktok',    16)],
  ['label' => 'YouTube',   'url' => site_setting('youtube_url'),   'icon' => social_icon('youtube',   16)],
];
$sidebarNav = [
  'home'    => ['url' => 'index.php',   'key' => 'home'],
  'about'   => ['url' => 'about.php',   'key' => 'about'],
  'shop'    => ['url' => 'shop.php',    'key' => 'shop'],
  'blog'    => ['url' => 'blogs.php',   'key' => 'blog'],
  'contact' => ['url' => 'contact.php', 'key' => 'contact'],
];
$activePage = $currentPage ?? '';
?>

<div class="cyc-sidebar-overlay"></div>

<aside class="cyc-sidebar">
  <div class="cyc-sidebar-head">
    <a href="<?= htmlspecialchars(lang_url('index.php')) ?>" class="cyc-sidebar-logo">
      <img src="<?= htmlspecialchars(site_setting('logo_url', 'assets/images/Logo.png')) ?>" alt="<?= htmlspecialchars(site_setting('site_name', 'Azmall Az')) ?>">
    </a>
    <button class="cyc-sidebar-close" aria-label="Close">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </button>
  </div>

  <nav class="cyc-sidebar-nav">
    <ul>
      <?php foreach ($sidebarNav as $page => $item): ?>
      <li class="<?= $activePage === $page ? 'active' : '' ?>">
        <a href="<?= htmlspecialchars(lang_url($item['url'])) ?>"><?= htmlspecialchars(lang($item['key'])) ?></a>
      </li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <div class="cyc-sidebar-bottom">
    <?php if ($sidebarPhone !== ''): ?>
    <a href="tel:<?= htmlspecialchars($sidebarPhoneTel) ?>" class="cyc-sidebar-phone">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.61 4.38 2 2 0 0 1 3.61 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.07 6.07l.95-.95a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
      </svg>
      <?= htmlspecialchars($sidebarPhone) ?>
    </a>
    <?php endif; ?>

    <div class="cyc-sidebar-socials">
      <?php foreach ($sidebarSocials as $social):
        if ($social['url'] === '') continue; ?>
      <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener" class="cyc-sidebar-social" aria-label="<?= htmlspecialchars($social['label']) ?>">
        <?= $social['icon'] ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</aside>
