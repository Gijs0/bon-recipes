<?php
require_once __DIR__ . '/config.php';
$gebruiker = getGebruiker();
$huidigePagina = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($paginaTitel) ? e($paginaTitel) . ' — ' : '' ?><?= SITE_NAAM ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <div class="container">
        <a href="<?= SITE_URL ?>/index.php" class="logo"><em>BON</em> Recipes</a>

        <nav class="hoofd-nav">
            <a href="<?= SITE_URL ?>/index.php" class="<?= $huidigePagina === 'index.php' ? 'actief' : '' ?>">Catalogus</a>
            <a href="<?= SITE_URL ?>/zoeken.php" class="<?= $huidigePagina === 'zoeken.php' ? 'actief' : '' ?>">Zoeken</a>
            <?php if ($gebruiker): ?>
                <a href="<?= SITE_URL ?>/mijn-boeken.php" class="<?= $huidigePagina === 'mijn-boeken.php' ? 'actief' : '' ?>">Mijn bibliotheek</a>
            <?php endif; ?>
        </nav>

        <div class="header-acties">
            <a href="<?= SITE_URL ?>/zoeken.php" class="header-icon-btn" title="Zoeken">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </a>

            <?php if ($gebruiker): ?>
                <a href="<?= SITE_URL ?>/winkelwagen.php" class="header-icon-btn" title="Winkelwagen">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <?php if (!empty($_SESSION['winkelwagen'])): ?>
                        <span class="ww-badge"><?= count($_SESSION['winkelwagen']) ?></span>
                    <?php endif; ?>
                </a>

                <div class="gebruiker-menu">
                    <button class="gebruiker-btn">
                        <div class="gebruiker-avatar"><?= mb_strtoupper(mb_substr($gebruiker['naam'], 0, 1)) ?></div>
                        <?= e(explode(' ', $gebruiker['naam'])[0]) ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="dropdown" id="gebruikerDropdown">
                        <div class="dropdown-inner">
                            <a href="<?= SITE_URL ?>/account.php">Mijn account</a>
                            <a href="<?= SITE_URL ?>/mijn-boeken.php">Mijn bibliotheek</a>
                            <a href="<?= SITE_URL ?>/bestellingen.php">Bestellingen</a>
                            <hr>
                            <a href="<?= SITE_URL ?>/uitloggen.php" class="rood">Uitloggen</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/inloggen.php" class="btn btn-grijs btn-klein">Inloggen</a>
                <a href="<?= SITE_URL ?>/registreren.php" class="btn btn-donker btn-klein">Account aanmaken</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main>
<?php if (isset($_SESSION['melding'])): ?>
<div id="siteToast" style="
    position:fixed;bottom:28px;right:28px;z-index:9999;
    background:var(--groen);color:var(--crème);
    padding:14px 20px;
    display:flex;align-items:center;gap:12px;
    box-shadow:0 8px 32px rgba(0,0,0,.25);
    font-size:13px;font-family:var(--font-body);
    opacity:0;transform:translateY(12px);
    transition:opacity .3s ease,transform .3s ease;
    max-width:340px;line-height:1.45;
    border-left:3px solid var(--goud);
">
    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink:0;opacity:.7">
        <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/>
        <path d="M5.5 8l2 2 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span><?= e($_SESSION['melding']) ?></span>
    <button onclick="sluitToast()" style="background:none;border:none;color:rgba(246,242,234,.4);cursor:pointer;font-size:16px;line-height:1;padding:0;margin-left:4px;flex-shrink:0">×</button>
</div>
<script>
(function(){
    var t = document.getElementById('siteToast');
    if (!t) return;
    requestAnimationFrame(function(){
        t.style.opacity = '1';
        t.style.transform = 'translateY(0)';
    });
    setTimeout(function(){ sluitToast(); }, 4000);
})();
function sluitToast() {
    var t = document.getElementById('siteToast');
    if (!t) return;
    t.style.opacity = '0';
    t.style.transform = 'translateY(12px)';
    setTimeout(function(){ t.remove(); }, 300);
}
</script>
<?php unset($_SESSION['melding']); ?>
<?php endif; ?>
