<?php
$paginaTitel = 'Zoeken';
require_once 'includes/header.php';

$zoekterm = trim($_GET['q'] ?? '');
$categorieFilter = trim($_GET['categorie'] ?? '');

$categorieen = db()->query('SELECT * FROM categorieen ORDER BY naam')->fetchAll();

// Altijd boeken ophalen, filters toepassen indien aanwezig
$sql = '
    SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug
    FROM kookboeken k
    LEFT JOIN categorieen c ON k.categorie_id = c.id
    WHERE 1=1
';
$params = [];

if ($zoekterm) {
    $sql .= ' AND (k.titel LIKE ? OR k.auteur LIKE ? OR k.beschrijving LIKE ?)';
    $like = '%' . $zoekterm . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($categorieFilter) {
    $sql .= ' AND c.slug = ?';
    $params[] = $categorieFilter;
}
$sql .= ' ORDER BY k.titel';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$boeken = $stmt->fetchAll();
?>

<section class="zoek-hero">
    <div class="container">
        <h1>Zoek een kookboek</h1>
        <form method="GET" action="zoeken.php">
            <div class="zoek-balk">
                <input type="text" name="q" placeholder="Zoek op titel, auteur of ingrediënt..." value="<?= e($zoekterm) ?>" autofocus>
                <button type="submit" class="btn btn-primair">Zoeken</button>
            </div>
        </form>
    </div>
</section>

<section class="sectie">
    <div class="container">

        <!-- Categorie filters -->
        <div class="filter-balk">
            <a href="zoeken.php<?= $zoekterm ? '?q='.urlencode($zoekterm) : '' ?>"
               class="filter-chip <?= !$categorieFilter ? 'actief' : '' ?>">Alle categorieën</a>
            <?php foreach ($categorieen as $cat): ?>
                <a href="zoeken.php?q=<?= urlencode($zoekterm) ?>&categorie=<?= e($cat['slug']) ?>"
                   class="filter-chip <?= $categorieFilter === $cat['slug'] ? 'actief' : '' ?>">
                    <?= e($cat['naam']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Koptekst -->
        <div class="sectie-kop">
            <div class="kop-rij">
                <div>
                    <?php if ($zoekterm && $categorieFilter): ?>
                        <h2>Resultaten voor "<?= e($zoekterm) ?>" in <?= ucfirst(e($categorieFilter)) ?></h2>
                    <?php elseif ($zoekterm): ?>
                        <h2>Resultaten voor "<?= e($zoekterm) ?>"</h2>
                    <?php elseif ($categorieFilter): ?>
                        <h2><?= ucfirst(e($categorieFilter)) ?></h2>
                    <?php else: ?>
                        <h2>Alle kookboeken</h2>
                    <?php endif; ?>
                    <p><?= count($boeken) ?> titel<?= count($boeken) !== 1 ? 's' : '' ?> gevonden</p>
                </div>
            </div>
        </div>

        <?php if (empty($boeken)): ?>
            <div class="leeg-staat">
                <h3>Geen resultaten</h3>
                <p>Geen kookboeken gevonden<?= $zoekterm ? ' voor "' . e($zoekterm) . '"' : '' ?>. Probeer een andere zoekterm.</p>
                <a href="zoeken.php" class="btn btn-grijs" style="margin-top:20px">Wis filter</a>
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
                            <p class="boek-auteur">door <?= e($boek['auteur']) ?></p>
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
