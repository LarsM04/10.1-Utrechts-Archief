<?php
// Geeft de zichtbare punten met hun afbeeldingen als JSON, voor de webapplicatie
require __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$punten = $db->query('SELECT id, nummer, titel, titel_en, tekst, tekst_en, tijd, lat, lng FROM punten WHERE zichtbaar = 1 ORDER BY tijd')->fetchAll();
$afbeeldingen = $db->query('SELECT punt_id, bestand, alt, alt_en, bijschrift, bijschrift_en, bron FROM afbeeldingen ORDER BY volgorde, id')->fetchAll();

foreach ($punten as &$punt) {
    // DECIMAL komt als tekst uit MySQL, de kaart en de film willen getallen
    $punt['id'] = (int) $punt['id'];
    $punt['tijd'] = (float) $punt['tijd'];
    $punt['lat'] = (float) $punt['lat'];
    $punt['lng'] = (float) $punt['lng'];
    $punt['afbeeldingen'] = [];

    foreach ($afbeeldingen as $afbeelding) {
        if ($afbeelding['punt_id'] === $punt['id']) {
            unset($afbeelding['punt_id']);
            $punt['afbeeldingen'][] = $afbeelding;
        }
    }
}
unset($punt);

echo json_encode($punten, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
