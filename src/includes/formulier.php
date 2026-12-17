<?php
// Hulp voor de formulieren van het CMS: tekst controleren en foutmeldingen tonen

function controleerTekst(array &$fouten, string $veld, string $waarde, int $max, string $naam, bool $verplicht = true): void
{
    if ($verplicht && $waarde === '') {
        $fouten[$veld] = "Vul $naam in.";
    } elseif (!mb_check_encoding($waarde, 'UTF-8')) {
        // Anders weigert MySQL de tekst en krijgt de medewerker een databasefout
        $fouten[$veld] = ucfirst($naam) . ' bevat tekens die niet kunnen worden opgeslagen.';
    } elseif (mb_strlen($waarde) > $max) {
        $fouten[$veld] = ucfirst($naam) . " mag hooguit $max tekens lang zijn.";
    }
}

// Koppelt een veld aan de hulptekst en de foutmelding, zodat een screenreader ze voorleest
function beschrijving(array $fouten, string $veld, bool $metHulp = false): string
{
    $ids = [];
    if ($metHulp) {
        $ids[] = "$veld-hulp";
    }
    if (isset($fouten[$veld])) {
        $ids[] = "$veld-fout";
    }
    $html = $ids ? ' aria-describedby="' . implode(' ', $ids) . '"' : '';
    return $html . (isset($fouten[$veld]) ? ' aria-invalid="true"' : '');
}

function foutTekst(array $fouten, string $veld): string
{
    return isset($fouten[$veld]) ? '<p class="fout" id="' . $veld . '-fout">' . e($fouten[$veld]) . '</p>' : '';
}

// Een uitklapbaar blok met de Engelse vertaling. Elk veld is [id, naam, label, waarde, maximale lengte, aantal regels].
// Staat er een fout in, dan is het blok meteen open.
function engelsBlok(array $fouten, array $velden): string
{
    $open = array_intersect(array_column($velden, 0), array_keys($fouten)) ? ' open' : '';
    $html = '<details class="engels"' . $open . '><summary>Engelse vertaling (mag leeg blijven)</summary>';

    foreach ($velden as [$id, $naam, $label, $waarde, $max, $regels]) {
        $html .= '<div class="veld"><label for="' . $id . '">' . e($label) . '</label>'
            . '<textarea lang="en" id="' . $id . '" name="' . $naam . '" rows="' . $regels . '" maxlength="' . $max . '"' . beschrijving($fouten, $id) . '>'
            . e($waarde) . '</textarea>' . foutTekst($fouten, $id) . '</div>';
    }
    return $html . '</details>';
}
