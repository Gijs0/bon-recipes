<?php
/**
 * Seeder — vult alle kookboeken met hoofdstukken en fotos
 * Eenmalig uitvoeren via: http://localhost/kookboeken/seeder.php
 */
require_once __DIR__ . '/includes/config.php';

set_time_limit(300);
$pdo = db();

// ---------- helpers ----------
function downloadFoto(string $url, string $bestandsnaam): bool {
    $doel = __DIR__ . '/uploads/hoofdstukken/' . $bestandsnaam;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; CookBooks/1.0)',
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($data && $code === 200 && strlen($data) > 2000) {
        file_put_contents($doel, $data);
        return true;
    }
    return false;
}

// Unsplash CDN — specifieke voedselfoto IDs (permanent, geen API-sleutel nodig)
$fotoBronnen = [
    'pasta'          => 'https://images.unsplash.com/photo-1551183053-bf91798d765b?w=800&h=600&fit=crop',
    'carbonara'      => 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=800&h=600&fit=crop',
    'risotto'        => 'https://images.unsplash.com/photo-1476718406336-bb5a9690ee2a?w=800&h=600&fit=crop',
    'tiramisu'       => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=800&h=600&fit=crop',
    'italiaans'      => 'https://images.unsplash.com/photo-1498579150354-977475b7ea0b?w=800&h=600&fit=crop',
    'ramen'          => 'https://images.unsplash.com/photo-1569050467447-ce54b3bbc37d?w=800&h=600&fit=crop',
    'curry'          => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=800&h=600&fit=crop',
    'aziatisch'      => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=800&h=600&fit=crop',
    'chocoladetaart' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800&h=600&fit=crop',
    'brood'          => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&h=600&fit=crop',
    'bakken'         => 'https://images.unsplash.com/photo-1556909172-54557c7e4fb7?w=800&h=600&fit=crop',
    'salade'         => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&h=600&fit=crop',
    'gezond'         => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800&h=600&fit=crop',
    'bbq'            => 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=800&h=600&fit=crop',
    'vlees'          => 'https://images.unsplash.com/photo-1558030006-450675393462?w=800&h=600&fit=crop',
    'groenten'       => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=800&h=600&fit=crop',
    'linzensoep'     => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=800&h=600&fit=crop',
];

// ---------- data ----------
$hoofdstukken = [

    // === BOEK 1: De Italiaanse Keuken ===
    ['boek_id' => 1, 'titel' => 'De Italiaanse Filosofie', 'volgorde' => 1, 'foto' => 'italiaans', 'inhoud' => '
<h2>De kunst van het eenvoudig koken</h2>
<p>Italiaans koken draait om één ding: <strong>kwaliteit boven kwantiteit</strong>. Verse ingrediënten, eenvoudige bereidingen en veel liefde — dat is het geheim achter de beste Italiaanse gerechten.</p>
<p>In dit boek neem ik je mee door de regio\'s van Italië. Van de rijke pastagerechten uit Emilia-Romagna tot de lichte zeevruchtengerechten uit Sicilië.</p>
<blockquote>"La cucina italiana è un atto d\'amore." — Italiaans koken is een daad van liefde.</blockquote>
<h3>De vijf gouden regels</h3>
<ul>
<li><strong>Gebruik altijd verse kruiden</strong> — gedroogde kruiden zijn een noodoplossing</li>
<li><strong>Goed olijfolie is geen luxe</strong> — kies altijd een extra vergine van kwaliteit</li>
<li><strong>Pastawater is goud</strong> — gooi het nooit weg, gebruik het om sauzen te binden</li>
<li><strong>Kaas rasp je altijd vers</strong> — voorgeraspte kaas uit een zakje heeft weinig smaak</li>
<li><strong>Haasten is verboden</strong> — goed Italiaans eten vraagt tijd en geduld</li>
</ul>
<p><em>Benvenuto nella cucina italiana. Welkom in de Italiaanse keuken.</em></p>'],

    ['boek_id' => 1, 'titel' => 'Zelfgemaakte Pasta', 'volgorde' => 2, 'foto' => 'pasta', 'inhoud' => '
<h2>De perfecte verse pasta</h2>
<p>Zelfgemaakte pasta is makkelijker dan je denkt en smaakt véél beter dan pasta uit een pak.</p>
<h3>Ingrediënten voor 4 personen</h3>
<ul>
<li>400g 00-bloem (of gewone tarwebloem)</li>
<li>4 grote eieren met oranje dooier</li>
<li>1 el extra vergine olijfolie</li>
<li>snufje grof zeezout</li>
</ul>
<h3>Stap voor stap</h3>
<ol>
<li>Maak een berg van de bloem op een schoon werkblad. Maak een kuil in het midden.</li>
<li>Breek de eieren in de kuil. Voeg olie en zout toe.</li>
<li>Klop de eieren los met een vork en trek langzaam bloem van de randen erbij.</li>
<li>Kneed het deeg 10 minuten tot het glad en elastisch aanvoelt.</li>
<li>Wikkel in plasticfolie en laat 30 minuten rusten op kamertemperatuur.</li>
<li>Rol uit met een pastamachine of deegroller. Snijd in de gewenste vorm.</li>
</ol>
<blockquote>Verse pasta kookt in slechts 2 à 3 minuten. Proef tijdig!</blockquote>
<h3>Welke pasta bij welke saus?</h3>
<ul>
<li><strong>Tagliatelle</strong> — ragù alla Bolognese</li>
<li><strong>Spaghetti</strong> — carbonara, aglio e olio, vongole</li>
<li><strong>Rigatoni</strong> — dikke vleessauzen, amatriciana</li>
<li><strong>Farfalle</strong> — lichte roomsauzen, zalm</li>
</ul>'],

    ['boek_id' => 1, 'titel' => 'Klassieke Italiaanse Sauzen', 'volgorde' => 3, 'foto' => 'carbonara', 'inhoud' => '
<h2>De vijf sauzen die je moet kennen</h2>
<p>Beheers deze vijf sauzen en je kunt eindeloos variëren. Ze vormen de ruggengraat van de Italiaanse keuken.</p>
<h3>1. Pomodoro — de basis tomatensaus</h3>
<ul>
<li>400g gepelde San Marzano tomaten</li>
<li>2 teentjes knoflook</li>
<li>handvol verse basilicum</li>
<li>4 el extra vergine olijfolie, zout</li>
</ul>
<p>Fruit knoflook zachtjes in olie. Voeg tomaten toe en pureer grof. Sudder 20 minuten op laag vuur. Voeg basilicum toe vlak voor serveren.</p>
<h3>2. Carbonara — romig zonder room</h3>
<ul>
<li>200g guanciale (of pancetta)</li>
<li>3 eieren + 2 eidooiers</li>
<li>100g Pecorino Romano + 50g Parmigiano, geraspt</li>
<li>ruim versgemalen zwarte peper</li>
</ul>
<p>Bak guanciale knapperig. Mix eieren met kaas en peper. Kook pasta al dente. Bewaar een kopje pastawater. Meng pasta met guanciale van het vuur. Voeg het eimengsel toe en roer snel met een scheutje pastawater. Serveer direct.</p>
<h3>3. Ragù alla Bolognese</h3>
<ul>
<li>300g rundergehakt + 150g varkensgehakt</li>
<li>1 ui, 1 wortel, 1 stengel selderij (soffritto)</li>
<li>200ml droge witte wijn + 200ml volle melk</li>
<li>400g gepelde tomaten + 2 el tomatenpuree</li>
</ul>
<p>Fruit de soffritto 15 minuten. Bak het gehakt rul. Blus af met wijn (laat verdampen), daarna melk (laat verdampen). Voeg tomaten toe. Dek af en sudder minimaal 2 uur.</p>'],

    ['boek_id' => 1, 'titel' => 'Risotto & Antipasti', 'volgorde' => 4, 'foto' => 'risotto', 'inhoud' => '
<h2>Risotto ai Funghi</h2>
<p>Risotto maken is een meditatieve bezigheid — je staat er aandachtig bij met een pollepel. Maar het resultaat is de moeite waard.</p>
<h3>Ingrediënten voor 4 personen</h3>
<ul>
<li>320g risottorijst (Arborio of Carnaroli)</li>
<li>300g gemengde paddenstoelen (shiitake, porcini, champignons)</li>
<li>1 ui fijngesneden, 2 teentjes knoflook</li>
<li>150ml droge witte wijn</li>
<li>1L warme groente- of kippenbouillon</li>
<li>60g koude boter in blokjes + 50g Parmigiano geraspt</li>
<li>verse tijm en peterselie</li>
</ul>
<h3>Bereiding</h3>
<ol>
<li>Fruit ui zachtjes in olijfolie tot glazig (8 min).</li>
<li>Voeg rijst toe, roer 2 min tot transparant — de "tostatura".</li>
<li>Voeg wijn toe, roer tot volledig opgenomen.</li>
<li>Voeg lepel voor lepel warme bouillon toe — wacht steeds tot de vorige is opgenomen.</li>
<li>Bak ondertussen paddenstoelen apart met knoflook op hoog vuur.</li>
<li>Na 18 min de rijst van het vuur. Voeg koude boter en Parmigiano toe en roer krachtig — dit is de "mantecatura".</li>
<li>Voeg paddenstoelen toe en serveer direct.</li>
</ol>
<blockquote>Risotto wacht niet op jou. Serveer altijd direct.</blockquote>
<h3>Antipasti — perfecte start</h3>
<ul>
<li><strong>Bruschetta al pomodoro</strong> — geroosterd brood, knoflook, verse tomaten, basilicum en olijfolie</li>
<li><strong>Carpaccio</strong> — flinterdun rauwe rundfilet met rucola, Parmigiano en kappertjes</li>
<li><strong>Caprese</strong> — verse mozzarella di bufala, rijpe tomaten, basilicum, olijfolie en zeezout</li>
</ul>'],

    ['boek_id' => 1, 'titel' => 'Dolci — Italiaanse Desserts', 'volgorde' => 5, 'foto' => 'tiramisu', 'inhoud' => '
<h2>Het zoete einde</h2>
<p>Een Italiaans dessert is nooit te zwaar — het is de perfecte afsluiting van een maaltijd.</p>
<h3>Tiramisu — het klassieke recept</h3>
<p>Tiramisu betekent letterlijk "trek me omhoog" — en dat doet het zeker.</p>
<h4>Ingrediënten voor 6-8 personen</h4>
<ul>
<li>500g mascarpone op kamertemperatuur</li>
<li>6 eieren gesplitst, 120g fijne suiker</li>
<li>300ml sterke espresso, afgekoeld</li>
<li>4 el Marsala wijn of amaretto</li>
<li>200g lange vingers (Savoiardi)</li>
<li>cacao voor bestuiving</li>
</ul>
<h4>Bereiding</h4>
<ol>
<li>Klop eidooiers met suiker luchtig en bleek (5 min).</li>
<li>Voeg mascarpone toe en meng tot een gladde crème.</li>
<li>Klop eiwitten stijf. Vouw in 3 stappen door het mascarponemengsel.</li>
<li>Meng espresso met eventueel alcohol. Doop lange vingers kort — niet te lang.</li>
<li>Laag lange vingers, helft crème, nog een laag, rest crème.</li>
<li>Dek af en laat minimaal 4 uur opstijven in de koelkast.</li>
<li>Bestuif vlak voor serveren royaal met cacaopoeder.</li>
</ol>
<h3>Panna Cotta met Aardbeiensaus</h3>
<ul>
<li>500ml slagroom, 50g suiker, 1 vanillestokje, 3 blaadjes gelatine</li>
<li>250g aardbeien + 2 el suiker voor de coulis</li>
</ul>
<p>Week gelatine 5 min. Verwarm room met suiker en vanille tot bijna kookt. Los gelatine op. Giet in vormpjes, 4 uur opstijven. Pureer aardbeien met suiker. Stort de panna cotta en serveer met de aardbeiencoulis.</p>
<blockquote>Buon appetito e dolce vita!</blockquote>'],

    // === BOEK 2: Aziatische Smaken ===
    ['boek_id' => 2, 'titel' => 'Welkom in Azië', 'volgorde' => 1, 'foto' => 'aziatisch', 'inhoud' => '
<h2>Een wereld van smaken</h2>
<p>Aziatische keuken is niet één keuken — het is een continent vol tradities, ingrediënten en technieken. Van de subtiele umami van Japan tot de vurige Thaise curries.</p>
<p>Het mooie van Aziatisch koken is de <strong>balans</strong>. Elk gerecht streeft naar harmonie tussen zoet, zuur, zout, bitter en umami.</p>
<h3>De onmisbare ingrediënten</h3>
<ul>
<li><strong>Sojasaus</strong> (licht én donker) — basis van vrijwel alles</li>
<li><strong>Sesamolie</strong> — voor aroma, nooit om in te bakken</li>
<li><strong>Vissaus</strong> — het geheime ingrediënt van de Thaise keuken</li>
<li><strong>Rijstazijn</strong> — mild zuur voor dressings en marinades</li>
<li><strong>Verse gember</strong> — nooit uit een potje</li>
<li><strong>Kokosmelk</strong> — voor rijke curries</li>
<li><strong>Oestersaus</strong> — voor diepte en glans in roerbakgerechten</li>
<li><strong>Mirin</strong> — Japanse zoetige rijstwijn</li>
</ul>
<h3>De wok — jouw beste vriend</h3>
<p>Een goed wok-gerecht vereist extreme hitte. Dat is het geheim van de "wok hei" — de rokerige, gegrilde smaak die je bij een goede Aziatische kok krijgt. Verwarm je wok altijd eerst leeg op het hoogste vuur voordat je olie toevoegt.</p>'],

    ['boek_id' => 2, 'titel' => 'Japanse Ramen van Scratch', 'volgorde' => 2, 'foto' => 'ramen', 'inhoud' => '
<h2>De koningin van de noedelsoepen</h2>
<p>Ramen is meer dan soep — het is een kunstvorm. Een echte tonkotsu-bouillon vraagt tijd, maar het resultaat is onvergetelijk.</p>
<h3>Tonkotsu Bouillon (6 porties)</h3>
<ul>
<li>1 kg varkensbeenderen</li>
<li>500g varkensbuik (voor chashu)</li>
<li>10 cm verse gember in plakken</li>
<li>6 teentjes knoflook, geplet</li>
<li>2 uien, gehalveerd en geroosterd</li>
<li>3 liter water, 3 el sojasaus, 2 el mirin</li>
</ul>
<h3>Bereiding bouillon</h3>
<ol>
<li>Blancheer botten 5 min. Giet water weg en spoel af.</li>
<li>Rooster uienhelft en gember in een droge pan tot zwart aan de snijkant.</li>
<li>Doe alles in een pan met 3L koud water. Breng aan de kook.</li>
<li>Schep schuim af en kook 6-8 uur op laag vuur. Resultaat: melkachtig witte bouillon.</li>
</ol>
<h3>Chashu — gestoofd varkensvlees</h3>
<ol>
<li>Rol varkensbuik strak op en bind vast met keukentouw.</li>
<li>Bak rondom goudbruin. Stoof 2 uur in sojasaus, mirin, sake en water.</li>
<li>Afkoelen in het vocht. Snijd in dunne plakken voor serveren.</li>
</ol>
<h3>Nitamago — gemarineerde eieren</h3>
<ol>
<li>Kook eieren precies 6,5 min. Direct afkoelen in ijswater.</li>
<li>Pel en marineer minimaal 4 uur in gelijke delen sojasaus en mirin.</li>
<li>Halveer vlak voor serveren — dooier moet nog licht zacht zijn.</li>
</ol>
<h3>Samenstellen</h3>
<p>Verwarm bouillon. Kook verse ramennoedels. Verdeel over kommen. Voeg chashu, nitamago, nori, bamboescheuten, lente-ui en een druppel sesamolie toe. In Japan is slurpen een compliment!</p>'],

    ['boek_id' => 2, 'titel' => 'Thaise Groene Curry', 'volgorde' => 3, 'foto' => 'curry', 'inhoud' => '
<h2>De kunst van de Thaise curry</h2>
<p>Een goede Thaise curry begint met een goede currypasta. Kant-en-klare pasta werkt, maar zelfgemaakt is een andere wereld.</p>
<h3>Groene Currypasta (van scratch)</h3>
<ul>
<li>10 groene pepers (minder voor minder pit)</li>
<li>4 sjalotjes, 4 teentjes knoflook</li>
<li>2 stengels citroengras (alleen het zachte deel)</li>
<li>3 cm galangal of gember</li>
<li>4 kaffir limoenblaadjes</li>
<li>1 tl garnalenpasta (trassi)</li>
<li>1 tl korianderzaad + 1 tl komijnzaad (geroosterd)</li>
<li>handvol verse koriander inclusief stelen</li>
</ul>
<p>Stamp alles in een vijzel of maal in een keukenmachine tot gladde pasta.</p>
<h3>Groene Curry met Kip — 4 personen</h3>
<ul>
<li>4 el currypasta, 400ml volle kokosmelk</li>
<li>500g kipfilet in stukken, 2 Thaise aubergines</li>
<li>2 el vissaus, 1 el palmsuiker, 4 kaffir limoenblaadjes</li>
<li>handvol Thaise basilicum</li>
</ul>
<h3>Bereiding</h3>
<ol>
<li>Verhit wok. Voeg de dikke laag kokosmelk toe en "bak" hierin de currypasta 2-3 min op hoog vuur.</li>
<li>Voeg rest kokosmelk en limoenblaadjes toe.</li>
<li>Voeg kip toe, kook gaar (8-10 min). Voeg aubergine toe (5 min).</li>
<li>Breng op smaak met vissaus en palmsuiker — proef en balanceer.</li>
<li>Strooi Thaise basilicum erover. Serveer met jasmine rijst.</li>
</ol>
<blockquote>De balans tussen vissaus (zout), suiker (zoet), limoen (zuur) en peper (pittig) is het hart van de Thaise keuken.</blockquote>'],

    ['boek_id' => 2, 'titel' => 'Vietnamese Pho & Chinese Roerbak', 'volgorde' => 4, 'foto' => 'aziatisch', 'inhoud' => '
<h2>Van Hanoi tot Hong Kong</h2>
<h3>Vietnamese Pho Bo — rundvleessoep</h3>
<p>Pho is Vietnam\'s nationale gerecht. De bouillon wordt uren getrokken met geroosterde kruiden.</p>
<h4>Ingrediënten bouillon (6 porties)</h4>
<ul>
<li>1 kg runderbotten (merg en knaken)</li>
<li>500g riblappen of sukadelappen</li>
<li>1 ui + 5 cm gember (geroosterd boven gas of in grill)</li>
<li>3 steranijs, 1 kaneelstokje, 4 kruidnagels</li>
<li>2 el vissaus, 1 el suiker</li>
<li>3 liter water</li>
</ul>
<p>Blancheer de botten. Rooster ui en gember. Kook alles 4-6 uur. Zeef. Breng op smaak met vissaus en suiker. Serveer over rijstnoedels met dun gesneden rauw rundvlees (dat gaart in de hete bouillon), taugé, basilicum, chilipepers en limoensap.</p>
<h3>Chinese Roerbak — de techniek</h3>
<p>Roerbakken is de snelste Aziatische kooktechniek. De sleutel: extreme hitte en kleine porties.</p>
<ul>
<li>Snijd alles even groot voor je begint</li>
<li>Wok zo heet mogelijk maken</li>
<li>Ingrediënten droog — vocht veroorzaakt stomen in plaats van bakken</li>
<li>Nooit te veel tegelijk in de wok — dan daalt de temperatuur</li>
</ul>
<h4>Kung Pao Kip</h4>
<ul>
<li>400g kipfilet in blokjes + marinade: 1 el sojasaus, 1 tl maïzena, 1 tl sesamolie</li>
<li>80g geroosterde pinda\'s</li>
<li>6-8 gedroogde rode chilipepers</li>
<li>Saus: 2 el sojasaus, 1 el rijstazijn, 1 el suiker, 1 tl maïzena, 50ml water</li>
</ul>
<p>Bak kip op hoog vuur. Bak chilipepers en Sichuan-pepers apart. Voeg saus toe en laat indikken. Strooi pinda\'s erover.</p>'],

    // === BOEK 3: Bakken als een Pro ===
    ['boek_id' => 3, 'titel' => 'De Wetenschap van Bakken', 'volgorde' => 1, 'foto' => 'bakken', 'inhoud' => '
<h2>Bakken is scheikunde</h2>
<p>In tegenstelling tot koken is bakken een exacte wetenschap. Een snufje meer bloem, een graad te warm — en je taart mislukt. Maar als je de principes begrijpt, kun je alles maken.</p>
<h3>De vier basisingrediënten</h3>
<ul>
<li><strong>Bloem</strong> — geeft structuur via gluten. Meer bloem = steviger gebak.</li>
<li><strong>Vet (boter)</strong> — geeft smaak en malsheid. Koud vet = bladerdeeg. Zacht vet = cake.</li>
<li><strong>Eieren</strong> — binden, geven kleur en luchtigheid.</li>
<li><strong>Suiker</strong> — zoetheid, maar ook bruining en vochtigheid.</li>
</ul>
<h3>Rijsmiddelen begrijpen</h3>
<ul>
<li><strong>Bakpoeder</strong> — werkt altijd, ook zonder zuur. Voor cakes en muffins.</li>
<li><strong>Baking soda</strong> — werkt alleen met zuur (karnemelk, yoghurt). Geeft extra rijzing.</li>
<li><strong>Gist</strong> — levende organismen die CO₂ produceren. Voor brood en croissants. Heeft tijd nodig.</li>
<li><strong>Geslagen eiwitten</strong> — lucht inslaan door kloppen. Voor soufflés en luchtige cakes.</li>
</ul>
<h3>De gouden bakregels</h3>
<ol>
<li>Lees het recept altijd eerst helemaal door.</li>
<li>Weeg alle ingrediënten af voor je begint.</li>
<li>Alle ingrediënten op kamertemperatuur, tenzij anders vermeld.</li>
<li>Verwarm de oven altijd voor.</li>
<li>Open de ovendeur nooit de eerste 20 minuten bij cakes en brood.</li>
<li>Test met een satéprikker — als hij er droog uitkomt, is het gaar.</li>
</ol>'],

    ['boek_id' => 3, 'titel' => 'De Ultieme Chocoladetaart', 'volgorde' => 2, 'foto' => 'chocoladetaart', 'inhoud' => '
<h2>Rijke chocoladetaart met ganache</h2>
<p>Dit recept geeft een vochtige, intense chocoladetaart. Het geheim? Hete koffie in het beslag — je proeft de koffie zelf niet, maar het maakt de chocoladesmaak veel dieper.</p>
<h3>Ingrediënten voor 24 cm bakblik</h3>
<p><strong>Beslag:</strong></p>
<ul>
<li>200g bloem, 200g fijne suiker, 80g ongezoet cacaopoeder</li>
<li>2 tl bakpoeder, 1 tl baking soda, 1 tl zout</li>
<li>2 eieren, 240ml karnemelk, 120ml zonnebloemolie</li>
<li>2 tl vanille-extract</li>
<li>240ml hete sterke koffie of espresso</li>
</ul>
<p><strong>Ganache:</strong></p>
<ul>
<li>200g pure chocolade min. 70%, grof gehakt</li>
<li>200ml slagroom, 2 el ongezouten boter</li>
</ul>
<h3>Bereiding</h3>
<ol>
<li>Oven voorwarmen op 175°C. Bakblik invetten en bodem bekleden met bakpapier.</li>
<li>Meng alle droge ingrediënten in een grote kom.</li>
<li>Klop eieren, karnemelk, olie en vanille in een andere kom.</li>
<li>Voeg natte mengsel bij droge en roer tot net gecombineerd.</li>
<li>Voeg hete koffie toe en roer door — beslag wordt erg vloeibaar, dat klopt!</li>
<li>Giet in bakblik en bak 35-40 minuten.</li>
<li>Volledig laten afkoelen voor de ganache.</li>
</ol>
<p><strong>Ganache maken:</strong> Verwarm slagroom tot het kookt. Giet over gehakte chocolade. Wacht 2 min, roer glad vanuit het midden. Voeg boter toe. Laat 30 min afkoelen tot smeerbare dikte. Strijk over de taart.</p>
<blockquote>Laat de taart een nacht staan — de volgende dag smaakt hij nog beter.</blockquote>'],

    ['boek_id' => 3, 'titel' => 'Zelfgebakken Brood', 'volgorde' => 3, 'foto' => 'brood', 'inhoud' => '
<h2>Je eerste zelfgebakken brood</h2>
<p>Er gaat niets boven de geur van versgebakken brood. En het is veel makkelijker dan je denkt.</p>
<h3>Wit Busbrood — basisrecept</h3>
<ul>
<li>500g tarwebloem (type 550)</li>
<li>7g instant gist (1 zakje)</li>
<li>10g zout, 1 tl suiker</li>
<li>300ml lauwwarm water, 2 el olijfolie</li>
</ul>
<h3>Bereiding</h3>
<ol>
<li>Meng bloem, gist, suiker en zout. Maak een kuil. Voeg water en olie toe.</li>
<li>Kneed 10 min met de hand tot glad en elastisch. Test: rek het deeg — als je er doorheen kunt kijken zonder scheuren is het goed.</li>
<li>Leg in een ingevette kom. Dek af met een vochtige theedoek. Laat 1 uur rijzen tot verdubbeld.</li>
<li>Deeg terugslaan. Vorm een brood en leg in een ingevet broodvorm.</li>
<li>Laat nog 30-45 min rijzen tot boven de rand.</li>
<li>Oven op 220°C. Zet ovenschaal met water onderin voor stoom (knapperige korst).</li>
<li>Bak 30-35 min. Klop op onderkant — als het hol klinkt is het gaar.</li>
</ol>
<h3>Probleemoplossing</h3>
<ul>
<li><strong>Brood rijst niet</strong> — gist te oud of water te heet (boven 45°C doodt gist)</li>
<li><strong>Brood zakt in</strong> — te lang gerezen of te weinig gekneed</li>
<li><strong>Korst te hard</strong> — te lang gebakken of te weinig stoom</li>
<li><strong>Plakkerig van binnen</strong> — niet lang genoeg gebakken, kern moet 95°C zijn</li>
</ul>
<h3>Variaties</h3>
<ul>
<li><strong>Olijven-rozemarijn brood</strong> — voeg 80g gehakte olijven en 2 el gehakte rozemarijn toe bij stap 1</li>
<li><strong>Volkoren busbrood</strong> — vervang de helft van de bloem door volkoren meel</li>
</ul>'],

    // === BOEK 4: Fit & Lekker ===
    ['boek_id' => 4, 'titel' => 'Voeding die voor je werkt', 'volgorde' => 1, 'foto' => 'gezond', 'inhoud' => '
<h2>Gezond eten zonder gedoe</h2>
<p>Gezond eten hoeft niet saai, duur of ingewikkeld te zijn. Het gaat om het begrijpen van basisprincipes en het vinden van gerechten die je echt lekker vindt.</p>
<h3>De drie macronutriënten</h3>
<ul>
<li><strong>Koolhydraten</strong> — brandstof voor hersenen en spieren. Kies volkoren, zoete aardappel, peulvruchten, fruit.</li>
<li><strong>Eiwitten</strong> — bouwstenen voor spieren. Kies kip, vis, eieren, peulvruchten, Griekse yoghurt.</li>
<li><strong>Vetten</strong> — essentieel voor hormonen. Kies avocado, olijfolie, noten, vette vis.</li>
</ul>
<h3>Het bord-principe</h3>
<p>Simpele manier om gezond te eten zonder te tellen:</p>
<ul>
<li>½ bord groenten</li>
<li>¼ bord eiwitten</li>
<li>¼ bord koolhydraten</li>
<li>Een goede scheut gezond vet</li>
</ul>
<h3>Maaltijdprep — je geheime wapen</h3>
<p>Bereid op zondag voor de week: kook een grote portie graan, rooster groenten, marineer eiwitten. Doordeweeks hoef je alleen nog te assembleren.</p>
<h3>Wat te vermijden</h3>
<ul>
<li>Sterk bewerkte voeding met meer dan 5 ingrediënten die je niet herkent</li>
<li>Toegevoegde suikers verborgen in sauzen, yoghurt en granola</li>
<li>Geraffineerde koolhydraten (wit brood, witte rijst dagelijks)</li>
</ul>
<blockquote>Het gezondste eten is het eten dat je ook daadwerkelijk eet.</blockquote>'],

    ['boek_id' => 4, 'titel' => 'Power Bowls & Maaltijdsalades', 'volgorde' => 2, 'foto' => 'salade', 'inhoud' => '
<h2>Maaltijdsalades die echt vullen</h2>
<p>Een goede maaltijdsalade is geen dieetmaaltijd — het is een complete, voedzame en heerlijke maaltijd.</p>
<h3>Buddha Bowl met Geroosterde Groenten</h3>
<p><strong>Ingrediënten voor 2 personen:</strong></p>
<ul>
<li>200g quinoa of zilvervliesrijst</li>
<li>1 blikje kikkererwten, afgespoeld</li>
<li>1 zoete aardappel in blokjes, 1 rode paprika in reepjes, 1 courgette in plakken</li>
<li>2 handenvol spinazie of rucola, 1 avocado</li>
<li>2 el tahini, 1 citroen, 1 tl komijn, paprika, zout, peper</li>
</ul>
<h3>Bereiding</h3>
<ol>
<li>Oven 200°C. Meng groenten en kikkererwten met olijfolie en kruiden. Rooster 25 min.</li>
<li>Kook quinoa volgens de verpakking.</li>
<li>Tahinidressing: meng tahini met citroensap, knoflook en water tot gewenste dikte.</li>
<li>Verdeel quinoa over kommen. Voeg geroosterde groenten, avocado en spinazie toe. Besprenkel met dressing.</li>
</ol>
<h3>Waterkers-Salade met Gerookte Zalm</h3>
<ul>
<li>150g gerookte zalm, 2 handenvol waterkers of rucola</li>
<li>1 komkommer in halve maantjes, 100g Griekse yoghurt</li>
<li>1 el kappertjes, dille, citroen, zout</li>
</ul>
<p><strong>Dressing:</strong> Meng yoghurt met citroensap, dille en zout. Leg zalm op het groen. Voeg komkommer en kappertjes toe. Lepel dressing erover.</p>
<h3>Griekse Orzo Salade</h3>
<ul>
<li>200g orzo (kleine pasta), 200g feta, cherrytomaatjes, olijven, komkommer, rode ui</li>
<li>Dressing: olijfolie, citroensap, oregano, zout, peper</li>
</ul>
<p>Kook orzo. Meng warm met alle groenten. Voeg dressing toe. Verkruimel feta erover. Laat minstens 30 min intrekken voor het serveren.</p>'],

    ['boek_id' => 4, 'titel' => 'Snelle Weekdagmaaltijden', 'volgorde' => 3, 'foto' => 'gezond', 'inhoud' => '
<h2>Op tafel in 30 minuten</h2>
<p>Drukke doordeweekse dagen vragen om gerechten die snel, gezond en lekker zijn. Deze drie recepten zijn klaar voor je de honger vergeet.</p>
<h3>Kipfilet met Zoete Aardappelstamppot</h3>
<ul>
<li>2 kipfilets, 600g zoete aardappel, 100g spinazie</li>
<li>2 teentjes knoflook, 1 rode ui, 100ml kokosmelk</li>
<li>Kruiden: komijn, paprika, zout, peper</li>
</ul>
<p>Kook zoete aardappel gaar. Kruid de kip en bak 4 min per kant op hoog vuur. Stamp de aardappel met kokosmelk. Roer spinazie erdoorheen. Serveer kip op de stamppot.</p>
<h3>Linzen-Dahl in 20 Minuten</h3>
<ul>
<li>250g rode linzen, 1 blik tomaten, 400ml kokosmelk</li>
<li>1 ui, 3 teentjes knoflook, 2 cm gember</li>
<li>2 tl garam masala, 1 tl kurkuma, 1 tl komijn</li>
</ul>
<p>Fruit ui, knoflook en gember. Voeg specerijen toe (1 min). Voeg linzen, tomaten, kokosmelk en 200ml water toe. Sudder 20 min tot linzen zacht zijn. Op smaak brengen met limoensap en zout. Serveer met naanbrood of basmatirijst.</p>
<h3>Zalmfilet met Groene Asperges</h3>
<ul>
<li>2 zalmfilets, 500g groene asperges</li>
<li>2 el olijfolie, 1 citroen, 2 teentjes knoflook</li>
<li>Verse dille of peterselie</li>
</ul>
<p>Verwarm oven op 200°C. Leg zalm en asperges op een bakplaat. Besprenkel met olijfolie, knoflook en citroensap. Kruid met zout en peper. Bak 15-18 min. Garneer met verse kruiden.</p>'],

    // === BOEK 5: Meesterlijk BBQ ===
    ['boek_id' => 5, 'titel' => 'De Kunst van het Barbecueën', 'volgorde' => 1, 'foto' => 'bbq', 'inhoud' => '
<h2>Vuur, rook en vlees</h2>
<p>Barbecueën is een oerinstinct. Het combineren van vuur, tijd en goed vlees is een van de meest bevredigende dingen die je kunt doen.</p>
<h3>Direct vs. Indirect grillen</h3>
<ul>
<li><strong>Direct grillen</strong> — vlees direct boven de kolen. Hoog vuur, korte tijd. Voor hamburgers, steaks, worstjes. Goed voor stukken tot 3cm dik.</li>
<li><strong>Indirect grillen</strong> — vlees naast de kolen, deksel dicht. Lager vuur, langere tijd. Voor hele kip, spareribs, varkensschouder, beef brisket.</li>
</ul>
<h3>De drie zones op de BBQ</h3>
<ol>
<li><strong>Hete zone</strong> — direct boven de kolen. Voor aanschroeien en grill-marks.</li>
<li><strong>Medium zone</strong> — minder kolen. Voor doorgaren zonder verbranden.</li>
<li><strong>Koele zone</strong> — geen kolen. Wanneer vlees te snel bruin wordt.</li>
</ol>
<h3>Kerntemperaturen — altijd met een thermometer</h3>
<ul>
<li>Rund biefstuk <strong>rare</strong>: 50-52°C</li>
<li>Rund biefstuk <strong>medium</strong>: 57-60°C</li>
<li>Varkensvlees volledig gaar: 68°C</li>
<li>Kip volledig gaar: 74°C</li>
<li>Lam <strong>medium</strong>: 60-65°C</li>
</ul>
<blockquote>Laat vlees altijd rusten na het grillen — minimaal de helft van de gaartijd. De sappen herverdelen zich en het vlees wordt malser.</blockquote>'],

    ['boek_id' => 5, 'titel' => 'Dry Rubs & Marinades', 'volgorde' => 2, 'foto' => 'vlees', 'inhoud' => '
<h2>Smaak inbrengen voor het grillen</h2>
<p>Het verschil tussen een goede en een geweldige BBQ zit in de voorbereiding. Dry rubs en marinades geven diepte en karakter.</p>
<h3>Texas Dry Rub — de klassieker</h3>
<p>Perfect op brisket, spareribs en varkensschouder.</p>
<ul>
<li>4 el grof zeezout + 4 el zwarte peper, grof gemalen</li>
<li>2 el gerookt paprikapoeder + 2 el knoflookpoeder</li>
<li>1 el uienpoeder + 1 el bruine suiker + 1 tl cayennepeper</li>
</ul>
<p>Meng alles. Wrijf het vlees minstens 2 uur — liever een nacht — van tevoren in. Laat onafgedekt in de koelkast: de buitenkant droogt iets in, wat een betere bark (knapperige korst) geeft.</p>
<h3>Klassieke BBQ-saus</h3>
<ul>
<li>120ml ketchup, 4 el appelazijn, 3 el bruine suiker</li>
<li>2 el Worcestershiresaus + 2 el sojasaus</li>
<li>1 el Dijon mosterd, 2 tl gerookt paprika, 1 tl knoflookpoeder</li>
</ul>
<p>Meng alles en kook 10 min op laag vuur. Gebruik als marinade (minstens 4 uur) én als basting-saus tijdens grillen. Voeg saus pas in de laatste 10 min toe — anders verbrand de suiker.</p>
<h3>Low & Slow Spareribs</h3>
<ol>
<li>Verwijder het vlies van de onderkant van de ribben.</li>
<li>Wrijf royaal in met de Texas Dry Rub. Een nacht laten rusten in de koelkast.</li>
<li>Grill indirect op 120°C gedurende 3 uur.</li>
<li>Smeer in met de BBQ-saus de laatste 30 minuten. Temperatuur omhoog naar 160°C.</li>
<li>Klaar als het vlees van het bot begint te trekken — maar nóg niet valt.</li>
</ol>'],

    ['boek_id' => 5, 'titel' => 'De Perfecte Burger & Steak', 'volgorde' => 3, 'foto' => 'bbq', 'inhoud' => '
<h2>Hamburger en steak als in een restaurant</h2>
<h3>De Perfecte Hamburger</h3>
<p>Het geheim van een goede burger is het vlees. Kies gehakt met minstens 20% vet — anders wordt de burger droog.</p>
<h4>Ingrediënten voor 4 burgers</h4>
<ul>
<li>700g rundergehakt (80/20 vet-vlees verhouding)</li>
<li>1 tl zout, 1 tl zwarte peper</li>
<li>4 briochebroodjes</li>
<li>Toppings naar keuze: cheddar, rode ui, augurk, sla, tomaat</li>
</ul>
<h4>Bereiding</h4>
<ol>
<li>Verdeel gehakt in 4 gelijke ballen. Plat drukken tot ±2cm dik. Maak een klein kuiltje in het midden — dit voorkomt dat de burger opbolt.</li>
<li>Breng pas op smaak vlak voor het grillen — zout trekt vocht eruit.</li>
<li>Grill op hoog vuur 3-4 min per kant (medium). Leg kaas op de laatste minuut.</li>
<li>Rooster de broodjes 1 min op de grill.</li>
</ol>
<h3>De Perfecte Steak — Ribeye op de BBQ</h3>
<ul>
<li>2 ribeye steaks van minstens 2,5 cm dik</li>
<li>Grof zeezout + zwarte peper (vlak voor grillen)</li>
<li>2 el boter + 2 teentjes knoflook + verse tijm (voor de pan)</li>
</ul>
<h4>Techniek: aanschroeien + indirect</h4>
<ol>
<li>Breng steak op kamertemperatuur (30 min buiten koelkast).</li>
<li>Droog het vlees goed af met keukenpapier — vocht is de vijand van een goede korst.</li>
<li>Kruid royaal met zout en peper vlak voor grillen.</li>
<li>Schroei 2 min per kant op de heetste zone voor de Maillard-reactie (korst en smaak).</li>
<li>Verplaats naar de indirecte zone en laat doorgaren tot gewenste kerntemperatuur.</li>
<li>Laat 5 min rusten, losjes bedekt met aluminiumfolie.</li>
<li>Optioneel: besprenkel met gesmolten knoflookboter.</li>
</ol>'],

    // === BOEK 6: Groen Genieten ===
    ['boek_id' => 6, 'titel' => 'Vegetarisch Koken voor Iedereen', 'volgorde' => 1, 'foto' => 'groenten', 'inhoud' => '
<h2>Meer groenten, meer smaak</h2>
<p>Vegetarisch koken is niet het weglaten van vlees — het is het ontdekken van een hele nieuwe wereld aan smaken, texturen en technieken.</p>
<h3>Eiwitten zonder vlees</h3>
<ul>
<li><strong>Peulvruchten</strong> — linzen, kikkererwten, zwarte bonen, edamame</li>
<li><strong>Tofu & tempeh</strong> — sojabonen in vaste vorm, veelzijdig en eiwitrijk</li>
<li><strong>Ei & zuivel</strong> — eieren, Griekse yoghurt, kaas</li>
<li><strong>Quinoa</strong> — enige graan met alle essentiële aminozuren</li>
<li><strong>Noten & zaden</strong> — amandelen, hennepzaad, pompoenpitten</li>
</ul>
<h3>Umami zonder vlees</h3>
<p>Vlees heeft van nature veel umami (diepe, hartige smaak). Vegetarisch koken vereist bewust umami opbouwen:</p>
<ul>
<li>Gedroogde paddenstoelen (shiitake, porcini)</li>
<li>Miso pasta — voeg toe ná het koken, nooit erin laten koken</li>
<li>Sojasaus en tamari</li>
<li>Zongedroogde tomaten</li>
<li>Nutritional yeast (edelgistvlokken) — kaasachtige umami</li>
<li>Parmigiano Reggiano (let op het stremsel voor strenge vegetariërs)</li>
</ul>
<h3>De technieken die het verschil maken</h3>
<ul>
<li><strong>Roosteren op hoge temperatuur</strong> — karamelliseert groenten en geeft diepe smaak</li>
<li><strong>Goed kruiden</strong> — specerijen in olie "bloeien" voor meer aroma</li>
<li><strong>Tofu marineren & goed bakken</strong> — perseer eerst het vocht eruit</li>
</ul>'],

    ['boek_id' => 6, 'titel' => 'Soepen & Stoofpotten', 'volgorde' => 2, 'foto' => 'linzensoep', 'inhoud' => '
<h2>Hartverwarmende vegetarische gerechten</h2>
<h3>Rode Linzensoep met Kokos en Gember</h3>
<p>Klaar in 30 minuten, vol smaak en ongelooflijk vullend.</p>
<h4>Ingrediënten voor 4 personen</h4>
<ul>
<li>300g rode linzen, 1 ui, 3 teentjes knoflook, 3 cm verse gember</li>
<li>1 blik gepelde tomaten (400g)</li>
<li>400ml kokosmelk, 1L groentebouillon</li>
<li>2 tl komijn, 2 tl koriander, 1 tl kurkuma, 1 tl gerookt paprika</li>
<li>Sap van 1 limoen + verse koriander voor garnering</li>
</ul>
<h4>Bereiding</h4>
<ol>
<li>Fruit ui, knoflook en gember tot zacht.</li>
<li>Voeg specerijen toe en bak 1 min — dit "bloeit" de specerijen.</li>
<li>Voeg linzen, tomaten, kokosmelk en bouillon toe. Breng aan de kook.</li>
<li>Sudder 20 min tot linzen volledig zacht zijn.</li>
<li>Gedeeltelijk pureren voor romige textuur met nog wat bite.</li>
<li>Op smaak met limoensap, zout en peper.</li>
<li>Serveer met koriander, een schep yoghurt en platbrood.</li>
</ol>
<h3>Geroosterde Bloemkool met Chermoula</h3>
<p>Bloemkool krijgt een compleet andere dimensie door roosteren op hoge temperatuur.</p>
<ul>
<li>1 hele bloemkool in roosjes</li>
<li>Chermoula: koriander, peterselie, knoflook, komijn, paprika, citroen, olijfolie, zout</li>
</ul>
<p>Meng alle chermoula-ingrediënten. Meng met de bloemkool. Rooster 30-35 min op 220°C tot donkerbruin en knapperig. Serveer met couscous en harissa yoghurt.</p>
<blockquote>Roosteren op hoge temperatuur is het geheim van smaakvolle groenten. Vrees de hitte niet.</blockquote>'],

    ['boek_id' => 6, 'titel' => 'Pasta & Risotto Vegetarisch', 'volgorde' => 3, 'foto' => 'groenten', 'inhoud' => '
<h2>Italiaanse klassiekers zonder vlees</h2>
<h3>Cacio e Pepe — pasta in zijn eenvoud</h3>
<p>Slechts drie ingrediënten, maar de techniek maakt het verschil. Dit is de meest minimale pasta denkbaar.</p>
<h4>Ingrediënten voor 2 personen</h4>
<ul>
<li>200g spaghetti of tonnarelli</li>
<li>80g Pecorino Romano, ultrafijn geraspt</li>
<li>2 tl zwarte peper, vers en grof gemalen</li>
<li>zout voor het pastawater</li>
</ul>
<h4>Bereiding</h4>
<ol>
<li>Kook pasta al dente. Bewaar minstens 200ml pastawater.</li>
<li>Rooster de peper 1 min in een droge pan op middelhoog vuur.</li>
<li>Voeg 50ml pastawater toe aan de peper. Laat licht sudderen.</li>
<li>Voeg de pasta toe en gooi goed door.</li>
<li>Haal van het vuur. Voeg de Pecorino toe in kleine porties terwijl je continu roert. Voeg pastawater toe voor de romige saus — het water emulgeert met de kaas.</li>
<li>Serveer direct met extra Pecorino en peper.</li>
</ol>
<h3>Paddenstoelen Risotto met Truffelolie</h3>
<ul>
<li>320g Arborio rijst, 300g gemengde paddenstoelen</li>
<li>150ml witte wijn, 1L warme groentebouillon</li>
<li>60g koude boter, 50g Parmigiano</li>
<li>Een paar druppels truffelolie voor serveren</li>
</ul>
<p>Volg de klassieke risotto-techniek uit het Italiaanse hoofdstuk. Bak de paddenstoelen apart op héél hoog vuur — anders stomen ze i.p.v. bakken. Meng na de mantecatura. Druppel truffelolie vlak voor serveren erover.</p>
<h3>Vegetarische Moussaka</h3>
<ul>
<li>2 grote aubergines in plakken, gezouten en uitgelekt</li>
<li>Linzenbolognese: rode linzen, tomaten, rode wijn, knoflook, kaneel, allspice</li>
<li>Béchamelsaus: boter, bloem, melk, nootmuskaat</li>
</ul>
<p>Gril aubergineplakken. Maak de linzenbolognese (30 min sudderen). Laag aubergine, linzen, aubergine, linzen, béchamel. Bak 45 min op 180°C tot goudbruin.</p>'],
];

// ---------- database vullen ----------
echo '<pre style="font-family:monospace;font-size:13px;line-height:1.6;padding:20px">';
echo "=== Kookboeken Seeder ===\n\n";

// Verwijder bestaande hoofdstukken
$pdo->exec('DELETE FROM hoofdstukken');
echo "✓ Bestaande hoofdstukken verwijderd\n";

// Maak uploads map aan als die niet bestaat
$uploadsDir = __DIR__ . '/uploads/hoofdstukken/';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
}

$stmt = $pdo->prepare('INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud, afbeelding) VALUES (?, ?, ?, ?, ?)');

foreach ($hoofdstukken as $h) {
    $fotoSleutel = $h['foto'];
    $fotoUrl     = $fotoBronnen[$fotoSleutel] ?? null;
    $fotoNaam    = null;

    if ($fotoUrl) {
        $fotoNaam = 'gerecht_' . $fotoSleutel . '_' . $h['boek_id'] . '_' . $h['volgorde'] . '.jpg';
        $doelPad  = $uploadsDir . $fotoNaam;

        if (!file_exists($doelPad) || filesize($doelPad) < 2000) {
            echo "  Downloaden: {$fotoNaam} ... ";
            flush();
            $ok = downloadFoto($fotoUrl, $fotoNaam);
            echo $ok ? "✓\n" : "✗ (geen foto)\n";
            if (!$ok) $fotoNaam = null;
        } else {
            echo "  Foto bestaat al: {$fotoNaam} ✓\n";
        }
    }

    $stmt->execute([$h['boek_id'], $h['titel'], $h['volgorde'], trim($h['inhoud']), $fotoNaam]);
    echo "  Hoofdstuk toegevoegd: [Boek {$h['boek_id']}] {$h['titel']}\n";
}

echo "\n=== Klaar! ===\n";
$tel = $pdo->query('SELECT COUNT(*) FROM hoofdstukken')->fetchColumn();
echo "Totaal {$tel} hoofdstukken in de database.\n\n";
echo '<a href="http://localhost/kookboeken/index.php" style="color:#1B3020;font-weight:bold">→ Ga naar de webshop</a>';
echo '</pre>';
