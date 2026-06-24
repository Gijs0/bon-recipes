<?php
$paginaTitel = 'Afrekenen';
require_once 'includes/config.php';

if (!isIngelogd()) { header('Location: inloggen.php'); exit; }

$gebruiker = getGebruiker();
$wagen = $_SESSION['winkelwagen'] ?? [];

if (empty($wagen)) { header('Location: winkelwagen.php'); exit; }

$placeholders = implode(',', array_fill(0, count($wagen), '?'));
$stmt = db()->prepare("
    SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug
    FROM kookboeken k LEFT JOIN categorieen c ON k.categorie_id = c.id
    WHERE k.id IN ($placeholders)
");
$stmt->execute($wagen);
$boeken = $stmt->fetchAll();
$totaal = array_sum(array_column($boeken, 'prijs'));

$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $betaalMethode = $_POST['betaal_methode'] ?? '';
    if (!$betaalMethode) {
        $fout = 'Kies een betaalmethode.';
    } else {
        try {
            $pdo = db();
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('INSERT INTO bestellingen (gebruiker_id, totaal, status) VALUES (?, ?, "betaald")');
            $stmt->execute([$_SESSION['gebruiker_id'], $totaal]);
            $bestellingId = $pdo->lastInsertId();

            foreach ($boeken as $boek) {
                $stmt = $pdo->prepare('INSERT INTO bestelling_items (bestelling_id, kookboek_id, prijs) VALUES (?, ?, ?)');
                $stmt->execute([$bestellingId, $boek['id'], $boek['prijs']]);

                $stmt = $pdo->prepare('INSERT IGNORE INTO aankopen (gebruiker_id, kookboek_id, prijs_betaald) VALUES (?, ?, ?)');
                $stmt->execute([$_SESSION['gebruiker_id'], $boek['id'], $boek['prijs']]);
            }

            $pdo->commit();
            $_SESSION['winkelwagen'] = [];
            $_SESSION['laatste_bestelling'] = $bestellingId;
            header('Location: bestelling-bevestiging.php');
            exit;
        } catch (Exception $e) {
            db()->rollBack();
            $fout = 'Er ging iets mis bij het verwerken van je bestelling. Probeer het opnieuw.';
        }
    }
}

require_once 'includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <div class="broodkruimel">
            <a href="winkelwagen.php">Winkelwagen</a> › <span>Afrekenen</span>
        </div>

        <h1 style="font-size:32px;margin:16px 0 32px">Afrekenen</h1>

        <?php if ($fout): ?>
            <div class="melding melding-fout"><?= e($fout) ?></div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 340px;gap:32px">
            <!-- Betaalformulier -->
            <div>
                <!-- Klantgegevens -->
                <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--rand);padding:28px;margin-bottom:24px">
                    <h3 style="font-size:18px;margin-bottom:20px">Klantgegevens</h3>
                    <div style="background:var(--achtergrond);border:1px solid var(--rand);border-radius:var(--radius);padding:16px">
                        <strong><?= e($gebruiker['naam']) ?></strong><br>
                        <span style="color:var(--grijs)"><?= e($gebruiker['email']) ?></span>
                    </div>
                </div>

                <!-- Betaalmethode -->
                <form method="POST">
                    <?= csrfVeld() ?>
                    <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--rand);padding:28px">
                        <h3 style="font-size:18px;margin-bottom:8px">Betaalmethode</h3>
                        <p style="color:var(--grijs);font-size:14px;margin-bottom:20px">
                            Dit is een demo — geen echte betaling wordt verwerkt.
                        </p>

                        <?php
                        $methoden = [
                            'ideal'      => ['iDEAL',      'Betaal via je bank'],
                            'creditcard' => ['Creditcard', 'Visa, Mastercard, American Express'],
                            'paypal'     => ['PayPal',     'Betaal met je PayPal account'],
                        ];
                        foreach ($methoden as $key => [$naam, $sub]):
                        ?>
                            <label style="display:flex;align-items:center;gap:16px;padding:14px;border:1.5px solid var(--rand);border-radius:var(--radius);cursor:pointer;margin-bottom:10px;transition:border-color .2s" class="betaal-optie">
                                <input type="radio" name="betaal_methode" value="<?= $key ?>" style="accent-color:var(--oranje)">
                                <div>
                                    <div style="font-weight:600"><?= $naam ?></div>
                                    <div style="font-size:13px;color:var(--grijs)"><?= $sub ?></div>
                                </div>
                            </label>
                        <?php endforeach; ?>

                        <button type="submit" class="btn btn-primair btn-blok btn-groot" style="margin-top:24px">
                            Bevestig bestelling — €<?= number_format($totaal, 2, ',', '.') ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Samenvatting -->
            <div class="betalings-kaart">
                <h3>Jouw bestelling</h3>
                <?php foreach ($boeken as $boek):
                    $slug = $boek['categorie_slug'] ?? 'standaard';
                ?>
                    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--rand)">
                        <div style="width:40px;height:52px;border-radius:4px;flex-shrink:0" class="boek-omslag-<?= e($slug) ?>"></div>
                        <div style="flex:1;font-size:14px">
                            <div style="font-weight:600"><?= e($boek['titel']) ?></div>
                            <div style="color:var(--grijs)">door <?= e($boek['auteur']) ?></div>
                        </div>
                        <div style="font-weight:600">€<?= number_format($boek['prijs'], 2, ',', '.') ?></div>
                    </div>
                <?php endforeach; ?>

                <div class="totaal-rij eindtotaal">
                    <span>Totaal</span>
                    <span>€<?= number_format($totaal, 2, ',', '.') ?></span>
                </div>

                <div style="margin-top:16px;font-size:13px;color:var(--grijs);line-height:1.8">
                    Veilige verbinding<br>
                    Directe toegang na betaling
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
