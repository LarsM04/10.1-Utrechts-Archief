// De taal van de applicatie: Nederlands of Engels.
// De teksten van de punten, het startscherm en het colofon komen uit het CMS.
// De vaste woorden van de applicatie zelf staan hieronder.

const ENGELS = {
    // Kop en knoppen
    'Ontmoet de Oudegracht': 'Meet the Oudegracht',
    'Ontmoet de Oudegracht - Het Utrechts Archief': 'Meet the Oudegracht - Het Utrechts Archief',
    'Colofon': 'About',
    'Afspelen': 'Play',
    'Pauze': 'Pause',
    'Terug': 'Back',
    'Vooruit': 'Forward',
    'Geluid': 'Sound',
    'Sluiten': 'Close',
    'Bron': 'Source',

    // Startscherm, wachtstand en colofon
    'Kijk naar de film, gemaakt vanaf een boot.': 'Watch the film, shot from a boat.',
    'Volg het bootje op de kaart.': 'Follow the little boat on the map.',
    'Tik op een punt om erheen te varen.': 'Tap a point to sail there.',
    'Start de vaartocht': 'Start the boat trip',
    'Tik op het scherm om te beginnen': 'Tap the screen to begin',
    'Deze applicatie': 'This application',
    'Gemaakt door': 'Made by',

    // Kaart
    'Stadhuis': 'City hall',
    'Domtoren': 'Dom Tower',
    '© OpenStreetMap-bijdragers': '© OpenStreetMap contributors',
    'Kaart inzoomen': 'Zoom in on the map',
    'Kaart uitzoomen': 'Zoom out of the map',
    'vaar hierheen': 'sail here',

    // Voor wie de applicatie met een schermlezer gebruikt
    'Film uit 1929': 'Film from 1929',
    'Film van de Oudegracht': 'Film of the Oudegracht',
    'Stille film uit 1929, gemaakt vanaf een boot op de Oudegracht. In beeld staat eerst de titel: Een vaart door de Utrechtsche grachten met de daarlangs gelegen typische werven. De boot vaart onder de Hamburgerbrug, de Gaardbrug, de Maartensbrug, de Kalisbrug en de Stadhuisbrug door. Bij elke plek verschijnt een kaartje met uitleg.':
        'Silent film from 1929, shot from a boat on the Oudegracht. It opens with a title: A trip along the canals of Utrecht and their typical wharves. The boat passes under the Hamburgerbrug, Gaardbrug, Maartensbrug, Kalisbrug and Stadhuisbrug. At each place a card with information appears.',
    'Plek in de film': 'Position in the film',
    'Kaart van de Oudegracht': 'Map of the Oudegracht',
    'Afbeelding groot bekijken': 'View image enlarged',
    'Afbeelding groot': 'Enlarged image',
    'Vorige afbeelding': 'Previous image',
    'Volgende afbeelding': 'Next image',
    'Wachtstand': 'Idle screen',
    'minuten en': 'minutes and',
    'seconden': 'seconds',
    'bij': 'at',
    'van': 'of',

    // Meldingen
    'De film kan niet worden geladen.': 'The film cannot be loaded.',
    'De kaart kan niet worden geladen.': 'The map cannot be loaded.',
    'De informatie bij de punten kan niet worden geladen.': 'The information about the points cannot be loaded.',
};
const NEDERLANDS = Object.fromEntries(Object.entries(ENGELS).map(([nl, en]) => [en, nl]));

let taal = 'nl';

export function isEngels() {
    return taal === 'en';
}

// Geeft een vast woord in de gekozen taal
export function woord(nederlands) {
    return isEngels() ? ENGELS[nederlands] : nederlands;
}

// Geeft een tekst uit het CMS. Is er geen vertaling, dan de Nederlandse tekst.
export function cmsTekst(bron, veld) {
    return (isEngels() && bron[`${veld}_en`]) || bron[veld];
}

// Zet een tekst uit het CMS in een element. Met lang spreekt een schermlezer hem goed uit.
export function zetCmsTekst(element, bron, veld) {
    element.textContent = cmsTekst(bron, veld);
    element.lang = isEngels() && bron[`${veld}_en`] ? 'en' : 'nl';
}

// Vervangt alle vaste woorden op de pagina, ook die van de kaart
export function zetTaal(nieuweTaal) {
    if (nieuweTaal === taal) {
        return;
    }
    taal = nieuweTaal;
    document.documentElement.lang = taal;

    const woorden = isEngels() ? ENGELS : NEDERLANDS;
    const teksten = document.createTreeWalker(document.documentElement, NodeFilter.SHOW_TEXT);
    while (teksten.nextNode()) {
        const tekst = teksten.currentNode.data.replace(/\s+/g, ' ').trim();
        if (Object.hasOwn(woorden, tekst)) {
            teksten.currentNode.data = woorden[tekst];
        }
    }
    for (const naam of ['aria-label', 'title']) {
        document.querySelectorAll(`[${naam}]`).forEach((element) => {
            const tekst = element.getAttribute(naam);
            if (Object.hasOwn(woorden, tekst)) {
                element.setAttribute(naam, woorden[tekst]);
            }
        });
    }
}
