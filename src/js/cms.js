// Het CMS: de plek van een punt kiezen op de kaart, en vragen voor het verwijderen
import { ROUTE } from './route.js';

// Bij foutmeldingen staat de focus meteen op het overzicht ervan
document.querySelector('#fouten')?.focus();

document.querySelectorAll('[data-bevestig]').forEach((formulier) => {
    formulier.addEventListener('submit', (gebeurtenis) => {
        if (!confirm(formulier.dataset.bevestig)) {
            gebeurtenis.preventDefault();
        }
    });
});

async function maakPlekKiezer(element) {
    const lat = document.querySelector('#lat');
    const lng = document.querySelector('#lng');
    const lijn = ROUTE.map(([, routeLat, routeLng]) => [routeLat, routeLng]);

    // Zonder scrollWheelZoom scrolt het muiswiel de pagina en niet de kaart
    const kaart = L.map(element, { zoomSnap: 0.5, scrollWheelZoom: false, maxBoundsViscosity: 1 });
    kaart.attributionControl.setPrefix(false).addAttribution('© OpenStreetMap-bijdragers');
    kaart.fitBounds(lijn, { padding: [30, 30] });
    kaart.setMinZoom(kaart.getZoom() - 1);
    kaart.setMaxBounds(L.latLngBounds(lijn).pad(0.5));

    const vormen = await fetch('../data/kaart.json').then((antwoord) => antwoord.json());
    L.geoJSON(vormen, {
        interactive: false,
        style: ({ properties }) => ({ className: `kaart-${properties.soort}`, weight: 1, fillOpacity: 1 }),
    }).addTo(kaart);
    L.polyline(lijn, { className: 'kaart-route', weight: 4, interactive: false }).addTo(kaart);

    const plek = L.circleMarker([0, 0], { className: 'kaart-plek', radius: 10, weight: 4, fillOpacity: 1 });

    function toonPlek() {
        if (lat.value && lng.value) {
            plek.setLatLng([lat.value, lng.value]).addTo(kaart);
        }
    }

    kaart.on('click', ({ latlng }) => {
        lat.value = latlng.lat.toFixed(6);
        lng.value = latlng.lng.toFixed(6);
        toonPlek();
    });
    lat.addEventListener('change', toonPlek);
    lng.addEventListener('change', toonPlek);
    toonPlek();
}

const kaartElement = document.querySelector('#kaart');
if (kaartElement) {
    maakPlekKiezer(kaartElement);
}
