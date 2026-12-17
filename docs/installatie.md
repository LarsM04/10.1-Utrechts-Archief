# Installatie

Zo draai je de applicatie en het CMS op je eigen computer.

1. Zet de film van het archief als `oudegracht-1929.mp4` in `src/media` en de afbeeldingen in `src/media/punten`. Ze zijn van het archief en staan daarom niet in de repository.
2. Zet deze map in de map van een webserver met PHP en MySQL. Ik gebruik Apache, PHP 8.4 en MySQL in Docker.
3. Importeer `database/tabellen.sql` in MySQL, bijvoorbeeld met phpMyAdmin. Dat maakt de database `oudegracht` met de punten.
4. Maak in MySQL een gebruiker die alleen SELECT, INSERT, UPDATE en DELETE mag op `oudegracht`. Kopieer `src/includes/config.voorbeeld.php` naar `config.php` en vul daar de gegevens van die gebruiker in.
5. Maak een account voor het CMS: `php database/maak-gebruiker.php "Naam" email wachtwoord` (in Docker: `docker exec fpm php /var/www/html/10.1-Utrechts-Archief/database/maak-gebruiker.php ...`).
6. Open `http://localhost/10.1-Utrechts-Archief/src/` voor de applicatie en `http://localhost/10.1-Utrechts-Archief/src/cms/` voor het CMS. Dubbelklikken op `index.html` werkt niet, omdat de punten uit de database komen.

Op een echte server moet Apache `mod_headers` hebben en `.htaccess` toestaan (`AllowOverride All`), anders werken de security headers niet.

De test van de vaarroute draai je met `node src/js/route.test.js`. De applicatie zelf gebruikt geen Node.js.
