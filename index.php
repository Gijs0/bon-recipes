<?php
$paginaTitel = 'Catalogus';
require_once 'includes/header.php';

$categorieFilter = isset($_GET['categorie']) ? trim($_GET['categorie']) : '';
$categorieen = db()->query('SELECT * FROM categorieen ORDER BY naam')->fetchAll();

if ($categorieFilter) {
    $stmt = db()->prepare('SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug FROM kookboeken k LEFT JOIN categorieen c ON k.categorie_id = c.id WHERE c.slug = ? ORDER BY k.id DESC');
    $stmt->execute([$categorieFilter]);
} else {
    $stmt = db()->query('SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug FROM kookboeken k LEFT JOIN categorieen c ON k.categorie_id = c.id ORDER BY k.id DESC');
}
$boeken = $stmt->fetchAll();
?>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <span class="hero-label">Digitale kookboeken</span>
            <h1>Ontdek recepten van over de hele wereld</h1>
            <p>Koop een kookboek en lees het direct in je browser. Geen downloads, geen apps — gewoon lezen.</p>
            <div class="hero-knoppen">
                <a href="#catalogus" class="btn btn-primair btn-groot">Bekijk alle boeken</a>
                <?php if (!isIngelogd()): ?>
                    <a href="registreren.php" class="btn btn-outline btn-groot">Gratis account aanmaken</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- USP balk -->
<section class="usp-balk">
    <div class="container">
        <div class="usp-raster">
            <div class="usp-item">
                <div class="usp-lijn"></div>
                <h3>Direct lezen</h3>
                <p>Na aankoop heb je direct toegang. Lees in je browser op elk apparaat, geen app vereist.</p>
            </div>
            <div class="usp-item">
                <div class="usp-lijn"></div>
                <h3>Levenslange toegang</h3>
                <p>Eenmaal gekocht, altijd beschikbaar in jouw persoonlijke bibliotheek.</p>
            </div>
            <div class="usp-item">
                <div class="usp-lijn"></div>
                <h3>Veilig & beveiligd</h3>
                <p>Jouw aankopen zijn gekoppeld aan je account en worden beschermd met een persoonlijk watermerk.</p>
            </div>
        </div>
    </div>
</section>

<!-- Catalogus -->
<section class="sectie" id="catalogus">
    <div class="container">

        <div class="filter-balk">
            <a href="index.php" class="filter-chip <?= !$categorieFilter ? 'actief' : '' ?>">Alle boeken</a>
            <?php foreach ($categorieen as $cat): ?>
                <a href="index.php?categorie=<?= e($cat['slug']) ?>" class="filter-chip <?= $categorieFilter === $cat['slug'] ? 'actief' : '' ?>">
                    <?= e($cat['naam']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="sectie-kop">
            <div class="kop-rij">
                <div>
                    <h2><?= $categorieFilter ? ucfirst(e($categorieFilter)) : 'Alle kookboeken' ?></h2>
                    <p><?= count($boeken) ?> titel<?= count($boeken) !== 1 ? 's' : '' ?> beschikbaar</p>
                </div>
                <a href="zoeken.php" class="btn btn-grijs btn-klein">Zoeken</a>
            </div>
        </div>

        <?php if (empty($boeken)): ?>
            <div class="leeg-staat">
                <h3>Geen boeken gevonden</h3>
                <p>Er zijn geen kookboeken in deze categorie.</p>
                <a href="index.php" class="btn btn-donker" style="margin-top:16px">Alle boeken</a>
            </div>
        <?php else: ?>
            <div class="boeken-raster">
                <?php foreach ($boeken as $boek):
                    $slug = $boek['categorie_slug'] ?? 'standaard';
                ?>
                    <article class="boek-kaart">
                        <a href="boek.php?id=<?= $boek['id'] ?>">
                            <div class="boek-omslag boek-omslag-<?= e($slug) ?>">
                                <div class="omslag-tekst"><?= e($boek['titel']) ?></div>
                                <div class="omslag-lijn"></div>
                                <div class="omslag-auteur"><?= e($boek['auteur']) ?></div>
                            </div>
                        </a>
                        <div class="boek-info">
                            <div class="boek-categorie"><?= e($boek['categorie_naam'] ?? '') ?></div>
                            <a href="boek.php?id=<?= $boek['id'] ?>">
                                <h3 class="boek-titel"><?= e($boek['titel']) ?></h3>
                            </a>
                            <p class="boek-auteur"><?= e($boek['auteur']) ?></p>
                            <div class="boek-onderkant">
                                <span class="boek-prijs">€<?= number_format($boek['prijs'], 2, ',', '.') ?></span>
                                <?php if (heeftGekocht($boek['id'])): ?>
                                    <a href="lezen.php?id=<?= $boek['id'] ?>" class="btn btn-primair btn-klein">Lezen</a>
                                <?php else: ?>
                                    <a href="boek.php?id=<?= $boek['id'] ?>" class="btn btn-grijs btn-klein">Kopen</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
