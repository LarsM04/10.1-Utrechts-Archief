<?php
// Een punt toevoegen, aanpassen of verwijderen, met de afbeeldingen erbij
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/formulier.php';
$gebruiker = verplichtIngelogd($db);

const FILM_LENGTE = 183; // seconden
const MAX_GROOTTE = 5 * 1024 * 1024; // 5 MB
const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const UPLOAD_MAP = 'uploads/'; // vanaf de map src

function controleerGetal(array &$fouten, string $veld, string $waarde, float $min, float $max, string $melding): void
{
    if (!is_numeric($waarde) || $waarde < $min || $waarde > $max) {
        $fouten[$veld] = $melding;
    }
}

// Alleen bestanden die via het CMS zijn geüpload worden gewist, niet de vaste afbeeldingen van het archief
function wisUpload(string $bestand): void
{
    if (str_starts_with($bestand, UPLOAD_MAP)) {
        @unlink(__DIR__ . '/../' . $bestand);
    }
}

// --- Het punt ophalen ---

$id = (int) ($_GET['id'] ?? 0);
$punt = ['nummer' => '', 'titel' => '', 'titel_en' => '', 'tekst' => '', 'tekst_en' => '', 'tijd' => '', 'lat' => '', 'lng' => '', 'zichtbaar' => 1];
$afbeeldingen = [];

if ($id) {
    $vraag = $db->prepare('SELECT * FROM punten WHERE id = ?');
    $vraag->execute([$id]);
    $punt = $vraag->fetch();
    if (!$punt) {
        http_response_code(404);
        exit('Dit punt bestaat niet (meer). <a href="index.php">Terug naar de punten</a>');
    }
    $vraag = $db->prepare('SELECT * FROM afbeeldingen WHERE punt_id = ? ORDER BY volgorde, id');
    $vraag->execute([$id]);
    $afbeeldingen = $vraag->fetchAll();
}

$nieuw = ['alt' => '', 'alt_en' => '', 'bijschrift' => '', 'bijschrift_en' => '', 'bron' => ''];
$fouten = [];

// --- Verwijderen ---

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['actie'] ?? '') === 'verwijderen' && $id) {
    controleerCsrf();
    // De afbeeldingen in de database gaan mee door ON DELETE CASCADE
    $db->prepare('DELETE FROM punten WHERE id = ?')->execute([$id]);
    foreach ($afbeeldingen as $afbeelding) {
        wisUpload($afbeelding['bestand']);
    }
    zetMelding('Het punt "' . $punt['titel'] . '" is verwijderd.');
    header('Location: index.php');
    exit;
}

// --- Opslaan ---

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();

    foreach (['nummer', 'titel', 'titel_en', 'tekst', 'tekst_en', 'tijd', 'lat', 'lng'] as $veld) {
        $punt[$veld] = trim($_POST[$veld] ?? '');
    }
    $punt['zichtbaar'] = isset($_POST['zichtbaar']) ? 1 : 0;

    if (!preg_match('/^[0-9]{1,2}[a-z]?$/', $punt['nummer'])) {
        $fouten['nummer'] = 'Vul een nummer in zoals 3 of 3a.';
    }
    controleerTekst($fouten, 'titel', $punt['titel'], 100, 'de titel');
    controleerTekst($fouten, 'titel_en', $punt['titel_en'], 100, 'de Engelse titel', false);
    controleerTekst($fouten, 'tekst', $punt['tekst'], 2000, 'de tekst', false);
    controleerTekst($fouten, 'tekst_en', $punt['tekst_en'], 2000, 'de Engelse tekst', false);
    controleerGetal($fouten, 'tijd', $punt['tijd'], 0, FILM_LENGTE, 'Vul de tijd in seconden in, van 0 tot ' . FILM_LENGTE . '.');
    controleerGetal($fouten, 'lat', $punt['lat'], 52.05, 52.13, 'De breedtegraad ligt niet in Utrecht. Tik de plek aan op de kaart.');
    controleerGetal($fouten, 'lng', $punt['lng'], 5.05, 5.18, 'De lengtegraad ligt niet in Utrecht. Tik de plek aan op de kaart.');

    // De volgorde van de afbeeldingen is de volgorde waarin ze in het formulier staan
    $plekken = array_flip(array_keys((array) ($_POST['afbeelding'] ?? [])));
    usort($afbeeldingen, fn($a, $b) => ($plekken[$a['id']] ?? PHP_INT_MAX) <=> ($plekken[$b['id']] ?? PHP_INT_MAX));

    // Afbeeldingen die er al zijn: teksten aanpassen of verwijderen
    foreach ($afbeeldingen as &$afbeelding) {
        $invoer = $_POST['afbeelding'][$afbeelding['id']] ?? [];
        $afbeelding['verwijderen'] = isset($invoer['verwijderen']);
        foreach (['alt', 'alt_en', 'bijschrift', 'bijschrift_en', 'bron'] as $veld) {
            $afbeelding[$veld] = trim($invoer[$veld] ?? '');
        }
        if (!$afbeelding['verwijderen']) {
            $voor = 'afbeelding-' . $afbeelding['id'];
            controleerTekst($fouten, "$voor-alt", $afbeelding['alt'], 255, 'de beschrijving');
            controleerTekst($fouten, "$voor-bijschrift", $afbeelding['bijschrift'], 500, 'het bijschrift');
            controleerTekst($fouten, "$voor-bron", $afbeelding['bron'], 255, 'de bron');
            controleerTekst($fouten, "$voor-alt_en", $afbeelding['alt_en'], 255, 'de Engelse beschrijving', false);
            controleerTekst($fouten, "$voor-bijschrift_en", $afbeelding['bijschrift_en'], 500, 'het Engelse bijschrift', false);
        }
    }
    unset($afbeelding);

    // Een nieuwe afbeelding is niet verplicht
    $upload = $_FILES['bestand'] ?? ['error' => UPLOAD_ERR_NO_FILE];
    $metUpload = $upload['error'] !== UPLOAD_ERR_NO_FILE;
    if ($metUpload) {
        foreach (['alt', 'alt_en', 'bijschrift', 'bijschrift_en', 'bron'] as $veld) {
            $nieuw[$veld] = trim($_POST["nieuw-$veld"] ?? '');
        }
        controleerTekst($fouten, 'nieuw-alt', $nieuw['alt'], 255, 'de beschrijving');
        controleerTekst($fouten, 'nieuw-bijschrift', $nieuw['bijschrift'], 500, 'het bijschrift');
        controleerTekst($fouten, 'nieuw-bron', $nieuw['bron'], 255, 'de bron');
        controleerTekst($fouten, 'nieuw-alt_en', $nieuw['alt_en'], 255, 'de Engelse beschrijving', false);
        controleerTekst($fouten, 'nieuw-bijschrift_en', $nieuw['bijschrift_en'], 500, 'het Engelse bijschrift', false);

        $type = $upload['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']) : '';
        if (in_array($upload['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE]) || $upload['size'] > MAX_GROOTTE) {
            $fouten['bestand'] = 'De afbeelding is groter dan 5 MB. Kies een kleinere afbeelding.';
        } elseif ($upload['error'] !== UPLOAD_ERR_OK) {
            $fouten['bestand'] = 'Het uploaden is mislukt. Probeer het opnieuw.';
        } elseif (!isset(TYPES[$type])) {
            $fouten['bestand'] = 'Kies een afbeelding in JPG, PNG of WebP.';
        }
    }

    if (!$fouten) {
        $gegevens = [$punt['nummer'], $punt['titel'], $punt['titel_en'], $punt['tekst'], $punt['tekst_en'], $punt['tijd'], $punt['lat'], $punt['lng'], $punt['zichtbaar'], $gebruiker['id']];
        $teWissen = [];

        $db->beginTransaction();
        if ($id) {
            $db->prepare('UPDATE punten SET nummer = ?, titel = ?, titel_en = ?, tekst = ?, tekst_en = ?, tijd = ?, lat = ?, lng = ?, zichtbaar = ?, gewijzigd_door = ? WHERE id = ?')
                ->execute([...$gegevens, $id]);
        } else {
            $db->prepare('INSERT INTO punten (nummer, titel, titel_en, tekst, tekst_en, tijd, lat, lng, zichtbaar, gewijzigd_door) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
                ->execute($gegevens);
            $id = (int) $db->lastInsertId();
        }

        foreach ($afbeeldingen as $plek => $afbeelding) {
            if ($afbeelding['verwijderen']) {
                $db->prepare('DELETE FROM afbeeldingen WHERE id = ?')->execute([$afbeelding['id']]);
                $teWissen[] = $afbeelding['bestand'];
            } else {
                $db->prepare('UPDATE afbeeldingen SET alt = ?, alt_en = ?, bijschrift = ?, bijschrift_en = ?, bron = ?, volgorde = ? WHERE id = ?')
                    ->execute([$afbeelding['alt'], $afbeelding['alt_en'], $afbeelding['bijschrift'], $afbeelding['bijschrift_en'], $afbeelding['bron'], $plek + 1, $afbeelding['id']]);
            }
        }

        if ($metUpload) {
            // Een nieuwe, willekeurige naam, zodat niemand een bestand kan overschrijven of raden
            $bestand = UPLOAD_MAP . bin2hex(random_bytes(16)) . '.' . TYPES[$type];
            if (!is_dir(__DIR__ . '/../' . UPLOAD_MAP)) {
                mkdir(__DIR__ . '/../' . UPLOAD_MAP);
            }
            if (!move_uploaded_file($upload['tmp_name'], __DIR__ . '/../' . $bestand)) {
                $db->rollBack();
                exit('De afbeelding kon niet worden opgeslagen. Ga terug en probeer het opnieuw.');
            }
            $db->prepare('INSERT INTO afbeeldingen (punt_id, bestand, alt, alt_en, bijschrift, bijschrift_en, bron, volgorde)
                          SELECT ?, ?, ?, ?, ?, ?, ?, COALESCE(MAX(volgorde), 0) + 1 FROM afbeeldingen WHERE punt_id = ?')
                ->execute([$id, $bestand, $nieuw['alt'], $nieuw['alt_en'], $nieuw['bijschrift'], $nieuw['bijschrift_en'], $nieuw['bron'], $id]);
        }
        $db->commit();

        // Pas na het opslaan in de database, anders is een afbeelding weg terwijl het punt er nog naar wijst
        array_walk($teWissen, 'wisUpload');

        zetMelding('Het punt "' . $punt['titel'] . '" is opgeslagen.');
        header("Location: punt.php?id=$id");
        exit;
    }
}

$titel = $id ? 'Punt bewerken' : 'Nieuw punt';
require __DIR__ . '/../includes/cms-kop.php';
?>
<p><a href="index.php">Terug naar alle punten</a></p>
<h1><?= $id ? 'Punt bewerken: ' . e($punt['titel']) : 'Nieuw punt' ?></h1>

<?php if ($fouten): ?>
    <div class="fout-blok" role="alert" tabindex="-1" id="fouten">
        <h2>Het punt is nog niet opgeslagen</h2>
        <ul>
            <?php foreach ($fouten as $veld => $tekst): ?>
                <li><a href="#<?= e($veld) ?>"><?= e($tekst) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="formulier" novalidate>
    <?= csrfVeld() ?>

    <fieldset>
        <legend>Het punt</legend>

        <div class="veld veld-kort">
            <label for="nummer">Nummer</label>
            <p class="hulp" id="nummer-hulp">Bruggen hebben een getal (3), plekken tussen twee bruggen een letter erbij (3a).</p>
            <input type="text" id="nummer" name="nummer" value="<?= e($punt['nummer']) ?>" maxlength="3" required<?= beschrijving($fouten, 'nummer', true) ?>>
            <?= foutTekst($fouten, 'nummer') ?>
        </div>

        <div class="veld">
            <label for="titel">Titel</label>
            <input type="text" id="titel" name="titel" value="<?= e($punt['titel']) ?>" maxlength="100" required<?= beschrijving($fouten, 'titel') ?>>
            <?= foutTekst($fouten, 'titel') ?>
        </div>

        <div class="veld">
            <label for="tekst">Tekst (mag leeg blijven)</label>
            <textarea id="tekst" name="tekst" rows="7" maxlength="2000"<?= beschrijving($fouten, 'tekst') ?>><?= e($punt['tekst']) ?></textarea>
            <?= foutTekst($fouten, 'tekst') ?>
        </div>

        <?= engelsBlok($fouten, [
            ['titel_en', 'titel_en', 'Titel in het Engels', $punt['titel_en'], 100, 1],
            ['tekst_en', 'tekst_en', 'Tekst in het Engels', $punt['tekst_en'], 2000, 7],
        ]) ?>

        <div class="veld veld-kort">
            <label for="tijd">Tijd in de film (seconden)</label>
            <p class="hulp" id="tijd-hulp">Het moment waarop de boot bij het punt is. In de applicatie staat de tijd onder de film: 1:17 is 77 seconden.</p>
            <input type="number" id="tijd" name="tijd" value="<?= e((string) $punt['tijd']) ?>" min="0" max="<?= FILM_LENGTE ?>" step="0.1" required<?= beschrijving($fouten, 'tijd', true) ?>>
            <?= foutTekst($fouten, 'tijd') ?>
        </div>

        <div class="veld">
            <p class="label" id="plek-label">Plek op de kaart</p>
            <p class="hulp">Tik op de kaart op de plek van het punt, of vul de coördinaten in.</p>
            <div id="kaart" class="kaart" role="group" aria-labelledby="plek-label"></div>
            <div class="naast-elkaar">
                <div class="veld-kort">
                    <label for="lat">Breedtegraad</label>
                    <input type="number" id="lat" name="lat" value="<?= e((string) $punt['lat']) ?>" step="0.000001" required<?= beschrijving($fouten, 'lat') ?>>
                    <?= foutTekst($fouten, 'lat') ?>
                </div>
                <div class="veld-kort">
                    <label for="lng">Lengtegraad</label>
                    <input type="number" id="lng" name="lng" value="<?= e((string) $punt['lng']) ?>" step="0.000001" required<?= beschrijving($fouten, 'lng') ?>>
                    <?= foutTekst($fouten, 'lng') ?>
                </div>
            </div>
        </div>

        <div class="vinkje">
            <input type="checkbox" id="zichtbaar" name="zichtbaar"<?= $punt['zichtbaar'] ? ' checked' : '' ?>>
            <label for="zichtbaar">Zichtbaar in de applicatie</label>
        </div>
    </fieldset>

    <?php foreach ($afbeeldingen as $nr => $afbeelding): $voor = 'afbeelding-' . $afbeelding['id']; $naam = 'afbeelding[' . $afbeelding['id'] . ']'; ?>
        <fieldset class="afbeelding">
            <legend>Afbeelding <?= $nr + 1 ?></legend>
            <img src="../<?= e($afbeelding['bestand']) ?>" alt="" class="voorbeeld">
            <div>
                <?php if (count($afbeeldingen) > 1): ?>
                    <div class="volgorde" hidden>
                        <button type="button" class="knop knop-stil" data-schuif="-1">Eerder tonen</button>
                        <button type="button" class="knop knop-stil" data-schuif="1">Later tonen</button>
                        <span role="status"></span>
                    </div>
                <?php endif; ?>
                <div class="veld">
                    <label for="<?= $voor ?>-alt">Beschrijving voor wie de afbeelding niet kan zien</label>
                    <input type="text" id="<?= $voor ?>-alt" name="<?= $naam ?>[alt]" value="<?= e($afbeelding['alt']) ?>" maxlength="255"<?= beschrijving($fouten, "$voor-alt") ?>>
                    <?= foutTekst($fouten, "$voor-alt") ?>
                </div>
                <div class="veld">
                    <label for="<?= $voor ?>-bijschrift">Bijschrift</label>
                    <textarea id="<?= $voor ?>-bijschrift" name="<?= $naam ?>[bijschrift]" rows="3" maxlength="500"<?= beschrijving($fouten, "$voor-bijschrift") ?>><?= e($afbeelding['bijschrift']) ?></textarea>
                    <?= foutTekst($fouten, "$voor-bijschrift") ?>
                </div>
                <div class="veld">
                    <label for="<?= $voor ?>-bron">Bron</label>
                    <input type="text" id="<?= $voor ?>-bron" name="<?= $naam ?>[bron]" value="<?= e($afbeelding['bron']) ?>" maxlength="255"<?= beschrijving($fouten, "$voor-bron") ?>>
                    <?= foutTekst($fouten, "$voor-bron") ?>
                </div>
                <?= engelsBlok($fouten, [
                    ["$voor-alt_en", $naam . '[alt_en]', 'Beschrijving in het Engels', $afbeelding['alt_en'], 255, 2],
                    ["$voor-bijschrift_en", $naam . '[bijschrift_en]', 'Bijschrift in het Engels', $afbeelding['bijschrift_en'], 500, 3],
                ]) ?>
                <div class="vinkje">
                    <input type="checkbox" id="<?= $voor ?>-weg" name="<?= $naam ?>[verwijderen]"<?= !empty($afbeelding['verwijderen']) ? ' checked' : '' ?>>
                    <label for="<?= $voor ?>-weg">Deze afbeelding verwijderen bij opslaan</label>
                </div>
            </div>
        </fieldset>
    <?php endforeach; ?>

    <fieldset>
        <legend>Afbeelding toevoegen (niet verplicht)</legend>
        <div class="veld">
            <label for="bestand">Afbeelding</label>
            <p class="hulp" id="bestand-hulp">JPG, PNG of WebP, hooguit 5 MB. In de applicatie passen er drie goed bij een punt.</p>
            <input type="file" id="bestand" name="bestand" accept="image/jpeg,image/png,image/webp"<?= beschrijving($fouten, 'bestand', true) ?>>
            <?= foutTekst($fouten, 'bestand') ?>
        </div>
        <div class="veld">
            <label for="nieuw-alt">Beschrijving voor wie de afbeelding niet kan zien</label>
            <input type="text" id="nieuw-alt" name="nieuw-alt" value="<?= e($nieuw['alt']) ?>" maxlength="255"<?= beschrijving($fouten, 'nieuw-alt') ?>>
            <?= foutTekst($fouten, 'nieuw-alt') ?>
        </div>
        <div class="veld">
            <label for="nieuw-bijschrift">Bijschrift</label>
            <textarea id="nieuw-bijschrift" name="nieuw-bijschrift" rows="3" maxlength="500"<?= beschrijving($fouten, 'nieuw-bijschrift') ?>><?= e($nieuw['bijschrift']) ?></textarea>
            <?= foutTekst($fouten, 'nieuw-bijschrift') ?>
        </div>
        <div class="veld">
            <label for="nieuw-bron">Bron</label>
            <input type="text" id="nieuw-bron" name="nieuw-bron" value="<?= e($nieuw['bron']) ?>" maxlength="255" placeholder="Het Utrechts Archief, nr. …"<?= beschrijving($fouten, 'nieuw-bron') ?>>
            <?= foutTekst($fouten, 'nieuw-bron') ?>
        </div>
        <?= engelsBlok($fouten, [
            ['nieuw-alt_en', 'nieuw-alt_en', 'Beschrijving in het Engels', $nieuw['alt_en'], 255, 2],
            ['nieuw-bijschrift_en', 'nieuw-bijschrift_en', 'Bijschrift in het Engels', $nieuw['bijschrift_en'], 500, 3],
        ]) ?>
    </fieldset>

    <button type="submit" class="knop">Opslaan</button>
</form>

<?php if ($id): ?>
    <form method="post" class="verwijder-blok" data-bevestig="Weet je zeker dat je &quot;<?= e($punt['titel']) ?>&quot; wilt verwijderen? Dit kan niet ongedaan worden gemaakt. Wil je het punt alleen tijdelijk weghalen, zet het dan op niet zichtbaar.">
        <?= csrfVeld() ?>
        <input type="hidden" name="actie" value="verwijderen">
        <h2>Punt verwijderen</h2>
        <p>Het punt en de afbeeldingen die via het CMS zijn toegevoegd worden helemaal verwijderd. Wil je het punt alleen tijdelijk weghalen, zet het dan op niet zichtbaar.</p>
        <button type="submit" class="knop knop-gevaar">Punt verwijderen</button>
    </form>
<?php endif; ?>
<?php require __DIR__ . '/../includes/cms-voet.php'; ?>
