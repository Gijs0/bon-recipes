</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-kolom">
                <h3>BON Recipes</h3>
                <p>Het platform voor digitale kookboeken. Koop, lees en kook — direct in je browser, op elk apparaat.</p>
            </div>
            <div class="footer-kolom">
                <h4>Navigatie</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php">Catalogus</a></li>
                    <li><a href="<?= SITE_URL ?>/zoeken.php">Zoeken</a></li>
                    <li><a href="<?= SITE_URL ?>/inloggen.php">Inloggen</a></li>
                    <li><a href="<?= SITE_URL ?>/registreren.php">Account aanmaken</a></li>
                </ul>
            </div>
            <div class="footer-kolom">
                <h4>Categorieën</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php?categorie=italiaans">Italiaans</a></li>
                    <li><a href="<?= SITE_URL ?>/index.php?categorie=aziatisch">Aziatisch</a></li>
                    <li><a href="<?= SITE_URL ?>/index.php?categorie=bakken">Bakken</a></li>
                    <li><a href="<?= SITE_URL ?>/index.php?categorie=gezond">Gezond</a></li>
                    <li><a href="<?= SITE_URL ?>/index.php?categorie=bbq">BBQ</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bodem">
            <span>&copy; <?= date('Y') ?> <?= SITE_NAAM ?>. Examenproject.</span>
            <span>HTML · CSS · JavaScript · PHP · MySQL</span>
        </div>
    </div>
</footer>

<script src="<?= SITE_URL ?>/js/main.js"></script>
</body>
</html>
