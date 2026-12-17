// Ontmoet de Oudegracht: de film, de punten en de vensters
import { openInfo, sluitFoto, toonPunt } from './info.js';
import { maakKaart } from './kaart.js';
import { puntOpTijd } from './route.js';
import { cmsTekst, isEngels, woord, zetCmsTekst, zetTaal } from './taal.js';

const PUNTEN_URL = 'api/punten.php';
const TEKSTEN_URL = 'api/teksten.php';
const KAART_URL = 'data/kaart.json';
const SPRONG = 10; // seconden terug of vooruit
const WACHTTIJD = 90; // seconden zonder aanraking tot de wachtstand

const film = document.querySelector('#film');
const melding = document.querySelector('#melding');
const geluid = document.querySelector('#geluid');
const geluidKnop = document.querySelector('#geluid-knop');
const speelKnop = document.querySelector('#speel-knop');
const tijdlijn = document.querySelector('#tijdlijn');
const tijdTekst = document.querySelector('#tijd');
const tijdlijnPunten = document.querySelector('#tijdlijn-punten');
const startscherm = document.querySelector('#startscherm');
const colofon = document.querySelector('#colofon');
const wachtstand = document.querySelector('#wachtstand');

let punten = [];
let teksten = {};
let kaart;
let huidigPunt;
let geluidAan = true;
let vorigeTijd = -1;
let laatsteActie = Date.now();

// --- Film ---

function vaarNaar(tijd) {
    film.currentTime = Math.min(Math.max(tijd, 0), film.duration || 0);
    kaart.laatVaren();
}

function speel() {
    film.play().catch(() => {}); // lukt het niet, dan blijft de knop op Afspelen staan
}

function wisselSpelen() {
    if (film.paused) {
        speel();
    } else {
        film.pause();
    }
}

function toonSpeelKnop() {
    speelKnop.classList.toggle('speelt', !film.paused);
    speelKnop.querySelector('.knop-tekst').textContent = woord(film.paused ? 'Afspelen' : 'Pauze');
}

// Het water klinkt alleen tijdens de vaartocht. Op de achtergrond (dan herhaalt de film) is het stil.
function werkGeluidBij() {
    geluidKnop.ariaPressed = String(geluidAan);
    if (geluidAan && !film.paused && !film.loop) {
        geluid.play().catch(() => {}); // zonder geluid werkt de applicatie gewoon door
    } else {
        geluid.pause();
    }
}

function wisselGeluid() {
    geluidAan = !geluidAan;
    werkGeluidBij();
}

function tijdInWoorden(tijd) {
    return `${Math.floor(tijd / 60)} ${woord('minuten en')} ${Math.floor(tijd % 60)} ${woord('seconden')}`;
}

function tijdInCijfers(tijd) {
    return `${Math.floor(tijd / 60)}:${String(Math.floor(tijd % 60)).padStart(2, '0')}`;
}

function toonFout(tekst) {
    melding.textContent = woord(tekst);
    melding.hidden = false;
}

// --- Elk beeld bijwerken ---

function werkBij() {
    const tijd = film.currentTime;

    if (tijd !== vorigeTijd) {
        vorigeTijd = tijd;
        kaart.zetBoot(tijd);
        tijdlijn.value = tijd;
        tijdlijn.parentElement.style.setProperty('--deel', `${(tijd / tijdlijn.max) * 100}%`);
        tijdTekst.textContent = tijdInCijfers(tijd);

        const punt = puntOpTijd(punten, tijd);
        if (punt !== huidigPunt) {
            huidigPunt = punt;
            kaart.zetActief(punt);
            toonPunt(punt);
        }
        tijdlijn.ariaValueText = tijdInWoorden(tijd) + (punt ? `, ${woord('bij')} ${cmsTekst(punt, 'titel')}` : '');
    }
    requestAnimationFrame(werkBij);
}

function zetPuntenOpTijdlijn() {
    tijdlijn.max = film.duration;
    tijdlijnPunten.replaceChildren(...punten.map((punt) => {
        const streepje = document.createElement('span');
        streepje.style.left = `${(punt.tijd / film.duration) * 100}%`;
        return streepje;
    }));
}

// --- Knoppen ---

function koppelKnoppen() {
    document.querySelector('#terug-knop').addEventListener('click', () => vaarNaar(film.currentTime - SPRONG));
    document.querySelector('#vooruit-knop').addEventListener('click', () => vaarNaar(film.currentTime + SPRONG));
    speelKnop.addEventListener('click', wisselSpelen);
    film.addEventListener('click', wisselSpelen);
    geluidKnop.addEventListener('click', wisselGeluid);
    tijdlijn.addEventListener('input', () => {
        film.currentTime = tijdlijn.value;
    });

    document.querySelectorAll('[data-taal]').forEach((knop) => {
        knop.addEventListener('click', () => kiesTaal(isEngels() ? 'nl' : 'en'));
    });
    document.querySelector('#colofon-knop').addEventListener('click', () => colofon.showModal());
}

// --- Gegevens en schermen ---

async function haalJson(url, foutTekst) {
    try {
        const antwoord = await fetch(url);
        if (!antwoord.ok) {
            throw new Error(`status ${antwoord.status}`);
        }
        return await antwoord.json();
    } catch (fout) {
        console.error(fout);
        if (foutTekst) {
            toonFout(foutTekst);
        }
        return [];
    }
}

// De teksten uit het CMS. Lukt het laden niet, dan blijven de teksten uit de HTML staan.
function vulTeksten() {
    document.querySelectorAll('[data-tekst]').forEach((element) => {
        const tekst = teksten[element.dataset.tekst] ?? { tekst: element.textContent };
        zetCmsTekst(element, tekst, 'tekst');
    });
}

// --- Taal ---

function kiesTaal(taal) {
    zetTaal(taal);
    vulTeksten();
    kaart.vertaal();
    toonPunt(huidigPunt);
    vorigeTijd = -1; // werkt ook de tijd voor schermlezers bij

    // De knoppen noemen de andere taal, in die taal
    const [andere, naam] = isEngels() ? ['nl', 'Nederlands'] : ['en', 'English'];
    document.querySelectorAll('[data-taal]').forEach((knop) => {
        knop.lang = andere;
        if (knop.classList.contains('taal-kort')) {
            knop.textContent = andere.toUpperCase();
            knop.ariaLabel = `${andere.toUpperCase()}, ${naam}`;
        } else {
            knop.textContent = naam;
        }
    });
}

// Op de achtergrond speelt de film steeds opnieuw, behalve als de bezoeker weinig beweging wil
function speelOpAchtergrond() {
    film.loop = true;
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
        film.pause();
    } else {
        speel();
    }
    werkGeluidBij();
}

function toonStartscherm() {
    startscherm.showModal();
    startscherm.scrollTop = 0; // op een telefoon scrolt de focus anders voorbij de taalknop
    speelOpAchtergrond();
}

function begin() {
    // Het startscherm sluit ook als de wachtstand begint
    if (wachtstand.open) {
        return;
    }
    film.loop = false;
    vaarNaar(0);
    speel();
    werkGeluidBij();
}

// --- Wachtstand ---

function startWachtstand() {
    kiesTaal('nl'); // de volgende bezoeker begint weer in het Nederlands
    wachtstand.showModal();
    startscherm.close();
    colofon.close();
    sluitFoto();
    vaarNaar(0);
    speelOpAchtergrond();
}

// Wie rustig naar de film kijkt, raakt het scherm niet aan. Daarom telt de tijd alleen
// als de film stilstaat of als er nog een venster openstaat.
function controleerWachttijd() {
    const kijkt = !film.paused && !document.querySelector('dialog[open]');

    if (kijkt) {
        laatsteActie = Date.now();
    } else if (!wachtstand.open && Date.now() - laatsteActie > WACHTTIJD * 1000) {
        startWachtstand();
    }
}

function onthoudActie() {
    laatsteActie = Date.now();
}

// --- Alles starten ---

async function start() {
    film.addEventListener('play', toonSpeelKnop);
    film.addEventListener('pause', toonSpeelKnop);
    film.addEventListener('play', werkGeluidBij);
    film.addEventListener('pause', werkGeluidBij);
    film.addEventListener('error', () => toonFout('De film kan niet worden geladen.'));
    if (film.error) {
        toonFout('De film kan niet worden geladen.');
    }
    startscherm.addEventListener('close', begin);
    wachtstand.addEventListener('close', toonStartscherm);

    teksten = await haalJson(TEKSTEN_URL);
    vulTeksten();
    punten = await haalJson(PUNTEN_URL, 'De informatie bij de punten kan niet worden geladen.');
    punten.sort((a, b) => a.tijd - b.tijd);
    const vormen = await haalJson(KAART_URL, 'De kaart kan niet worden geladen.');

    kaart = maakKaart(document.querySelector('#kaart'), vormen, punten, (punt) => {
        vaarNaar(punt.tijd);
        openInfo(true);
    });
    koppelKnoppen();

    if (film.readyState >= HTMLMediaElement.HAVE_METADATA) {
        zetPuntenOpTijdlijn();
    } else {
        film.addEventListener('loadedmetadata', zetPuntenOpTijdlijn);
    }
    werkBij();
    toonStartscherm();

    document.addEventListener('pointerdown', onthoudActie);
    document.addEventListener('keydown', onthoudActie);
    setInterval(controleerWachttijd, 1000);
}

start();
