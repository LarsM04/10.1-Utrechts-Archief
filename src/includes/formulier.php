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
