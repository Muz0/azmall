<?php
require_once __DIR__ . '/includes/lang.php';
$currentPage = 'checkout';
$pageTitle = lang('checkout');
?>
<!DOCTYPE html>
<html lang="<?= current_lang() ?>">
<head>
  <title><?= page_title(lang('checkout')) ?></title>
  <?php include 'includes/head.php'; ?>
</head>

<body>
  <?php include 'includes/loader.php'; ?>
  <?php include 'includes/header.php'; ?>
  <?php include 'includes/breadcrumb.php'; ?>

    <!------------- Cart page Section start ----------->
    <div class="cyc-bgcover cyc-checkout-wrapper">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="cyc-checkout-table-wrapper">
              <form class="cyc-checkout-form-sec">
                <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="cyc-checkout-head">
                      <h3>Billing Details</h3>
                    </div>
                    <div class="row">
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Select Country <span>*</span></label>
                          <select class="mySelect">
                            <option value="0">Select a country…</option>
                            <option value="1">Åland Islands</option>
                            <option value="2">Algeria</option>
                            <option value="3">Australia</option>
                            <option value="4">Brazil</option>
                            <option value="5">India</option>
                            <option value="6">Switzerland</option>
                            <option value="7">United Kingdom (UK)</option>
                            <option value="8">United States (US)</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>First Name <span>*</span></label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your First Name"
                          />
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Last Name <span>*</span></label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Last Name"
                          />
                        </div>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Company Identity</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Compan Identity"
                          />
                        </div>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Billing Address<span>*</span></label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Billing Address"
                          />
                        </div>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Town / City<span>*</span></label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Town / City"
                          />
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Country / Region <span>*</span></label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Country / Region"
                          />
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Postcode / Zip <span>*</span></label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Postcode / Zip"
                          />
                        </div>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Contact<span>*</span></label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Contact"
                          />
                          <input
                            type="text"
                            class="form-control mt-3"
                            placeholder="Your Contact"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="cyc-checkout-head">
                      <h3>Shipping Details</h3>
                    </div>
                    <div class="row">
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Select Country <span>*</span></label>
                          <select class="mySelect">
                            <option value="0">Select a country…</option>
                            <option value="1">Åland Islands</option>
                            <option value="2">Algeria</option>
                            <option value="3">Australia</option>
                            <option value="4">Brazil</option>
                            <option value="5">India</option>
                            <option value="6">Switzerland</option>
                            <option value="7">United Kingdom (UK)</option>
                            <option value="8">United States (US)</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>State</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your State"
                          />
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="cyc-form-input cyc-checkout-form">
                          <label>Postcode / Zip Code</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Your Postcode / Zip Code"
                          />
                        </div>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-checkout-head cyc-woocommerce-payment">
                          <h3>Payment Method</h3>
                          <div class="payment-method methods">
                            <div class="cyc-checkout-payment">
                              <div class="cyc-chkout-flex">
                                <div class="cyc-rate">
                                  <div class="custom-checkbox">
                                    <input
                                      type="radio"
                                      value="dbt"
                                      id="c1"
                                      name="checkout"
                                      checked
                                    />
                                    <label for="c1"></label>
                                  </div>
                                </div>
                                <h4>Direct Bank Transfer</h4>
                              </div>
                              <div
                                class="payment_box"
                                data-period="dbt"
                                style="display: block"
                              >
                                <p class="cyc-para">
                                  Make your payment directly into our bank
                                  account. Please use your Order ID as the
                                  payment reference. Your order won't be shipped
                                  until the funds have cleared in our account.
                                </p>
                              </div>
                            </div>
                            <div class="cyc-checkout-payment">
                              <div class="cyc-chkout-flex">
                                <div class="cyc-rate">
                                  <div class="custom-checkbox">
                                    <input
                                      type="radio"
                                      value="cheque_payment"
                                      id="c2"
                                      name="checkout"
                                    />
                                    <label for="c2"></label>
                                  </div>
                                </div>
                                <h4>Cheque Payment</h4>
                              </div>
                              <div
                                class="payment_box"
                                data-period="cheque_payment"
                              >
                                <p class="cyc-para">
                                  Make your payment directly into our bank
                                  account. Please use your Order ID as the
                                  payment reference. Your order won't be shipped
                                  until the funds have cleared in our account.
                                </p>
                              </div>
                            </div>
                            <div class="cyc-checkout-payment">
                              <div class="cyc-chkout-flex">
                                <div class="cyc-rate">
                                  <div class="custom-checkbox">
                                    <input
                                      type="radio"
                                      value="credit_card"
                                      id="c3"
                                      name="checkout"
                                    />
                                    <label for="c3"></label>
                                  </div>
                                </div>
                                <h4>Credit Card</h4>
                                <img
                                  src="assets/images/cards.jpg"
                                  alt="card"
                                  class="pull-right"
                                />
                              </div>
                              <div
                                class="payment_box"
                                data-period="credit_card"
                              >
                                <p class="cyc-para">
                                  Make your payment directly into our bank
                                  account. Please use your Order ID as the
                                  payment reference. Your order won't be shipped
                                  until the funds have cleared in our account.
                                </p>
                              </div>
                            </div>
                            <div class="cyc-checkout-payment">
                              <div class="cyc-chkout-flex">
                                <div class="cyc-rate">
                                  <div class="custom-checkbox">
                                    <input
                                      type="radio"
                                      value="paypal"
                                      id="c4"
                                      name="checkout"
                                    />
                                    <label for="c4"></label>
                                  </div>
                                </div>
                                <h4>Paypal</h4>
                                <img
                                  src="assets/images/paypal.jpg"
                                  alt="card"
                                  class="pull-right"
                                />
                              </div>
                              <div class="payment_box" data-period="paypal">
                                <p class="cyc-para">
                                  Make your payment directly into our bank
                                  account. Please use your Order ID as the
                                  payment reference. Your order won't be shipped
                                  until the funds have cleared in our account.
                                </p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="cyc-checkout-order">
                          <button type="button" class="cyc-btn">
                            Place Order
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!------------- Cart page Section end ----------->
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</body>
</html>