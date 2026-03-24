<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';

$currentPage = 'cart';
$pageTitle   = lang('cart');
$l           = current_lang();
$currency    = lang('currency');
?>
<!DOCTYPE html>
<html lang="<?= $l ?>">
<head>
  <title><?= htmlspecialchars($pageTitle) ?> - Azmall</title>
  <?php include 'includes/head.php'; ?>
  <script src="assets/js/cart.js"></script>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

  <!------------- Cart page Section start ----------->
  <div class="cyc-bgcover cyc-cartpage-wrapper">
    <div class="container-fluid">

      <!-- Empty state -->
      <div id="cart-empty" style="display:none; text-align:center; padding:3rem 1rem;">
        <p style="font-size:1.1rem; color:#797979;">
          <?= htmlspecialchars(lang('cart_empty')) ?>
        </p>
        <a href="<?= lang_url('shop.php') ?>" class="cyc-btn" style="display:inline-block; margin-top:1rem;">
          <?= htmlspecialchars(lang('back_to_shop')) ?>
        </a>
      </div>

      <!-- Cart content -->
      <div id="cart-content" style="display:none;">
        <div class="row">
          <div class="col-lg-8 col-md-8 col-sm-12">
            <div class="cyc-cart-table table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th><?= htmlspecialchars(lang('image')) ?></th>
                    <th><?= htmlspecialchars(lang('name')) ?></th>
                    <th><?= htmlspecialchars(lang('price')) ?></th>
                    <th><?= htmlspecialchars(lang('quantity')) ?></th>
                    <th><?= htmlspecialchars(lang('total')) ?></th>
                    <th></th>
                  </tr>
                </thead>
                <tbody id="cart-tbody"></tbody>
              </table>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="cyc-carttotal-wrapper">
              <div class="cyc-cart-total">
                <h2><?= htmlspecialchars(lang('cart_total')) ?></h2>
                <table class="table">
                  <tbody>
                    <tr class="cyc-ordertotal">
                      <th><?= htmlspecialchars(lang('total')) ?></th>
                      <td><span class="amount" id="cart-total-amount">0 <?= $currency ?></span></td>
                    </tr>
                  </tbody>
                </table>
                <div class="cyc-checkout-btn" style="display:flex; flex-direction:column; gap:10px;">
                  <a href="#" id="cart-whatsapp-btn" class="cyc-btn" target="_blank" rel="noopener" style="text-align:center;">
                    <?= htmlspecialchars(lang('order_now')) ?>
                  </a>
                  <button type="button" id="cart-clear-btn" style="background:none; border:1px solid #dc2626; color:#dc2626; border-radius:5px; padding:8px 16px; cursor:pointer; font-size:14px; transition:all .3s ease;">
                    <?= htmlspecialchars(lang('clear_cart')) ?>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
  <!------------- Cart page Section end ----------->

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>

  <script>
  (function () {
    var currency = <?= json_encode($currency) ?>;
    var lang = <?= json_encode($l) ?>;
    var waPhone = <?= json_encode(site_setting('whatsapp_phone', '994506643241')) ?>;
    var waGreeting = <?= json_encode(lang('wa_greeting_cart')) ?>;
    var totalLabel = <?= json_encode(lang('total')) ?>;
    var emptyEl = document.getElementById('cart-empty');
    var contentEl = document.getElementById('cart-content');
    var tbody = document.getElementById('cart-tbody');
    var totalEl = document.getElementById('cart-total-amount');
    var waBtn = document.getElementById('cart-whatsapp-btn');
    var clearBtn = document.getElementById('cart-clear-btn');

    function render() {
      var items = AzmallCart.getAll();

      if (!items.length) {
        emptyEl.style.display = '';
        contentEl.style.display = 'none';
        return;
      }

      emptyEl.style.display = 'none';
      contentEl.style.display = '';

      var html = '';
      var grandTotal = 0;

      for (var i = 0; i < items.length; i++) {
        var item = items[i];
        var lineTotal = item.price * item.qty;
        grandTotal += lineTotal;

        var imgHtml = item.cover
          ? '<img src="' + escHtml(item.cover) + '" alt="' + escHtml(item.name) + '">'
          : '<span style="display:inline-block;width:95px;height:95px;background:#f5f5f5;border-radius:4px;"></span>';

        html += '<tr data-id="' + item.id + '">'
          + '<td>' + (i + 1) + '</td>'
          + '<td>' + imgHtml + '</td>'
          + '<td><h2><a href="shop-single.php?slug=' + encodeURIComponent(item.slug) + '&lang=' + lang + '">' + escHtml(item.name) + '</a></h2></td>'
          + '<td>' + item.price.toFixed(2) + ' ' + currency + '</td>'
          + '<td><input type="number" class="js-cart-qty" value="' + item.qty + '" min="1" max="99" data-id="' + item.id + '"></td>'
          + '<td>' + lineTotal.toFixed(2) + ' ' + currency + '</td>'
          + '<td><a href="javascript:void(0)" class="js-cart-remove" data-id="' + item.id + '" style="color:#dc2626; font-size:20px; font-weight:bold;" title="Remove">&times;</a></td>'
          + '</tr>';
      }

      tbody.innerHTML = html;
      totalEl.textContent = grandTotal.toFixed(2) + ' ' + currency;

      // Build WhatsApp message
      var msg = waGreeting + '\n';
      for (var j = 0; j < items.length; j++) {
        msg += '- ' + items[j].name + ' x' + items[j].qty + ' = ' + (items[j].price * items[j].qty).toFixed(2) + ' ' + currency + '\n';
      }
      msg += '\n' + totalLabel + ': ' + grandTotal.toFixed(2) + ' ' + currency;
      waBtn.href = 'https://wa.me/' + waPhone + '?text=' + encodeURIComponent(msg);
    }

    function escHtml(str) {
      var div = document.createElement('div');
      div.appendChild(document.createTextNode(str));
      return div.innerHTML;
    }

    // Qty change
    document.addEventListener('change', function (e) {
      if (!e.target.classList.contains('js-cart-qty')) return;
      var id = parseInt(e.target.dataset.id);
      var qty = parseInt(e.target.value) || 1;
      AzmallCart.updateQty(id, qty);
      render();
    });

    // Remove
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.js-cart-remove');
      if (!btn) return;
      e.preventDefault();
      AzmallCart.remove(parseInt(btn.dataset.id));
      render();
    });

    // Clear
    clearBtn.addEventListener('click', function () {
      AzmallCart.clear();
      // render();
      // redirect to shop after clearing cart
      window.location.href = 'shop.php?lang=' + lang;
    });

    render();
  })();
  </script>
</body>
</html>
