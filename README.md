# 10.1 Utrechts Archief - Ontmoet de Oudegracht

Schoolproject voor Het Utrechts Archief (HUA), module 6.1 van de opleiding Webdevelopment (GLU), schooljaar 2026-2027.

In maart 2027 opent Het Utrechts Archief de tijdelijke tentoonstelling **Ontmoet de Oudegracht**, omdat de Oudegracht in 2027 900 jaar bestaat. Voor deze tentoonstelling maak ik een interactieve webapplicatie rond een filmopname uit 1929. De film is gemaakt vanaf een varende boot op de Oudegracht, van de Gaardbrug tot de Bezembrug.

## Team

Teamnaam: **LarsM.dev**. Ik werk alleen, dus ik heb alle rollen zelf:

| Rol | Wie | Wat |
| --- | --- | --- |
| Product owner | Lars | Bepaalt welke taken het belangrijkst zijn, op basis van de eisen van de opdrachtgever |
| SCRUM-master | Lars | Bewaakt de planning, het [takenbord](https://github.com/users/LarsM04/projects/1) en het [logboek](docs/logboek.md) |
| Developer | Lars | Ontwerp, webapplicatie, CMS, database en testen |
| Opdrachtgever | Ellen Blom, Het Utrechts Archief | Levert de film en het bronmateriaal en beoordeelt het eindproduct |

## De opdracht

De opdrachtgever is Ellen Blom, educator bij Het Utrechts Archief. De doelgroep is families: mensen van verschillende leeftijden en achtergronden die samen de tentoonstelling bezoeken.

### Wat de opdrachtgever wil zien

- De video staat in beeld en is de basis van de applicatie.
- Naast de video staat een interactieve kaart die live meeloopt met de video.
- Je krijgt informatie en bronnen uit het archief bij punten langs de gracht, op basis van waar je vaart.
- Je kunt punten op de kaart aanklikken om er naartoe te "varen" (vooruit of achteruit in de video).
- Bij het starten staat er een korte uitleg over wat de applicatie is en kan.
- De applicatie ziet er ook aantrekkelijk uit als niemand hem bedient.

### Wat er vanuit school bij komt

- Een CMS waarmee medewerkers van het archief de applicatie zonder technische kennis kunnen beheren.
- Het logo van Het Utrechts Archief in de applicatie.
- Een knop die een pop-up (colofon) opent met informatie over het archief, de applicatie en de maker.

### Wensen (geen must)

- Een taal kunnen kiezen. Gebouwd: Nederlands en Engels.
- Geluiden (geen muziek). Gebouwd: tijdens de vaartocht klinkt water.
- Een quiz of game.
- Google Maps in 3D.

## Technische eisen

- Geschikt voor een groot touchscreen (digibord), dus geen functies die alleen met mouse-over werken.
- Responsive: werkt op schermen met verschillende formaten en verhoudingen.
- Toegankelijk volgens WCAG 2.1 niveau AA.
- De huisstijl van Het Utrechts Archief: kleuren, lettertype en logo van [hetutrechtsarchief.nl](https://hetutrechtsarchief.nl/).

## Toegankelijkheid

Het Utrechts Archief is een overheidsinstelling, daarom moet de applicatie voldoen aan WCAG 2.1 AA. Ik let op de vier principes: waarneembaar, bedienbaar, begrijpelijk en robuust.

Waar ik tijdens het bouwen op let:

- Semantische HTML (`header`, `nav`, `main`, `footer`) en een goede volgorde van koppen.
- Alt-teksten bij afbeeldingen en labels bij formuliervelden.
- Genoeg kleurcontrast (minimaal 4.5:1 voor tekst) en informatie niet alleen met kleur aangeven.
- Een duidelijk zichtbare focus en alles ook met het toetsenbord te bedienen.
- De layout blijft werken als je inzoomt tot 200%.
- ARIA alleen gebruiken als HTML zelf niet genoeg is.

Testen doe ik met Lighthouse, Axe DevTools, een screenreader en alleen het toetsenbord.

Handige links:

- [WCAG quick reference (W3C)](https://www.w3.org/WAI/WCAG22/quickref/?versions=2.1)
- [WCAG checklist van WebAIM](https://webaim.org/standards/wcag/checklist)
- [Toegankelijkheid bij de Rijksoverheid](https://www.rijksoverheid.nl/toegankelijkheid)

## Mappenstructuur

```
README.md         uitleg over het project
docs/             documenten (debriefing, technisch ontwerp, planning, offerte, testrapport)
database/
  tabellen.sql    de database met de tabellen, de punten van het archief en de vaste teksten
  maak-gebruiker.php  maakt een medewerker aan die in het CMS mag
src/              de broncode
  .htaccess       de security headers voor de webserver
  index.html      de startpagina van de webapplicatie
  css/style.css   de opmaak
  css/cms.css     de opmaak van het CMS
  js/app.js       de film, de knoppen, het startscherm en de wachtstand
  js/info.js      het informatiekaartje met de afbeeldingen
  js/kaart.js     de kaart met de punten en het bootje
  js/route.js     de vaarroute: waar is de boot op welk moment in de film
  js/route.test.js  test van de vaarroute
  js/taal.js      Nederlands of Engels, met alle vaste woorden
  js/cms.js       het CMS: de plek van een punt kiezen en afbeeldingen verschuiven
  api/punten.php  de zichtbare punten als JSON voor de webapplicatie
  api/teksten.php de teksten van het startscherm en het colofon als JSON
  audio/          het geluid van het water
  cms/            het CMS: inloggen en de punten, teksten en medewerkers beheren
  includes/       databaseverbinding, inlogcontrole, formulierhulp en de kop van het CMS
  data/           de vormen van de kaart
  fonts/          het lettertype Hanken Grotesk
  img/            logo en favicon
  lib/leaflet/    de kaartbibliotheek Leaflet
  media/          de film en de afbeeldingen (staan niet in de repository)
  uploads/        afbeeldingen die medewerkers in het CMS toevoegen (staan niet in de repository)
```

De code houd ik simpel en overzichtelijk. HTML, CSS en JavaScript staan in aparte bestanden.

## De applicatie bekijken

1. Zet de film van het archief als `oudegracht-1929.mp4` in `src/media` en de afbeeldingen in `src/media/punten`. Ze zijn van het archief en staan daarom niet in de repository.
2. Zet deze map in de map van een webserver met PHP en MySQL. Ik gebruik Apache, PHP 8.4 en MySQL in Docker.
3. Importeer `database/tabellen.sql` in MySQL, bijvoorbeeld met phpMyAdmin. Dat maakt de database `oudegracht` met de punten.
4. Maak in MySQL een gebruiker die alleen SELECT, INSERT, UPDATE en DELETE mag op `oudegracht`. Kopieer `src/includes/config.voorbeeld.php` naar `config.php` en vul daar de gegevens van die gebruiker in.
5. Maak een account voor het CMS: `php database/maak-gebruiker.php "Naam" email wachtwoord` (in Docker: `docker exec fpm php /var/www/html/10.1-Utrechts-Archief/database/maak-gebruiker.php ...`).
6. Open `http://localhost/10.1-Utrechts-Archief/src/` voor de applicatie en `http://localhost/10.1-Utrechts-Archief/src/cms/` voor het CMS. Dubbelklikken op `index.html` werkt niet, omdat de punten uit de database komen.

Op een echte server moet Apache `mod_headers` hebben en `.htaccess` toestaan (`AllowOverride All`), anders werken de security headers niet.

De test van de vaarroute draai je met `node src/js/route.test.js`. De applicatie zelf gebruikt geen Node.js.

## Het CMS gebruiken

Voor medewerkers van het archief. Wijzigingen zie je in de applicatie zodra die opnieuw laadt.

- **Inloggen:** ga naar `/src/cms/` en log in met je e-mailadres en wachtwoord.
- **Punt aanpassen:** kies bij Punten voor Bewerken, verander de tekst en klik onderaan op Opslaan.
- **Punt toevoegen:** klik op Nieuw punt. Vul de titel en de tijd in de film in en tik op de kaart om de plek te kiezen.
- **Afbeelding toevoegen:** kies onderaan het punt een JPG, PNG of WebP van hooguit 5 MB. Vul ook de beschrijving in voor wie de afbeelding niet kan zien.
- **Volgorde van afbeeldingen:** klik bij een afbeelding op Eerder tonen of Later tonen en daarna onderaan op Opslaan.
- **Punt tijdelijk weghalen:** haal het vinkje bij Zichtbaar in de applicatie weg. Verwijderen kan ook, maar dat is niet terug te draaien.
- **Startscherm en colofon:** deze teksten pas je aan bij Teksten.
- **Engels:** klik bij een tekst op Engelse vertaling om die in te vullen. Laat je hem leeg, dan ziet de bezoeker de Nederlandse tekst. Pas je de Nederlandse tekst aan, pas dan ook de Engelse aan.
- **Medewerkers:** hier voeg je een collega toe, verwijder je een account en verander je je eigen wachtwoord. Na vijf foute wachtwoorden kun je een kwartier niet inloggen.

## Bronnen

- Teksten en afbeeldingen bij de punten: Het Utrechts Archief, uit het bestand 'Bronmateriaal en info'. De nummers van de afbeeldingen staan bij de bron in `database/tabellen.sql`.
- Kaart: [OpenStreetMap](https://www.openstreetmap.org/copyright), met [Leaflet](https://leafletjs.com/) (BSD-2-licentie). De vormen op de kaart staan in `src/data/kaart.json` en vallen onder de ODbL.
- Geluid van het water: zelf gemaakt met de computer, geen opname uit 1929. Een echte opname gebruiken kan door `src/audio/water.mp3` te vervangen.
- Lettertype: [Hanken Grotesk](https://github.com/marcologous/hanken-grotesk) (SIL Open Font License).

## Planning

| Wanneer | Wat |
| --- | --- |
| Week 1 | Voorbereiden, kick-off en vragen stellen aan de opdrachtgever (woensdag 11 november 2026) |
| Week 2 | Werken aan de opdracht |
| Week 3 | Werken aan de opdracht en testen |
| Week 4 | Afronden en de eindpresentatie voorbereiden |
| Week 5 | Eindpresentatie bij Het Utrechts Archief (maandag 7 december 2026, 10:00-12:00) |
