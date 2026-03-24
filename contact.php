<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
$currentPage = 'contact';
$pageTitle = lang('contact');
?>
<!DOCTYPE html>
<html lang="<?= current_lang() ?>">
<head>
  <title><?= page_title(lang('contact')) ?></title>
  <?php include 'includes/head.php'; ?>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

    <!------------- Contact Section Start ----------->
    <div class="cyc-bgcover cyc-contact-sec">
      <div class="container-fluid">
        <div class="cyc-contact-section">
          <img class="cyc-contact-side-img" src="assets/images/con-left.png" alt="img" />
          <div class="cyc-condesc-box">
            <div class="cyc-con-desc">
              <?php
                $phone = site_setting('contact_phone', '+994552444511');
                $email = site_setting('contact_email', 'azmall.az@mail.ru');
                $phoneTel = preg_replace('/[^\d+]/', '', $phone);
              ?>
              <a href="tel:<?= htmlspecialchars($phoneTel) ?>" class="cyc-contact-box">
                <div class="cyc-contact-icon">
                  <img src="assets/images/call-icon.png" alt="icon" />
                </div>
                <div class="cyc-contact-text">
                  <h3>Phone</h3>
                  <p><?= htmlspecialchars($phone) ?></p>
                </div>
              </a>
              <a href="mailto:<?= htmlspecialchars($email) ?>" class="cyc-contact-box">
                <div class="cyc-contact-icon">
                  <img src="assets/images/mail-icon.png" alt="icon" />
                </div>
                <div class="cyc-contact-text">
                  <h3>Email</h3>
                  <p><?= htmlspecialchars($email) ?></p>
                </div>
              </a>
              <a href="https://www.google.com/maps/place/AZmall+AZ+Velosiped+Ma%C4%9Fazas%C4%B1/@40.4701934,49.7516992,591m/data=!3m2!1e3!4b1!4m6!3m5!1s0x403085037526f2a3:0x7887f44c1fc5490!8m2!3d40.4701893!4d49.7542741!16s%2Fg%2F11yf284znp?entry=ttu&g_ep=EgoyMDI2MDIyNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener" class="cyc-contact-box">
                <div class="cyc-contact-icon">
                  <img src="assets/images/location-icon.png" alt="icon" />
                </div>
                <div class="cyc-contact-text">
                  <h3>Address</h3>
                  <p><?= htmlspecialchars(site_setting('contact_address', 'Bakı, Azərbaycan')) ?></p>
                </div>
              </a>
            </div>
          </div>
          <div class="cyc-map-section">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2568.8790657728523!2d49.7542741!3d40.4701893!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x403085037526f2a3%3A0x7887f44c1fc5490!2sAZmall%20AZ%20Velosiped%20Ma%C4%9Fazas%C4%B1!5e1!3m2!1sen!2saz!4v1772219409557!5m2!1sen!2saz" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
    <!------------- Contact Section end ----------->

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</body>
</html>