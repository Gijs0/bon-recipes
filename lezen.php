<?php
require_once 'includes/config.php';

if (!isIngelogd()) { header('Location: inloggen.php?redirect=' . urlencode($_SERVER['REQUEST_URI'])); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: mijn-boeken.php'); exit; }

if (!heeftGekocht($id)) {
    header('Location: boek.php?id=' . $id);
    exit;
}

$stmt = db()->prepare('SELECT k.*, c.naam AS categorie_naam, c.slug AS categorie_slug FROM kookboeken k LEFT JOIN categorieen c ON k.categorie_id = c.id WHERE k.id = ?');
$stmt->execute([$id]);
$boek = $stmt->fetch();
if (!$boek) { header('Location: mijn-boeken.php'); exit; }

$stmt = db()->prepare('SELECT * FROM hoofdstukken WHERE kookboek_id = ? ORDER BY volgorde');
$stmt->execute([$id]);
$hoofdstukken = $stmt->fetchAll();

$huidigHfdst = isset($_GET['h']) ? (int)$_GET['h'] : ($hoofdstukken[0]['id'] ?? 0);

$hfdstStmt = db()->prepare('SELECT * FROM hoofdstukken WHERE id = ? AND kookboek_id = ?');
$hfdstStmt->execute([$huidigHfdst, $id]);
$huidigHoofdstuk = $hfdstStmt->fetch();

if (!$huidigHoofdstuk && !empty($hoofdstukken)) {
    $huidigHoofdstuk = $hoofdstukken[0];
    $huidigHfdst = $huidigHoofdstuk['id'];
}

$hfdstIds = array_column($hoofdstukken, 'id');
$huidigIndex = array_search($huidigHfdst, $hfdstIds);
if ($huidigIndex === false) $huidigIndex = 0;
$vorigeId = $huidigIndex > 0 ? $hfdstIds[$huidigIndex - 1] : null;
$volgendeId = $huidigIndex < count($hfdstIds) - 1 ? $hfdstIds[$huidigIndex + 1] : null;

$slug = $boek['categorie_slug'] ?? 'standaard';
$afbeelding = $huidigHoofdstuk['afbeelding'] ?? null;

$voortgang = count($hfdstIds) > 0 ? round((($huidigIndex + 1) / count($hfdstIds)) * 100) : 0;

// Gebruikersgegevens voor watermerk
$gebruiker = getGebruiker();
$watermerkTekst = e($gebruiker['naam']) . ' · ' . e($gebruiker['email']);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lezen: <?= e($boek['titel']) ?> — <?= SITE_NAAM ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ===== BEVEILIGING: PRINTEN UITSCHAKELEN ===== */
        @media print {
            body { display: none !important; }
        }

        /* ===== BEVEILIGING: TEKST SELECTEREN BLOKKEREN ===== */
        .ereader-tekst {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* ===== WATERMERK ===== */
        .watermerk-laag {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
            overflow: hidden;
        }
        .watermerk-tekst {
            position: absolute;
            color: rgba(255, 255, 255, 0.045);
            font-size: 15px;
            font-family: Arial, sans-serif;
            font-weight: 600;
            white-space: nowrap;
            transform: rotate(-30deg);
            letter-spacing: 2px;
        }
    </style>
</head>
<body class="ereader-body">


<!-- Watermerk laag (onzichtbaar voor lezer, zichtbaar op screenshot) -->
<div class="watermerk-laag" id="watermerkLaag" aria-hidden="true"></div>

<!-- E-reader header -->
<header class="ereader-header">
    <div style="display:flex;align-items:center;gap:14px">
        <a href="mijn-boeken.php" class="ereader-btn" title="Terug naar bibliotheek">← Bibliotheek</a>
        <div class="ereader-titel"><?= e($boek['titel']) ?></div>
    </div>

    <div class="ereader-controles">
        <div class="lettergrootte-opties">
            <button class="lg-btn" onclick="setLettergrootte(15, this)" title="Klein">A</button>
            <button class="lg-btn actief" onclick="setLettergrootte(17, this)" title="Normaal">A</button>
            <button class="lg-btn" onclick="setLettergrootte(20, this)" title="Groot" style="font-size:16px">A</button>
        </div>

        <div class="ereader-voortgang"><?= $huidigIndex + 1 ?> / <?= count($hfdstIds) ?> hoofdstukken</div>

        <button id="voorleesKnop" class="ereader-btn" onclick="toggleVoorlezen()" title="Voorlezen">
            <svg id="voorleesIcoon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:5px;vertical-align:middle">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/>
                <path d="M19.07 4.93a10 10 0 0 1 0 14.14"/>
                <path d="M15.54 8.46a5 5 0 0 1 0 7.07"/>
            </svg>
            <span id="voorleesLabel">Voorlezen</span>
        </button>

        <a href="boek.php?id=<?= $id ?>" class="ereader-btn">Over dit boek</a>
    </div>
</header>

<!-- E-reader layout -->
<div class="ereader-layout">

    <!-- Inhoudsopgave zijbalk -->
    <aside class="ereader-zijbalk">
        <h3>Inhoudsopgave</h3>
        <?php foreach ($hoofdstukken as $i => $hfdst): ?>
            <a href="lezen.php?id=<?= $id ?>&h=<?= $hfdst['id'] ?>"
               class="hoofdstuk-item <?= $hfdst['id'] === $huidigHfdst ? 'actief' : '' ?>">
                <span class="hfdst-nr">Hoofdstuk <?= $i + 1 ?></span>
                <?= e($hfdst['titel']) ?>
            </a>
        <?php endforeach; ?>
    </aside>

    <!-- Leesinhoud -->
    <?php if ($afbeelding): ?>
    <!-- SPREAD: links recept, rechts foto -->
    <div class="boek-spread" id="ereaderInhoud">
        <div class="boek-pagina-links ereader-tekst" id="ereaderTekst">
            <?php if ($huidigHoofdstuk): ?>
                <span class="ereader-hoofdstuk-label">Hoofdstuk <?= $huidigIndex + 1 ?> van <?= count($hfdstIds) ?> — <?= e($huidigHoofdstuk['titel']) ?></span>
                <?= $huidigHoofdstuk['inhoud'] ?>
            <?php else: ?>
                <p style="color:#555;text-align:center;margin-top:80px">Geen hoofdstukken beschikbaar.</p>
            <?php endif; ?>
        </div>
        <div class="boek-pagina-rechts">
            <img src="<?= SITE_URL ?>/uploads/hoofdstukken/<?= e($afbeelding) ?>"
                 alt="<?= e($huidigHoofdstuk['titel'] ?? '') ?>">
        </div>
    </div>
    <?php else: ?>
    <!-- NORMAAL: enkel pagina zonder foto -->
    <div class="ereader-inhoud" id="ereaderInhoud">
        <div class="ereader-tekst" id="ereaderTekst">
            <?php if ($huidigHoofdstuk): ?>
                <span class="ereader-hoofdstuk-label">Hoofdstuk <?= $huidigIndex + 1 ?> van <?= count($hfdstIds) ?> — <?= e($huidigHoofdstuk['titel']) ?></span>
                <?= $huidigHoofdstuk['inhoud'] ?>
            <?php else: ?>
                <p style="color:#555;text-align:center;margin-top:80px">Geen hoofdstukken beschikbaar.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Footer met voortgangsbalk -->
<footer class="ereader-voet">
    <?php if ($vorigeId): ?>
        <a href="lezen.php?id=<?= $id ?>&h=<?= $vorigeId ?>" class="ereader-btn">← Vorige</a>
    <?php else: ?>
        <button class="ereader-btn" disabled>← Vorige</button>
    <?php endif; ?>

    <div class="voortgangs-balk">
        <div class="voortgangs-balk-vul" style="width:<?= $voortgang ?>%"></div>
    </div>
    <span style="font-size:13px;color:#666"><?= $voortgang ?>%</span>

    <?php if ($volgendeId): ?>
        <a href="lezen.php?id=<?= $id ?>&h=<?= $volgendeId ?>" class="ereader-btn">Volgende →</a>
    <?php else: ?>
        <button class="ereader-btn" disabled>Volgende →</button>
    <?php endif; ?>
</footer>

<script>
const WATERMERK = <?= json_encode($watermerkTekst) ?>;

// ===== WATERMERK GENEREREN =====
function bouwWatermerk() {
    const laag = document.getElementById('watermerkLaag');
    const breedte = window.innerWidth;
    const hoogte = window.innerHeight;
    laag.innerHTML = '';

    for (let y = -200; y < hoogte + 200; y += 160) {
        for (let x = -200; x < breedte + 200; x += 360) {
            const el = document.createElement('div');
            el.className = 'watermerk-tekst';
            el.textContent = WATERMERK;
            el.style.left = x + 'px';
            el.style.top = y + 'px';
            laag.appendChild(el);
        }
    }
}
bouwWatermerk();
window.addEventListener('resize', bouwWatermerk);

// ===== RECHTSKLIKKEN BLOKKEREN =====
document.getElementById('ereaderTekst').addEventListener('contextmenu', e => {
    e.preventDefault();
    return false;
});

// ===== KOPIËREN BLOKKEREN =====
document.getElementById('ereaderTekst').addEventListener('copy', e => {
    e.preventDefault();
    return false;
});

// ===== SNELTOETSEN BLOKKEREN (Ctrl+C, Ctrl+S, Ctrl+P, Ctrl+A) =====
document.addEventListener('keydown', e => {
    const ctrl = e.ctrlKey || e.metaKey;
    if (ctrl && ['c','s','p','a','u'].includes(e.key.toLowerCase())) {
        e.preventDefault();
        return false;
    }

    // Pijltjestoetsen voor navigatie
    if (e.key === 'ArrowLeft' && <?= $vorigeId ? 'true' : 'false' ?>) {
        window.location.href = 'lezen.php?id=<?= $id ?>&h=<?= $vorigeId ?>';
    }
    if (e.key === 'ArrowRight' && <?= $volgendeId ? 'true' : 'false' ?>) {
        window.location.href = 'lezen.php?id=<?= $id ?>&h=<?= $volgendeId ?>';
    }
});

// ===== DEVTOOLS DETECTIE (basis) =====
setInterval(() => {
    if (window.outerWidth - window.innerWidth > 160 ||
        window.outerHeight - window.innerHeight > 160) {
        document.getElementById('ereaderTekst').style.visibility = 'hidden';
    } else {
        document.getElementById('ereaderTekst').style.visibility = 'visible';
    }
}, 1000);

// ===== LETTERGROOTTE =====
function setLettergrootte(px, knop) {
    document.getElementById('ereaderTekst').style.fontSize = px + 'px';
    document.querySelectorAll('.lg-btn').forEach(btn => btn.classList.remove('actief'));
    knop.classList.add('actief');
    localStorage.setItem('ereaderLettergr', px);
}

window.addEventListener('DOMContentLoaded', function () {
    var opgeslagen = localStorage.getItem('ereaderLettergr');
    var tekst = document.getElementById('ereaderTekst');
    if (opgeslagen && tekst) tekst.style.fontSize = opgeslagen + 'px';
    var inhoud = document.getElementById('ereaderInhoud');
    if (inhoud) inhoud.scrollTop = 0;
});

// ===== VOORLEZEN (Web Speech API) =====
var _leestBezig   = false;
var _keepAlive    = null;
var _zinnen       = [];
var _zinIndex     = 0;

// Splits lange tekst in stukken van max 200 tekens op zinsgrenzen
function splitTekst(tekst) {
    var delen = [];
    var zin   = '';
    tekst.split(/(?<=[.!?])\s+/).forEach(function(stuk) {
        if ((zin + stuk).length > 200) {
            if (zin) delen.push(zin.trim());
            zin = stuk;
        } else {
            zin += (zin ? ' ' : '') + stuk;
        }
    });
    if (zin.trim()) delen.push(zin.trim());
    return delen.length ? delen : [tekst];
}

function vindNlStem() {
    var stemmen = window.speechSynthesis.getVoices();
    return stemmen.find(function(s) { return s.lang === 'nl-NL'; })
        || stemmen.find(function(s) { return s.lang.startsWith('nl'); })
        || null;
}

function spreekZin(index) {
    if (index >= _zinnen.length) { resetVoorleesKnop(); return; }

    var u = new SpeechSynthesisUtterance(_zinnen[index]);
    u.lang  = 'nl-NL';
    u.rate  = 0.9;
    u.pitch = 1;
    var stem = vindNlStem();
    if (stem) u.voice = stem;

    u.onend   = function() { if (_leestBezig) spreekZin(index + 1); };
    u.onerror = function() { resetVoorleesKnop(); };

    window.speechSynthesis.speak(u);
}

function toggleVoorlezen() {
    if (!('speechSynthesis' in window)) {
        alert('Voorlezen wordt niet ondersteund. Gebruik Chrome of Edge.');
        return;
    }
    if (_leestBezig) {
        stopVoorlezen();
        return;
    }

    var el   = document.getElementById('ereaderTekst');
    var ruwe = el ? (el.innerText || el.textContent || '') : '';
    // Verwijder witruimte-rommel en korte regels (paginanummers etc.)
    var tekst = ruwe.replace(/\s+/g, ' ').trim();
    if (!tekst) return;

    window.speechSynthesis.cancel();
    _zinnen   = splitTekst(tekst);
    _zinIndex = 0;
    _leestBezig = true;

    document.getElementById('voorleesLabel').textContent = 'Stop';
    document.getElementById('voorleesKnop').style.borderColor = 'rgba(200,165,90,.7)';
    document.getElementById('voorleesKnop').style.color = 'var(--goud)';

    // Chrome-bug: synthesis stopt soms stilletjes — keepalive elke 10s
    _keepAlive = setInterval(function() {
        if (!_leestBezig) { clearInterval(_keepAlive); return; }
        if (window.speechSynthesis.paused)  window.speechSynthesis.resume();
        if (!window.speechSynthesis.speaking && !window.speechSynthesis.pending) {
            // Iets ging mis — stop netjes
            resetVoorleesKnop();
        }
    }, 10000);

    // Wacht op stemmen als ze nog niet geladen zijn
    if (window.speechSynthesis.getVoices().length === 0) {
        window.speechSynthesis.onvoiceschanged = function() { spreekZin(0); };
    } else {
        spreekZin(0);
    }
}

function stopVoorlezen() {
    window.speechSynthesis.cancel();
    resetVoorleesKnop();
}

function resetVoorleesKnop() {
    _leestBezig = false;
    _zinnen     = [];
    clearInterval(_keepAlive);
    var knop = document.getElementById('voorleesKnop');
    if (!knop) return;
    document.getElementById('voorleesLabel').textContent = 'Voorlezen';
    knop.style.borderColor = '';
    knop.style.color = '';
}

window.addEventListener('beforeunload', function() { window.speechSynthesis.cancel(); });

</script>

</body>
</html>
