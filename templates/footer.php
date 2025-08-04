</main>

<footer class="bg-dark text-white mt-5">
    <div class="container py-4">
        <div class="mb-3">
            <?= get_setting('ad_banner_footer') ?>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h5><?= htmlspecialchars(get_setting('site_title')) ?></h5>
                <p><?= htmlspecialchars(get_setting('site_description')) ?></p>
            </div>
            <div class="col-md-3">
                <h5>Links</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= SITE_URL ?>/dmca.php" class="text-white-50">DMCA</a></li>
                    <li><a href="<?= SITE_URL ?>/terms.php" class="text-white-50">Terms of Service</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php" class="text-white-50">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                 <h5>Browse</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= SITE_URL ?>/trending.php" class="text-white-50">Trending</a></li>
                    <li><a href="<?= SITE_URL ?>/top-rated.php" class="text-white-50">Top Rated</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center text-white-50 pt-3 border-top border-secondary">
            Copyright &copy; <?= date('Y') ?> <?= htmlspecialchars(get_setting('site_title')) ?>. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<?= get_setting('ad_popunder') ?>
</body>
</html>
