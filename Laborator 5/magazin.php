<?php
// Problema 5 - cod comun pentru produse.php, cos.php, adauga.php, goleste.php
session_start();

// Catalogul: fara baza de date, definit direct in cod
$PRODUSE = [
    'P01' => ['denumire' => 'Caiet A4 matematică', 'pret' => 6.50,  'stoc' => 40],
    'P02' => ['denumire' => 'Pix albastru',          'pret' => 2.00,  'stoc' => 100],
    'P03' => ['denumire' => 'Creion HB',             'pret' => 1.50,  'stoc' => 80],
    'P04' => ['denumire' => 'Radieră',               'pret' => 1.20,  'stoc' => 50],
    'P05' => ['denumire' => 'Riglă 30 cm',           'pret' => 4.00,  'stoc' => 15],
    'P06' => ['denumire' => 'Set markere (6 buc.)',  'pret' => 18.90, 'stoc' => 8],
    'P07' => ['denumire' => 'Bloc desen A3',         'pret' => 12.00, 'stoc' => 5],
];

// Cosul: $_SESSION['cos'] = [cod_produs => cantitate]
if (!isset($_SESSION['cos']) || !is_array($_SESSION['cos'])) {
    $_SESSION['cos'] = [];
}

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function lei(float $suma): string
{
    return number_format($suma, 2, ',', '.') . ' lei';
}

function nrProduseInCos(): int
{
    return array_sum($_SESSION['cos']);
}

// mesaje "flash": supravietuiesc unui redirect, apoi dispar
function flash(string $tip, string $text): void
{
    $_SESSION['flash'][] = ['tip' => $tip, 'text' => $text];
}

function redirect(string $pagina): void
{
    header('Location: ' . $pagina);
    exit;
}

function antet(string $titlu): void
{
    ?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title><?= e($titlu) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 850px; margin: 20px auto; }
        nav { background: #f0f0f0; padding: 10px; display: flex; justify-content: space-between; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        td.num, th.num { text-align: right; }
        input[type=number] { width: 60px; }
        .ok { background: #e3f6e3; padding: 8px; border: 1px solid #7c7; }
        .eroare { background: #fde2e2; padding: 8px; border: 1px solid #d77; }
    </style>
</head>

<body>
    <!-- Cerinta 9: numarul de produse din cos, pe fiecare pagina -->
    <nav>
        <span><a href="produse.php">Produse</a> | <a href="cos.php">Coșul meu</a></span>
        <strong>Coș: <?= nrProduseInCos() ?> produse</strong>
    </nav>
    <h1><?= e($titlu) ?></h1>
    <?php
    foreach ($_SESSION['flash'] ?? [] as $m) {
        echo '<p class="' . e($m['tip']) . '">' . e($m['text']) . '</p>';
    }
    unset($_SESSION['flash']);
}

function subsol(): void
{
    echo "\n</body>\n</html>\n";
}
