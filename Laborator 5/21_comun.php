<?php
// Problema 21 - cod comun pentru pasii wizard-ului
session_start();

// T21.2: pasii sunt definiti intr-o variabila; bara de progres se calculeaza din ea
$PASI = [
    '21_pas1.php'  => 'Date personale',
    '21_pas2.php'  => 'Preferințe',
    '21_pas2b.php' => 'Cursuri',          // T21.1
    '21_pas3.php'  => 'Confirmare',
];

$LIMBAJE = ['PHP', 'SQL', 'JS', 'Python'];
$ORASE   = ['Cluj-Napoca', 'Bucuresti', 'Iasi', 'Timisoara'];
$CURSURI = [
    'Web'    => 'Tehnologii Web',
    'BD'     => 'Baze de date',
    'Mobile' => 'Programare mobilă',
    'AI'     => 'Inteligență artificială',
];

if (!isset($_SESSION['inscrisi'])) $_SESSION['inscrisi'] = [];

function progres(string $fisier): string
{
    global $PASI;
    $chei = array_keys($PASI);
    $pozitie = array_search($fisier, $chei, true) + 1;
    $total = count($PASI);
    $procent = (int)round($pozitie / $total * 100);

    $html = '<p><strong>Pasul ' . $pozitie . ' din ' . $total . ' — ' . $procent . '%</strong> (' . htmlspecialchars($PASI[$fisier]) . ')</p>';
    $html .= '<div style="background:#ddd;height:14px;border-radius:7px;overflow:hidden">'
           . '<div style="background:#2a7ae2;height:100%;width:' . $procent . '%"></div></div>';
    return $html;
}

function emailDejaInscris(string $email): bool
{
    // T21.4
    $emailuri = array_map('mb_strtolower', array_column($_SESSION['inscrisi'], 'email'));
    return in_array(mb_strtolower($email), $emailuri, true);
}

function stil(): string
{
    return '<style>body{font-family:system-ui,Arial;max-width:720px;margin:2rem}.err{color:#b00}'
         . 'th,td{border:1px solid #ccc;padding:.35rem .6rem}table{border-collapse:collapse}</style>';
}
