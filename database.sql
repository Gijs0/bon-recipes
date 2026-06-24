-- Kookboeken Webplatform Database
-- Aanmaken: kookboeken_db

CREATE DATABASE IF NOT EXISTS kookboeken_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kookboeken_db;

-- Gebruikers
CREATE TABLE gebruikers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    wachtwoord VARCHAR(255) NOT NULL,
    aangemaakt_op DATETIME DEFAULT CURRENT_TIMESTAMP,
    bijgewerkt_op DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categorieën
CREATE TABLE categorieen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL
);

-- Kookboeken
CREATE TABLE kookboeken (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titel VARCHAR(200) NOT NULL,
    auteur VARCHAR(150) NOT NULL,
    beschrijving TEXT,
    prijs DECIMAL(8,2) NOT NULL,
    omslagfoto VARCHAR(255),
    categorie_id INT,
    aangemaakt_op DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categorieen(id)
);

-- Hoofdstukken (e-reader content)
CREATE TABLE hoofdstukken (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kookboek_id INT NOT NULL,
    titel VARCHAR(200) NOT NULL,
    volgorde INT NOT NULL DEFAULT 1,
    inhoud LONGTEXT NOT NULL,
    FOREIGN KEY (kookboek_id) REFERENCES kookboeken(id) ON DELETE CASCADE
);

-- Aankopen
CREATE TABLE aankopen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gebruiker_id INT NOT NULL,
    kookboek_id INT NOT NULL,
    prijs_betaald DECIMAL(8,2) NOT NULL,
    aankoop_datum DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniek_aankoop (gebruiker_id, kookboek_id),
    FOREIGN KEY (gebruiker_id) REFERENCES gebruikers(id),
    FOREIGN KEY (kookboek_id) REFERENCES kookboeken(id)
);

-- Bestellingen (winkelwagen / checkout)
CREATE TABLE bestellingen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gebruiker_id INT NOT NULL,
    totaal DECIMAL(8,2) NOT NULL,
    status ENUM('wachtend','betaald','geannuleerd') DEFAULT 'betaald',
    bestelling_datum DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (gebruiker_id) REFERENCES gebruikers(id)
);

CREATE TABLE bestelling_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bestelling_id INT NOT NULL,
    kookboek_id INT NOT NULL,
    prijs DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (bestelling_id) REFERENCES bestellingen(id),
    FOREIGN KEY (kookboek_id) REFERENCES kookboeken(id)
);

-- Voorbeelddata: categorieën
INSERT INTO categorieen (naam, slug) VALUES
('Italiaans', 'italiaans'),
('Aziatisch', 'aziatisch'),
('Bakken', 'bakken'),
('Gezond', 'gezond'),
('BBQ', 'bbq'),
('Vegetarisch', 'vegetarisch');

-- Voorbeelddata: kookboeken
INSERT INTO kookboeken (titel, auteur, beschrijving, prijs, omslagfoto, categorie_id) VALUES
('De Italiaanse Keuken', 'Marco Rossi', 'Een reis door de klassieke Italiaanse keuken met meer dan 80 recepten van pasta tot tiramisu. Leer hoe echte Italianen koken met verse ingrediënten en eeuwenoude tradities.', 14.99, 'italiaans.jpg', 1),
('Aziatische Smaken', 'Yuki Tanaka', 'Ontdek de rijke smaken van Azië. Van Japanse ramen tot Thaise curry en Vietnamese pho — dit boek neemt je mee op een culinaire wereldreis.', 16.99, 'aziatisch.jpg', 2),
('Bakken als een Pro', 'Sophie de Bakker', 'Van simpele koekjes tot ingewikkelde patisserie. Dit boek legt stap voor stap uit hoe je thuis professioneel kunt bakken.', 12.99, 'bakken.jpg', 3),
('Fit & Lekker', 'Eva Groen', 'Gezond eten hoeft niet saai te zijn. Met meer dan 60 voedzame en smakelijke recepten die snel op tafel staan.', 11.99, 'gezond.jpg', 4),
('Meesterlijk BBQ', 'Jan Vuurman', 'Alles wat je moet weten over barbecueën. Van perfect gegaarde steaks tot vegetarische opties en zelfgemaakte sauzen.', 13.99, 'bbq.jpg', 5),
('Groen Genieten', 'Lisa Bloem', 'Vegetarische keuken op zijn best. Kleurrijke, voedzame gerechten die iedereen aan tafel tevreden stellen.', 10.99, 'vegetarisch.jpg', 6);

-- Voorbeelddata: hoofdstukken voor boek 1
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(1, 'Inleiding: De Italiaanse Filosofie', 1, '<h2>De kunst van het eenvoudig koken</h2><p>Italiaans koken draait om één ding: <strong>kwaliteit boven kwantiteit</strong>. Verse ingrediënten, eenvoudige bereidingen en veel liefde — dat is het geheim achter de beste Italiaanse gerechten.</p><p>In dit boek neem ik je mee door de regio''s van Italië. Van de rijke pastagerechten uit Emilia-Romagna tot de lichte zeevruchtengerechten uit Sicilië.</p><blockquote>"Cucina povera" — de keuken van de armen — heeft de wereld de lekkerste gerechten gegeven.</blockquote><p>Laten we beginnen met de basisprincipes die iedere Italiaanse chef kent:</p><ul><li>Gebruik altijd verse kruiden</li><li>Goed olijfolie is geen luxe, maar een must</li><li>Pastawater is goud — gooi het niet weg</li><li>Kaas rasp je altijd vers</li></ul>'),
(1, 'Pasta Basics', 2, '<h2>De perfecte zelfgemaakte pasta</h2><p>Zelfgemaakte pasta is makkelijker dan je denkt en smaakt véél beter dan pasta uit een pak.</p><h3>Ingrediënten voor 4 personen</h3><ul><li>400g 00-bloem (of gewone bloem)</li><li>4 grote eieren (bij voorkeur met oranje dooier)</li><li>1 tl olijfolie</li><li>snufje zout</li></ul><h3>Bereiding</h3><ol><li>Maak een berg van de bloem op een schoon werkblad. Maak een kuil in het midden.</li><li>Breek de eieren in de kuil. Voeg olie en zout toe.</li><li>Klop de eieren los met een vork en trek langzaam bloem van de randen erbij.</li><li>Kneed het deeg 10 minuten tot het glad en elastisch is.</li><li>Wikkel in plastic folie en laat 30 minuten rusten op kamertemperatuur.</li><li>Rol dun uit en snijd in de gewenste vorm.</li></ol><p><em>Tip: Vers pasta kookt in slechts 2-3 minuten!</em></p>'),
(1, 'Klassieke Sauzen', 3, '<h2>De vijf basis-sauzen</h2><p>Beheers deze sauzen en je kunt eindeloos variëren.</p><h3>1. Pomodoro (tomatensaus)</h3><p>De eenvoudigste saus ter wereld, maar zo lekker als je goede tomaten gebruikt.</p><ul><li>400g gepelde tomaten (blik of vers)</li><li>2 teentjes knoflook</li><li>handvol basilicum</li><li>olijfolie, zout en peper</li></ul><p>Fruit de knoflook zachtjes in olijfolie. Voeg de tomaten toe en pureer grof. Laat 20 minuten sudderen op laag vuur. Voeg basilicum toe vlak voor het serveren.</p><h3>2. Carbonara</h3><p>De echte carbonara bevat <strong>geen</strong> room! Het geheim zit in het emulgeren van ei en kaas.</p><ul><li>200g guanciale of pancetta</li><li>3 eieren + 2 eidooiers</li><li>100g Pecorino Romano (geraspt)</li><li>zwarte peper (ruim)</li></ul><p>Bak het spek knapperig. Mix de eieren met kaas en veel peper. Kook pasta al dente. Meng pasta met spek van het vuur af. Voeg het eimengsel toe en roer snel zodat het romig wordt zonder te stollen.</p>');

-- Voorbeelddata: hoofdstukken voor boek 2
INSERT INTO hoofdstukken (kookboek_id, titel, volgorde, inhoud) VALUES
(2, 'Welkom in Azië', 1, '<h2>Een wereld van smaken</h2><p>Aziatische keuken is niet één keuken — het is een continent vol verschillende tradities, ingrediënten en technieken. Van de subtiele umami van Japan tot de vurige Thaise curries.</p><p>In dit boek verkennen we de keukens van:</p><ul><li><strong>Japan</strong> — precisie, versheid, umami</li><li><strong>Thailand</strong> — balans tussen zoet, zuur, zout en pittig</li><li><strong>Vietnam</strong> — licht, fris, veel kruiden</li><li><strong>China</strong> — veelzijdig, regionaal, wok-koken</li></ul><h3>De basis ingrediënten</h3><p>Zorg dat je altijd deze ingrediënten in huis hebt:</p><ul><li>Sojasaus (licht en donker)</li><li>Sesamolie</li><li>Vissaus</li><li>Rijstazijn</li><li>Gember (vers)</li><li>Knoflook</li><li>Limoenen</li></ul>'),
(2, 'Japanse Ramen', 2, '<h2>Zelfgemaakte Tonkotsu Ramen</h2><p>Ramen is meer dan soep — het is een kunstvorm. Een goede ramen-bouillon vraagt tijd, maar het resultaat is onvergetelijk.</p><h3>Ingrediënten voor de bouillon (6 porties)</h3><ul><li>1 kg varkensbeenderen</li><li>1 kip (in stukken)</li><li>10 cm gember</li><li>6 teentjes knoflook</li><li>2 uien (gehalveerd, geroosterd)</li><li>3 liter water</li></ul><h3>Toppings (per kom)</h3><ul><li>Chashu (gestoofd varkensvlees)</li><li>Nitamago (gemarineerd ei)</li><li>Nori</li><li>Bamboescheuten</li><li>Lente-ui</li><li>Sesamzaad</li></ul><h3>Bereiding bouillon</h3><ol><li>Blancheer de botten 5 minuten in kokend water. Giet het water weg.</li><li>Rooster de uien en gember in een droge pan tot ze zwart zijn.</li><li>Voeg alles samen in een grote pan met 3L water.</li><li>Kook 6-8 uur op laag vuur.</li><li>Zeef de bouillon en breng op smaak.</li></ol>');
