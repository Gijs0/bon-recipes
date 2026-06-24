<?php
require_once 'includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

$stmt = db()->prepare('
    SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug
    FROM kookboeken k
    LEFT JOIN categorieen c ON k.categorie_id = c.id
    WHERE k.id = ?
');
$stmt->execute([$id]);
$boek = $stmt->fetch();
if (!$boek) { header('Location: index.php'); exit; }

$aantalHoofdstukken = db()->prepare('SELECT COUNT(*) FROM hoofdstukken WHERE kookboek_id = ?');
$aantalHoofdstukken->execute([$id]);
$hfdstAantal = $aantalHoofdstukken->fetchColumn();

$isGekocht = heeftGekocht($id);
$paginaTitel = $boek['titel'];
$slug = $boek['categorie_slug'] ?? 'standaard';

require_once 'includes/header.php';
?>

<div class="container">
    <div class="broodkruimel">
        <a href="index.php">Catalogus</a> › <span><?= e($boek['titel']) ?></span>
    </div>
</div>

<section class="sectie">
    <div class="container">
        <div class="product-grid">
            <!-- Omslag -->
            <div class="product-omslag boek-omslag-<?= e($slug) ?>">
                <div class="omslag-tekst"><?= e($boek['titel']) ?></div>
                <div class="omslag-lijn"></div>
                <div class="omslag-auteur"><?= e($boek['auteur']) ?></div>
            </div>

            <!-- Info -->
            <div class="product-info">
                <?php if ($boek['categorie_naam']): ?>
                    <span class="badge badge-categorie"><?= e($boek['categorie_naam']) ?></span>
                <?php endif; ?>

                <h1><?= e($boek['titel']) ?></h1>
                <p class="product-auteur">door <strong><?= e($boek['auteur']) ?></strong></p>
                <p class="product-prijs">€<?= number_format($boek['prijs'], 2, ',', '.') ?></p>

                <p class="product-beschrijving"><?= nl2br(e($boek['beschrijving'])) ?></p>

                <div class="product-kenmerken">
                    <div>
                        <div class="product-kenmerk-getal"><?= $hfdstAantal ?></div>
                        <div class="product-kenmerk-label">Hoofdstukken</div>
                    </div>
                    <div>
                        <div class="product-kenmerk-getal">Browser</div>
                        <div class="product-kenmerk-label">Direct leesbaar</div>
                    </div>
                    <div>
                        <div class="product-kenmerk-getal">Altijd</div>
                        <div class="product-kenmerk-label">Levenslang toegang</div>
                    </div>
                </div>

                <?php if ($isGekocht): ?>
                    <div class="product-acties">
                        <a href="lezen.php?id=<?= $boek['id'] ?>" class="btn btn-primair btn-groot">Nu Lezen</a>
                        <a href="mijn-boeken.php" class="btn btn-grijs btn-groot">Mijn Bibliotheek</a>
                    </div>
                <?php elseif (isIngelogd()): ?>
                    <div class="product-acties">
                        <form action="winkelwagen.php" method="POST">
                            <?= csrfVeld() ?>
                            <input type="hidden" name="actie" value="toevoegen">
                            <input type="hidden" name="kookboek_id" value="<?= $boek['id'] ?>">
                            <button type="submit" class="btn btn-primair btn-groot">In Winkelwagen — €<?= number_format($boek['prijs'], 2, ',', '.') ?></button>
                        </form>
                        <form action="winkelwagen.php" method="POST">
                            <?= csrfVeld() ?>
                            <input type="hidden" name="actie" value="direct">
                            <input type="hidden" name="kookboek_id" value="<?= $boek['id'] ?>">
                            <button type="submit" class="btn btn-outline btn-groot">Direct Kopen</button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="product-acties">
                        <a href="inloggen.php?redirect=boek.php?id=<?= $boek['id'] ?>" class="btn btn-primair btn-groot">Inloggen</a>
                        <a href="registreren.php" class="btn btn-outline btn-groot">Registreren</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
