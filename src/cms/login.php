<?php
require __DIR__ . '/../includes/auth.php';

$fout = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $email = trim($_POST['email'] ?? '');

    $vraag = $db->prepare('SELECT id, naam, wachtwoord FROM gebruikers WHERE email = ?');
    $vraag->execute([$email]);
    $gebruiker = $vraag->fetch();

    if ($gebruiker && password_verify($_POST['wachtwoord'] ?? '', $gebruiker['wachtwoord'])) {
        session_regenerate_id(true);
        $_SESSION['gebruiker'] = ['id' => $gebruiker['id'], 'naam' => $gebruiker['naam']];
        header('Location: index.php');
        exit;
    }
    // Niet zeggen of het e-mailadres of het wachtwoord fout is
    $fout = 'Het e-mailadres of het wachtwoord klopt niet.';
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
    <p>Log in om de punten langs de gracht te beheren.</p>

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
