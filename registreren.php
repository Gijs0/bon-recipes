<?php
$paginaTitel = 'Registreren';
require_once 'includes/config.php';

if (isIngelogd()) { header('Location: index.php'); exit; }

$fout = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $naam = trim($_POST['naam'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $wachtwoord = $_POST['wachtwoord'] ?? '';
    $bevestig = $_POST['wachtwoord_bevestig'] ?? '';

    if (!$naam || !$email || !$wachtwoord) {
        $fout = 'Vul alle velden in.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fout = 'Voer een geldig e-mailadres in.';
    } elseif (strlen($wachtwoord) < 8) {
        $fout = 'Wachtwoord moet minimaal 8 tekens bevatten.';
    } elseif ($wachtwoord !== $bevestig) {
        $fout = 'Wachtwoorden komen niet overeen.';
    } else {
        $check = db()->prepare('SELECT id FROM gebruikers WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $fout = 'Er bestaat al een account met dit e-mailadres.';
        } else {
            $hash = password_hash($wachtwoord, PASSWORD_DEFAULT);
            $ins = db()->prepare('INSERT INTO gebruikers (naam, email, wachtwoord) VALUES (?, ?, ?)');
            $ins->execute([$naam, $email, $hash]);
            session_regenerate_id(true); // voorkomt sessie-fixatie
            $_SESSION['gebruiker_id'] = db()->lastInsertId();
            $_SESSION['melding'] = 'Welkom, ' . $naam . '! Je account is aangemaakt.';
            header('Location: index.php');
            exit;
        }
    }
}

require_once 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-kaart">
        <div class="auth-kop">
            <h1>Account aanmaken</h1>
            <p>Begin vandaag met lezen</p>
        </div>

        <?php if ($fout): ?>
            <div class="melding melding-fout"><?= e($fout) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <?= csrfVeld() ?>
            <div class="form-groep">
                <label for="naam">Volledige naam</label>
                <input type="text" id="naam" name="naam" placeholder="Jan Janssen" value="<?= e($_POST['naam'] ?? '') ?>" required>
            </div>
            <div class="form-groep">
                <label for="email">E-mailadres</label>
                <input type="email" id="email" name="email" placeholder="jan@voorbeeld.nl" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-groep">
                <label for="wachtwoord">Wachtwoord <small style="color:var(--grijs)">(min. 8 tekens)</small></label>
                <div class="wachtwoord-veld">
                    <input type="password" id="wachtwoord" name="wachtwoord" placeholder="Kies een sterk wachtwoord" required>
                    <button type="button" class="toggle-ww" onclick="toggleWachtwoord('wachtwoord')">Toon</button>
                </div>
            </div>
            <div class="form-groep">
                <label for="wachtwoord_bevestig">Wachtwoord bevestigen</label>
                <div class="wachtwoord-veld">
                    <input type="password" id="wachtwoord_bevestig" name="wachtwoord_bevestig" placeholder="Herhaal je wachtwoord" required>
                    <button type="button" class="toggle-ww" onclick="toggleWachtwoord('wachtwoord_bevestig')">Toon</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primair btn-blok btn-groot">Account aanmaken</button>
        </form>

        <div class="auth-voet">
            Al een account? <a href="inloggen.php">Inloggen</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
