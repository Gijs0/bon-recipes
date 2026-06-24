<?php
$paginaTitel = 'Mijn Bestellingen';
require_once 'includes/config.php';
if (!isIngelogd()) { header('Location: inloggen.php'); exit; }

$stmt = db()->prepare('
    SELECT b.*, COUNT(bi.id) AS aantal_items
    FROM bestellingen b
    LEFT JOIN bestelling_items bi ON b.id = bi.bestelling_id
    WHERE b.gebruiker_id = ?
    GROUP BY b.id
    ORDER BY b.bestelling_datum DESC
');
$stmt->execute([$_SESSION['gebruiker_id']]);
$bestellingen = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <h1 style="font-size:32px;margin-bottom:32px">Mijn Bestellingen</h1>

        <?php if (empty($bestellingen)): ?>
            <div class="leeg-staat">
                <h3>Nog geen bestellingen</h3>
                <p>Nog geen bestellingen geplaatst.</p>
                <a href="index.php" class="btn btn-primair" style="margin-top:20px">Naar Catalogus</a>
            </div>
        <?php else: ?>
            <?php foreach ($bestellingen as $bestelling):
                $itemStmt = db()->prepare('
                    SELECT bi.prijs, k.titel, k.auteur, k.id AS kookboek_id, c.slug AS categorie_slug
                    FROM bestelling_items bi
                    JOIN kookboeken k ON bi.kookboek_id = k.id
                    LEFT JOIN categorieen c ON k.categorie_id = c.id
                    WHERE bi.bestelling_id = ?
                ');
                $itemStmt->execute([$bestelling['id']]);
                $items = $itemStmt->fetchAll();
            ?>
                <div class="bestelling-kaart">
                    <div class="bestelling-kop">
                        <div>
                            <div class="bestelling-nr">Bestelling #<?= $bestelling['id'] ?></div>
                            <div class="bestelling-datum"><?= date('d F Y', strtotime($bestelling['bestelling_datum'])) ?></div>
                        </div>
                        <div style="display:flex;align-items:center;gap:14px">
                            <span style="font-weight:700;font-size:18px;color:var(--oranje)">€<?= number_format($bestelling['totaal'], 2, ',', '.') ?></span>
                            <span class="bestelling-status status-betaald">Betaald</span>
                        </div>
                    </div>
                    <div class="bestelling-boeken">
                        <?php foreach ($items as $item):
                            $slug = $item['categorie_slug'] ?? 'standaard';
                        ?>
                            <div class="bestelling-boek">
                                <div class="bestelling-boek-omslag boek-omslag-<?= e($slug) ?>">
                                    <div class="omslag-tekst"><?= e($item['titel']) ?></div>
                                </div>
                                <div style="flex:1">
                                    <div style="font-weight:500"><?= e($item['titel']) ?></div>
                                    <div style="font-size:13px;color:var(--grijs)">door <?= e($item['auteur']) ?></div>
                                </div>
                                <a href="lezen.php?id=<?= $item['kookboek_id'] ?>" class="btn btn-primair btn-klein">Lezen</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
