<?php
// FILE: contact.php

require_once __DIR__ . '/app/config.php';

$page_title = 'Contact Us';
require_once __DIR__ . '/templates/header.php';

?>

<div class="card bg-dark text-white border-secondary">
    <div class="card-header">
        <h2 class="h3 mb-0">Contact Us</h2>
    </div>
    <div class="card-body">
        <p class="lead">
            We value your feedback and inquiries. Please use the appropriate channel below to contact us.
        </p>

        <hr class="border-secondary">

        <h4 class="mt-4">For Copyright & DMCA Notices</h4>
        <p>
            If you are a copyright holder and wish to report an infringement, please follow the instructions on our dedicated DMCA page. This is the fastest way to have your content removed.
        </p>
        <p>
            <a href="dmca.php" class="btn btn-secondary">Go to DMCA Page</a>
        </p>

        <h4 class="mt-4">For General Inquiries & Advertising</h4>
        <p>
            For all other questions, feedback, or advertising opportunities, you can reach us via email. We will do our best to respond within 72 hours.
        </p>
        <p class="text-center">
            <a href="mailto:admin@pornshorts.xyz" class="btn btn-danger">admin@pornshorts.xyz</a>
        </p>

        <h4 class="mt-4">Terms of Service</h4>
        <p>
            By using this site, you agree to our <a href="terms.php">Terms of Service</a>. Please review them before contacting us.
        </p>
    </div>
</div>


<?php
require_once __DIR__ . '/templates/footer.php';
?>