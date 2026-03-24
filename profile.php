<?php
require_once __DIR__ . '/includes/lang.php';
$currentPage = 'profile';
$pageTitle = lang('profile');
?>
<!DOCTYPE html>
<html lang="<?= current_lang() ?>">
<head>
  <title><?= page_title(lang('profile')) ?></title>
  <?php include 'includes/head.php'; ?>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

    <!------------- Profile page Section start ----------->
    <div class="cyc-bgcover cyc-profile-wrapper">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="cyc-profile-section">
              <div class="cyc-profile-head">
                <h3>Profile Information</h3>
              </div>
              <div class="cyc-profile-details">
                <div class="cyc-pro-img">
                  <img
                    src="assets/images/profile-img.png"
                    alt="avatar"
                    width="100px"
                    height="100px"
                  />
                  <div class="cyc-pro-imgtext">
                    <h2>Profile Name: <span>John Doe</span></h2>
                    <p>
                      Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                      sed do eiusmod tempor incididunt ut Amet minim mollit non
                      deserunt ullamco est sit Velit official
                    </p>
                  </div>
                </div>
                <div class="cyc-pro-text-wrap">
                  <div class="cyc-pro-text">
                    <h4>Mobile Number :</h4>
                    <p>+91 4598763241</p>
                  </div>
                  <div class="cyc-pro-text">
                    <h4>Email :</h4>
                    <p>
                      <a
                        href="https://kamleshyadav.com/cdn-cgi/l/email-protection"
                        class="__cf_email__"
                        data-cfemail="3e47514b4c10505f535b7e5b465f534e525b105d5153"
                        >[email&#160;protected]</a
                      >
                    </p>
                  </div>
                  <div class="cyc-pro-text">
                    <h4>Permanent Address :</h4>
                    <p>New Mexico, America (USA)</p>
                  </div>
                  <div class="cyc-pro-text">
                    <h4>Shipping Address :</h4>
                    <p>4140 Parker Rd. Allentown, New Mexico 31134</p>
                  </div>
                </div>
                <div class="cyc-pro-btn">
                  <button type="button" class="cyc-btn">Edit Profile</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!------------- Profile page Section end ----------->
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</body>
</html>