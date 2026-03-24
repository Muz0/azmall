<!------------- Breadcrumb Section start ----------->
<?php if (!function_exists('lang')) { require_once __DIR__ . '/lang.php'; } ?>
<div class="cyc-bread-section">
  <div class="cyc-breadcrumb-wrapper">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
          <div class="cyc-bread-content">
            <div class="cyc-bread-list">
              <span>
                <a href="<?= lang_url('index.php') ?>"><?= htmlspecialchars(lang('home')) ?></a>
              </span>
              <span class="cyc-active-page"><?= htmlspecialchars($pageTitle) ?></span>
            </div>
            <h2><?= htmlspecialchars($pageTitle) ?></h2>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!------------- Breadcrumb Section end ----------->
