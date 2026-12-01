<?php
// De verbinding met de database. Elke query gebruikt prepared statements.
require __DIR__ . '/config.php';

$db = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAAM . ';charset=utf8mb4',
    DB_GEBRUIKER,
    DB_WACHTWOORD,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
