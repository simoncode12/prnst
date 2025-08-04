<?php
// FILE: terms.php

require_once __DIR__ . '/app/config.php';

$page_title = 'Terms of Service';
require_once __DIR__ . '/templates/header.php';

?>

<div class="card bg-dark text-white border-secondary">
    <div class="card-header">
        <h2 class="h3 mb-0">Terms of Service</h2>
    </div>
    <div class="card-body">
        <p>Last Updated: <?= date('F j, Y') ?></p>

        <p>
            By accessing or using the website <?= htmlspecialchars(get_setting('site_title')) ?> (the "Site"), you agree to be bound by these Terms of Service ("Terms"). If you do not agree to all of these Terms, do not use this Site.
        </p>

        <hr class="border-secondary">

        <h4 class="mt-4 text-danger">1. Age Restriction & Responsibility</h4>
        <p>
            This Site contains adult material. You must be at least **18 years old** (or 21 years old in jurisdictions where 18 is not the age of majority) to enter and use this Site. By entering the Site, you are swearing under penalty of perjury that you are of legal age.
        </p>
        <p>
            You are responsible for complying with the laws of your jurisdiction. This Site is not intended for individuals in countries where viewing adult content is prohibited by law.
        </p>

        <h4 class="mt-4">2. Content Disclaimer</h4>
        <p>
            All content on this Site is provided by third parties. <?= htmlspecialchars(get_setting('site_title')) ?> **does not own, produce, or host any of the videos** displayed on this Site. All video content is hosted on third-party servers and is not affiliated with this Site. We are not responsible for the content, accuracy, or legality of any externally linked sites.
        </p>

        <h4 class="mt-4">3. Intellectual Property & Copyright</h4>
        <p>
            We respect the intellectual property of others. The content displayed is the copyright of their respective owners. If you believe your copyrighted work has been infringed upon, please follow the procedure outlined in our **<a href="dmca.php">DMCA Takedown Policy</a>**.
        </p>
        <p>
            The logo, design, and text of this Site are the property of <?= htmlspecialchars(get_setting('site_title')) ?> and may not be used without permission.
        </p>

        <h4 class="mt-4">4. Limitation of Liability</h4>
        <p>
            The Site and its content are provided "as is" without any warranties. In no event shall the owners of this Site be liable for any damages arising from the use or inability to use this Site.
        </p>

        <h4 class="mt-4">5. Changes to Terms</h4>
        <p>
            We reserve the right to modify these Terms at any time. Your continued use of the Site after any such changes constitutes your acceptance of the new Terms.
        </p>
    </div>
</div>

<?php
require_once __DIR__ . '/templates/footer.php';
?>