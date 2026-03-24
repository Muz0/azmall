<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
$currentPage = 'home';
$l = current_lang();

$bannerStmt = $pdo->query('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
$banners = $bannerStmt ? $bannerStmt->fetchAll() : [];
$tf = lang_field('title');
$sf = lang_field('subtitle');
$df = lang_field('description');
$bf = lang_field('button_text');
$firstBannerImage = !empty($banners[0]['image_path']) ? $banners[0]['image_path'] : '';

// Get thumbnail images for pagination (use image_path or fallback)
$bulletImages = [];
foreach ($banners as $banner) {
    $bulletImages[] = $banner['image_path'] ?: 'assets/images/ban-sm1.png';
}
if (empty($bulletImages)) $bulletImages = ['assets/images/ban-sm1.png', 'assets/images/ban-sm2.png', 'assets/images/ban-sm3.png'];
?>
<!DOCTYPE html>
<html lang="<?= $l ?>">
<head>
  <title><?= htmlspecialchars(site_setting('site_name', 'Azmall')) ?></title>
  <?php include 'includes/head.php'; ?>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>

  <!------------- Banner Section start ----------->
  <div class="cyc-banner-section">
    <div class="cyc-banner-slider-sec">
      <div class="swiper cyc-banner-slider">
        <div class="swiper-wrapper">
          <?php foreach ($banners as $i => $banner): ?>
          <div class="swiper-slide">
            <div class="cyc-banner-slide">
              <div class="cyc-banner-text">
                <div class="cyc-banner-heading">
                  <div class="cyc-banner-text-inner">
                    <?php if (!empty($banner[$sf])): ?>
                    <p class="cyc-transform-top transform-delay1">
                      <?= htmlspecialchars($banner[$sf]) ?>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($banner[$tf])): ?>
                    <h1 class="cyc-transform-left transform-delay2">
                      <?= htmlspecialchars($banner[$tf]) ?>
                    </h1>
                    <?php endif; ?>
                    <?php if (!empty($banner[$df])): ?>
                    <div class="cyc-transform-left transform-delay3">
                      <?= $banner[$df] ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($banner['button_url'])): ?>
                    <div class="cyc-baner-btn cyc-transform-bottom transform-delay4">
                      <a href="<?= htmlspecialchars(lang_url($banner['button_url'])) ?>" class="cyc-btn">
                        <?= htmlspecialchars(!empty($banner[$bf]) ? $banner[$bf] : lang('shop_now')) ?>
                      </a>
                    </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              <div class="cyc-ban-slide-img">
                <img src="<?= htmlspecialchars($banner['image_path'] ?? '') ?>" alt="banner-img"
                  <?= $i === 0 ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"' ?> />
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="cyc-ban-slide"></div>
      <div class="swiper-button-prev">
        <svg
          width="22"
          height="12"
          viewBox="0 0 22 12"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M20.9892 6.74899L21.0046 6.74899L21.0201 6.74994C21.0817 6.75373 21.1434 6.74486 21.2014 6.7239C21.2595 6.70293 21.3126 6.6703 21.3576 6.62802C21.4026 6.58574 21.4384 6.53471 21.4629 6.47805C21.4874 6.4214 21.5 6.36034 21.5 6.29862C21.5 6.2369 21.4874 6.17584 21.4629 6.11919C21.4384 6.06254 21.4026 6.0115 21.3576 5.96922C21.3126 5.92694 21.2595 5.89431 21.2014 5.87334C21.1434 5.85238 21.0817 5.84351 21.0201 5.8473L21.0048 5.84824L20.9896 5.84825L3.2817 5.85543L2.0739 5.85592L2.92794 5.00188L6.06471 1.86511L6.06461 1.86502L6.07316 1.85686C6.20738 1.72884 6.23415 1.6137 6.22988 1.52556C6.22496 1.42418 6.17514 1.30936 6.08062 1.21421C5.9861 1.11907 5.87178 1.06864 5.77065 1.06314C5.68276 1.05837 5.56723 1.08441 5.43779 1.21851L5.43785 1.21857L5.43133 1.22508L0.674124 5.9751C0.674109 5.97511 0.674093 5.97513 0.674078 5.97514C0.632053 6.01713 0.598713 6.06698 0.57596 6.12186C0.553202 6.17676 0.541487 6.2356 0.541487 6.29503C0.541487 6.35445 0.553202 6.4133 0.57596 6.46819C0.598713 6.52307 0.632053 6.57293 0.674078 6.61491C0.674093 6.61493 0.674109 6.61494 0.674124 6.61496L5.43133 11.365L5.43281 11.3665C5.49554 11.4296 5.57552 11.4729 5.66272 11.4908C5.74992 11.5087 5.84047 11.5004 5.92301 11.4671C6.00554 11.4337 6.0764 11.3768 6.1267 11.3033C6.17621 11.231 6.20363 11.146 6.20568 11.0584C6.20497 10.9997 6.19284 10.9417 6.16995 10.8877C6.14651 10.8323 6.11226 10.7821 6.06921 10.7402L6.06918 10.7402L6.0643 10.7353L2.9455 7.60933L2.0948 6.75667L3.29926 6.75618L20.9892 6.74899Z"
            fill="white"
            stroke="#797979"
          />
        </svg>
      </div>
      <div class="swiper-button-next">
        <svg
          width="22"
          height="12"
          viewBox="0 0 22 12"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M1.01063 7.24899L18.7005 7.25618L15.5817 10.3822C15.4911 10.4706 15.419 10.5762 15.3696 10.6928C15.3202 10.8094 15.2946 10.9346 15.2943 11.0613C15.2969 11.2487 15.3548 11.4312 15.4608 11.5858C15.5667 11.7405 15.7159 11.8605 15.8897 11.9307C16.0635 12.0009 16.2542 12.0182 16.4378 11.9806C16.6214 11.9429 16.7899 11.8518 16.922 11.7188L21.6792 6.96873C21.7678 6.8803 21.838 6.77528 21.8859 6.65968C21.9338 6.54408 21.9585 6.42017 21.9585 6.29503C21.9585 6.16989 21.9338 6.04597 21.8859 5.93037C21.838 5.81477 21.7678 5.70976 21.6792 5.62132L16.922 0.871259C16.0237 -0.0593519 14.6475 1.32758 15.5817 2.21867L18.7185 5.35543L1.01063 5.34825C0.880913 5.34027 0.750933 5.35893 0.628697 5.40308C0.506462 5.44723 0.394559 5.51594 0.299881 5.60497C0.205203 5.69401 0.129754 5.80148 0.0781803 5.92077C0.0266066 6.04007 0 6.16866 0 6.29862C0 6.42859 0.0266066 6.55717 0.0781803 6.67647C0.129754 6.79576 0.205203 6.90323 0.299881 6.99227C0.394559 7.0813 0.506462 7.15001 0.628697 7.19416C0.750933 7.23831 0.880913 7.25697 1.01063 7.24899Z"
            fill="white"
          />
        </svg>
      </div>

      <?php
        // Font Awesome 6.7.2 brand icons (CC BY 4.0) — https://fontawesome.com/license/free
        $socialIcons = [
            'facebook_url'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="#797979"><path d="M512 256C512 114.6 397.4 0 256 0S0 114.6 0 256C0 376 82.7 476.8 194.2 504.5V334.2H141.4V256h52.8V222.3c0-87.1 39.4-127.5 125-127.5c16.2 0 44.2 3.2 55.7 6.4V172c-6-.6-16.5-1-29.6-1c-42 0-58.2 15.9-58.2 57.2V256h83.6l-14.4 78.2H287V510.1C413.8 494.8 512 386.9 512 256h0z"/></svg>',
            'instagram_url'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="20" fill="#797979"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>',
            'twitter_url'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="#797979"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg>',
            'linkedin_url'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="20" fill="#797979"><path d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z"/></svg>',
            'tiktok_url'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="20" fill="#797979"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/></svg>',
            'telegram_url'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" width="20" height="20" fill="#797979"><path d="M248,8C111.033,8,0,119.033,0,256S111.033,504,248,504,496,392.967,496,256,384.967,8,248,8ZM362.952,176.66c-3.732,39.215-19.881,134.378-28.1,178.3-3.476,18.584-10.322,24.816-16.948,25.425-14.4,1.326-25.338-9.517-39.287-18.661-21.827-14.308-34.158-23.215-55.346-37.177-24.485-16.135-8.612-25,5.342-39.5,3.652-3.793,67.107-61.51,68.335-66.746.153-.655.3-3.1-1.154-4.384s-3.59-.849-5.135-.5q-3.283.746-104.608,69.142-14.845,10.194-26.894,9.934c-8.855-.191-25.888-5.006-38.551-9.123-15.531-5.048-27.875-7.717-26.8-16.291q.84-6.7,18.45-13.7,108.446-47.248,144.628-62.3c68.872-28.647,83.183-33.623,92.511-33.789,2.052-.034,6.639.474,9.61,2.885a10.452,10.452,0,0,1,3.53,6.716A43.765,43.765,0,0,1,362.952,176.66Z"/></svg>',
            'youtube_url'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="20" height="20" fill="#797979"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"/></svg>',
            'whatsapp_phone' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="20" fill="#797979"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>',
        ];
        // WhatsApp stores a phone number, not a URL — build wa.me link with greeting
        $waDigits = preg_replace('/[^\d]/', '', site_setting('whatsapp_phone'));
        $waMsg = urlencode(lang('wa_greeting_contact'));
        $socialPrefixes = [
            'whatsapp_phone' => $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . $waMsg : '',
        ];
        $socialLabels = [
            'facebook_url'   => 'Facebook',
            'instagram_url'  => 'Instagram',
            'twitter_url'    => 'X (Twitter)',
            'linkedin_url'   => 'LinkedIn',
            'tiktok_url'     => 'TikTok',
            'telegram_url'   => 'Telegram',
            'youtube_url'    => 'YouTube',
            'whatsapp_phone' => 'WhatsApp',
        ];
      ?>
      <div class="cyc-ban-socialicon">
        <div class="cyc-ban-socialline"></div>
        <?php foreach ($socialIcons as $settingKey => $svgIcon):
            $val = site_setting($settingKey);
            if ($val === '') continue;
            // WhatsApp already has full URL in prefix, others use prefix + value
            if ($settingKey === 'whatsapp_phone') {
                $href = htmlspecialchars($socialPrefixes[$settingKey]);
            } else {
                $prefix = $socialPrefixes[$settingKey] ?? '';
                $href   = htmlspecialchars($prefix . $val);
            }
            $label  = htmlspecialchars($socialLabels[$settingKey] ?? $settingKey);
        ?>
        <div class="cyc-social-img">
          <a href="<?= $href ?>" target="_blank" rel="noopener" aria-label="<?= $label ?>"><?= $svgIcon ?></a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="cyc-ban-videoimg">
      <img src="<?= htmlspecialchars(site_setting('video_thumbnail', 'assets/images/banner-video.png')) ?>" alt="video-img" />
      <div class="cyc-play-icon">
        <a href="javascript:void(0);" class="cyc-videoicon" id="popup">
          <img src="assets/images/play-icon.png" alt="play" />
        </a>
      </div>
    </div>
    <div class="cyc-banner-pagination">
      <div class="swiper-pagination"></div>
    </div>
    <div id="videopopup1" class="cyc-videopopup">
      <div class="cyc-videopopup-content">
        <span class="close" id="close">×</span>
        <iframe
          data-src="https://www.youtube.com/embed/<?= htmlspecialchars(site_setting('youtube_video_id', '4q1TdEGkVa8')) ?>?autoplay=1"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowfullscreen
        ></iframe>
      </div>
    </div>
  </div>
  <!------------- Banner Section end ----------->

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>

  <script>
    // Pass banner thumbnail images to JavaScript
    window.bannerBulletImages = <?= json_encode($bulletImages) ?>;
  
    document.addEventListener("DOMContentLoaded", function () {
      const popup = document.getElementById("popup");
      const close = document.getElementById("close");
      const videoPopup1 = document.getElementById("videopopup1");
      const iframe = videoPopup1.querySelector("iframe");

      popup.addEventListener("click", () => {
        if (!iframe.src) iframe.src = iframe.dataset.src;
        videoPopup1.style.display = "block";
        document.body.style.overflow = "hidden";
      });
      close.addEventListener("click", () => {
        videoPopup1.style.display = "none";
        document.body.style.overflow = "auto";
        iframe.src = "";
      });
    });
  </script>
</body>
</html>
