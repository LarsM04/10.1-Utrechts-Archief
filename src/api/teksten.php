<?php
// Geeft de teksten van het startscherm en het colofon als JSON, voor de webapplicatie
require __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$teksten = $db->query('SELECT sleutel, tekst FROM teksten')->fetchAll(PDO::FETCH_KEY_PAIR);

echo json_encode((object) $teksten, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
