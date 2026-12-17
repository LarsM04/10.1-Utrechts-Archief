<?php
// Bovenkant van elke CMS-pagina. Verwacht $titel, en $gebruiker als iemand is ingelogd.
$melding = pakMelding();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titel) ?> - CMS Ontmoet de Oudegracht</title>
    <link rel="icon" href="../img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../lib/leaflet/leaflet.css">
    <link rel="stylesheet" href="../css/cms.css">
    <script src="../lib/leaflet/leaflet.js" defer></script>
    <script src="../js/cms.js" type="module"></script>
</head>
<body>
    <a class="naar-inhoud" href="#inhoud">Naar de inhoud</a>
    <header class="kop">
        <img src="../img/logo-hua.svg" alt="Het Utrechts Archief" class="logo">
        <p class="kop-naam">CMS Ontmoet de Oudegracht</p>
        <?php if (!empty($gebruiker)): ?>
            <nav aria-label="Menu">
                <ul>
                    <li><a href="index.php">Punten</a></li>
                    <li><a href="teksten.php">Teksten</a></li>
                    <li><a href="medewerkers.php">Medewerkers</a></li>
                    <li><a href="../" target="_blank">Applicatie bekijken<span class="verborgen"> (opent in een nieuw tabblad)</span></a></li>
                    <li>
                        <form action="uitloggen.php" method="post">
                            <?= csrfVeld() ?>
                            <button type="submit" class="link-knop">Uitloggen</button>
                        </form>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </header>
    <main id="inhoud" class="inhoud">
        <?php if ($melding): ?>
            <p class="melding" role="status"><?= e($melding) ?></p>
        <?php endif; ?>
