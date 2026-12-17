<?php
require __DIR__ . '/../includes/auth.php';
$gebruiker = verplichtIngelogd($db);

$punten = $db->query(
    'SELECT p.id, p.nummer, p.titel, p.tijd, p.zichtbaar, COUNT(a.id) AS aantal_afbeeldingen
     FROM punten p LEFT JOIN afbeeldingen a ON a.punt_id = p.id
     GROUP BY p.id ORDER BY p.tijd'
)->fetchAll();

// 77.5 seconden wordt 1:17
function tijdTekst(string $seconden): string
{
    $seconden = (float) $seconden;
    return sprintf('%d:%02d', intdiv((int) $seconden, 60), (int) $seconden % 60);
}

$titel = 'Punten';
require __DIR__ . '/../includes/cms-kop.php';
?>
<div class="titel-rij">
    <h1>Punten langs de gracht</h1>
    <a href="punt.php" class="knop">Nieuw punt</a>
</div>
<p>Welkom, <?= e($gebruiker['naam']) ?>. Hier staan alle punten in de volgorde van de film. Wijzigingen zie je in de applicatie zodra die opnieuw laadt.</p>

<div class="tabel-vak" role="region" aria-label="Alle punten" tabindex="0">
<table class="tabel">
    <caption class="verborgen">Alle punten</caption>
    <thead>
        <tr>
            <th scope="col">Nr.</th>
            <th scope="col">Titel</th>
            <th scope="col">Tijd in de film</th>
            <th scope="col">Afbeeldingen</th>
            <th scope="col">Op de kaart</th>
            <th scope="col"><span class="verborgen">Acties</span></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($punten as $punt): ?>
            <tr>
                <td><?= e($punt['nummer']) ?></td>
                <td><?= e($punt['titel']) ?></td>
                <td><?= tijdTekst($punt['tijd']) ?></td>
                <td><?= (int) $punt['aantal_afbeeldingen'] ?></td>
                <td><?= $punt['zichtbaar'] ? 'Zichtbaar' : '<span class="verborgen-label">Verborgen</span>' ?></td>
                <td><a href="punt.php?id=<?= (int) $punt['id'] ?>">Bewerken<span class="verborgen"> <?= e($punt['titel']) ?></span></a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/cms-voet.php'; ?>
