<?php
// Database configuratie — pas deze waarden aan voor jouw XAMPP/server
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kookboeken_db');

define('SITE_NAAM', 'BON Recipes');
define('SITE_URL', 'http://localhost/kookboeken');

// ===== BEVEILIGINGSHEADERS =====
header('X-Frame-Options: DENY');                          // voorkomt clickjacking
header('X-Content-Type-Options: nosniff');               // voorkomt MIME-sniffing
header('X-XSS-Protection: 1; mode=block');               // XSS filter in browser
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

// Sessie starten
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== SESSIE VERLOOPT NA 2 UUR INACTIVITEIT =====
define('SESSIE_TIMEOUT', 7200); // 2 uur in seconden
if (isset($_SESSION['gebruiker_id'])) {
    if (isset($_SESSION['laatste_activiteit']) && (time() - $_SESSION['laatste_activiteit']) > SESSIE_TIMEOUT) {
        session_unset();
        session_destroy();
        session_start();
        session_regenerate_id(true);
    } else {
        $_SESSION['laatste_activiteit'] = time();
    }
}

// Database verbinding via PDO
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        } catch (PDOException $e) {
            die('<div style="padding:20px;background:#fee;border:1px solid red;margin:20px;font-family:sans-serif;">
                <strong>Database fout:</strong> Kan geen verbinding maken.<br>
                Controleer of XAMPP/MySQL actief is en de database bestaat.<br>
                <small>' . htmlspecialchars($e->getMessage()) . '</small>
            </div>');
        }
    }
    return $pdo;
}

function isIngelogd(): bool {
    return isset($_SESSION['gebruiker_id']);
}

function getGebruiker(): ?array {
    if (!isIngelogd()) return null;
    $stmt = db()->prepare('SELECT id, naam, email, is_admin FROM gebruikers WHERE id = ?');
    $stmt->execute([$_SESSION['gebruiker_id']]);
    return $stmt->fetch() ?: null;
}

function isAdmin(): bool {
    if (!isIngelogd()) return false;
    $stmt = db()->prepare('SELECT is_admin FROM gebruikers WHERE id = ?');
    $stmt->execute([$_SESSION['gebruiker_id']]);
    $rij = $stmt->fetch();
    return $rij && (bool)$rij['is_admin'];
}

function vereisAdmin(): void {
    if (!isIngelogd()) {
        header('Location: ' . SITE_URL . '/inloggen.php');
        exit;
    }
    if (!isAdmin()) {
        http_response_code(403);
        die('
            <div style="font-family:sans-serif;text-align:center;padding:80px 20px">
                <h2>Toegang geweigerd</h2>
                <p style="color:#666">Je hebt geen toegang tot deze pagina.</p>
                <a href="' . SITE_URL . '/index.php" style="color:#E8651A">← Terug naar website</a>
            </div>
        ');
    }
}

function heeftGekocht(int $kookboekId): bool {
    if (!isIngelogd()) return false;
    $stmt = db()->prepare('SELECT id FROM aankopen WHERE gebruiker_id = ? AND kookboek_id = ?');
    $stmt->execute([$_SESSION['gebruiker_id'], $kookboekId]);
    return (bool) $stmt->fetch();
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ===== CSRF BEVEILIGING =====
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfVeld(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function controleerCsrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die('
            <div style="font-family:sans-serif;text-align:center;padding:80px 20px">
                <h2>Ongeldige aanvraag</h2>
                <p style="color:#666">Beveiligingsfout. Ga terug en probeer opnieuw.</p>
                <a href="javascript:history.back()" style="color:#E8651A">← Terug</a>
            </div>
        ');
    }
}
