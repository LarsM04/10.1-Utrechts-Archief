<?php
// Medewerkers toevoegen en verwijderen, en je eigen wachtwoord veranderen
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/formulier.php';
$gebruiker = verplichtIngelogd($db);

const MIN_WACHTWOORD = 12;
const MAX_WACHTWOORD = 72; // meer tekens gebruikt password_hash() niet

function controleerWachtwoord(array &$fouten, string $veld, string $wachtwoord): void
{
    if (strlen($wachtwoord) < MIN_WACHTWOORD || strlen($wachtwoord) > MAX_WACHTWOORD) {
        $fouten[$veld] = 'Kies een wachtwoord van ' . MIN_WACHTWOORD . ' tot ' . MAX_WACHTWOORD . ' tekens.';
    }
}

function klaar(string $melding): never
{
    zetMelding($melding);
    header('Location: medewerkers.php');
    exit;
}

$nieuw = ['naam' => '', 'email' => ''];
$fouten = [];
$actie = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['actie'] ?? '') : '';

if ($actie) {
    controleerCsrf();
}

if ($actie === 'toevoegen') {
    $nieuw = ['naam' => trim($_POST['naam'] ?? ''), 'email' => trim($_POST['email'] ?? '')];
    controleerTekst($fouten, 'naam', $nieuw['naam'], 100, 'de naam');
    controleerWachtwoord($fouten, 'wachtwoord', $_POST['wachtwoord'] ?? '');

    if (!filter_var($nieuw['email'], FILTER_VALIDATE_EMAIL) || strlen($nieuw['email']) > 255) {
        $fouten['email'] = 'Vul een geldig e-mailadres in.';
    } else {
        $vraag = $db->prepare('SELECT 1 FROM gebruikers WHERE email = ?');
        $vraag->execute([$nieuw['email']]);
        if ($vraag->fetch()) {
            $fouten['email'] = 'Er is al een medewerker met dit e-mailadres.';
        }
    }

    if (!$fouten) {
        $db->prepare('INSERT INTO gebruikers (naam, email, wachtwoord) VALUES (?, ?, ?)')
            ->execute([$nieuw['naam'], $nieuw['email'], password_hash($_POST['wachtwoord'], PASSWORD_DEFAULT)]);
        klaar($nieuw['naam'] . ' kan nu inloggen.');
    }
}

if ($actie === 'verwijderen') {
    $id = (int) ($_POST['id'] ?? 0);
    // Jezelf verwijderen kan niet, zo blijft er altijd iemand over die kan inloggen
    if ($id !== $gebruiker['id']) {
        $db->prepare('DELETE FROM gebruikers WHERE id = ?')->execute([$id]);
        klaar('De medewerker is verwijderd.');
    }
}

if ($actie === 'wachtwoord') {
    $vraag = $db->prepare('SELECT wachtwoord FROM gebruikers WHERE id = ?');
    $vraag->execute([$gebruiker['id']]);
    if (!password_verify($_POST['huidig'] ?? '', $vraag->fetchColumn())) {
        $fouten['huidig'] = 'Je huidige wachtwoord klopt niet.';
    }
    controleerWachtwoord($fouten, 'nieuw-wachtwoord', $_POST['nieuw-wachtwoord'] ?? '');

    if (!$fouten) {
        $db->prepare('UPDATE gebruikers SET wachtwoord = ? WHERE id = ?')
            ->execute([password_hash($_POST['nieuw-wachtwoord'], PASSWORD_DEFAULT), $gebruiker['id']]);
        session_regenerate_id(true);
        klaar('Je wachtwoord is veranderd.');
    }
}

$medewerkers = $db->query('SELECT id, naam, email FROM gebruikers ORDER BY naam')->fetchAll();

$titel = 'Medewerkers';
require __DIR__ . '/../includes/cms-kop.php';
?>
<h1>Medewerkers</h1>
<p>Iedereen in deze lijst kan inloggen en alles in het CMS aanpassen.</p>

<?php if ($fouten): ?>
    <div class="fout-blok" role="alert" tabindex="-1" id="fouten">
        <h2>Er is nog niets veranderd</h2>
        <ul>
            <?php foreach ($fouten as $veld => $tekst): ?>
                <li><a href="#<?= e($veld) ?>"><?= e($tekst) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="tabel-vak" role="region" aria-label="Alle medewerkers" tabindex="0">
<table class="tabel">
    <caption class="verborgen">Alle medewerkers</caption>
    <thead>
        <tr>
            <th scope="col">Naam</th>
            <th scope="col">E-mailadres</th>
            <th scope="col"><span class="verborgen">Acties</span></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($medewerkers as $medewerker): ?>
            <tr>
                <td><?= e($medewerker['naam']) ?></td>
                <td><?= e($medewerker['email']) ?></td>
                <td>
                    <?php if ($medewerker['id'] === $gebruiker['id']): ?>
                        Dit ben jij
                    <?php else: ?>
                        <form method="post" data-bevestig="Weet je zeker dat je <?= e($medewerker['naam']) ?> wilt verwijderen? Diegene kan dan niet meer inloggen.">
                            <?= csrfVeld() ?>
                            <input type="hidden" name="actie" value="verwijderen">
                            <input type="hidden" name="id" value="<?= (int) $medewerker['id'] ?>">
                            <button type="submit" class="link-knop">Verwijderen<span class="verborgen"> <?= e($medewerker['naam']) ?></span></button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<form method="post" class="formulier los-blok" novalidate>
    <?= csrfVeld() ?>
    <input type="hidden" name="actie" value="toevoegen">
    <fieldset>
        <legend>Medewerker toevoegen</legend>
        <div class="veld">
            <label for="naam">Naam</label>
            <input type="text" id="naam" name="naam" value="<?= e($nieuw['naam']) ?>" maxlength="100" autocomplete="off" required<?= beschrijving($fouten, 'naam') ?>>
            <?= foutTekst($fouten, 'naam') ?>
        </div>
        <div class="veld">
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email" value="<?= e($nieuw['email']) ?>" maxlength="255" autocomplete="off" required<?= beschrijving($fouten, 'email') ?>>
            <?= foutTekst($fouten, 'email') ?>
        </div>
        <div class="veld">
            <label for="wachtwoord">Eerste wachtwoord</label>
            <p class="hulp" id="wachtwoord-hulp">Minstens <?= MIN_WACHTWOORD ?> tekens. De medewerker kan het na het inloggen zelf veranderen.</p>
            <input type="password" id="wachtwoord" name="wachtwoord" autocomplete="new-password" required<?= beschrijving($fouten, 'wachtwoord', true) ?>>
            <?= foutTekst($fouten, 'wachtwoord') ?>
        </div>
        <div><button type="submit" class="knop">Toevoegen</button></div>
    </fieldset>
</form>

<form method="post" class="formulier los-blok" novalidate>
    <?= csrfVeld() ?>
    <input type="hidden" name="actie" value="wachtwoord">
    <fieldset>
        <legend>Je eigen wachtwoord veranderen</legend>
        <div class="veld">
            <label for="huidig">Huidig wachtwoord</label>
            <input type="password" id="huidig" name="huidig" autocomplete="current-password" required<?= beschrijving($fouten, 'huidig') ?>>
            <?= foutTekst($fouten, 'huidig') ?>
        </div>
        <div class="veld">
            <label for="nieuw-wachtwoord">Nieuw wachtwoord</label>
            <p class="hulp" id="nieuw-wachtwoord-hulp">Minstens <?= MIN_WACHTWOORD ?> tekens.</p>
            <input type="password" id="nieuw-wachtwoord" name="nieuw-wachtwoord" autocomplete="new-password" required<?= beschrijving($fouten, 'nieuw-wachtwoord', true) ?>>
            <?= foutTekst($fouten, 'nieuw-wachtwoord') ?>
        </div>
        <div><button type="submit" class="knop">Wachtwoord veranderen</button></div>
    </fieldset>
</form>
<?php require __DIR__ . '/../includes/cms-voet.php'; ?>
