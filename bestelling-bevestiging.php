<?php
$paginaTitel = 'Bestelling bevestigd';
require_once 'includes/config.php';
if (!isIngelogd() || !isset($_SESSION['laatste_bestelling'])) { header('Location: index.php'); exit; }

$bestellingId = $_SESSION['laatste_bestelling'];
unset($_SESSION['laatste_bestelling']);

$stmt = db()->prepare('
    SELECT bi.*, k.titel, k.auteur, k.id AS kookboek_id, c.slug AS categorie_slug
    FROM bestelling_items bi
    JOIN kookboeken k ON bi.kookboek_id = k.id
    LEFT JOIN categorieen c ON k.categorie_id = c.id
    WHERE bi.bestelling_id = ?
');
$stmt->execute([$bestellingId]);
$items = $stmt->fetchAll();
$totaal = array_sum(array_column($items, 'prijs'));

require_once 'includes/header.php';
?>

<section class="sectie">
    <div class="container" style="max-width:640px">
        <div style="text-align:center;padding:40px 0 32px">
            <h1 style="font-size:38px;margin-bottom:8px">Bedankt voor je aankoop!</h1>
            <p style="color:var(--grijs);font-size:17px">Je kookboeken zijn direct beschikbaar in je bibliotheek.</p>
        </div>

        <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--rand);padding:28px;margin-bottom:24px">
            <div style="display:flex;justify-content:space-between;margin-bottom:20px">
                <span style="color:var(--grijs);font-size:14px">Bestelling #<?= $bestellingId ?></span>
                <span class="badge badge-gekocht">Betaald</span>
            </div>

            <?php foreach ($items as $item):
                $slug = $item['categorie_slug'] ?? 'standaard';
            ?>
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid var(--rand)">
                    <div style="width:50px;height:64px;border-radius:6px;flex-shrink:0" class="boek-omslag-<?= e($slug) ?>"></div>
                    <div style="flex:1">
                        <div style="font-weight:600;font-family:var(--font-kop)"><?= e($item['titel']) ?></div>
                        <div style="font-size:13px;color:var(--grijs)">door <?= e($item['auteur']) ?></div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                        <span style="font-weight:700">€<?= number_format($item['prijs'], 2, ',', '.') ?></span>
                        <a href="lezen.php?id=<?= $item['kookboek_id'] ?>" class="btn btn-primair btn-klein">Lezen</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <div style="display:flex;justify-content:space-between;padding-top:16px;font-weight:700;font-size:18px">
                <span>Totaal betaald</span>
                <span style="color:var(--oranje)">€<?= number_format($totaal, 2, ',', '.') ?></span>
            </div>
        </div>

        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a href="mijn-boeken.php" class="btn btn-primair btn-groot">Naar Mijn Bibliotheek</a>
            <a href="index.php" class="btn btn-grijs btn-groot">Verder Winkelen</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
