<?php
$paginaTitel = 'Hoofdstukken beheren';
require_once '../includes/config.php';
vereisAdmin();

$succes = '';
$fout = '';

$boekId = isset($_GET['boek_id']) ? (int)$_GET['boek_id'] : 0;

// Verwijder hoofdstuk
if (isset($_GET['verwijder'])) {
    $delId = (int)$_GET['verwijder'];
    // Verwijder ook de afbeelding
    $hStmt = db()->prepare('SELECT afbeelding FROM hoofdstukken WHERE id = ? AND kookboek_id = ?');
    $hStmt->execute([$delId, $boekId]);
    $oudeImg = $hStmt->fetchColumn();
    if ($oudeImg && file_exists('../uploads/hoofdstukken/' . $oudeImg)) {
        unlink('../uploads/hoofdstukken/' . $oudeImg);
    }
    db()->prepare('DELETE FROM hoofdstukken WHERE id = ? AND kookboek_id = ?')->execute([$delId, $boekId]);
    header('Location: hoofdstukken.php?boek_id=' . $boekId . '&succes=1');
    exit;
}

// Helper: sla afbeelding op
function slaAfbeeldingOp(): ?string {
    if (empty($_FILES['afbeelding']['name'])) return null;
    $file = $_FILES['afbeelding'];
    $toegestaan = ['image/jpeg','image/png','image/webp','image/gif'];
    if (!in_array($file['type'], $toegestaan)) return null;
    if ($file['size'] > 5 * 1024 * 1024) return null; // max 5MB
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $naam = uniqid('hfdst_') . '.' . strtolower($ext);
    $doel = __DIR__ . '/../uploads/hoofdstukken/' . $naam;
    if (move_uploaded_file($file['tmp_name'], $doel)) return $naam;
    return null;
}

// Nieuw hoofdstuk toevoegen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actie'] ?? '') === 'toevoegen') {
    controleerCsrf();
    $titel  = trim($_POST['titel'] ?? '');
    $inhoud = trim($_POST['inhoud'] ?? '');
    $bId    = (int)($_POST['boek_id'] ?? 0);

    if (!$titel || !$inhoud || !$bId) {
        $fout = 'Vul een titel en inhoud in.';
    } else {
        $volgorde = db()->prepare('SELECT COALESCE(MAX(volgorde),0)+1 FROM hoofdstukken WHERE kookboek_id = ?');
        $volgorde->execute([$bId]);
        $nr = (int)$volgorde->fetchColumn();

        $afbeelding = slaAfbeeldingOp();

        db()->prepare('INSERT INTO hoofdstukken (kookboek_id, titel, inhoud, volgorde, afbeelding) VALUES (?,?,?,?,?)')
            ->execute([$bId, $titel, $inhoud, $nr, $afbeelding]);
        $succes = 'Hoofdstuk "' . $titel . '" toegevoegd.';
        $boekId = $bId;
    }
}

// Hoofdstuk bewerken (opslaan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actie'] ?? '') === 'bewerken') {
    controleerCsrf();
    $hId    = (int)($_POST['hoofdstuk_id'] ?? 0);
    $titel  = trim($_POST['titel'] ?? '');
    $inhoud = trim($_POST['inhoud'] ?? '');
    $bId    = (int)($_POST['boek_id'] ?? 0);

    if ($hId && $titel && $inhoud) {
        $nieuweAfb = slaAfbeeldingOp();

        if ($nieuweAfb) {
            // Verwijder oude afbeelding
            $oudeStmt = db()->prepare('SELECT afbeelding FROM hoofdstukken WHERE id = ?');
            $oudeStmt->execute([$hId]);
            $oudeImg = $oudeStmt->fetchColumn();
            if ($oudeImg && file_exists(__DIR__ . '/../uploads/hoofdstukken/' . $oudeImg)) {
                unlink(__DIR__ . '/../uploads/hoofdstukken/' . $oudeImg);
            }
            db()->prepare('UPDATE hoofdstukken SET titel = ?, inhoud = ?, afbeelding = ? WHERE id = ? AND kookboek_id = ?')
                ->execute([$titel, $inhoud, $nieuweAfb, $hId, $bId]);
        } else {
            // Verwijder afbeelding als checkbox aangevinkt
            if (!empty($_POST['verwijder_afb'])) {
                $oudeStmt = db()->prepare('SELECT afbeelding FROM hoofdstukken WHERE id = ?');
                $oudeStmt->execute([$hId]);
                $oudeImg = $oudeStmt->fetchColumn();
                if ($oudeImg && file_exists(__DIR__ . '/../uploads/hoofdstukken/' . $oudeImg)) {
                    unlink(__DIR__ . '/../uploads/hoofdstukken/' . $oudeImg);
                }
                db()->prepare('UPDATE hoofdstukken SET titel = ?, inhoud = ?, afbeelding = NULL WHERE id = ? AND kookboek_id = ?')
                    ->execute([$titel, $inhoud, $hId, $bId]);
            } else {
                db()->prepare('UPDATE hoofdstukken SET titel = ?, inhoud = ? WHERE id = ? AND kookboek_id = ?')
                    ->execute([$titel, $inhoud, $hId, $bId]);
            }
        }
        $succes = 'Hoofdstuk bijgewerkt.';
        $boekId = $bId;
    }
}

$bewerkId = isset($_GET['bewerk']) ? (int)$_GET['bewerk'] : 0;
if (isset($_GET['succes'])) $succes = 'Actie uitgevoerd.';

$boeken = db()->query('SELECT id, titel, auteur FROM kookboeken ORDER BY titel')->fetchAll();

$huidigBoek = null;
$hoofdstukken = [];
$bewerkHoofdstuk = null;

if ($boekId) {
    $stmt = db()->prepare('SELECT * FROM kookboeken WHERE id = ?');
    $stmt->execute([$boekId]);
    $huidigBoek = $stmt->fetch();

    $stmt2 = db()->prepare('SELECT * FROM hoofdstukken WHERE kookboek_id = ? ORDER BY volgorde');
    $stmt2->execute([$boekId]);
    $hoofdstukken = $stmt2->fetchAll();

    if ($bewerkId) {
        $stmt3 = db()->prepare('SELECT * FROM hoofdstukken WHERE id = ? AND kookboek_id = ?');
        $stmt3->execute([$bewerkId, $boekId]);
        $bewerkHoofdstuk = $stmt3->fetch();
    }
}

require_once '../includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <h1 style="font-size:28px;margin-bottom:8px">Hoofdstukken beheren</h1>
        <a href="index.php" style="color:var(--grijs);font-size:14px;display:inline-block;margin-bottom:24px">← Dashboard</a>

        <?php if ($succes): ?><div class="melding melding-succes"><?= e($succes) ?></div><?php endif; ?>
        <?php if ($fout):  ?><div class="melding melding-fout"><?= e($fout) ?></div><?php endif; ?>

        <!-- Boek kiezen -->
        <div style="background:#fff;border:1px solid var(--rand);border-radius:var(--radius);padding:20px;margin-bottom:28px">
            <form method="GET" style="display:flex;gap:12px;align-items:center">
                <label style="font-weight:600;white-space:nowrap">Kies een boek:</label>
                <select name="boek_id" style="flex:1;padding:8px 12px;border:1px solid var(--rand);border-radius:6px;font-size:14px">
                    <option value="">— Selecteer een kookboek —</option>
                    <?php foreach ($boeken as $b): ?>
                        <option value="<?= $b['id'] ?>" <?= $b['id'] == $boekId ? 'selected' : '' ?>>
                            <?= e($b['titel']) ?> — <?= e($b['auteur']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primair">Laden</button>
            </form>
        </div>

        <?php if ($huidigBoek): ?>
        <div style="display:grid;grid-template-columns:1fr 420px;gap:28px;align-items:start">

            <!-- Hoofdstukkenlijst -->
            <div>
                <h2 style="font-size:20px;margin-bottom:16px"><?= e($huidigBoek['titel']) ?> — hoofdstukken (<?= count($hoofdstukken) ?>)</h2>

                <?php if (empty($hoofdstukken)): ?>
                    <div style="background:#fff;border:1px solid var(--rand);border-radius:var(--radius);padding:40px;text-align:center;color:var(--grijs)">
                        Nog geen hoofdstukken. Voeg er rechts een toe.
                    </div>
                <?php else: ?>
                    <div style="background:#fff;border:1px solid var(--rand);border-radius:var(--radius);overflow:hidden">
                        <table style="width:100%;border-collapse:collapse;font-size:14px">
                            <thead style="background:var(--grijs-licht)">
                                <tr>
                                    <th style="padding:12px 16px;text-align:left;width:40px">#</th>
                                    <th style="padding:12px 16px;text-align:left">Titel</th>
                                    <th style="padding:12px 16px;text-align:center;width:80px">Foto</th>
                                    <th style="padding:12px 16px;text-align:right">Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hoofdstukken as $i => $h): ?>
                                    <tr style="border-bottom:1px solid var(--rand)">
                                        <td style="padding:12px 16px;color:var(--grijs)"><?= $i + 1 ?></td>
                                        <td style="padding:12px 16px;font-weight:500"><?= e($h['titel']) ?></td>
                                        <td style="padding:12px 16px;text-align:center">
                                            <?php if ($h['afbeelding']): ?>
                                                <img src="<?= SITE_URL ?>/uploads/hoofdstukken/<?= e($h['afbeelding']) ?>"
                                                     style="width:48px;height:36px;object-fit:cover;border-radius:4px;border:1px solid var(--rand)">
                                            <?php else: ?>
                                                <span style="color:var(--grijs);font-size:12px">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding:12px 16px;text-align:right;white-space:nowrap">
                                            <a href="hoofdstukken.php?boek_id=<?= $boekId ?>&bewerk=<?= $h['id'] ?>" class="btn btn-grijs btn-klein" style="margin-right:6px">Bewerken</a>
                                            <a href="hoofdstukken.php?boek_id=<?= $boekId ?>&verwijder=<?= $h['id'] ?>" class="btn btn-klein" style="background:#FEE2E2;color:#DC2626" onclick="return confirm('Hoofdstuk verwijderen?')">Verwijder</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Formulier: toevoegen of bewerken -->
            <div style="background:#fff;border:1px solid var(--rand);border-radius:var(--radius);padding:24px">
                <?php if ($bewerkHoofdstuk): ?>
                    <h3 style="font-size:18px;margin-bottom:20px">Hoofdstuk bewerken</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <?= csrfVeld() ?>
                        <input type="hidden" name="actie" value="bewerken">
                        <input type="hidden" name="boek_id" value="<?= $boekId ?>">
                        <input type="hidden" name="hoofdstuk_id" value="<?= $bewerkHoofdstuk['id'] ?>">
                        <div class="form-groep">
                            <label>Titel *</label>
                            <input type="text" name="titel" required value="<?= e($bewerkHoofdstuk['titel']) ?>">
                        </div>
                        <div class="form-groep">
                            <label>Inhoud (linkerpagina) * <small style="color:var(--grijs);font-weight:400">(HTML toegestaan)</small></label>
                            <textarea name="inhoud" required rows="10" style="font-family:monospace;font-size:13px"><?= e($bewerkHoofdstuk['inhoud']) ?></textarea>
                        </div>
                        <div class="form-groep">
                            <label>Foto rechterpagina <small style="color:var(--grijs);font-weight:400">(JPG/PNG/WEBP, max 5MB)</small></label>
                            <?php if ($bewerkHoofdstuk['afbeelding']): ?>
                                <div style="margin-bottom:10px">
                                    <img src="<?= SITE_URL ?>/uploads/hoofdstukken/<?= e($bewerkHoofdstuk['afbeelding']) ?>"
                                         style="max-width:100%;max-height:160px;object-fit:cover;border-radius:6px;border:1px solid var(--rand)">
                                </div>
                                <label style="font-size:13px;display:flex;align-items:center;gap:8px;margin-bottom:10px;font-weight:400;cursor:pointer">
                                    <input type="checkbox" name="verwijder_afb" value="1"> Foto verwijderen
                                </label>
                            <?php endif; ?>
                            <input type="file" name="afbeelding" accept="image/*" style="font-size:14px">
                        </div>
                        <div style="display:flex;gap:10px">
                            <button type="submit" class="btn btn-primair" style="flex:1">Opslaan</button>
                            <a href="hoofdstukken.php?boek_id=<?= $boekId ?>" class="btn btn-grijs">Annuleren</a>
                        </div>
                    </form>
                <?php else: ?>
                    <h3 style="font-size:18px;margin-bottom:20px">Hoofdstuk toevoegen</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <?= csrfVeld() ?>
                        <input type="hidden" name="actie" value="toevoegen">
                        <input type="hidden" name="boek_id" value="<?= $boekId ?>">
                        <div class="form-groep">
                            <label>Titel *</label>
                            <input type="text" name="titel" required placeholder="bijv. Gegrilde ribben">
                        </div>
                        <div class="form-groep">
                            <label>Inhoud (linkerpagina) * <small style="color:var(--grijs);font-weight:400">(HTML toegestaan)</small></label>
                            <textarea name="inhoud" required rows="10" style="font-family:monospace;font-size:13px" placeholder="<h2>Ingrediënten</h2>&#10;<ul>&#10;  <li>500g ribben</li>&#10;</ul>&#10;<h2>Bereiding</h2>&#10;<p>...</p>"></textarea>
                        </div>
                        <div class="form-groep">
                            <label>Foto rechterpagina <small style="color:var(--grijs);font-weight:400">(JPG/PNG/WEBP, max 5MB)</small></label>
                            <input type="file" name="afbeelding" accept="image/*" style="font-size:14px">
                        </div>
                        <button type="submit" class="btn btn-primair btn-blok">Hoofdstuk toevoegen</button>
                    </form>
                <?php endif; ?>
            </div>

        </div>
        <?php else: ?>
            <div style="text-align:center;padding:60px 20px;color:var(--grijs)">
                Kies hierboven een kookboek om de hoofdstukken te beheren.
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
