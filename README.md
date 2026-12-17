# Ontmoet de Oudegracht

Een interactieve webapplicatie met CMS voor Het Utrechts Archief. Bezoekers van de tentoonstelling varen mee met een film uit 1929, gemaakt vanaf een boot op de Oudegracht. Een bootje vaart live mee op de kaart en bij elk punt verschijnt uitleg uit het archief.

Schoolproject van **Lars (LarsM.dev)**, module 6.1 van de opleiding Webdevelopment (Grafisch Lyceum Utrecht), schooljaar 2026-2027.

| De applicatie | Het CMS |
| --- | --- |
| ![De film met daarnaast de kaart met het bootje en een informatiekaartje over de Maartensbrug](docs/afbeeldingen/applicatie.jpg) | ![De lijst met punten langs de gracht in het CMS](docs/afbeeldingen/cms.jpg) |

De film en de foto's zijn van het archief. Daarom staan er in deze afbeelding vlakken op die plek. In de demonstratievideo zie je de echte beelden.

## Snel vinden

**Weinig tijd?** Bekijk de [demonstratievideo](https://github.com/LarsM04/10.1-Utrechts-Archief/releases/tag/demovideo) van 3:41. Daarin zie je de applicatie, het CMS en mijn keuzes.

| Onderdeel | Waar |
| --- | --- |
| Demonstratievideo | [Video](https://github.com/LarsM04/10.1-Utrechts-Archief/releases/tag/demovideo) |
| Team en rollen | [Team](#team) |
| Debriefing | [debriefing.pdf](docs/debriefing.pdf) |
| Plan van aanpak | [plan-van-aanpak.pdf](docs/plan-van-aanpak.pdf) |
| Offerte | [offerte.pdf](docs/offerte.pdf) |
| Planning | [Takenbord in GitHub Projects](https://github.com/users/LarsM04/projects/1) |
| Technisch ontwerp | [technisch-ontwerp.pdf](docs/technisch-ontwerp.pdf) |
| Schermontwerp en huisstijl | [schermontwerp.md](docs/schermontwerp.md) |
| Webapplicatie | [Code in src](src), [waar vind ik welke eis?](#de-opdracht) |
| CMS | [Code in src/cms](src/cms), [handleiding](docs/cms-handleiding.md) |
| Database | [tabellen.sql](database/tabellen.sql) |
| Testrapport | [testrapport.md](docs/testrapport.md) |
| Logboek | [logboek.md](docs/logboek.md) en de [commits](https://github.com/LarsM04/10.1-Utrechts-Archief/commits/main) |
| Zelf installeren | [installatie.md](docs/installatie.md) |

## Team

Teamnaam: **LarsM.dev**. Ik werk alleen, dus ik heb alle rollen zelf:

| Rol | Wie | Wat |
| --- | --- | --- |
| Product owner | Lars | Bepaalt welke taken het belangrijkst zijn, op basis van de eisen van de opdrachtgever |
| SCRUM-master | Lars | Bewaakt de planning, het [takenbord](https://github.com/users/LarsM04/projects/1) en het [logboek](docs/logboek.md) |
| Developer | Lars | Ontwerp, webapplicatie, CMS, database en testen |
| Opdrachtgever | Ellen Blom, Het Utrechts Archief | Levert de film en het bronmateriaal en beoordeelt het eindproduct |

## De opdracht

De opdrachtgever is Ellen Blom, educator bij Het Utrechts Archief. In maart 2027 opent de tijdelijke tentoonstelling Ontmoet de Oudegracht, omdat de Oudegracht dan 900 jaar bestaat. De doelgroep is families: mensen van verschillende leeftijden en achtergronden die samen komen kijken.

### Eisen

| Eis | Waar in de code |
| --- | --- |
| De film is de basis van de applicatie | [app.js](src/js/app.js) |
| De kaart loopt live mee met de film | [kaart.js](src/js/kaart.js), [route.js](src/js/route.js) |
| Informatie uit het archief bij punten langs de gracht | [info.js](src/js/info.js), [punten.php](src/api/punten.php) |
| Naar een punt varen door erop te tikken | [kaart.js](src/js/kaart.js), [app.js](src/js/app.js) |
| Korte uitleg bij het starten en een colofon | [index.html](src/index.html) |
| Aantrekkelijk als niemand hem bedient (wachtstand) | [app.js](src/js/app.js) |
| CMS zonder technische kennis te gebruiken | [src/cms](src/cms) |
| Huisstijl en logo van het archief, geschikt voor touchscreen en elk schermformaat | [style.css](src/css/style.css) |

### Wensen

| Wens | Gebouwd |
| --- | --- |
| Een taal kiezen | Ja, Nederlands en Engels: [taal.js](src/js/taal.js) |
| Geluid, maar geen muziek | Ja, water tijdens de vaartocht: [app.js](src/js/app.js) |
| Een quiz of game | Nee |
| Google Maps in 3D | Nee, ik koos voor een eigen kaart. De reden staat in de [debriefing](docs/debriefing.pdf) |

## Toegankelijkheid

Het Utrechts Archief is een overheidsinstelling, daarom is de applicatie gebouwd volgens WCAG 2.1 AA:

- Semantische HTML, alt-teksten bij afbeeldingen en labels bij formuliervelden.
- Tekst heeft een contrast van minimaal 4.5:1 en informatie wordt niet alleen met kleur gegeven.
- Alles werkt met het toetsenbord en de focus is duidelijk zichtbaar.
- Geen functies die alleen met mouse-over werken.

Ik heb getest met Axe, Lighthouse en het toetsenbord. Wat ik nog niet heb getest, staat eerlijk in het [testrapport](docs/testrapport.md).

## Mappen

| Map | Wat staat erin |
| --- | --- |
| [docs](docs) | Alle documenten |
| [src](src) | De broncode van de webapplicatie en het CMS, met uitleg per bestand |
| [database](database) | De tabellen met de punten en teksten, en een script om een medewerker toe te voegen |

## Bronnen

- Teksten en afbeeldingen bij de punten: Het Utrechts Archief, uit het bestand 'Bronmateriaal en info'. De nummers van de afbeeldingen staan bij de bron in `database/tabellen.sql`.
- Kaart: [OpenStreetMap](https://www.openstreetmap.org/copyright), met [Leaflet](https://leafletjs.com/) (BSD-2-licentie). De vormen op de kaart staan in `src/data/kaart.json` en vallen onder de ODbL.
- Geluid van het water: zelf gemaakt met de computer, geen opname uit 1929. Een echte opname gebruiken kan door `src/audio/water.mp3` te vervangen.
- Lettertype: [Hanken Grotesk](https://github.com/marcologous/hanken-grotesk) (SIL Open Font License).
