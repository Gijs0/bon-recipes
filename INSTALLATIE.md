# CookBook Store — Installatie

## Vereisten
- XAMPP (of WAMP/Laragon) met Apache + MySQL + PHP 8+
- Browser (Chrome, Firefox, Edge)

## Stap 1: Bestanden plaatsen
Kopieer de map `kookboeken/` naar:
```
C:\xampp\htdocs\kookboeken\
```

## Stap 2: Database aanmaken
1. Start XAMPP → Apache en MySQL starten
2. Ga naar: http://localhost/phpmyadmin
3. Klik op "Nieuw" → database naam: `kookboeken_db`
4. Klik op "SQL" tab → plak inhoud van `database.sql` → Uitvoeren

## Stap 3: Config aanpassen (indien nodig)
Open `includes/config.php`:
```php
define('DB_HOST', 'localhost');   // normaal 'localhost'
define('DB_USER', 'root');        // standaard XAMPP gebruiker
define('DB_PASS', '');            // standaard XAMPP wachtwoord (leeg)
define('DB_NAME', 'kookboeken_db');
define('SITE_URL', 'http://localhost/kookboeken');
```

## Stap 4: Website openen
Ga naar: http://localhost/kookboeken/

## Test accounts aanmaken
1. Ga naar: http://localhost/kookboeken/registreren.php
2. Maak een account aan
3. Log in en koop een kookboek
4. Lees het kookboek via de e-reader

## Admin paneel
http://localhost/kookboeken/admin/
(vereist ingelogd zijn)

## Pagina overzicht
| Pagina | URL |
|--------|-----|
| Homepage / Catalogus | /index.php |
| Zoeken | /zoeken.php |
| Boek bekijken | /boek.php?id=1 |
| Registreren | /registreren.php |
| Inloggen | /inloggen.php |
| Winkelwagen | /winkelwagen.php |
| Afrekenen | /afrekenen.php |
| E-reader | /lezen.php?id=1 |
| Mijn bibliotheek | /mijn-boeken.php |
| Bestellingen | /bestellingen.php |
| Account | /account.php |
| Admin | /admin/ |
