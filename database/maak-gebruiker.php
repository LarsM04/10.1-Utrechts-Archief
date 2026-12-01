<?php
// Maakt een medewerker aan die in het CMS mag, of geeft een bestaande een nieuw wachtwoord.
// Gebruik: php database/maak-gebruiker.php "Naam" email@voorbeeld.nl wachtwoord
require __DIR__ . '/../src/includes/db.php';

if (PHP_SAPI !== 'cli' || $argc !== 4) {
    exit("Gebruik: php database/maak-gebruiker.php \"Naam\" email wachtwoord\n");
}
[, $naam, $email, $wachtwoord] = $argv;

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($wachtwoord) < 12) {
    exit("Vul een geldig e-mailadres en een wachtwoord van minstens 12 tekens in.\n");
}

$db->prepare('INSERT INTO gebruikers (naam, email, wachtwoord) VALUES (?, ?, ?)
              ON DUPLICATE KEY UPDATE naam = VALUES(naam), wachtwoord = VALUES(wachtwoord)')
    ->execute([$naam, $email, password_hash($wachtwoord, PASSWORD_DEFAULT)]);

echo "Gebruiker $email kan nu inloggen.\n";
