<?php
// Sessie, inlogcontrole en CSRF-token voor de pagina's van het CMS
require __DIR__ . '/db.php';

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
    'use_strict_mode' => true,
]);

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Zet tekst veilig in de HTML
function e(?string $tekst): string
{
    return htmlspecialchars($tekst ?? '', ENT_QUOTES, 'UTF-8');
}

// Verborgen veld met het CSRF-token, voor in elk formulier
function csrfVeld(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

// Stopt als een formulier niet van het CMS zelf komt
function controleerCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Het formulier is verlopen. Ga terug en probeer het opnieuw.');
    }
}

// Stuurt door naar het inlogscherm als niemand is ingelogd, of als het account is verwijderd
function verplichtIngelogd(PDO $db): array
{
    $vraag = $db->prepare('SELECT id, naam FROM gebruikers WHERE id = ?');
    $vraag->execute([$_SESSION['gebruiker'] ?? 0]);
    $gebruiker = $vraag->fetch();

    if (!$gebruiker) {
        unset($_SESSION['gebruiker']);
        header('Location: login.php');
        exit;
    }
    return $gebruiker;
}

// Een melding die na het doorsturen één keer op de volgende pagina staat
function zetMelding(string $tekst): void
{
    $_SESSION['melding'] = $tekst;
}

function pakMelding(): string
{
    $melding = $_SESSION['melding'] ?? '';
    unset($_SESSION['melding']);
    return $melding;
}
