<?php
$paginaTitel = 'Mijn Boeken';
require_once 'includes/config.php';
if (!isIngelogd()) { header('Location: inloggen.php'); exit; }

$stmt = db()->prepare('
    SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug, a.aankoop_datum
    FROM aankopen a
    JOIN kookboeken k ON a.kookboek_id = k.id
    LEFT JOIN categorieen c ON k.categorie_id = c.id
    WHERE a.gebruiker_id = ?
    ORDER BY a.aankoop_datum DESC
');
$stmt->execute([$_SESSION['gebruiker_id']]);
$boeken = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <h1 style="font-size:32px;margin-bottom:8px">Mijn Bibliotheek</h1>
        <p style="color:var(--grijs);margin-bottom:36px"><?= count($boeken) ?> kookboek<?= count($boeken) !== 1 ? 'en' : '' ?> in je collectie</p>

        <?php if (empty($boeken)): ?>
            <div class="leeg-staat">
                <h3>Nog geen kookboeken</h3>
                <p>Je hebt nog geen kookboeken gekocht. Ontdek onze catalogus!</p>
                <a href="index.php" class="btn btn-primair btn-groot" style="margin-top:24px">Naar Catalogus</a>
            </div>
        <?php else: ?>
            <div class="mijn-boeken-raster">
                <?php foreach ($boeken as $boek):
                    $slug = $boek['categorie_slug'] ?? 'standaard';
                ?>
                    <article class="mijn-boek-kaart">
                        <div class="mijn-boek-omslag boek-omslag-<?= e($slug) ?>">
                            <div class="omslag-tekst"><?= e($boek['titel']) ?></div>
                            <div class="omslag-lijn"></div>
                            <div class="omslag-auteur"><?= e($boek['auteur']) ?></div>
                        </div>
                        <div class="mijn-boek-info">
                            <div class="mijn-boek-titel"><?= e($boek['titel']) ?></div>
                            <div style="font-size:12px;color:var(--grijs);margin-bottom:10px">door <?= e($boek['auteur']) ?></div>
                            <a href="lezen.php?id=<?= $boek['id'] ?>" class="btn btn-primair btn-klein btn-blok">Lezen</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
