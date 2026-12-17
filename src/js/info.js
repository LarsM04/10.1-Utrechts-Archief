// Het informatiekaartje bij een punt, met de afbeeldingen uit het archief

import { cmsTekst, isEngels, woord, zetCmsTekst } from './taal.js';

const kaartje = document.querySelector('#info-kaartje');
const infoKnop = document.querySelector('#info-knop');
const sluitKnop = document.querySelector('#info-sluiten');
const fotoVenster = document.querySelector('#foto-venster');

// De foto staat op twee plekken: klein in het kaartje en groot in het fotovenster
const fotos = document.querySelectorAll('[data-foto]');
const bijschriften = document.querySelectorAll('[data-bijschrift]');
const tellers = document.querySelectorAll('[data-teller]');
const kiezers = document.querySelectorAll('[data-kiezer]');

let punt;
let fotoNummer = 0;

function toonFoto(nummer) {
    const aantal = punt.afbeeldingen.length;

    // Na de laatste foto komt de eerste weer
    fotoNummer = (nummer + aantal) % aantal;
    const afbeelding = punt.afbeeldingen[fotoNummer];

    fotos.forEach((foto) => {
        foto.src = afbeelding.bestand;
        foto.alt = cmsTekst(afbeelding, 'alt');
        foto.lang = isEngels() && afbeelding.alt_en ? 'en' : 'nl';
    });
    bijschriften.forEach((bijschrift) => {
        zetCmsTekst(bijschrift, afbeelding, 'bijschrift');
        bijschrift.append(` ${woord('Bron')}: ${afbeelding.bron}`);
    });
    tellers.forEach((teller) => {
        teller.textContent = `${fotoNummer + 1} ${woord('van')} ${aantal}`;
    });
    kiezers.forEach((kiezer) => {
        kiezer.hidden = aantal < 2;
    });
}

// Vult het kaartje met dit punt en laat het zien. Zonder punt verdwijnt het kaartje.
export function toonPunt(nieuwPunt) {
    punt = nieuwPunt;

    if (punt) {
        zetCmsTekst(document.querySelector('#info-titel'), punt, 'titel');
        zetCmsTekst(document.querySelector('#info-tekst'), punt, 'tekst');
        document.querySelector('#info-tekst').hidden = !punt.tekst;
        kaartje.classList.toggle('zonder-tekst', !punt.tekst);
        infoKnop.querySelector('.knop-tekst').textContent = `Info: ${cmsTekst(punt, 'titel')}`;
        // In het CMS kan een punt (nog) geen afbeelding hebben
        document.querySelector('.info-foto').hidden = punt.afbeeldingen.length === 0;
        if (punt.afbeeldingen.length) {
            toonFoto(0);
        }
        kaartje.scrollTop = 0;
    }
    openInfo(Boolean(punt));
}

export function openInfo(open) {
    kaartje.hidden = !open;
    infoKnop.hidden = open || !punt;
}

export function sluitFoto() {
    fotoVenster.close();
}

sluitKnop.addEventListener('click', () => {
    openInfo(false);
    infoKnop.focus();
});

infoKnop.addEventListener('click', () => {
    openInfo(true);
    sluitKnop.focus();
});

document.querySelector('#foto-knop').addEventListener('click', () => fotoVenster.showModal());

document.querySelectorAll('[data-stap]').forEach((knop) => {
    knop.addEventListener('click', () => toonFoto(fotoNummer + Number(knop.dataset.stap)));
});
