<?php
require_once __DIR__ . '/../admin/lib/ProductCategoryRepository.php';
$footerCats = (new Azmall\Admin\ProductCategoryRepository($pdo))->tree();
$nameField  = lang_field('name');

require_once __DIR__ . '/social_icons.php';
$waRaw = site_setting('whatsapp_phone') !== '' ? site_setting('whatsapp_phone') : site_setting('contact_phone');
$waDigits = preg_replace('/[^\d]/', '', $waRaw);
$waMsg = urlencode(lang('wa_greeting_contact'));
$waUrl = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . $waMsg : '';
$footerSocials = [
  ['label' => 'WhatsApp',  'url' => $waUrl,                       'icon' => social_icon('whatsapp',  18)],
  ['label' => 'Instagram', 'url' => site_setting('instagram_url'), 'icon' => social_icon('instagram', 18)],
  ['label' => 'Facebook',  'url' => site_setting('facebook_url'),  'icon' => social_icon('facebook',  18)],
  ['label' => 'TikTok',    'url' => site_setting('tiktok_url'),    'icon' => social_icon('tiktok',    18)],
  ['label' => 'YouTube',   'url' => site_setting('youtube_url'),   'icon' => social_icon('youtube',   18)],
];
?>
</main>
<!------------- Footer Start ----------->
<footer class="cyc-footer">
  <div class="container">
    <div class="cyc-footer-grid">

      <!-- Col 1: Logo + description + socials -->
      <div class="cyc-footer-widget">
        <a href="<?= htmlspecialchars(lang_url('index.php')) ?>" class="cyc-footer-logo">
          <img src="<?= htmlspecialchars(site_setting('logo_url', 'assets/images/Logo.png')) ?>" alt="<?= htmlspecialchars(site_setting('site_name', 'Azmall Az')) ?>">
        </a>
        <p class="cyc-footer-desc"><?= htmlspecialchars(site_setting('footer_desc', '')) ?></p>
        <div class="cyc-footer-socials">
          <?php foreach ($footerSocials as $social):
            if ($social['url'] === '') continue; ?>
          <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener" class="cyc-footer-social-link" aria-label="<?= htmlspecialchars($social['label']) ?>"><?= $social['icon'] ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Col 2: Categories from DB -->
      <div class="cyc-footer-widget">
        <h2 class="cyc-footer-title"><?= htmlspecialchars(lang('categories')) ?></h2>
        <ul class="cyc-footer-links">
          <?php foreach ($footerCats as $cat):
            $label = $cat[$nameField] ?: $cat['name_az'];
            $href  = lang_url('shop.php') . '?category=' . urlencode($cat['slug']); ?>
          <li><a href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Col 3: Quick links -->
      <div class="cyc-footer-widget">
        <h2 class="cyc-footer-title"><?= htmlspecialchars(lang('quick_links')) ?></h2>
        <ul class="cyc-footer-links">
          <li><a href="<?= htmlspecialchars(lang_url('index.php')) ?>"><?= htmlspecialchars(lang('home')) ?></a></li>
          <li><a href="<?= htmlspecialchars(lang_url('shop.php')) ?>"><?= htmlspecialchars(lang('shop')) ?></a></li>
          <li><a href="<?= htmlspecialchars(lang_url('about.php')) ?>"><?= htmlspecialchars(lang('about')) ?></a></li>
          <li><a href="<?= htmlspecialchars(lang_url('blogs.php')) ?>"><?= htmlspecialchars(lang('blog')) ?></a></li>
          <li><a href="<?= htmlspecialchars(lang_url('contact.php')) ?>"><?= htmlspecialchars(lang('contact')) ?></a></li>
        </ul>
      </div>

      <!-- Col 4: Follow us -->
      <div class="cyc-footer-widget cyc-footer-follow">
        <h2 class="cyc-footer-title"><?= htmlspecialchars(lang('follow_us')) ?></h2>
        <div class="cyc-footer-social-grid">
          <?php foreach ($footerSocials as $social):
            if ($social['url'] === '') continue; ?>
          <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener" class="cyc-footer-social-card">
            <?= $social['icon'] ?>
            <span><?= htmlspecialchars($social['label']) ?></span>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>

  <!-- Copyright bar -->
  <div class="cyc-footer-bar">
    <div class="container">
      <p>© <?= date('Y') ?> <?= htmlspecialchars(site_setting('site_name', 'Azmall Az')) ?>. <?= htmlspecialchars(lang('copyright')) ?> 
      <br>
      Made by <a style="color: #ffc451;" href="https://www.archdigital.org/" target="_blank" rel="noopener">Arch Digital</a>
      </p>
    </div>
  </div>
</footer>
<!------------- Footer End ----------->
