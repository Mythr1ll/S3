
<footer class="site-footer">

    <div class="footer-container">

        <div class="footer-about">
            <h2><?= __t('footer.our_platform') ?></h2>
            <p><?= __t('footer.platform_description') ?></p>
        </div>

        <div class="footer-navigation">
            <h3><?= __t('footer.navigation') ?></h3>
            <ul>
                <li><a href="/"><?= __t('footer.home') ?></a></li>
                <li><a href="/àpropos.php"><?= __t('footer.about') ?></a></li>
                <li><a href="/contact.php"><?= __t('footer.contact') ?></a></li>
            </ul>
        </div>

        <div class="footer-legal">
            <h3><?= __t('footer.legal_info') ?></h3>
            <ul>
                <li><a href="/mentionslegal.php"><?= __t('footer.legal') ?></a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date("Y") ?> LabExp. <?= __t('footer.rights') ?></p>
    </div>

</footer>
