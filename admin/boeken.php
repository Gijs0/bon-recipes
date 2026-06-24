<?php
$paginaTitel = 'Boeken beheren';
require_once '../includes/config.php';
vereisAdmin();

$succes = '';
$fout = '';

// Verwijder boek
if (isset($_GET['verwijder'])) {
    $delId = (int)$_GET['verwijder'];
    db()->prepare('DELETE FROM kookboeken WHERE id = ?')->execute([$delId]);
    $succes = 'Kookboek verwijderd.';
}

// Nieuw boek toevoegen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actie'] ?? '') === 'toevoegen') {
    controleerCsrf();
    $titel = trim($_POST['titel'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $beschrijving = trim($_POST['beschrijving'] ?? '');
    $prijs = (float)str_replace(',', '.', $_POST['prijs'] ?? '0');
    $categorieId = (int)($_POST['categorie_id'] ?? 0);

    if (!$titel || !$auteur || $prijs <= 0) {
        $fout = 'Vul alle verplichte velden in (titel, auteur, prijs).';
    } else {
        db()->prepare('INSERT INTO kookboeken (titel, auteur, beschrijving, prijs, categorie_id) VALUES (?,?,?,?,?)')
            ->execute([$titel, $auteur, $beschrijving, $prijs, $categorieId ?: null]);
        $succes = 'Kookboek "' . $titel . '" toegevoegd.';
    }
}

$boeken = db()->query('
    SELECT k.*, c.naam AS categorie_naam
    FROM kookboeken k LEFT JOIN categorieen c ON k.categorie_id = c.id
    ORDER BY k.id DESC
')->fetchAll();
$categorieen = db()->query('SELECT * FROM categorieen ORDER BY naam')->fetchAll();

require_once '../includes/header.php';
?>

<section class="sectie">
    <div class="container">
        <h1 style="font-size:28px;margin-bottom:24px">Boeken beheren</h1>
        <a href="index.php" style="color:var(--grijs);font-size:14px;display:inline-block;margin-bottom:24px">← Dashboard</a>

        <?php if ($succes): ?><div class="melding melding-succes"><?= e($succes) ?></div><?php endif; ?>
        <?php if ($fout): ?><div class="melding melding-fout"><?= e($fout) ?></div><?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 360px;gap:28px">
            <!-- Boeken lijst -->
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--schaduw);overflow:hidden">
                <table style="width:100%;border-collapse:collapse;font-size:14px">
                    <thead style="background:var(--grijs-licht)">
                        <tr>
                            <th style="padding:14px 16px;text-align:left">Titel</th>
                            <th style="padding:14px 16px;text-align:left">Categorie</th>
                            <th style="padding:14px 16px;text-align:right">Prijs</th>
                            <th style="padding:14px 16px;text-align:right">Acties</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($boeken as $boek): ?>
                            <tr style="border-bottom:1px solid var(--rand)">
                                <td style="padding:12px 16px">
                                    <div style="font-weight:600"><?= e($boek['titel']) ?></div>
                                    <div style="color:var(--grijs);font-size:12px">door <?= e($boek['auteur']) ?></div>
                                </td>
                                <td style="padding:12px 16px;color:var(--grijs)"><?= e($boek['categorie_naam'] ?? '—') ?></td>
                                <td style="padding:12px 16px;text-align:right;font-weight:700;color:var(--oranje)">€<?= number_format($boek['prijs'], 2, ',', '.') ?></td>
                                <td style="padding:12px 16px;text-align:right">
                                    <a href="hoofdstukken.php?boek_id=<?= $boek['id'] ?>" class="btn btn-grijs btn-klein" style="margin-right:6px">Hoofdstukken</a>
                                    <a href="../boek.php?id=<?= $boek['id'] ?>" target="_blank" class="btn btn-grijs btn-klein" style="margin-right:6px">Bekijk</a>
                                    <a href="boeken.php?verwijder=<?= $boek['id'] ?>" class="btn btn-klein" style="background:#FEE2E2;color:#DC2626" onclick="return confirm('Kookboek verwijderen?')">Verwijder</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Toevoegen formulier -->
            <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--schaduw);padding:24px">
                <h3 style="font-size:18px;margin-bottom:20px">Kookboek toevoegen</h3>
                <form method="POST">
                    <?= csrfVeld() ?>
                    <input type="hidden" name="actie" value="toevoegen">
                    <div class="form-groep">
                        <label>Titel *</label>
                        <input type="text" name="titel" required placeholder="Naam van het kookboek">
                    </div>
                    <div class="form-groep">
                        <label>Auteur *</label>
                        <input type="text" name="auteur" required placeholder="Naam van de auteur">
                    </div>
                    <div class="form-groep">
                        <label>Prijs * (€)</label>
                        <input type="text" name="prijs" required placeholder="bijv. 12.99">
                    </div>
                    <div class="form-groep">
                        <label>Categorie</label>
                        <select name="categorie_id">
                            <option value="">— Kies categorie —</option>
                            <?php foreach ($categorieen as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= e($cat['naam']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-groep">
                        <label>Beschrijving</label>
                        <textarea name="beschrijving" placeholder="Korte omschrijving..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primair btn-blok">Toevoegen</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
