<?php
$paginaTitel = 'Admin Dashboard';
require_once '../includes/config.php';
vereisAdmin();

// Statistieken
$aantalGebruikers = db()->query('SELECT COUNT(*) FROM gebruikers')->fetchColumn();
$aantalBoeken = db()->query('SELECT COUNT(*) FROM kookboeken')->fetchColumn();
$aantalAankopen = db()->query('SELECT COUNT(*) FROM aankopen')->fetchColumn();
$totaalOmzet = db()->query('SELECT COALESCE(SUM(totaal),0) FROM bestellingen WHERE status="betaald"')->fetchColumn();

// Recente aankopen
$recenteAankopen = db()->query('
    SELECT a.aankoop_datum, g.naam AS gebruiker, g.email, k.titel
    FROM aankopen a
    JOIN gebruikers g ON a.gebruiker_id = g.id
    JOIN kookboeken k ON a.kookboek_id = k.id
    ORDER BY a.aankoop_datum DESC
    LIMIT 10
')->fetchAll();

require_once '../includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <h1 style="font-size:32px;margin-bottom:32px">Admin Dashboard</h1>

        <!-- Statistieken -->
        <div class="statistieken-raster">
            <div class="stat-kaart">
                <div class="stat-getal"><?= $aantalGebruikers ?></div>
                <div class="stat-label">Gebruikers</div>
            </div>
            <div class="stat-kaart">
                <div class="stat-getal"><?= $aantalBoeken ?></div>
                <div class="stat-label">Kookboeken</div>
            </div>
            <div class="stat-kaart">
                <div class="stat-getal"><?= $aantalAankopen ?></div>
                <div class="stat-label">Aankopen</div>
            </div>
            <div class="stat-kaart">
                <div class="stat-getal">€<?= number_format($totaalOmzet, 0, ',', '.') ?></div>
                <div class="stat-label">Totale omzet</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 240px;gap:24px">
            <!-- Recente aankopen -->
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--schaduw);padding:24px">
                <h3 style="font-size:20px;margin-bottom:20px">Recente Aankopen</h3>
                <table style="width:100%;border-collapse:collapse;font-size:14px">
                    <thead>
                        <tr style="border-bottom:2px solid var(--rand)">
                            <th style="text-align:left;padding:8px 0;color:var(--grijs);font-weight:600">Gebruiker</th>
                            <th style="text-align:left;padding:8px 0;color:var(--grijs);font-weight:600">Boek</th>
                            <th style="text-align:left;padding:8px 0;color:var(--grijs);font-weight:600">Datum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recenteAankopen as $r): ?>
                            <tr style="border-bottom:1px solid var(--rand)">
                                <td style="padding:10px 0">
                                    <div style="font-weight:500"><?= e($r['gebruiker']) ?></div>
                                    <div style="color:var(--grijs);font-size:12px"><?= e($r['email']) ?></div>
                                </td>
                                <td style="padding:10px 0"><?= e($r['titel']) ?></td>
                                <td style="padding:10px 0;color:var(--grijs)"><?= date('d-m-Y', strtotime($r['aankoop_datum'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recenteAankopen)): ?>
                            <tr><td colspan="3" style="padding:20px 0;color:var(--grijs);text-align:center">Nog geen aankopen</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Snelkoppelingen -->
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--schaduw);padding:24px">
                <h3 style="font-size:18px;margin-bottom:16px">Beheer</h3>
                <div style="display:flex;flex-direction:column;gap:10px">
                    <a href="boeken.php" class="btn btn-primair btn-blok">Boeken beheren</a>
                    <a href="hoofdstukken.php" class="btn btn-primair btn-blok">Hoofdstukken beheren</a>
                    <a href="gebruikers.php" class="btn btn-grijs btn-blok">Gebruikers</a>
                    <a href="../index.php" class="btn btn-outline btn-blok">← Naar website</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
