<script src="assets/js/jquery.min.js?v=<?= filemtime(__DIR__ . '/../assets/js/jquery.min.js') ?>" defer></script>
<script src="assets/js/bootstrap.bundle.min.js?v=<?= filemtime(__DIR__ . '/../assets/js/bootstrap.bundle.min.js') ?>" defer></script>
<?php if (!empty($currentPage) && $currentPage === 'home'): ?>
<script src="assets/js/swiper-bundle.min.js?v=<?= filemtime(__DIR__ . '/../assets/js/swiper-bundle.min.js') ?>" defer></script>
<?php endif; ?>
<script src="assets/js/cart.js?v=<?= filemtime(__DIR__ . '/../assets/js/cart.js') ?>" defer></script>
<script src="assets/js/custom.js?v=<?= filemtime(__DIR__ . '/../assets/js/custom.js') ?>" defer></script>
