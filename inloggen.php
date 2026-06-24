<?php
$paginaTitel = 'Inloggen';
require_once 'includes/config.php';

if (isIngelogd()) { header('Location: index.php'); exit; }

$fout = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

// Brute-force beveiliging: max 5 pogingen per 15 minuten per IP
$ip = $_SERVER['REMOTE_ADDR'];
$pogingSleutel = 'login_pogingen_' . md5($ip);
$blokkeerSleutel = 'login_geblokkeerd_' . md5($ip);

if (!isset($_SESSION[$pogingSleutel])) $_SESSION[$pogingSleutel] = 0;
if (!isset($_SESSION[$blokkeerSleutel])) $_SESSION[$blokkeerSleutel] = 0;

$isGeblokkeerd = $_SESSION[$blokkeerSleutel] > time();
$pogingen = $_SESSION[$pogingSleutel];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();

    if ($isGeblokkeerd) {
        $wachtTijd = ceil(($_SESSION[$blokkeerSleutel] - time()) / 60);
        $fout = "Te veel mislukte pogingen. Probeer het over {$wachtTijd} minuut(en) opnieuw.";
    } else {
        $email = trim($_POST['email'] ?? '');
        $wachtwoord = $_POST['wachtwoord'] ?? '';

        if (!$email || !$wachtwoord) {
            $fout = 'Vul alle velden in.';
        } else {
            $stmt = db()->prepare('SELECT id, naam, wachtwoord FROM gebruikers WHERE email = ?');
            $stmt->execute([$email]);
            $gebruiker = $stmt->fetch();

            if ($gebruiker && password_verify($wachtwoord, $gebruiker['wachtwoord'])) {
                // Geslaagd: teller resetten
                $_SESSION[$pogingSleutel] = 0;
                $_SESSION[$blokkeerSleutel] = 0;
                session_regenerate_id(true);
                $_SESSION['gebruiker_id'] = $gebruiker['id'];
                $_SESSION['melding'] = 'Welkom terug, ' . $gebruiker['naam'] . '!';
                header('Location: ' . $redirect);
                exit;
            } else {
                // Mislukt: poging bijhouden
                $_SESSION[$pogingSleutel]++;
                if ($_SESSION[$pogingSleutel] >= 5) {
                    $_SESSION[$blokkeerSleutel] = time() + (15 * 60); // 15 minuten blokkeren
                    $_SESSION[$pogingSleutel] = 0;
                    $fout = 'Te veel mislukte pogingen. Je bent 15 minuten geblokkeerd.';
                } else {
                    $resterend = 5 - $_SESSION[$pogingSleutel];
                    $fout = 'E-mailadres of wachtwoord is onjuist. Nog ' . $resterend . ' poging(en) over.';
                }
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-kaart">
        <div class="auth-kop">
            <h1>Inloggen</h1>
            <p>Welkom terug bij <?= SITE_NAAM ?></p>
        </div>

        <?php if ($fout): ?>
            <div class="melding melding-fout"><?= e($fout) ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['melding'])): ?>
            <div class="melding melding-succes"><?= e($_SESSION['melding']) ?></div>
            <?php unset($_SESSION['melding']); ?>
        <?php endif; ?>

        <form method="POST" novalidate>
            <?= csrfVeld() ?>
            <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
            <div class="form-groep">
                <label for="email">E-mailadres</label>
                <input type="email" id="email" name="email" placeholder="jan@voorbeeld.nl" value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-groep">
                <label for="wachtwoord">Wachtwoord</label>
                <div class="wachtwoord-veld">
                    <input type="password" id="wachtwoord" name="wachtwoord" placeholder="Jouw wachtwoord" required>
                    <button type="button" class="toggle-ww" onclick="toggleWachtwoord('wachtwoord')">Toon</button>
                </div>
            </div>
            <div style="text-align:right;margin-bottom:20px">
                <a href="wachtwoord-vergeten.php" style="font-size:14px;color:var(--grijs)">Wachtwoord vergeten?</a>
            </div>
            <button type="submit" class="btn btn-primair btn-blok btn-groot">Inloggen</button>
        </form>

        <div class="auth-voet">
            Nog geen account? <a href="registreren.php">Registreren</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
