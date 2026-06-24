<?php
$paginaTitel = 'Wachtwoord vergeten';
require_once 'includes/config.php';
if (isIngelogd()) { header('Location: index.php'); exit; }

$bericht = '';
$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fout = 'Voer een geldig e-mailadres in.';
    } else {
        $stmt = db()->prepare('SELECT id FROM gebruikers WHERE email = ?');
        $stmt->execute([$email]);
        // Altijd hetzelfde bericht tonen (security best practice)
        $bericht = 'Als er een account bestaat voor dit e-mailadres, ontvang je binnen enkele minuten een e-mail met instructies.';
        // In een echt project: genereer een reset-token en stuur een e-mail
    }
}

require_once 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-kaart">
        <div class="auth-kop">
            <h1>Wachtwoord vergeten</h1>
            <p>Voer je e-mailadres in om je wachtwoord te resetten</p>
        </div>

        <?php if ($bericht): ?>
            <div class="melding melding-succes"><?= e($bericht) ?></div>
            <div style="text-align:center;margin-top:16px">
                <a href="inloggen.php" class="btn btn-grijs">Terug naar inloggen</a>
            </div>
        <?php elseif ($fout): ?>
            <div class="melding melding-fout"><?= e($fout) ?></div>
        <?php endif; ?>

        <?php if (!$bericht): ?>
            <form method="POST" novalidate>
                <div class="form-groep">
                    <label for="email">E-mailadres</label>
                    <input type="email" id="email" name="email" placeholder="jan@voorbeeld.nl" required autofocus>
                </div>
                <button type="submit" class="btn btn-primair btn-blok">Reset link verzenden</button>
            </form>
            <div class="auth-voet">
                <a href="inloggen.php">Terug naar inloggen</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
