<?php
require __DIR__ . '/../includes/auth.php';

const MAX_POGINGEN = 5;
const WACHTTIJD = 15; // minuten

$fout = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $email = trim($_POST['email'] ?? '');

    // Niet zeggen of het e-mailadres of het wachtwoord fout is
    $fout = 'Het e-mailadres of het wachtwoord klopt niet.';

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Oude pogingen tellen niet meer mee
        $db->exec('DELETE FROM inlogpogingen WHERE tijd < NOW() - INTERVAL ' . WACHTTIJD . ' MINUTE');
        $vraag = $db->prepare('SELECT COUNT(*) FROM inlogpogingen WHERE email = ?');
        $vraag->execute([$email]);

        if ($vraag->fetchColumn() >= MAX_POGINGEN) {
            $fout = 'Er is te vaak een fout wachtwoord ingevuld. Probeer het over ' . WACHTTIJD . ' minuten opnieuw.';
        } else {
            $vraag = $db->prepare('SELECT id, wachtwoord FROM gebruikers WHERE email = ?');
            $vraag->execute([$email]);
            $gebruiker = $vraag->fetch();

            if ($gebruiker && password_verify($_POST['wachtwoord'] ?? '', $gebruiker['wachtwoord'])) {
                $db->prepare('DELETE FROM inlogpogingen WHERE email = ?')->execute([$email]);
                session_regenerate_id(true);
                $_SESSION['gebruiker'] = $gebruiker['id'];
                header('Location: index.php');
                exit;
            }
            $db->prepare('INSERT INTO inlogpogingen (email) VALUES (?)')->execute([$email]);
        }
    }
}

if (!empty($_SESSION['gebruiker'])) {
    header('Location: index.php');
    exit;
}

$titel = 'Inloggen';
$gebruiker = null;
require __DIR__ . '/../includes/cms-kop.php';
?>
<div class="smal">
    <h1>Inloggen</h1>
    <p>Log in om de punten en teksten van de applicatie te beheren.</p>

    <?php if ($fout): ?>
        <p class="fout-blok" role="alert"><?= e($fout) ?></p>
    <?php endif; ?>

    <form method="post" class="formulier">
        <?= csrfVeld() ?>
        <div class="veld">
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required>
        </div>
        <div class="veld">
            <label for="wachtwoord">Wachtwoord</label>
            <input type="password" id="wachtwoord" name="wachtwoord" autocomplete="current-password" required>
        </div>
        <button type="submit" class="knop">Inloggen</button>
    </form>
</div>
<?php require __DIR__ . '/../includes/cms-voet.php'; ?>
