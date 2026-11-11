<?php
// Problema 4 - cod comun pentru pas1.php, pas2.php, pas3.php, final.php
// session_start() trebuie apelat INAINTE de orice output (inclusiv spatii sau HTML).
session_start();

const TOTAL_PASI = 3;

$JUDETE = [
    'AB' => 'Alba', 'AR' => 'Arad', 'AG' => 'Argeș', 'BC' => 'Bacău', 'BH' => 'Bihor',
    'BN' => 'Bistrița-Năsăud', 'BT' => 'Botoșani', 'BR' => 'Brăila', 'BV' => 'Brașov',
    'B'  => 'București', 'BZ' => 'Buzău', 'CL' => 'Călărași', 'CS' => 'Caraș-Severin',
    'CJ' => 'Cluj', 'CT' => 'Constanța', 'CV' => 'Covasna', 'DB' => 'Dâmbovița', 'DJ' => 'Dolj',
    'GL' => 'Galați', 'GR' => 'Giurgiu', 'GJ' => 'Gorj', 'HR' => 'Harghita', 'HD' => 'Hunedoara',
    'IL' => 'Ialomița', 'IS' => 'Iași', 'IF' => 'Ilfov', 'MM' => 'Maramureș', 'MH' => 'Mehedinți',
    'MS' => 'Mureș', 'NT' => 'Neamț', 'OT' => 'Olt', 'PH' => 'Prahova', 'SM' => 'Satu Mare',
    'SJ' => 'Sălaj', 'SB' => 'Sibiu', 'SV' => 'Suceava', 'TR' => 'Teleorman', 'TM' => 'Timiș',
    'TL' => 'Tulcea', 'VS' => 'Vaslui', 'VL' => 'Vâlcea', 'VN' => 'Vrancea',
];

$TIPURI_ACT = [
    'ci'          => 'Carte de identitate',
    'certificat'  => 'Certificat de naștere (duplicat)',
    'adeverinta'  => 'Adeverință de domiciliu',
];

$MODURI_RIDICARE = [
    'sediu' => 'La sediu',
    'posta' => 'Prin poștă',
];

// Structura sesiunii:
// $_SESSION['cerere']['pas1'|'pas2'|'pas3'] = datele fiecarui pas
// $_SESSION['pas_ok'][1|2|3] = true daca pasul a fost validat
// $_SESSION['mesaj'] = mesaj "flash" afisat o singura data

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// valoarea salvata pentru un camp, pentru repopulare
function val(int $pas, string $camp): string
{
    return $_SESSION['cerere']['pas' . $pas][$camp] ?? '';
}

function pasValidat(int $pas): bool
{
    return !empty($_SESSION['pas_ok'][$pas]);
}

// Cerinta 4: cine sare peste pasi e trimis la pas1 cu mesaj
function cerePasiAnteriori(int $pas_curent): void
{
    for ($p = 1; $p < $pas_curent; $p++) {
        if (!pasValidat($p)) {
            $_SESSION['mesaj'] = 'Trebuie să completezi pașii în ordine. Începe de la pasul 1.';
            header('Location: pas1.php');
            exit;
        }
    }
}

function redirect(string $pagina): void
{
    header('Location: ' . $pagina);
    exit;
}

function afiseazaMesajFlash(): void
{
    if (!empty($_SESSION['mesaj'])) {
        echo '<p class="mesaj">' . e($_SESSION['mesaj']) . '</p>';
        unset($_SESSION['mesaj']);
    }
}

function antet(string $titlu, int $pas): void
{
    $procent = $pas <= TOTAL_PASI ? round($pas / TOTAL_PASI * 100) : 100;
    $eticheta = $pas <= TOTAL_PASI ? "Pasul $pas din " . TOTAL_PASI : 'Rezumat final';
    ?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title><?= e($titlu) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 20px auto; }
        .progres { background: #ddd; height: 18px; border-radius: 9px; overflow: hidden; }
        .progres div { background: #2a7ae2; height: 100%; }
        .eroare { color: #b00; }
        .mesaj { background: #fff3cd; padding: 8px; border: 1px solid #e0c060; }
        label { display: inline-block; min-width: 140px; }
        fieldset { margin-bottom: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
    </style>
</head>

<body>
    <h1>Cerere de eliberare act</h1>
    <p><strong><?= $eticheta ?></strong> — <?= $procent ?>%</p>
    <div class="progres"><div style="width: <?= $procent ?>%"></div></div>
    <h2><?= e($titlu) ?></h2>
    <?php
    afiseazaMesajFlash();
}

function subsol(): void
{
    echo "\n</body>\n</html>\n";
}

function afiseazaErori(array $erori): void
{
    if ($erori) {
        echo '<ul class="eroare">';
        foreach ($erori as $err) {
            echo '<li>' . e($err) . '</li>';
        }
        echo '</ul>';
    }
}

// CNP: 13 cifre + cifra de control corecta
function cnpValid(string $cnp): bool
{
    if (!preg_match('/^[1-8]\d{12}$/', $cnp)) {
        return false;
    }
    $cheie = '279146358279';
    $suma = 0;
    for ($i = 0; $i < 12; $i++) {
        $suma += (int)$cnp[$i] * (int)$cheie[$i];
    }
    $control = $suma % 11;
    if ($control === 10) {
        $control = 1;
    }
    return $control === (int)$cnp[12];
}
