<?php
/**
 * foto_updater.php — download gerichte gerechtenfotos per hoofdstuk
 * Eenmalig uitvoeren: http://localhost/kookboeken/foto_updater.php
 */
require_once __DIR__ . '/includes/config.php';
set_time_limit(300);

// ---- per hoofdstuk-id: [bestandsnaam, Unsplash photo-id, loremflickr-trefwoorden, lock] ----
$fotos = [
    // === Boek 1: De Italiaanse Keuken ===
    6  => ['italiaans_filosofie.jpg',    'photo-1498579150354-977475b7ea0b', 'italian,food,olive,wine',               42],
    7  => ['pasta_vers.jpg',             'photo-1473093295043-cdd812d0e601', 'pasta,fresh,homemade,tagliatelle',       7],
    8  => ['carbonara_saus.jpg',         'photo-1612874742237-6526221588e3', 'carbonara,spaghetti,pasta,italian',      3],
    9  => ['risotto_paddenstoel.jpg',    'photo-1476718406336-bb5a9690ee2a', 'risotto,mushroom,italian,rice',         11],
    10 => ['tiramisu_dessert.jpg',       'photo-1571877227200-a0d98ea607e9', 'tiramisu,dessert,coffee,mascarpone',     5],

    // === Boek 2: Aziatische Smaken ===
    11 => ['aziatisch_intro.jpg',        'photo-1547592180-85f173990554',   'asian,spices,wok,ingredients',           8],
    12 => ['japanse_ramen.jpg',          'photo-1569050467447-ce54b3bbc37d', 'ramen,noodles,japanese,soup,bowl',       2],
    13 => ['thaise_curry.jpg',           'photo-1455619452474-d2be8b1e70cd', 'curry,thai,coconut,green,spicy',        15],
    14 => ['vietnamese_pho.jpg',         'photo-1582878826629-33b51e5ae5e3', 'pho,vietnamese,noodles,beef,broth',      9],

    // === Boek 3: Bakken als een Pro ===
    15 => ['bakken_wetenschap.jpg',      'photo-1556909172-54557c7e4fb7',   'baking,flour,dough,kitchen,bread',        4],
    16 => ['chocoladetaart.jpg',         'photo-1578985545062-69928b1d9587', 'chocolate,cake,slice,ganache,dark',       6],
    17 => ['vers_brood.jpg',             'photo-1509440159596-0249088772ff', 'bread,loaf,bakery,sourdough,crust',      13],

    // === Boek 4: Fit & Lekker ===
    18 => ['gezond_eten.jpg',            'photo-1490645935967-10de6ba17061', 'healthy,food,vegetables,nutrition',      17],
    19 => ['buddha_bowl.jpg',            'photo-1512621776951-a57141f2eefd', 'buddha,bowl,quinoa,avocado,salad',       21],
    20 => ['zalm_weekmaal.jpg',          'photo-1467003909585-2f8a72700288', 'salmon,healthy,dinner,plate,lemon',       1],

    // === Boek 5: Meesterlijk BBQ ===
    21 => ['bbq_kunst.jpg',              'photo-1529193591184-b1d58069ecdd', 'barbecue,grill,fire,smoke,charcoal',     10],
    22 => ['dry_rub_vlees.jpg',          'photo-1558030006-450675393462',   'steak,raw,spices,meat,marinade',         14],
    23 => ['burger_steak.jpg',           'photo-1568901346375-23c9450c58cd', 'burger,hamburger,beef,grill,cheese',     19],

    // === Boek 6: Groen Genieten ===
    24 => ['vegetarisch_groenten.jpg',   'photo-1540420773420-3366772f4999', 'vegetables,colorful,fresh,market,green', 22],
    25 => ['linzensoep_stoofpot.jpg',    'photo-1547592166-23ac45744acd',   'soup,lentil,bowl,warm,autumn',           25],
    26 => ['vegetarische_pasta.jpg',     'photo-1621996346565-e3dbc646d9a9', 'pasta,tomato,vegetarian,basil,italian',  30],
];

$uploadsDir = __DIR__ . '/uploads/hoofdstukken/';

function downloadFoto(string $url, string $pad): bool {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; CookBooks/1.0)',
    ]);
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($data && $code === 200 && strlen($data) > 5000) {
        file_put_contents($pad, $data);
        return true;
    }
    return false;
}

echo '<pre style="font-family:monospace;font-size:13px;line-height:1.7;padding:20px;background:#0d1a0f;color:#c8c4b8">';
echo '<span style="color:#C8A55A;font-weight:bold">=== Foto updater ===</span>' . "\n\n";

$stmt = db()->prepare('UPDATE hoofdstukken SET afbeelding = ? WHERE id = ?');

foreach ($fotos as $hfdstId => [$bestandsnaam, $unsplashId, $trefwoorden, $lock]) {
    $pad = $uploadsDir . $bestandsnaam;

    // 1. Probeer Unsplash CDN
    $unsplashUrl  = "https://images.unsplash.com/{$unsplashId}?w=900&h=650&fit=crop&q=85&auto=format";
    $loremUrl     = "https://loremflickr.com/900/650/" . urlencode($trefwoorden) . "?lock={$lock}";

    echo "Hoofdstuk {$hfdstId}: <span style='color:#6a9f7a'>{$bestandsnaam}</span>\n";
    echo "  → Unsplash ... ";
    flush();

    $ok = downloadFoto($unsplashUrl, $pad);
    if ($ok) {
        echo "<span style='color:#C8A55A'>✓ Unsplash</span> (" . round(filesize($pad) / 1024) . " KB)\n";
    } else {
        echo "✗  → Loremflickr ... ";
        flush();
        $ok = downloadFoto($loremUrl, $pad);
        echo $ok
            ? "<span style='color:#C8A55A'>✓ Loremflickr</span> (" . round(filesize($pad) / 1024) . " KB)\n"
            : "<span style='color:#e05555'>✗ Mislukt</span>\n";
    }

    if ($ok) {
        $stmt->execute([$bestandsnaam, $hfdstId]);
        echo "  → Database bijgewerkt ✓\n";
    }
    echo "\n";
    flush();
}

echo '<span style="color:#C8A55A;font-weight:bold">=== Klaar! ===</span>' . "\n";
echo '<a href="http://localhost/kookboeken/lezen.php?id=1" style="color:#C8A55A">→ Ga naar e-reader</a>';
echo '</pre>';
