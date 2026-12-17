# Logboek

Ik werk alleen aan deze opdracht, op dinsdag van 12:15 tot 16:30 (4,25 uur). In de offerte staan 19 uur: vier dinsdagen plus de eindpresentatie van 2 uur. Wat ik precies heb veranderd, staat ook in de [commitgeschiedenis](https://github.com/LarsM04/10.1-Utrechts-Archief/commits/main).

| Datum | Uren | Wat |
| --- | --- | --- |
| Dinsdag 10 november 2026 | 4,25 | Start opdracht, GitHub-repository en README |
| Dinsdag 17 november 2026 | 3,75 | Offerte, debriefing, plan van aanpak en technisch ontwerp |
| Woensdag 25 november 2026 | 4,25 | Schermontwerp, film met meelopende kaart, informatiepunten en wachtstand |
| Dinsdag 1 december 2026 | 4,25 | CMS met database, inloggen en beheer van de punten |
| Donderdag 17 december 2026 | 1 | Geluid, Engels, CMS uitgebreid, testlijst, technisch ontwerp 1.1 en demonstratievideo |
| **Totaal** | **17,5 van 19** | |

## Dinsdag 10 november 2026

- De briefing van Het Utrechts Archief en de Notion-pagina's van de module doorgenomen.
- De GitHub-repository aangemaakt met een mappenstructuur (`docs` en `src`) en een README met uitleg over de opdracht.

## Dinsdag 17 november 2026

- Besloten de opdracht alleen te doen en de README daarop aangepast.
- Offerte gemaakt volgens het format van school: 19 uur tegen € 60 per uur, met planning en voorwaarden. De offerte is geprint.
- Debriefing gemaakt volgens het format van school, op basis van de briefing en de vragen en antwoorden op Notion.
- Dit logboek toegevoegd.
- Plan van aanpak gemaakt volgens het format van school, met SMART-doelen, SCRUM per dinsdag, planning en risicoanalyse.
- Takenbord in GitHub Projects gemaakt met de kolommen Te doen, Bezig en Klaar en alle taken uit de planning.
- Technisch ontwerp gemaakt volgens het format van school: techniek (HTML, CSS, JavaScript, PHP en MySQL), database met ERD, beveiliging, wireframes en testgevallen.
- De film uit 1929 gedownload (3 minuten, 768 × 576) en in `src/media` gezet. De film is van het archief en staat daarom niet in de repository.
- Vandaag gestopt om 16:00 in plaats van 16:30.

**Review:** alle voorbereidende documenten zijn af, dus de mijlpaal van 17 november is gehaald. De bouw is nog niet begonnen.

**Retrospective:** de film was lastig te vinden, omdat de pagina met films op de website van het archief niet werkt. Volgende keer regel ik het materiaal eerder.

**Volgende keer (24 november):** schermontwerp in de huisstijl, de videospeler met de meelopende kaart en de informatiepunten.

## Woensdag 25 november 2026

Dit is de sprint van dinsdag 24 november. Die dag kon ik niet werken, daarom haal ik het vandaag in.

- Schermontwerp gemaakt in de huisstijl van het archief en vastgelegd in [schermontwerp.md](schermontwerp.md), met het contrast van de kleuren.
- Het eerste ontwerp zag er ouderwets uit. Daarom een tweede versie gemaakt volgens de huidige website van het archief: rood en wit, een eigen kaart en grote ronde knoppen. Daarin vulde de film het scherm, maar hij was slecht te zien door alles wat eroverheen lag. In de derde versie is de hele film te zien en staan de kaart en de informatie ernaast.
- Uitgezocht op welk moment in de film de boot bij welke brug is. Op het bordje in de film staat de Maartensbrug, en op een ander bordje de Kalisbrug. Met OpenStreetMap heb ik daar de vaarroute bij gemaakt.
- De film, de bedieningsknoppen en de tijdlijn gebouwd.
- De kaart met Leaflet gebouwd. Het bootje vaart mee met de film, en als je een punt aantikt springt de film ernaartoe.
- Het bronmateriaal van het archief gekregen en verwerkt: acht plekken met de letterlijke teksten en 17 afbeeldingen. Bij plekken met meer dan drie afbeeldingen heb ik de drie gekozen die het beste bij de film passen. Daarvoor had ik eigen voorbeeldpunten gemaakt; die zijn vervangen. De punten staan nu in een JSON-bestand, op 1 december komen ze uit de database.
- Het startscherm, het colofon en de wachtstand gemaakt.
- Getest in Edge op zes schermformaten en 200% zoom, met touch-simulatie, met het toetsenbord en met Axe (geen fouten). Daarbij ontdekt en opgelost: een punt op de kaart reageerde niet op Enter, en de kaart kon te ver weg worden gesleept. Na het nieuwe ontwerp alles opnieuw getest.

**Afwijkingen van het technisch ontwerp:** de kleuren zijn die van de website in plaats van de manual. De kaart gebruikt geen tegels van internet, maar vormen uit OpenStreetMap die in een eigen bestand staan. Het bootje volgt een vaste route door de gracht in plaats van rechte lijnen tussen de punten, omdat het anders door huizen vaart. Het informatiekaartje is geen `<dialog>`, omdat het vanzelf verschijnt en dan de focus zou afpakken. Een punt kan meer afbeeldingen hebben, dus er komt een extra tabel voor afbeeldingen met bijschrift, bron en alt-tekst. De wachttijd van 90 seconden telt alleen als de film stilstaat of er een venster openstaat, anders wordt iemand die rustig naar de film kijkt onderbroken.

**Review:** de mijlpaal van 24 november is gehaald: de film, de meelopende kaart en de informatiepunten werken.

**Retrospective:** het ontwerp had drie versies nodig, omdat ik de website van het archief niet vooraf goed had bekeken. Volgende keer bekijk ik eerst de huidige stijl en kies ik de indeling voordat ik ga bouwen.

**Volgende keer (1 december):** CMS met database, testen, testrapport, demonstratievideo en presentatie.

## Dinsdag 1 december 2026

- Het CMS gebouwd in PHP. Medewerkers loggen in, zien alle punten in de volgorde van de film en kunnen een punt toevoegen, aanpassen, verbergen of verwijderen. Per punt kunnen ze afbeeldingen toevoegen en de beschrijving, het bijschrift en de bron aanpassen. De plek van een punt kies je door op een kaart te tikken, zodat je geen coördinaten hoeft te weten.
- De database `oudegracht` gemaakt met de tabellen gebruikers, punten en afbeeldingen, en de punten van het archief erin gezet. Alles staat in `database/tabellen.sql`. De applicatie haalt de punten nu bij `api/punten.php` op in plaats van uit het JSON-bestand.
- Beveiliging volgens het technisch ontwerp: wachtwoorden als hash, een nieuwe sessie na het inloggen, een CSRF-token in elk formulier, prepared statements, `htmlspecialchars` bij alle tekst, een eigen databasegebruiker zonder extra rechten en bij uploads alleen JPG, PNG of WebP tot 5 MB met een willekeurige naam.
- De testgevallen 8 tot en met 14 uit het technisch ontwerp getest: allemaal goed. Daarbij ontdekt dat de applicatie vastliep bij een punt zonder afbeelding. Dat kon eerst niet, maar met het CMS wel. Opgelost.

- Alle 16 testgevallen uit het technisch ontwerp uitgevoerd, plus de checklist van Notion: rare tekens en quotes in de formulieren, schermformaten van telefoon tot 4K, het toetsenbord, de console en Axe op zeven schermen (0 problemen). De resultaten staan in het [testrapport](testrapport.md).
- Twee fouten gevonden en opgelost: tekst die geen geldige UTF-8 is gaf een databasefout in het CMS, en de lijst met punten was op een telefoon te breed.

**Afwijkingen van het technisch ontwerp:** er is een tabel afbeeldingen bij gekomen, omdat een punt meer afbeeldingen heeft. De tabel teksten (startuitleg en colofon) heb ik nog niet gebouwd; het CMS beheert alleen de punten. Het bestand met de database heet `database/tabellen.sql` en staat buiten `src`, zodat het niet via de website te downloaden is.

**Review (opgeschreven op 17 december):** het CMS werkt en het testrapport is klaar. De demonstratievideo en het beheer van de vaste teksten zijn niet afgekomen.

**Retrospective (opgeschreven op 17 december):** door te testen met rare invoer en op een telefoon vond ik fouten die ik bij gewoon gebruik niet zag. Dat doe ik voortaan bij elk nieuw onderdeel. De review vergat ik deze dag op te schrijven; dat hoort bij het afsluiten van de dag.

## Donderdag 17 december 2026

- Geluid van water toegevoegd, met een knop om het aan en uit te zetten. Het klinkt alleen tijdens de vaartocht en niet in de wachtstand. In het colofon staat dat het geluid later is toegevoegd, omdat de film zelf stil is.
- De tabel teksten gemaakt en een pagina Teksten in het CMS. Medewerkers passen daar de uitleg op het startscherm en het colofon aan. Daarmee is ook dit deel van het technisch ontwerp gebouwd.
- Getest in Edge op acht schermformaten, met Axe en met Lighthouse. Door de nieuwe knop was er op een liggende tablet geen plek meer voor de tijdlijn. Die staat daar nu op een eigen regel. De resultaten staan in het [testrapport](testrapport.md).
- Het [technisch ontwerp](technisch-ontwerp.pdf) bijgewerkt naar versie 1.1, zodat het klopt met wat er is gebouwd. De diagrammen zijn opnieuw getekend en er staan stukken in over performance en toegankelijkheid.
- In de README het team, de rollen en een korte uitleg van het CMS gezet.
- De applicatie kan nu ook in het Engels, een wens van de opdrachtgever. De vertaling van de punten, afbeeldingen en vaste teksten staat in de database en is aan te passen in het CMS.
- Het CMS uitgebreid: afbeeldingen in een andere volgorde zetten, medewerkers toevoegen en verwijderen en je eigen wachtwoord veranderen. Na vijf foute wachtwoorden moet je een kwartier wachten.
- Deze onderdelen getest op een kopie met een eigen database. Door de taalknop paste de kop niet meer op kleine schermen. Dat heb ik opgelost met een compactere kop. Ook het verwijderen van een medewerker getest: de punten die diegene aanpaste blijven bewaard.
- De testlijst van school nagelopen: Chrome naast Edge, links, afbeeldingen, laadtijd en de W3-validator (een deel van de pagina's). Security headers toegevoegd in `src/.htaccess`. Bij het testen bleek dat de eerste versie kleine ingebouwde plaatjes blokkeerde; dat is opgelost.
- Het takenbord bijgewerkt met deadlines.
- De [demonstratievideo](https://github.com/LarsM04/10.1-Utrechts-Archief/releases/tag/demovideo) gemaakt van 3:41. Hij laat de applicatie, het CMS en mijn keuzes zien. Het CMS is opgenomen op een kopie met een verzonnen medewerker, zodat er geen echte gegevens in beeld komen.
- In de [offerte](offerte.pdf) SOS Kinderdorpen gekozen als goed doel voor de donatie.
- De repository geordend: de README begint met een overzicht van alle onderdelen, de installatie en de handleiding van het CMS hebben een eigen pagina en de Word-bestanden staan in een aparte map.

**Review:** alle eisen en de wensen geluid en taalkeuze zijn gebouwd en getest. Het CMS beheert nu ook de teksten, de vertalingen en de medewerkers. Ook de demonstratievideo is klaar.

**Retrospective:** twee keer paste er na een nieuwe knop iets niet meer op een kleiner scherm: eerst de tijdlijn, daarna de kop. Volgende keer kijk ik meteen na het toevoegen van een knop naar alle schermformaten.

De opdracht is ingeleverd.
