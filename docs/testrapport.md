# Testrapport Ontmoet de Oudegracht

| | |
| --- | --- |
| Project | Interactieve webapplicatie 'Ontmoet de Oudegracht' met CMS |
| Klant | Het Utrechts Archief |
| Maker | Lars, LarsM.dev |
| Testdatum | Dinsdag 1 december 2026, aangevuld op donderdag 17 december 2026 (hoofdstuk 9) |
| Versie | Commit op `main` van 1 december 2026 |

## 1. Inleiding

In dit rapport staat hoe ik de webapplicatie en het CMS heb getest, wat eruit kwam en wat ik daarna heb verbeterd. Ik heb de 16 testgevallen uit het technisch ontwerp (hoofdstuk 9) uitgevoerd, en daarnaast de checklist van de pagina Testen op Notion: formulieren met rare invoer, schermformaten, toetsenbord, foutmeldingen in de console en de beveiliging van het CMS.

## 2. Testomgeving

- **Server:** mijn Docker-omgeving met Apache, PHP 8.4.25 en MySQL op `http://localhost/`.
- **Browser:** een Chromium-browser (dezelfde engine als Chrome en Edge), met de apparaatweergave voor verschillende schermformaten en touch.
- **Database:** de database `oudegracht` uit `database/tabellen.sql` met de 8 punten en 17 afbeeldingen van het archief, en een testaccount voor het CMS.
- **Beveiligingstesten:** met de browser en met `curl`, zodat ik ook invoer kon sturen die de browser zelf tegenhoudt (zoals een te lange titel of een formulier zonder CSRF-token).

## 3. Resultaten van de testgevallen

| Nr. | Test | Verwacht resultaat | Wat er gebeurde | Resultaat |
| --- | --- | --- | --- | --- |
| 1 | Applicatie openen | Het startscherm met uitleg verschijnt; na Start speelt de film. | Het startscherm opent met de focus op "Start de vaartocht". Na Start speelt de film vanaf het begin. | Goed |
| 2 | Film afspelen | Het bootje beweegt over de kaart mee met de film. | Na 3 seconden film staat het bootje op een andere plek en is het gevaren stuk rood. | Goed |
| 3 | Film komt langs een punt | Het informatiekaartje van dat punt verschijnt. | Op 0:03 verschijnt het kaartje van De Gaardbrug met tekst en foto's. | Goed |
| 4 | Punt op de kaart aantikken | De film springt binnen 1 seconde naar de tijd van dat punt. | Na het aantikken van de Kalisbrug staat de film binnen 0,3 seconde op 1:54 en toont het kaartje de Kalisbrug. | Goed |
| 5 | Colofonknop aantikken | Het colofon opent en sluit weer met de sluitknop of Esc. | Het colofon opent met de focus op Sluiten, gaat dicht met Esc en de focus gaat terug naar de colofonknop. | Goed |
| 6 | 90 seconden niets doen | De wachtstand start; een tik brengt het startscherm terug. | Met de film op pauze start na 90 seconden de wachtstand, de film speelt zonder geluid vanaf het begin. Na een tik verschijnt het startscherm. | Goed |
| 7 | Alles met het toetsenbord bedienen | Elke knop en elk punt is bereikbaar met Tab en te gebruiken met Enter. | Met Tab kom ik langs het colofon, de filmknoppen, de tijdlijn, het informatiekaartje, alle 8 punten en de zoomknoppen, allemaal met een zichtbare focusrand. Enter op een punt laat de film ernaartoe springen. | Goed |
| 8 | Inloggen met een fout wachtwoord | Een algemene foutmelding; geen toegang tot het CMS. | De melding "Het e-mailadres of het wachtwoord klopt niet." verschijnt en ik blijf op de inlogpagina. | Goed |
| 9 | `cms/index.php` openen zonder inloggen | Doorgestuurd naar de inlogpagina. | `index.php` en `punt.php` sturen door naar `login.php`. Een formulier versturen zonder in te loggen verandert niets in de database. | Goed |
| 10 | Punt toevoegen in het CMS | Het punt staat in de lijst en na herladen op de kaart. | Het nieuwe punt staat in de lijst en na herladen op de kaart en de tijdlijn. De plek kies je door op de kaart te tikken. | Goed |
| 11 | Punt op niet zichtbaar zetten | Het punt verdwijnt van de kaart maar blijft in het CMS. | Het punt staat niet meer in `api/punten.php` en niet op de kaart, en in het CMS staat het als "Verborgen". | Goed |
| 12 | `<script>alert(1)</script>` als titel opslaan | De tekst wordt letterlijk getoond; er komt geen pop-up. | De titel staat letterlijk in het CMS, op de kaart en in het kaartje. Er komt geen pop-up. | Goed |
| 13 | `' OR 1=1 --` als e-mailadres invullen | Inloggen mislukt; geen databasefout. | Dezelfde algemene foutmelding als bij een fout wachtwoord, geen databasefout. | Goed |
| 14 | Een PDF uploaden als afbeelding | Foutmelding: alleen JPG, PNG of WebP. | De melding "Kies een afbeelding in JPG, PNG of WebP." verschijnt, ook als de PDF de naam `.jpg` heeft. Een echte JPG wordt opgeslagen met een willekeurige naam. | Goed |
| 15 | Scherm staand of smal maken | De video en de kaart staan onder elkaar; niets valt buiten beeld. | Zie de tabel in hoofdstuk 4. In de applicatie gaat alles goed. In het CMS was de lijst met punten op een telefoon te breed; dat heb ik opgelost. | Goed na verbetering |
| 16 | Lighthouse en Axe DevTools | Toegankelijkheid minimaal 90 en geen ernstige fouten. | Axe vindt op zeven schermen van de applicatie en het CMS 0 problemen (zie hoofdstuk 5). Lighthouse geeft 100 voor toegankelijkheid (zie hoofdstuk 9). | Goed |

## 4. Schermformaten

| Scherm | Formaat | Applicatie | CMS |
| --- | --- | --- | --- |
| Digibord 4K | 3840 × 2160 | Film en kaart naast elkaar, alles schaalt mee (knoppen 109 pixels hoog). Niets valt buiten beeld. | Niet getest, het CMS is voor een laptop. |
| Digibord Full HD | 1920 × 1080 | Film en kaart naast elkaar, het kaartje onder de kaart. | Goed |
| Laptop | 1366 × 768 | Alles past zonder scrollen. | Goed |
| 200% zoom op Full HD | 960 × 540 | Film en kaart onder elkaar, niets valt buiten beeld. | Niet apart getest |
| Tablet staand | 768 × 1024 | Film en kaart onder elkaar, geen horizontale scrollbalk. | Niet apart getest |
| Telefoon | 375 × 812 | Film, knoppen en kaart onder elkaar, geen horizontale scrollbalk. | Eerst te breed door de tabel, na de verbetering goed. Het formulier past. |

## 5. Extra testen uit de checklist

### Toegankelijkheid met Axe

Ik heb axe-core 4.14.1 (de techniek achter Axe DevTools) gedraaid met de regels voor WCAG 2.1 A en AA en de best practices, op een scherm van 1920 × 1080.

| Scherm | Problemen | Regels goed | Handmatig nakijken |
| --- | --- | --- | --- |
| Applicatie met startscherm | 0 | 21 | Contrast van de tekst op de film |
| Applicatie met film en informatiekaartje | 0 | 42 | Contrast van de namen op de kaart, de zoomknoppen, ondertiteling |
| Applicatie met colofon | 0 | 20 | - |
| CMS inloggen | 0 | 29 | - |
| CMS lijst met punten | 0 | 41 | - |
| CMS punt bewerken | 0 | 43 | Contrast bij de kaart, de zoomknoppen |
| CMS nieuw punt met foutmeldingen | 0 | 42 | Contrast bij de kaart, de zoomknoppen |

Axe kan niet alles zelf beoordelen. Deze punten heb ik met de hand nagekeken:

- **Contrast van de tekst op de film:** over de film ligt een donkere laag van 80% aan de linkerkant tot ongeveer 60% aan het einde van de tekst. Ook als de film achter de tekst helemaal wit is, is het contrast met de witte tekst nog minstens 5,2:1. De eis is 4,5:1.
- **Contrast op de kaart:** de nummers zijn #333333 op wit en de namen wit op #333333, dat is 12,6:1.
- **Contrast van de hulpteksten in het CMS:** #595959 op wit, dat is 7:1.
- **Zoomknoppen (+ en -):** de naam voor een screenreader is "Kaart inzoomen" en "Kaart uitzoomen". Een plus en een min zijn tekens en geen woorden, dus dit voldoet aan WCAG 2.5.3.
- **Ondertiteling bij de film:** de film heeft een geluidsspoor, maar ik heb op vijf momenten gemeten en daar staat geen geluid op. De applicatie speelt de film ook zonder geluid af. Er is dus niets om te ondertitelen.

### Formulieren in het CMS

| Invoer | Verwacht | Resultaat |
| --- | --- | --- |
| Alle velden leeg | Een overzicht van de fouten, de focus springt ernaartoe | Goed: vijf meldingen, elke melding linkt naar het veld en staat ook onder het veld. |
| Titel van 101 tekens | Melding dat de titel te lang is | Goed: "De titel mag hooguit 100 tekens lang zijn." |
| Tijd 200, -1, `abc` en `77,5` | Melding over de tijd | Goed, bij alle vier. |
| Nummer `1A`, `123` en leeg | Melding over het nummer | Goed, bij alle drie. |
| Plek in Amsterdam | Melding dat de plek niet in Utrecht ligt | Goed |
| Quotes en rare tekens: `Café "De Postillon" & 't Hoekje — 1929 ✓` | Precies zo opgeslagen en getoond | Goed, in het CMS, de API en het kaartje. |
| `<script>alert("hoi, kan jij dit lezen!");</script>` en `<b>vet</b>` als tekst | Letterlijk getoond, geen pop-up en geen vette tekst | Goed |
| Tekst die geen geldige UTF-8 is | Een gewone foutmelding | Eerst een databasefout, na de verbetering goed (zie hoofdstuk 6). |
| Formulier zonder CSRF-token | Geweigerd | Goed: foutcode 400, er verandert niets. |

### Overige punten

| Punt | Resultaat |
| --- | --- |
| Foutmeldingen in de console en 404's | Geen, in de applicatie en in het CMS. |
| Komen alle afbeeldingen in beeld | Ja, alle 17 afbeeldingen laden. |
| Laadtijd onder 4 seconden | Ja, 0,2 seconden op de lokale server. Online is nog niet getest. |
| Title, description, taal en favicon | Aanwezig op de applicatie en op het CMS (zonder description, die is niet nodig voor een afgeschermd CMS). |
| URL's van het CMS afgeschermd | Ja, zie testgeval 9. |
| Rechten | De applicatie gebruikt een eigen databasegebruiker die alleen SELECT, INSERT, UPDATE en DELETE mag. |
| Testdata verwijderd | De testpunten en de geüploade testafbeelding zijn verwijderd. De database staat weer op 8 punten en 17 afbeeldingen. |
| Privacyverklaring en cookiemelding | Niet nodig: de applicatie slaat niets op van bezoekers en het CMS gebruikt alleen een sessiecookie om ingelogd te blijven. |

## 6. Gevonden fouten en verbeteringen

| Fout | Oorzaak | Oplossing |
| --- | --- | --- |
| De applicatie liep vast bij een punt zonder afbeelding. | Het kaartje ging ervan uit dat elk punt een afbeelding heeft. Met het CMS kan een punt zonder afbeelding bestaan. | Zonder afbeelding laat het kaartje alleen de titel en de tekst zien (`src/js/info.js`). |
| Tekst die geen geldige UTF-8 is gaf een databasefout met het pad van het bestand op het scherm. | MySQL weigert zulke tekst. Een gewone browser stuurt altijd UTF-8, maar een ander programma kan dat anders doen. | Het CMS controleert nu eerst of de tekst geldig is en geeft anders een gewone foutmelding (`src/cms/punt.php`). |
| De lijst met punten in het CMS was op een telefoon breder dan het scherm. | Een tabel met vijf kolommen past niet op 375 pixels. | Alleen de tabel scrolt nu opzij, niet de hele pagina (`src/cms/index.php` en `src/css/cms.css`). |

Na elke verbetering heb ik de test opnieuw gedaan.

## 7. Wat nog niet getest is

- **Andere browsers:** Firefox en Safari heb ik nog niet getest, alleen Chrome en Edge.
- **Echte apparaten:** het touchscreen van school, een iPhone en een Android-telefoon. Ik heb de schermformaten en touch alleen nagebootst in de browser.
- **Screenreader:** nog niet met NVDA getest.
- **Online:** de applicatie staat nog niet op een echte server.
- **Gebruikerstest:** deze stond in mijn plan van aanpak, maar hoefde voor deze opdracht niet.

## 8. Verbetervoorstellen

- **Voor de oplevering:** het testaccount verwijderen en een account maken voor de medewerkers van het archief. Op de echte server `display_errors` uitzetten, zodat een fout nooit een pad of databasemelding laat zien.
- **Inlogpogingen beperken (gedaan op 17 december, zie hoofdstuk 9):** na een aantal foute wachtwoorden even wachten, zodat niemand een wachtwoord kan raden door het heel vaak te proberen.
- **Afbeeldingen kleiner maken:** de foto's zijn 300 tot 460 kB. Als WebP worden ze ongeveer de helft kleiner, wat helpt als het digibord een trage verbinding heeft.
- **Volgorde van de afbeeldingen (gedaan op 17 december, zie hoofdstuk 9):** in het CMS kun je de volgorde nog niet veranderen. Nu komt een nieuwe afbeelding altijd achteraan.

## 9. Aanvulling van 17 december 2026

Na 1 december zijn er onderdelen bij gekomen: het geluid van water, Engels, en in het CMS het beheer van de teksten, de volgorde van de afbeeldingen, de medewerkers en een rem op inlogpogingen. Ze staan als testgeval 17 tot en met 22 in het technisch ontwerp (versie 1.1). Ik heb ze getest in Edge, op dezelfde lokale server.

### Geluid

| Test | Verwacht | Resultaat |
| --- | --- | --- |
| Startscherm en wachtstand | Geen geluid | Goed |
| Vaartocht starten | Het water klinkt, ook bij een tweede bezoeker | Goed |
| Film op pauze of afgelopen | Het geluid stopt, en gaat bij Afspelen weer verder | Goed |
| Geluidsknop met een tik en met Enter | Geluid gaat uit en weer aan, het icoon verandert mee | Goed |

### Teksten in het CMS

| Test | Verwacht | Resultaat |
| --- | --- | --- |
| `cms/teksten.php` openen zonder inloggen | Doorgestuurd naar de inlogpagina | Goed |
| Lege titel en een uitleg van 501 tekens | Twee foutmeldingen, de focus springt ernaartoe | Goed |
| Titel met `<script>`, quotes en rare tekens | Letterlijk te zien op het startscherm, geen pop-up | Goed |
| Een nieuwe regel in het colofon | Ook in de applicatie een nieuwe regel | Goed |
| Formulier zonder CSRF-token | Geweigerd met foutcode 400 | Goed |
| De teksten kunnen niet worden geladen | De standaardteksten blijven staan | Goed |
| Een punt opslaan | Werkt nog zoals eerst | Goed |

### Engels

| Test | Verwacht | Resultaat |
| --- | --- | --- |
| English op het startscherm en EN in de kop, met een tik en met Enter | Alle teksten, namen op de kaart en labels voor schermlezers zijn Engels | Goed |
| Terug naar het Nederlands | Precies dezelfde tekst als aan het begin | Goed |
| Van taal wisselen bij een open informatiekaartje | Het kaartje wisselt mee en de film loopt door | Goed |
| Wachtstand | De volgende bezoeker begint weer in het Nederlands | Goed |
| Een vertaling leeg laten in het CMS | De Nederlandse tekst staat er, met de juiste taal voor schermlezers | Goed |

### Afbeeldingen, medewerkers en inloggen in het CMS

Dit heb ik getest op een kopie met een eigen database, zodat de echte gegevens niet veranderden.

| Test | Verwacht | Resultaat |
| --- | --- | --- |
| Afbeelding twee plekken later zetten met het toetsenbord en opslaan | De nieuwe volgorde staat in de database en in de applicatie | Goed |
| Vijf keer een fout wachtwoord, daarna het goede | Inloggen kan niet; een ander e-mailadres werkt nog wel | Goed |
| Inloggen na een kwartier (tijd in de database verzet) | Inloggen werkt weer | Goed |
| Medewerker toevoegen: leeg formulier en een dubbel e-mailadres | Duidelijke foutmeldingen, er wordt niets opgeslagen | Goed |
| Medewerker toevoegen en daarmee inloggen | Werkt | Goed |
| Medewerker verwijderen | Er komt eerst een vraag; bij annuleren gebeurt niets. Daarna kan de medewerker niet meer inloggen en stopt een open sessie meteen. De punten die de medewerker aanpaste blijven staan | Goed |
| Jezelf verwijderen | Er staat geen knop, en ook de server weigert het | Goed |
| Eigen wachtwoord veranderen | Alleen met het juiste huidige wachtwoord; het oude werkt daarna niet meer | Goed |
| Ingelogd blijven met een account dat niet meer bestaat | Terug naar de inlogpagina | Goed |
| Formulieren zonder CSRF-token | Geweigerd met foutcode 400 | Goed |

### Als er iets niet laadt

Ik heb de punten, de kaart, de film en het geluid om de beurt laten mislukken. Bij de punten, de kaart en de film krijgt de bezoeker een melding, en de rest van de applicatie blijft werken. Zonder geluid speelt de film gewoon af.

### Schermformaten, Axe en Lighthouse

- **Schermformaten:** getest op 3840 × 2160, 1920 × 1080, 1366 × 768, 1280 × 800, 1024 × 768, 960 × 540, 768 × 1024 en 375 × 812. Op 1024 × 768 drukte de nieuwe geluidsknop de tijdlijn weg. Op een liggende tablet en een laptop staat de tijdlijn nu op een eigen regel (`src/css/style.css`). Daarna was alles goed. De taalknop paste eerst niet in de kop op telefoons, tablets en kleine laptops. Daar is de kop nu compacter. Ik heb dat nagemeten op 24 formaten in beide talen, ook rond de grenzen van de media queries.
- **Axe:** 0 problemen in de applicatie in beide talen en in het CMS bij inloggen, een punt, Teksten en Medewerkers, met en zonder foutmeldingen.
- **Lighthouse (desktop):** snelheid 97, toegankelijkheid 100, best practices 100 en SEO 100.

### De rest van de testlijst van school

| Punt | Resultaat |
| --- | --- |
| W3-validator | 0 fouten in de HTML van de applicatie en van de CMS-pagina's Inloggen, Punten en Medewerkers (met foutmeldingen). Daarna weigerde de validator meer aanvragen. De pagina's Punt bewerken en Teksten en de twee CSS-bestanden zijn daarom nog niet gecontroleerd. |
| Security headers | Toegevoegd in `src/.htaccess`: Content-Security-Policy, X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy en, alleen met https, Strict-Transport-Security. Getest op een kopie waar Apache `.htaccess` toestaat: de headers worden meegestuurd en alles werkt nog. Een cijfer van securityheaders.com kan pas als de applicatie online staat. |
| Chrome en Edge op Windows | Engels, de schermformaten en het CMS getest in beide browsers: goed. Het geluid is alleen in Edge getest. |
| Links | Alle links in het menu en op de pagina's van het CMS openen een bestaande pagina. De applicatie zelf heeft geen links naar andere pagina's. |
| Afbeeldingen | Alle 17 laden en hebben een beschrijving in het Nederlands en Engels. |
| Laadtijd onder 4 seconden | 0,3 seconden op de lokale server. |
| Console en 404's | Geen meldingen. |
| SEO | Title, description en favicon staan erin; Lighthouse geeft 100. |
| Privacy en cookies | De applicatie bewaart niets bij de bezoeker. Het CMS bewaart van foute inlogpogingen het e-mailadres en de tijd. Pogingen van langer dan een kwartier geleden worden bij de volgende inlogpoging verwijderd. |
| Mappen bekijken | `uploads/` openen geeft foutcode 403, dus niemand ziet een lijst met bestanden. Ook dit werkt alleen als Apache `.htaccess` toestaat. |
