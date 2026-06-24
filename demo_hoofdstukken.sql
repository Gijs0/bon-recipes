USE kookboeken_db;

-- Verwijder bestaande hoofdstukken en vul opnieuw in
DELETE FROM hoofdstukken;

-- =============================================
-- BOEK 1: De Italiaanse Keuken
-- =============================================
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(1, 'De Italiaanse Filosofie', 1, '
<h2>De kunst van het eenvoudig koken</h2>
<p>Italiaans koken draait om één ding: <strong>kwaliteit boven kwantiteit</strong>. Verse ingrediënten, eenvoudige bereidingen en veel liefde — dat is het geheim achter de beste Italiaanse gerechten.</p>
<p>In dit boek neem ik je mee door de regio''s van Italië. Van de rijke pastagerechten uit Emilia-Romagna tot de lichte zeevruchtengerechten uit Sicilië. Elk gerecht vertelt een verhaal over de mensen, het land en de seizoenen.</p>
<blockquote>
"La cucina italiana è un atto d''amore." — Italiaans koken is een daad van liefde.
</blockquote>
<p>De Italiaanse keuken is niet één keuken — het zijn twintig verschillende keukens, één per regio. Noord-Italië kookt met boter en risotto, terwijl het zuiden olijfolie en pasta prefereert. In de kustgebieden eet men vis, in de bergen wild en kaas.</p>
<h3>De vijf gouden regels</h3>
<ul>
<li><strong>Gebruik altijd verse kruiden</strong> — gedroogde kruiden zijn een noodoplossing</li>
<li><strong>Goed olijfolie is geen luxe, maar een must</strong> — kies een extra vergine van goede kwaliteit</li>
<li><strong>Pastawater is goud</strong> — gooi het nooit weg, gebruik het om sauzen te binden</li>
<li><strong>Kaas rasp je altijd vers</strong> — voorgeraspte kaas uit een zakje heeft weinig smaak</li>
<li><strong>Haasten is verboden</strong> — goed Italiaans eten vraagt tijd en geduld</li>
</ul>
<p>In de komende hoofdstukken leer je de basisvaardigheden die elke Italiaanse huiskok beheerst. Van verse pasta maken tot de perfecte risotto, van een klassieke tomatensaus tot een luchtige tiramisu.</p>
<p><em>Benvenuto nella cucina italiana. Welkom in de Italiaanse keuken.</em></p>
'),

(1, 'Zelfgemaakte Pasta', 2, '
<h2>De perfecte verse pasta</h2>
<p>Zelfgemaakte pasta is makkelijker dan je denkt en smaakt véél beter dan pasta uit een pak. Met een beetje oefening maak je het in minder dan een uur.</p>
<h3>Ingrediënten voor 4 personen</h3>
<ul>
<li>400g 00-bloem (of gewone tarwebloem)</li>
<li>4 grote eieren (bij voorkeur met oranje dooier)</li>
<li>1 el olijfolie</li>
<li>snufje zout</li>
</ul>
<h3>Bereiding stap voor stap</h3>
<ol>
<li>Maak een berg van de bloem op een schoon werkblad. Maak een kuil in het midden.</li>
<li>Breek de eieren in de kuil. Voeg olie en zout toe.</li>
<li>Klop de eieren los met een vork en trek langzaam bloem van de randen erbij.</li>
<li>Kneed het deeg met de hand gedurende 10 minuten tot het glad en elastisch aanvoelt.</li>
<li>Druk je duim in het deeg — als het terugveert is het goed gekneed.</li>
<li>Wikkel in plasticfolie en laat 30 minuten rusten op kamertemperatuur.</li>
<li>Rol uit met een pastamachine of een deegroller tot gewenste dikte.</li>
<li>Snijd in de gewenste vorm: tagliatelle, pappardelle of lasagnevellen.</li>
</ol>
<blockquote>
Verse pasta kookt in slechts 2 tot 3 minuten. Proef tijdig!
</blockquote>
<h3>Pastavormen & bijpassende sauzen</h3>
<p>In Italië is het geen toeval welke pasta bij welke saus hoort. Er zijn regels, en Italianen nemen die serieus.</p>
<ul>
<li><strong>Tagliatelle</strong> — ragù alla Bolognese (nooit spaghetti bolognese!)</li>
<li><strong>Penne</strong> — all''arrabbiata of carbonara</li>
<li><strong>Rigatoni</strong> — dikke vleessauzen, amatriciana</li>
<li><strong>Spaghetti</strong> — aglio e olio, cacio e pepe, vongole</li>
<li><strong>Farfalle</strong> — lichte roomsauzen, zalm</li>
</ul>
<p>In het volgende hoofdstuk leer je de klassieke sauzen die bij deze pasta''s horen.</p>
'),

(1, 'Klassieke Sauzen', 3, '
<h2>De vijf sauzen die je moet kennen</h2>
<p>Beheers deze vijf sauzen en je kunt eindeloos variëren. Ze vormen de ruggengraat van de Italiaanse keuken.</p>
<h3>1. Pomodoro — de basis tomatensaus</h3>
<p>De simpelste saus ter wereld, maar zo lekker als je goede tomaten gebruikt.</p>
<ul>
<li>400g gepelde tomaten (blik San Marzano of verse rijpe tomaten)</li>
<li>2 teentjes knoflook</li>
<li>handvol verse basilicum</li>
<li>4 el extra vergine olijfolie</li>
<li>zout naar smaak</li>
</ul>
<p><strong>Bereiding:</strong> Fruit de knoflook zachtjes in olijfolie op laag vuur — hij mag niet bruin worden. Voeg de tomaten toe en pureer grof met een vork. Laat 20 minuten sudderen op laag vuur. Voeg basilicum toe vlak voor het serveren. Nooit suiker toevoegen — als de saus te zuur is, gebruik dan betere tomaten.</p>
<h3>2. Carbonara — romig zonder room</h3>
<p>De echte carbonara bevat <strong>geen room</strong>. Het geheim zit in het emulgeren van ei en kaas met het warme pastawater.</p>
<ul>
<li>200g guanciale (of pancetta als alternatief)</li>
<li>3 eieren + 2 extra eidooiers</li>
<li>100g Pecorino Romano, fijn geraspt</li>
<li>50g Parmigiano Reggiano, fijn geraspt</li>
<li>versgemalen zwarte peper (ruim!)</li>
<li>zout voor het pastawater</li>
</ul>
<p><strong>Bereiding:</strong> Bak het guanciale in blokjes in een droge pan knapperig. Mix de eieren met kaas en veel zwarte peper in een kom. Kook pasta al dente. Bewaar een kopje pastawater. Meng pasta met guanciale van het vuur af. Voeg het eimengsel toe en roer snel — voeg een scheut pastawater toe voor de romige textuur. Serveer direct.</p>
<h3>3. Ragù alla Bolognese</h3>
<p>De échte Bolognese is een langsudderend vleesgerecht, geen snel klaargemaakt gehaktsausje.</p>
<ul>
<li>300g rundergehakt</li>
<li>150g varkensgehakt</li>
<li>1 ui, 1 wortel, 1 stengel selderij (soffritto)</li>
<li>200ml droge witte wijn</li>
<li>200ml volle melk</li>
<li>400g gepelde tomaten</li>
<li>2 el tomatenpuree</li>
</ul>
<p><strong>Bereiding:</strong> Fruit de soffritto zachtjes 15 minuten. Voeg het gehakt toe en bak rul. Blus af met wijn en laat volledig verdampen. Voeg melk toe en laat verdampen. Voeg tomaten en puree toe. Dek af en laat minimaal 2 uur sudderen op heel laag vuur. Hoe langer, hoe beter.</p>
'),

(1, 'Risotto & Antipasti', 4, '
<h2>Risotto — de perfecte rijst</h2>
<p>Risotto maken is een meditatieve bezigheid. Je kunt er niet naast staan scrollen op je telefoon — je moet aandacht geven. Maar het resultaat is de moeite waard.</p>
<h3>Risotto ai Funghi — risotto met paddenstoelen</h3>
<p><strong>Ingrediënten voor 4 personen:</strong></p>
<ul>
<li>320g risottorijst (Arborio of Carnaroli)</li>
<li>300g gemengde paddenstoelen (champignons, shiitake, porcini)</li>
<li>1 ui, fijngesneden</li>
<li>2 teentjes knoflook</li>
<li>150ml droge witte wijn</li>
<li>1L warme groente- of kippenbouillon</li>
<li>60g koude boter, in blokjes</li>
<li>50g Parmigiano, geraspt</li>
<li>verse tijm, peterselie</li>
</ul>
<p><strong>Bereiding:</strong></p>
<ol>
<li>Fruit ui zachtjes in olijfolie tot glazig (8 minuten).</li>
<li>Voeg rijst toe en roer 2 minuten tot de rijst transparant wordt — dit heet "tostatura".</li>
<li>Voeg wijn toe en roer tot volledig opgenomen.</li>
<li>Voeg lepel voor lepel warme bouillon toe — wacht steeds tot de vorige lepel is opgenomen.</li>
<li>Bak ondertussen de paddenstoelen apart in een hete pan met knoflook.</li>
<li>Na 18 minuten is de rijst gaar maar nog licht stevig.</li>
<li>Zet het vuur uit. Voeg koude boter en Parmigiano toe en roer krachtig — dit heet "mantecatura" en geeft de romige textuur.</li>
<li>Voeg paddenstoelen toe, breng op smaak en serveer direct.</li>
</ol>
<blockquote>
Risotto wacht niet op jou — jij wacht op de risotto. Serveer altijd direct.
</blockquote>
<h3>Antipasti — de perfecte start</h3>
<p>Een goede antipasto is de ouverture van een Italiaans diner. Simpel, mooi en lekker.</p>
<ul>
<li><strong>Bruschetta al pomodoro</strong> — geroosterd brood, wrijf in met knoflook, beleg met verse tomaten, basilicum en olijfolie</li>
<li><strong>Carpaccio</strong> — flinterdun gesneden rauwe rundfilet met rucola, Parmigiano en kappertjes</li>
<li><strong>Vitello tonnato</strong> — gekookt kalfsvlees met tonijnsaus, een klassieker uit Piëmont</li>
<li><strong>Caprese</strong> — verse mozzarella di bufala, rijpe tomaten, basilicum, olijfolie en zeezout</li>
</ul>
'),

(1, 'Dolci — Italiaanse Desserts', 5, '
<h2>Het zoete einde</h2>
<p>Een Italiaans dessert is nooit te zwaar, nooit te zoet — het is de perfecte afsluiting van een maaltijd.</p>
<h3>Tiramisu — het klassieke recept</h3>
<p>Tiramisu betekent letterlijk "trek me omhoog" — en dat doet het zeker.</p>
<p><strong>Ingrediënten voor 6-8 personen:</strong></p>
<ul>
<li>500g mascarpone (op kamertemperatuur)</li>
<li>6 eieren, gesplitst</li>
<li>120g fijne suiker</li>
<li>300ml sterke espresso, afgekoeld</li>
<li>4 el Marsala wijn of amaretto (optioneel)</li>
<li>200g lange vingers (Savoiardi)</li>
<li>cacao voor bestuiving</li>
</ul>
<p><strong>Bereiding:</strong></p>
<ol>
<li>Klop de eidooiers met suiker luchtig en bleek (5 minuten) — dit is cruciaal voor de textuur.</li>
<li>Voeg mascarpone toe en meng tot een gladde crème.</li>
<li>Klop de eiwitten stijf met een snufje zout.</li>
<li>Vouw de eiwitten in 3 stappen door het mascarponemengsel.</li>
<li>Meng espresso met eventueel de alcohol. Doop de lange vingers kort — niet te lang, anders worden ze te zacht.</li>
<li>Leg een laag lange vingers in een schaal. Bedek met helft van de crème.</li>
<li>Herhaal met een tweede laag lange vingers en de rest van de crème.</li>
<li>Dek af met plasticfolie en laat minimaal 4 uur opstijven in de koelkast — een nacht is beter.</li>
<li>Bestuif vlak voor het serveren royaal met cacaopoeder.</li>
</ol>
<h3>Panna Cotta met Aardbeien</h3>
<p><strong>Ingrediënten voor 4 personen:</strong></p>
<ul>
<li>500ml slagroom</li>
<li>50g suiker</li>
<li>1 vanillestokje</li>
<li>3 blaadjes gelatine</li>
<li>250g aardbeien + 2 el suiker voor de coulis</li>
</ul>
<p><strong>Bereiding:</strong> Week gelatine 5 minuten in koud water. Verwarm room met suiker en vanille tot het bijna kookt. Knijp gelatine uit en los op in de warme room. Giet in vormpjes en laat 4 uur opstijven. Pureer aardbeien met suiker voor de coulis. Stort de panna cotta op een bord en serveer met de aardbeiensaus.</p>
<blockquote>
Buon appetito e dolce vita!
</blockquote>
');

-- =============================================
-- BOEK 2: Aziatische Smaken
-- =============================================
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(2, 'Welkom in Azië', 1, '
<h2>Een wereld van smaken</h2>
<p>Aziatische keuken is niet één keuken — het is een continent vol verschillende tradities, ingrediënten en technieken. Van de subtiele umami van Japan tot de vurige Thaise curries en de complexe Chinese wok-gerechten.</p>
<p>Het mooie van Aziatisch koken is de <strong>balans</strong>. Elk gerecht streeft naar harmonie tussen de vijf smaken: zoet, zuur, zout, bitter en umami. Geen smaak mag overheersen.</p>
<h3>De onmisbare ingrediënten</h3>
<p>Met deze ingrediënten in huis kun je de meeste Aziatische gerechten maken:</p>
<ul>
<li><strong>Sojasaus</strong> (licht én donker) — de basis van veel Aziatische gerechten</li>
<li><strong>Sesamolie</strong> — voor aroma, nooit voor het bakken</li>
<li><strong>Vissaus</strong> — het geheime ingrediënt van de Thaise keuken</li>
<li><strong>Rijstazijn</strong> — mild zuur voor dressings en marinades</li>
<li><strong>Gember (vers)</strong> — nooit uit een potje</li>
<li><strong>Knoflook</strong> — de basis van alles</li>
<li><strong>Limoenen of citroengras</strong> — voor frisheid</li>
<li><strong>Kokosnootmelk</strong> — voor rijke curries</li>
<li><strong>Oestersaus</strong> — voor diepte en glans</li>
<li><strong>Mirin</strong> — Japanse zoetige rijstwijn</li>
</ul>
<h3>De wok — jouw beste vriend</h3>
<p>Een goed wok-gerecht vereist extreme hitte. Dat is het geheim van de "wok hei" — de rokerige, gegrilde smaak die je bij een goede Aziatische kok krijgt. Verwarm je wok altijd eerst leeg op het hoogste vuur voordat je olie toevoegt.</p>
'),

(2, 'Japanse Ramen van Scratch', 2, '
<h2>De koningin van de noedelsoepen</h2>
<p>Ramen is meer dan soep — het is een kunstvorm. Een echte ramen-bouillon vraagt tijd en geduld, maar het resultaat is onvergetelijk. In Japan zijn er ramen-restaurants die al tientallen jaren dezelfde pot bouillon warmhouden.</p>
<h3>Tonkotsu Bouillon (6 porties)</h3>
<p><strong>Ingrediënten:</strong></p>
<ul>
<li>1 kg varkensbeenderen (vraag je slager om "ramen bones")</li>
<li>500g varkensbuik (voor de chashu)</li>
<li>10 cm verse gember, in plakken</li>
<li>6 teentjes knoflook, geplet</li>
<li>2 uien, gehalveerd en geroosterd</li>
<li>3 liter water</li>
<li>3 el sojasaus</li>
<li>2 el mirin</li>
</ul>
<p><strong>Bereiding bouillon:</strong></p>
<ol>
<li>Blancheer de botten 5 minuten in kokend water. Giet het water weg en spoel de botten af — dit verwijdert onzuiverheden.</li>
<li>Rooster de uienhelft en gember in een droge koekenpan tot ze zwart zijn aan de snijkant.</li>
<li>Doe alles in een grote pan. Voeg 3L koud water toe en breng aan de kook.</li>
<li>Schep het schuim af en kook 6-8 uur op laag vuur met het deksel half erop.</li>
<li>Zeef de bouillon. Hij moet melkachtig wit zijn — dat is goed!</li>
</ol>
<h3>Chashu — gestoofd varkensvlees</h3>
<ol>
<li>Rol de varkensbuik strak op en bind vast met keukentouw.</li>
<li>Bak rondom goudbruin in een pan.</li>
<li>Stoof 2 uur in gelijke delen sojasaus, mirin, sake en water.</li>
<li>Laat afkoelen in het vocht. Snijd in dunne plakken vlak voor het serveren.</li>
</ol>
<h3>Nitamago — gemarineerde ramen-eieren</h3>
<ol>
<li>Kook eieren precies 6,5 minuut. Koel direct af in ijswater.</li>
<li>Pel en marineer minimaal 4 uur in gelijke delen sojasaus en mirin.</li>
<li>Halveer vlak voor het serveren — de dooier moet nog licht zacht zijn.</li>
</ol>
<h3>Samenstellen</h3>
<p>Verwarm de bouillon. Kook verse ramennoedels. Verdeel over kommen. Voeg chashu, nitamago, nori, bamboescheuten, lente-ui en een druppel sesamolie toe. Serveer direct en eet met geluid — in Japan is slurpen een compliment.</p>
'),

(2, 'Thaise Curry', 3, '
<h2>De kunst van de Thaise curry</h2>
<p>Een goede Thaise curry begint met een goede currypasta. Kant-en-klare pasta werkt, maar zelfgemaakt is een andere wereld.</p>
<h3>Groene Currypasta (van scratch)</h3>
<p><strong>Ingrediënten:</strong></p>
<ul>
<li>10 groene pepers (of minder voor minder pit)</li>
<li>4 sjalotjes</li>
<li>4 teentjes knoflook</li>
<li>2 stengels citroengras (alleen het zachte deel)</li>
<li>3 cm galangal of gember</li>
<li>4 kaffir limoenblaadjes</li>
<li>1 tl garnalenpasta (trassi)</li>
<li>1 tl korianderzaad, geroosterd</li>
<li>1 tl komijnzaad, geroosterd</li>
<li>handvol verse koriander (inclusief stelen)</li>
</ul>
<p><strong>Bereiding:</strong> Stamp alles in een vijzel of maal in een keukenmachine tot een gladde pasta. Voeg een scheut water toe als het te droog is.</p>
<h3>Groene Curry met Kip en Aubergine</h3>
<p><strong>Ingrediënten voor 4 personen:</strong></p>
<ul>
<li>4 el zelfgemaakte of kant-en-klare groene currypasta</li>
<li>400ml kokosmelk (volle versie)</li>
<li>500g kipfilet, in stukken</li>
<li>2 Thaise aubergines of 1 gewone aubergine</li>
<li>2 el vissaus</li>
<li>1 el palmsuiker of bruine suiker</li>
<li>4 kaffir limoenblaadjes</li>
<li>handvol Thaise basilicum</li>
</ul>
<p><strong>Bereiding:</strong></p>
<ol>
<li>Verhit een wok of pan. Voeg de bovenkant van de kokosmelk toe (het dikke gedeelte) en "bak" hierin de currypasta 2-3 minuten op hoog vuur tot het geurig ruikt.</li>
<li>Voeg de rest van de kokosmelk toe. Voeg de limoenblaadjes toe.</li>
<li>Voeg de kip toe en kook gaar (8-10 minuten).</li>
<li>Voeg aubergine toe en kook nog 5 minuten.</li>
<li>Breng op smaak met vissaus en palmsuiker — proef en balanceer.</li>
<li>Strooi Thaise basilicum erover. Serveer met jasmine rijst.</li>
</ol>
<blockquote>
De balans tussen vissaus (zout), suiker (zoet), limoen (zuur) en peper (pittig) is het hart van de Thaise keuken.
</blockquote>
');

-- =============================================
-- BOEK 3: Bakken als een Pro
-- =============================================
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(3, 'De Wetenschap van Bakken', 1, '
<h2>Bakken is scheikunde</h2>
<p>In tegenstelling tot koken is bakken een exacte wetenschap. Een snufje meer bloem, een graad te warm — en je taart mislukt. Maar als je de principes begrijpt, kun je alles maken.</p>
<h3>De vier basisingrediënten</h3>
<p>Elk gebak draait om de juiste verhouding van vier ingrediënten:</p>
<ul>
<li><strong>Bloem</strong> — geeft structuur via gluten. Meer bloem = steviger gebak.</li>
<li><strong>Vet (boter)</strong> — geeft smaak en malsheid. Koud vet = bladerdeeg. Zacht vet = cake.</li>
<li><strong>Eieren</strong> — binden, geven kleur en luchtigheid.</li>
<li><strong>Suiker</strong> — zoetheid, maar ook bruining en vochtigheid.</li>
</ul>
<h3>Rijsmiddelen begrijpen</h3>
<ul>
<li><strong>Bakpoeder</strong> — werkt altijd, ook zonder zuur. Gebruik voor cakes en muffins.</li>
<li><strong>Baking soda (natriumbicarbonaat)</strong> — werkt alleen in combinatie met zuur (karnemelk, yoghurt, azijn). Geeft extra rijzing.</li>
<li><strong>Gist</strong> — levende organismen die CO2 produceren. Voor brood en croissants. Heeft tijd nodig.</li>
<li><strong>Geslagen eieren/eiwitten</strong> — lucht inslaan door kloppen. Voor soufflés, mousses en luchtige cakes.</li>
</ul>
<h3>De gouden bakregels</h3>
<ol>
<li>Lees het recept altijd eerst helemaal door.</li>
<li>Weeg alle ingrediënten af voor je begint.</li>
<li>Alle ingrediënten op kamertemperatuur (tenzij anders vermeld).</li>
<li>Verwarm de oven altijd voor.</li>
<li>Open de ovendeur nooit de eerste 20 minuten bij cakes en brood.</li>
<li>Test met een satéprikker — als hij er droog uitkomt, is het goed.</li>
</ol>
'),

(3, 'Perfecte Chocoladetaart', 2, '
<h2>De ultieme chocoladetaart</h2>
<p>Dit recept geeft een rijke, vochtige chocoladetaart die elke chocoladelievhebber gelukkig maakt. Het geheim? Hete koffie in het beslag.</p>
<h3>Ingrediënten voor een taart van 24cm</h3>
<p><strong>Beslag:</strong></p>
<ul>
<li>200g bloem</li>
<li>200g fijne suiker</li>
<li>80g cacaopoeder (ongezoet)</li>
<li>2 tl bakpoeder</li>
<li>1 tl baking soda</li>
<li>1 tl zout</li>
<li>2 eieren</li>
<li>240ml karnemelk</li>
<li>120ml zonnebloemolie</li>
<li>2 tl vanille-extract</li>
<li>240ml hete (espresso)koffie</li>
</ul>
<p><strong>Chocoladeganache (topping):</strong></p>
<ul>
<li>200g pure chocolade (min. 70%), gehakt</li>
<li>200ml slagroom</li>
<li>2 el boter</li>
</ul>
<h3>Bereiding</h3>
<ol>
<li>Verwarm de oven voor op 175°C. Vet een bakblik van 24cm in en bekleed de bodem met bakpapier.</li>
<li>Meng alle droge ingrediënten in een grote kom.</li>
<li>Klop in een andere kom: eieren, karnemelk, olie en vanille.</li>
<li>Voeg het natte mengsel bij het droge en roer tot net gecombineerd.</li>
<li>Voeg de hete koffie toe en roer snel door — het beslag wordt erg vloeibaar, dat is goed!</li>
<li>Giet in het bakblik en bak 35-40 minuten.</li>
<li>Laat volledig afkoelen voor je de ganache toevoegt.</li>
</ol>
<p><strong>Ganache:</strong> Verwarm de slagroom tot het kookt. Giet over de gehakte chocolade. Wacht 2 minuten en roer dan glad vanuit het midden. Voeg boter toe. Laat 30 minuten afkoelen tot smeerbare dikte. Strijk over de taart.</p>
<blockquote>
De koffie maakt de chocoladesmaak dieper — je proeft de koffie zelf niet.
</blockquote>
'),

(3, 'Brood Bakken voor Beginners', 3, '
<h2>Je eerste zelfgebakken brood</h2>
<p>Er gaat niets boven de geur van versgebakken brood. En het is veel makkelijker dan je denkt.</p>
<h3>Basisbrood — Wit Busbrood</h3>
<p><strong>Ingrediënten:</strong></p>
<ul>
<li>500g tarwebloem (type 550)</li>
<li>7g instant gist (1 zakje)</li>
<li>10g zout</li>
<li>1 tl suiker</li>
<li>300ml lauwwarm water</li>
<li>2 el olijfolie</li>
</ul>
<p><strong>Bereiding:</strong></p>
<ol>
<li>Meng bloem, gist, suiker en zout. Maak een kuil in het midden.</li>
<li>Voeg water en olie toe. Meng tot een deeg.</li>
<li>Kneed 10 minuten met de hand (of 5 minuten in een keukenmachine) tot het deeg glad en elastisch is. Test: rek het deeg uit — als je er doorheen kunt kijken zonder dat het scheurt (het "vensterglaasje"), is het goed gekneed.</li>
<li>Leg in een ingevette kom, dek af met een vochtige theedoek. Laat 1 uur rijzen op een warme plek tot het verdubbeld is.</li>
<li>Druk de lucht eruit (terugslaan). Vorm een brood en leg in een ingevet broodvorm.</li>
<li>Laat nog 30-45 minuten rijzen tot boven de rand van de vorm.</li>
<li>Verwarm oven voor op 220°C. Zet een ovenschaal met water onderin (stoom zorgt voor een knapperige korst).</li>
<li>Bak 30-35 minuten. Klop op de onderkant — als het hol klinkt, is het gaar.</li>
<li>Laat afkoelen op een rooster voor het aansnijden.</li>
</ol>
<h3>Probleemoplossing</h3>
<ul>
<li><strong>Brood rijst niet</strong> — gist is te oud of water was te heet (doodt de gist)</li>
<li><strong>Brood zakt in</strong> — te lang gerezen of te weinig gekneed</li>
<li><strong>Korst te hard</strong> — te lang gebakken of te weinig stoom</li>
<li><strong>Plakkerig van binnen</strong> — niet lang genoeg gebakken</li>
</ul>
');

-- =============================================
-- BOEK 4: Fit & Lekker
-- =============================================
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(4, 'Gezond Eten Begint Met Begrip', 1, '
<h2>Voeding die voor je werkt</h2>
<p>Gezond eten hoeft niet saai, duur of ingewikkeld te zijn. Het gaat om het begrijpen van basisprincipes en het vinden van gerechten die je echt lekker vindt.</p>
<h3>De drie macronutriënten</h3>
<ul>
<li><strong>Koolhydraten</strong> — brandstof voor je hersenen en spieren. Kies volkoren, zoete aardappel, peulvruchten, fruit.</li>
<li><strong>Eiwitten</strong> — bouwstenen voor spieren en herstel. Kies kip, vis, eieren, peulvruchten, Griekse yoghurt.</li>
<li><strong>Vetten</strong> — essentieel voor hormonen en vitamine-opname. Kies avocado, olijfolie, noten, vette vis.</li>
</ul>
<h3>Het bord-principe</h3>
<p>Een simpele manier om gezond te eten zonder te tellen:</p>
<ul>
<li>½ bord groenten</li>
<li>¼ bord eiwitten</li>
<li>¼ bord koolhydraten</li>
<li>Een goede scheut gezond vet</li>
</ul>
<h3>Maaltijd prep — je geheime wapen</h3>
<p>Bereid op zondag je eten voor de week voor. Kook een grote portie graan, rooster groenten, marineer eiwitten. Dan hoef je doordeweeks alleen nog te assembleren.</p>
<blockquote>
Het gezondste eten is het eten dat je ook daadwerkelijk eet.
</blockquote>
'),

(4, 'Power Bowls & Salades', 2, '
<h2>Maaltijdsalades die echt vullen</h2>
<p>Een goede maaltijdsalade is geen dieetmaaltijd — het is een complete, voedzame en heerlijke maaltijd.</p>
<h3>Buddha Bowl met Geroosterde Groenten</h3>
<p><strong>Ingrediënten voor 2 personen:</strong></p>
<ul>
<li>200g quinoa of zilvervliesrijst</li>
<li>1 blikje kikkererwten, afgespoeld</li>
<li>1 zoete aardappel, in blokjes</li>
<li>1 rode paprika, in reepjes</li>
<li>1 courgette, in plakken</li>
<li>2 handenvol spinazie of rucola</li>
<li>1 avocado</li>
<li>2 el tahini</li>
<li>1 citroen</li>
<li>1 tl komijn, paprika, zout, peper</li>
</ul>
<p><strong>Bereiding:</strong></p>
<ol>
<li>Verwarm oven op 200°C. Meng de groenten en kikkererwten met olijfolie en kruiden. Rooster 25 minuten.</li>
<li>Kook de quinoa volgens de verpakking.</li>
<li>Maak dressing: meng tahini met citroensap, een teentje knoflook en water tot gewenste dikte.</li>
<li>Verdeel quinoa over kommen. Leg de geroosterde groenten erop. Voeg avocado, spinazie toe. Besprenkel met de tahinidressing.</li>
</ol>
<h3>Waterkers-Salade met Gerookte Zalm</h3>
<ul>
<li>150g gerookte zalm</li>
<li>2 handenvol waterkers of rucola</li>
<li>1 komkommer, in halve maantjes</li>
<li>100g Griekse yoghurt</li>
<li>1 el kappertjes</li>
<li>Dille, citroen, zout</li>
</ul>
<p><strong>Dressing:</strong> Meng yoghurt met citroensap, dille en zout. Leg de zalm op het groen. Voeg komkommer en kappertjes toe. Lepel de yoghurtdressing erover.</p>
');

-- =============================================
-- BOEK 5: Meesterlijk BBQ
-- =============================================
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(5, 'De Kunst van het Barbecueën', 1, '
<h2>Vuur, rook en vlees</h2>
<p>Barbecueën is een oerinstinct. Het combineren van vuur, tijd en goed vlees is een van de meest bevredigende dingen die je in de keuken (of tuin) kunt doen.</p>
<h3>Direct vs. Indirect grillen</h3>
<p>Dit is het belangrijkste principe van het barbecueën:</p>
<ul>
<li><strong>Direct grillen</strong> — vlees direct boven de kolen. Hoog vuur, korte tijd. Voor hamburgers, steaks, worstjes en kebabs. Goed voor porties tot 3cm dik.</li>
<li><strong>Indirect grillen</strong> — vlees naast de kolen, met het deksel dicht. Lager vuur, langere tijd. Voor grote stukken: hele kip, spareribs, varkensschouder, beef brisket.</li>
</ul>
<h3>De drie zones op de BBQ</h3>
<ol>
<li><strong>Hete zone</strong> — direct boven de kolen. Voor aanschroeien.</li>
<li><strong>Medium zone</strong> — minder kolen. Voor doorgaren.</li>
<li><strong>Koele zone</strong> — geen kolen. Als vlees te snel bruin wordt.</li>
</ol>
<h3>Kerntemperaturen</h3>
<p>Een vleesthermometer is het beste gereedschap dat je kunt kopen.</p>
<ul>
<li>Rund biefstuk <strong>rare</strong>: 50-52°C</li>
<li>Rund biefstuk <strong>medium</strong>: 57-60°C</li>
<li>Varkensvlees gaar: 68°C</li>
<li>Kip gaar: 74°C</li>
<li>Lamsvlees <strong>medium</strong>: 60-65°C</li>
</ul>
<blockquote>
Laat vlees altijd rusten na het grillen — minimaal de helft van de gaartijd. De sappen herverdelen zich.
</blockquote>
'),

(5, 'Dry Rubs & Marinades', 2, '
<h2>Smaak inbrengen voor het grillen</h2>
<p>Het verschil tussen een goede en een geweldige BBQ zit in de voorbereiding. Dry rubs en marinades geven diepte en karakter.</p>
<h3>Texas Dry Rub — de klassieker</h3>
<p>Geweldig op brisket, spareribs en varkensschouder.</p>
<ul>
<li>4 el grof zeezout</li>
<li>4 el zwarte peper, grof gemalen</li>
<li>2 el gerookt paprikapoeder</li>
<li>2 el knoflookpoeder</li>
<li>1 el uienpoeder</li>
<li>1 el bruine suiker</li>
<li>1 tl cayennepeper</li>
</ul>
<p>Meng alles. Wrijf het vlees minstens 2 uur (liever een nacht) van tevoren in. Laat onafgedekt in de koelkast — de buitenkant droogt iets in, wat een betere bark (korst) geeft.</p>
<h3>Klassieke BBQ-marinade</h3>
<p>Perfect voor kip, ribben en varkensvlees.</p>
<ul>
<li>120ml ketchup</li>
<li>4 el appelazijn</li>
<li>3 el bruine suiker</li>
<li>2 el Worcestershiresaus</li>
<li>2 el sojasaus</li>
<li>1 el Dijon mosterd</li>
<li>2 tl gerookt paprikapoeder</li>
<li>1 tl knoflookpoeder</li>
</ul>
<p>Meng alles en kook 10 minuten op laag vuur. Gebruik als marinade (minstens 4 uur) én als basting-saus tijdens het grillen. Voeg saus pas toe in de laatste 10 minuten — anders verbrand de suiker.</p>
');

-- =============================================
-- BOEK 6: Groen Genieten
-- =============================================
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(6, 'Vegetarisch Koken voor Iedereen', 1, '
<h2>Meer groenten, meer smaak</h2>
<p>Vegetarisch koken is niet het weglaten van vlees — het is het ontdekken van een hele nieuwe wereld aan smaken, texturen en technieken.</p>
<h3>Eiwitten zonder vlees</h3>
<p>De meest gestelde vraag: "Maar waar haal je je eiwitten vandaan?" Het antwoord vergt een lijst:</p>
<ul>
<li><strong>Peulvruchten</strong> — linzen, kikkererwten, zwarte bonen, edamame</li>
<li><strong>Tofu & tempeh</strong> — sojabonen in vaste vorm, veelzijdig en eiwitrijk</li>
<li><strong>Ei & zuivel</strong> — eieren, Griekse yoghurt, cottage cheese, kaas</li>
<li><strong>Quinoa</strong> — enige graan met alle essentiële aminozuren</li>
<li><strong>Noten & zaden</strong> — amandelen, hennepzaad, pompoenpitten</li>
<li><strong>Seitan</strong> — tarwegluten, heeft de textuur van vlees</li>
</ul>
<h3>Umami zonder vlees</h3>
<p>Vlees heeft van nature veel umami (de hartige, diepe smaak). Vegetarisch koken vereist bewust umami opbouwen:</p>
<ul>
<li>Parmigiano Reggiano (vegetariërs letten op het stremsel)</li>
<li>Gedroogde paddenstoelen (shiitake, porcini)</li>
<li>Miso pasta</li>
<li>Sojasaus en tamari</li>
<li>Zongedroogde tomaten</li>
<li>Nutritional yeast (edelgistvlokken)</li>
</ul>
'),

(6, 'Linzensoep & Warme Gerechten', 2, '
<h2>Hartverwarmende vegetarische gerechten</h2>
<h3>Rode Linzensoep met Kokos en Gember</h3>
<p>Klaar in 30 minuten, vol smaak en ongelooflijk vullend.</p>
<p><strong>Ingrediënten voor 4 personen:</strong></p>
<ul>
<li>300g rode linzen</li>
<li>1 ui, gesnipperd</li>
<li>3 teentjes knoflook</li>
<li>3 cm verse gember</li>
<li>1 blik gepelde tomaten (400g)</li>
<li>400ml kokosmelk</li>
<li>1L groentebouillon</li>
<li>2 tl komijn</li>
<li>2 tl koriander</li>
<li>1 tl kurkuma</li>
<li>1 tl gerookt paprika</li>
<li>sap van 1 limoen</li>
<li>verse koriander voor garnering</li>
</ul>
<p><strong>Bereiding:</strong></p>
<ol>
<li>Fruit ui, knoflook en gember in olijfolie op middelhoog vuur tot zacht.</li>
<li>Voeg alle specerijen toe en bak 1 minuut — dit "bloeit" de specerijen en geeft meer aroma.</li>
<li>Voeg linzen, tomaten, kokosmelk en bouillon toe. Breng aan de kook.</li>
<li>Laat 20 minuten sudderen tot de linzen volledig zacht zijn.</li>
<li>Pureer gedeeltelijk voor een romige maar nog wel wat textuur hebbende soep.</li>
<li>Breng op smaak met limoensap, zout en peper.</li>
<li>Serveer met koriander, een schep yoghurt en platbrood.</li>
</ol>
<h3>Geroosterde Bloemkool met Chermoula</h3>
<p>Bloemkool krijgt een compleet andere dimensie door het te roosteren op hoge temperatuur.</p>
<ul>
<li>1 hele bloemkool, in roosjes</li>
<li>Chermoula: koriander, peterselie, knoflook, komijn, paprika, citroen, olijfolie, zout</li>
</ul>
<p>Meng alle chermoula-ingrediënten. Meng met de bloemkool. Rooster 30-35 minuten op 220°C tot donkerbruin en knapperig. Serveer met couscous en harissa yoghurt.</p>
<blockquote>
Roosteren op hoge temperatuur is het geheim van smaakvolle groenten. Vrees de hitte niet.
</blockquote>
');
