# Broncode

De code is simpel gehouden: HTML, CSS, JavaScript en PHP staan in aparte bestanden en er is geen buildstap. Hoe alles samenwerkt staat in het [technisch ontwerp](../docs/technisch-ontwerp.pdf).

```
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

Zelf draaien? Zie [installatie.md](../docs/installatie.md).
