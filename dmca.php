<?php
// FILE: dmca.php

require_once __DIR__ . '/app/config.php';

$page_title = 'DMCA Takedown Policy';
require_once __DIR__ . '/templates/header.php';

?>

<div class="card bg-dark text-white border-secondary">
    <div class="card-header">
        <h2 class="h3 mb-0">DMCA Copyright Takedown Policy</h2>
    </div>
    <div class="card-body">
        <p class="lead">
            <?= htmlspecialchars(get_setting('site_title')) ?> respects the intellectual property rights of others and complies with the Digital Millennium Copyright Act (DMCA).
        </p>

        <hr class="border-secondary">

        <h4 class="mt-4">Disclaimer</h4>
        <p>
            This site (<?= htmlspecialchars(get_setting('site_title')) ?>) does not host any illegal or copyrighted content on its server. We are a metadata-only tube site that links to videos hosted by third-party services. All video files are hosted on external servers that are not under our control. We are not responsible for the content of these third-party websites.
        </p>

        <h4 class="mt-4">Procedure for Copyright Holders</h4>
        <p>
            If you are a copyright holder and you believe that your copyrighted work has been used on our site in a way that constitutes copyright infringement, you must provide our DMCA Agent with a written communication that includes substantially the following information:
        </p>
        <ol>
            <li>
                A physical or electronic signature of a person authorized to act on behalf of the owner of an exclusive right that is allegedly infringed.
            </li>
            <li>
                Identification of the copyrighted work claimed to have been infringed. Please provide direct links to the original work.
            </li>
            <li>
                Identification of the material that is claimed to be infringing or to be the subject of infringing activity and that is to be removed. You must provide the specific URL(s) on <?= htmlspecialchars(get_setting('site_title')) ?> where the infringing content is located.
            </li>
            <li>
                Information reasonably sufficient to permit us to contact you, such as an address, telephone number, and, if available, an electronic mail address.
            </li>
            <li>
                A statement that you have a good faith belief that use of the material in the manner complained of is not authorized by the copyright owner, its agent, or the law.
            </li>
            <li>
                A statement that the information in the notification is accurate, and under penalty of perjury, that you are authorized to act on behalf of the owner of an exclusive right that is allegedly infringed.
            </li>
        </ol>

        <h4 class="mt-4">How to Submit a Notice</h4>
        <p>
            Please send your DMCA takedown notice to our designated agent via email:
        </p>
        <p class="text-center">
            <a href="mailto:dmca@pornshorts.xyz" class="btn btn-danger">dmca@pornshorts.xyz</a>
        </p>
        <p>
            We will process valid notices within 48-72 business hours. Please note that sending your complaint to other parties such as our ISP will not expedite your request and may result in a delayed response due to the complaint not being filed properly.
        </p>
    </div>
</div>


<?php
require_once __DIR__ . '/templates/footer.php';
?>