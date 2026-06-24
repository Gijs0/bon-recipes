<?php
$paginaTitel = 'Winkelwagen';
require_once 'includes/config.php';

if (!isIngelogd()) { header('Location: inloggen.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $actie = $_POST['actie'] ?? '';
    $kookboekId = (int)($_POST['kookboek_id'] ?? 0);

    if ($actie === 'toevoegen' && $kookboekId) {
        if (!isset($_SESSION['winkelwagen'])) $_SESSION['winkelwagen'] = [];
        if (!in_array($kookboekId, $_SESSION['winkelwagen'])) {
            $_SESSION['winkelwagen'][] = $kookboekId;
        }
        header('Location: winkelwagen.php');
        exit;
    }

    if ($actie === 'direct' && $kookboekId) {
        if (!isset($_SESSION['winkelwagen'])) $_SESSION['winkelwagen'] = [];
        if (!in_array($kookboekId, $_SESSION['winkelwagen'])) {
            $_SESSION['winkelwagen'][] = $kookboekId;
        }
        header('Location: afrekenen.php');
        exit;
    }

    if ($actie === 'verwijderen' && $kookboekId) {
        $_SESSION['winkelwagen'] = array_filter(
            $_SESSION['winkelwagen'] ?? [],
            fn($id) => $id !== $kookboekId
        );
        $_SESSION['winkelwagen'] = array_values($_SESSION['winkelwagen']);
        header('Location: winkelwagen.php');
        exit;
    }

    if ($actie === 'leegmaken') {
        $_SESSION['winkelwagen'] = [];
        header('Location: winkelwagen.php');
        exit;
    }
}

$wagen = $_SESSION['winkelwagen'] ?? [];
$boeken = [];
$totaal = 0;

if (!empty($wagen)) {
    $placeholders = implode(',', array_fill(0, count($wagen), '?'));
    $stmt = db()->prepare("
        SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug
        FROM kookboeken k
        LEFT JOIN categorieen c ON k.categorie_id = c.id
        WHERE k.id IN ($placeholders)
    ");
    $stmt->execute($wagen);
    $boeken = $stmt->fetchAll();
    foreach ($boeken as $b) $totaal += $b['prijs'];
}

require_once 'includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <h1 style="font-size:32px;margin-bottom:32px">Winkelwagen</h1>

        <?php if (empty($boeken)): ?>
            <div class="leeg-staat">
                <h3>Je winkelwagen is leeg</h3>
                <p>Voeg kookboeken toe uit onze catalogus.</p>
                <a href="index.php" class="btn btn-primair" style="margin-top:20px">Naar Catalogus</a>
            </div>
        <?php else: ?>
            <div class="winkelwagen-grid">
                <!-- Items -->
                <div>
                    <div class="ww-items">
                        <?php foreach ($boeken as $boek):
                            $slug = $boek['categorie_slug'] ?? 'standaard';
                        ?>
                            <div class="ww-item">
                                <div class="ww-item-omslag boek-omslag-<?= e($slug) ?>">
                                    <div class="omslag-tekst"><?= e($boek['titel']) ?></div>
                                </div>
                                <div class="ww-item-info">
                                    <div class="ww-item-titel"><?= e($boek['titel']) ?></div>
                                    <div class="ww-item-auteur">door <?= e($boek['auteur']) ?></div>
                                </div>
                                <div class="ww-item-prijs">€<?= number_format($boek['prijs'], 2, ',', '.') ?></div>
                                <form method="POST" style="margin:0">
                                    <?= csrfVeld() ?>
                                    <input type="hidden" name="actie" value="verwijderen">
                                    <input type="hidden" name="kookboek_id" value="<?= $boek['id'] ?>">
                                    <button type="submit" class="ww-item-verwijder" title="Verwijderen">×</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="margin-top:16px">
                        <form method="POST">
                            <?= csrfVeld() ?>
                            <input type="hidden" name="actie" value="leegmaken">
                            <button type="submit" class="btn btn-grijs btn-klein" onclick="return confirm('Winkelwagen leegmaken?')">Leegmaken</button>
                        </form>
                    </div>
                </div>

                <!-- Samenvatting -->
                <div class="betalings-kaart">
                    <h3>Overzicht</h3>
                    <?php foreach ($boeken as $b): ?>
                        <div class="totaal-rij">
                            <span><?= e($b['titel']) ?></span>
                            <span>€<?= number_format($b['prijs'], 2, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="totaal-rij eindtotaal">
                        <span>Totaal</span>
                        <span>€<?= number_format($totaal, 2, ',', '.') ?></span>
                    </div>
                    <div style="margin-top:20px;display:flex;flex-direction:column;gap:10px">
                        <a href="afrekenen.php" class="btn btn-primair btn-blok btn-groot">Afrekenen</a>
                        <a href="index.php" class="btn btn-grijs btn-blok">Verder winkelen</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
