<?php
// Problema 5 - Adaugare in cos (doar prelucreaza si redirectioneaza: POST-Redirect-GET)
require __DIR__ . '/magazin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('produse.php');
}

$cod = $_POST['cod'] ?? '';
$cantitate = filter_var($_POST['cantitate'] ?? '', FILTER_VALIDATE_INT);

// codul vine de la client (hidden) => se verifica pe server
if (!isset($PRODUSE[$cod])) {
    flash('eroare', 'Produs inexistent.');
    redirect('produse.php');
}

$produs = $PRODUSE[$cod];

if ($cantitate === false || $cantitate < 1) {
    flash('eroare', 'Cantitatea pentru „' . $produs['denumire'] . '” trebuie să fie un număr întreg pozitiv.');
    redirect('produse.php');
}

$deja_in_cos = $_SESSION['cos'][$cod] ?? 0;
$nou = $deja_in_cos + $cantitate;   // Cerinta 4: se cumuleaza

// Cerinta 7: nu se depaseste stocul, nici adaugare partiala
if ($nou > $produs['stoc']) {
    $disponibil = $produs['stoc'] - $deja_in_cos;
    flash('eroare', 'Stoc insuficient pentru „' . $produs['denumire'] . '”: mai poți adăuga cel mult '
        . $disponibil . ' bucăți (ai deja ' . $deja_in_cos . ' în coș). Nu s-a adăugat nimic.');
    redirect('produse.php');
}

$_SESSION['cos'][$cod] = $nou;
flash('ok', 'Am adăugat ' . $cantitate . ' × „' . $produs['denumire'] . '” în coș.');
redirect('produse.php');
