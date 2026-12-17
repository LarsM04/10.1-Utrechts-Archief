<?php
// De teksten van het startscherm en het colofon aanpassen
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/formulier.php';
$gebruiker = verplichtIngelogd();

// Per groep: sleutel in de database => [label, maximale lengte, aantal regels]
const GROEPEN = [
    'Startscherm' => [
        'start_titel' => ['Titel', 60, 1],
        'start_tekst' => ['Uitleg', 500, 5],
    ],
    'Colofon' => [
        'colofon_archief' => ['Het Utrechts Archief', 1000, 5],
        'colofon_applicatie' => ['Deze applicatie', 1000, 7],
        'colofon_maker' => ['Gemaakt door', 500, 3],
    ],
];

$teksten = $db->query('SELECT sleutel, tekst FROM teksten')->fetchAll(PDO::FETCH_KEY_PAIR);
$fouten = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();

    foreach (GROEPEN as $velden) {
        foreach ($velden as $sleutel => [$label, $max]) {
            // De browser telt een nieuwe regel als één teken, PHP anders als twee
            $teksten[$sleutel] = str_replace("\r\n", "\n", trim($_POST[$sleutel] ?? ''));
            controleerTekst($fouten, $sleutel, $teksten[$sleutel], $max, "de tekst bij '$label'");
        }
    }

    if (!$fouten) {
        // Alleen een tekst die echt anders is krijgt de naam van deze medewerker
        $opslaan = $db->prepare('UPDATE teksten SET tekst = ?, gewijzigd_door = ? WHERE sleutel = ? AND BINARY tekst <> ?');
        $db->beginTransaction();
        foreach ($teksten as $sleutel => $tekst) {
            $opslaan->execute([$tekst, $gebruiker['id'], $sleutel, $tekst]);
        }
        $db->commit();

        zetMelding('De teksten zijn opgeslagen.');
        header('Location: teksten.php');
        exit;
    }
}

$titel = 'Teksten';
require __DIR__ . '/../includes/cms-kop.php';
?>
<h1>Teksten</h1>
<p>De uitleg op het startscherm en de tekst in het colofon. Wijzigingen zie je in de applicatie zodra die opnieuw laadt.</p>

<?php if ($fouten): ?>
    <div class="fout-blok" role="alert" tabindex="-1" id="fouten">
        <h2>De teksten zijn nog niet opgeslagen</h2>
        <ul>
            <?php foreach ($fouten as $veld => $tekst): ?>
                <li><a href="#<?= e($veld) ?>"><?= e($tekst) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="formulier" novalidate>
    <?= csrfVeld() ?>

    <?php foreach (GROEPEN as $groep => $velden): ?>
        <fieldset>
            <legend><?= e($groep) ?></legend>
            <?php foreach ($velden as $sleutel => [$label, $max, $regels]): ?>
                <div class="veld">
                    <label for="<?= $sleutel ?>"><?= e($label) ?></label>
                    <p class="hulp" id="<?= $sleutel ?>-hulp">Hooguit <?= $max ?> tekens.</p>
                    <textarea id="<?= $sleutel ?>" name="<?= $sleutel ?>" rows="<?= $regels ?>" maxlength="<?= $max ?>" required<?= beschrijving($fouten, $sleutel, true) ?>><?= e($teksten[$sleutel] ?? '') ?></textarea>
                    <?= foutTekst($fouten, $sleutel) ?>
                </div>
            <?php endforeach; ?>
        </fieldset>
    <?php endforeach; ?>

    <button type="submit" class="knop">Opslaan</button>
</form>
<?php require __DIR__ . '/../includes/cms-voet.php'; ?>
