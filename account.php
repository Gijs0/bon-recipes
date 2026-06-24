<?php
$paginaTitel = 'Mijn Account';
require_once 'includes/config.php';
if (!isIngelogd()) { header('Location: inloggen.php'); exit; }

$gebruiker = getGebruiker();
$succes = '';
$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $actie = $_POST['actie'] ?? '';

    if ($actie === 'profiel') {
        $naam = trim($_POST['naam'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if (!$naam || !$email) {
            $fout = 'Naam en e-mail zijn verplicht.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $fout = 'Ongeldig e-mailadres.';
        } else {
            $check = db()->prepare('SELECT id FROM gebruikers WHERE email = ? AND id != ?');
            $check->execute([$email, $gebruiker['id']]);
            if ($check->fetch()) {
                $fout = 'Dit e-mailadres is al in gebruik.';
            } else {
                db()->prepare('UPDATE gebruikers SET naam = ?, email = ? WHERE id = ?')
                    ->execute([$naam, $email, $gebruiker['id']]);
                $succes = 'Profiel bijgewerkt.';
                $gebruiker = getGebruiker();
            }
        }
    }

    if ($actie === 'wachtwoord') {
        $huidig = $_POST['huidig_wachtwoord'] ?? '';
        $nieuw = $_POST['nieuw_wachtwoord'] ?? '';
        $bevestig = $_POST['bevestig_wachtwoord'] ?? '';

        $stmt = db()->prepare('SELECT wachtwoord FROM gebruikers WHERE id = ?');
        $stmt->execute([$gebruiker['id']]);
        $rij = $stmt->fetch();

        if (!password_verify($huidig, $rij['wachtwoord'])) {
            $fout = 'Huidig wachtwoord is onjuist.';
        } elseif (strlen($nieuw) < 8) {
            $fout = 'Nieuw wachtwoord moet minimaal 8 tekens zijn.';
        } elseif ($nieuw !== $bevestig) {
            $fout = 'Wachtwoorden komen niet overeen.';
        } else {
            db()->prepare('UPDATE gebruikers SET wachtwoord = ? WHERE id = ?')
                ->execute([password_hash($nieuw, PASSWORD_DEFAULT), $gebruiker['id']]);
            $succes = 'Wachtwoord succesvol gewijzigd.';
        }
    }
}

require_once 'includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <div class="account-grid">
            <!-- Zijbalk -->
            <div class="account-zijbalk">
                <div style="text-align:center;padding:20px 0 24px">
                    <div style="width:72px;height:72px;border-radius:50%;background:var(--oranje);display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto 12px">
                        <?= mb_strtoupper(mb_substr($gebruiker['naam'], 0, 1)) ?>
                    </div>
                    <div style="font-weight:600"><?= e($gebruiker['naam']) ?></div>
                    <div style="font-size:13px;color:var(--grijs)"><?= e($gebruiker['email']) ?></div>
                </div>
                <nav class="account-nav">
                    <a href="account.php" class="actief">Account instellingen</a>
                    <a href="mijn-boeken.php">Mijn Bibliotheek</a>
                    <a href="bestellingen.php">Bestellingen</a>
                    <a href="uitloggen.php" style="color:var(--fout)">Uitloggen</a>
                </nav>
            </div>

            <!-- Inhoud -->
            <div class="account-inhoud">
                <?php if ($succes): ?>
                    <div class="melding melding-succes"><?= e($succes) ?></div>
                <?php endif; ?>
                <?php if ($fout): ?>
                    <div class="melding melding-fout"><?= e($fout) ?></div>
                <?php endif; ?>

                <!-- Profiel -->
                <h2>Profiel bewerken</h2>
                <form method="POST" style="max-width:480px">
                    <?= csrfVeld() ?>
                    <input type="hidden" name="actie" value="profiel">
                    <div class="form-groep">
                        <label>Naam</label>
                        <input type="text" name="naam" value="<?= e($gebruiker['naam']) ?>" required>
                    </div>
                    <div class="form-groep">
                        <label>E-mailadres</label>
                        <input type="email" name="email" value="<?= e($gebruiker['email']) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primair">Opslaan</button>
                </form>

                <hr style="border:none;border-top:1px solid var(--rand);margin:36px 0">

                <!-- Wachtwoord -->
                <h2>Wachtwoord wijzigen</h2>
                <form method="POST" style="max-width:480px">
                    <?= csrfVeld() ?>
                    <input type="hidden" name="actie" value="wachtwoord">
                    <div class="form-groep">
                        <label>Huidig wachtwoord</label>
                        <div class="wachtwoord-veld">
                            <input type="password" id="huidig_wachtwoord" name="huidig_wachtwoord" required>
                            <button type="button" class="toggle-ww" onclick="toggleWachtwoord('huidig_wachtwoord')">Toon</button>
                        </div>
                    </div>
                    <div class="form-groep">
                        <label>Nieuw wachtwoord</label>
                        <div class="wachtwoord-veld">
                            <input type="password" id="nieuw_wachtwoord" name="nieuw_wachtwoord" required>
                            <button type="button" class="toggle-ww" onclick="toggleWachtwoord('nieuw_wachtwoord')">Toon</button>
                        </div>
                    </div>
                    <div class="form-groep">
                        <label>Bevestig nieuw wachtwoord</label>
                        <div class="wachtwoord-veld">
                            <input type="password" id="bevestig_wachtwoord" name="bevestig_wachtwoord" required>
                            <button type="button" class="toggle-ww" onclick="toggleWachtwoord('bevestig_wachtwoord')">Toon</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primair">Wachtwoord wijzigen</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
