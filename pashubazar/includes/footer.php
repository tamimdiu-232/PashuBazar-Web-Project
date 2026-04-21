<?php
// includes/footer.php
// Common footer included on every page
$siteUrl = defined('SITE_URL') ? SITE_URL : 'http://localhost/pashubazar';
?>

<!-- ===== FOOTER ===== -->
<footer class="site-footer mt-5">
    <div class="container">
        <div class="row gy-4">
            <!-- Brand Info -->
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span style="font-size:2rem;">🐄</span>
                    <div>
                        <h5 class="mb-0 fw-bold text-white">PashuBazar</h5>
                        <small class="text-warning">পশু বাজার — Qurbani Special</small>
                    </div>
                </div>
                <p class="text-muted small">Bangladesh's trusted online livestock marketplace. Buy and sell Qurbani animals with ease — cows, goats, sheep, camels, and more.</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="footer-social"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="footer-social"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="footer-social"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="footer-social"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-sm-6">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= $siteUrl ?>/index.php"><i class="bi bi-chevron-right"></i> Home</a></li>
                    <li><a href="<?= $siteUrl ?>/pages/listings.php"><i class="bi bi-chevron-right"></i> Browse Animals</a></li>
                    <li><a href="<?= $siteUrl ?>/pages/register.php"><i class="bi bi-chevron-right"></i> Sell Your Animal</a></li>
                    <li><a href="<?= $siteUrl ?>/pages/login.php"><i class="bi bi-chevron-right"></i> Login</a></li>
                </ul>
            </div>

            <!-- Animal Types -->
            <div class="col-lg-2 col-sm-6">
                <h6 class="footer-heading">Categories</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= $siteUrl ?>/pages/listings.php?type=cow"><i class="bi bi-chevron-right"></i> 🐄 Cows</a></li>
                    <li><a href="<?= $siteUrl ?>/pages/listings.php?type=goat"><i class="bi bi-chevron-right"></i> 🐐 Goats</a></li>
                    <li><a href="<?= $siteUrl ?>/pages/listings.php?type=sheep"><i class="bi bi-chevron-right"></i> 🐑 Sheep</a></li>
                    <li><a href="<?= $siteUrl ?>/pages/listings.php?type=camel"><i class="bi bi-chevron-right"></i> 🐪 Camels</a></li>
                    <li><a href="<?= $siteUrl ?>/pages/listings.php?type=buffalo"><i class="bi bi-chevron-right"></i> 🦬 Buffalo</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-4">
                <h6 class="footer-heading">Contact Us</h6>
                <ul class="list-unstyled footer-contact">
                    <li><i class="bi bi-geo-alt-fill text-warning"></i> Chittagong, Bangladesh</li>
                    <li><i class="bi bi-telephone-fill text-warning"></i> +880 1700-000000</li>
                    <li><i class="bi bi-envelope-fill text-warning"></i> support@pashubazar.com</li>
                    <li><i class="bi bi-clock-fill text-warning"></i> Open: 6AM – 10PM (Daily)</li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <small class="text-muted">&copy; <?= date('Y') ?> PashuBazar. All rights reserved. Made with ❤️ in Bangladesh</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="text-muted">
                    <a href="#" class="text-muted text-decoration-none">Privacy Policy</a> &nbsp;|&nbsp;
                    <a href="#" class="text-muted text-decoration-none">Terms of Use</a>
                </small>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= $siteUrl ?>/assets/js/main.js"></script>
</body>
</html>
