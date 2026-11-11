<?php
/* ---------- 0. a venit o cerere POST? ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('<p>Pagina nu a fost accesată prin formular. <a href="15a.php">Mergi la formular</a></p>');
}

/* ---------- 1. liste albe (T15.1: din config.php) ---------- */
require __DIR__ . '/config.php';

/* ---------- 2. preluare, fiecare control cu tehnica lui ---------- */
$nume    = trim($_POST['nume'] ?? '');
$prenume = trim($_POST['prenume'] ?? '');
$email   = trim($_POST['email'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');

$varstaBruta = trim($_POST['varsta'] ?? '');
$varsta = is_numeric($varstaBruta) ? (int)$varstaBruta : null;

$gen  = $_POST['gen'] ?? null;
$oras = $_POST['oras'] ?? '';

$newsletter = isset($_POST['newsletter']) ? 1 : 0;

$limbaje = $_POST['limbaje'] ?? [];
$cursuri = $_POST['cursuri'] ?? [];
if (!is_array($limbaje)) $limbaje = [$limbaje];
if (!is_array($cursuri)) $cursuri = [$cursuri];

$observatii = trim($_POST['observatii'] ?? '');

/* ---------- 3. validare ---------- */
$erori = [];

if (mb_strlen($nume) < 3)                        $erori[] = 'Numele: minim 3 caractere.';
if (mb_strlen($prenume) < 3)                     $erori[] = 'Prenumele: minim 3 caractere.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))  $erori[] = 'Email invalid.';
// T15.2
if (!preg_match('/^07\d{8}$/', $telefon))        $erori[] = 'Telefon: exact 10 cifre, începând cu 07.';
if ($varsta === null)                            $erori[] = 'Vârsta trebuie să fie număr.';
elseif ($varsta < 16 || $varsta > 100)           $erori[] = 'Vârsta: între 16 și 100.';
if (!array_key_exists($gen ?? '', $GENURI))      $erori[] = 'Gen neselectat sau invalid.';
if (!in_array($oras, $ORASE, true))              $erori[] = 'Alege un oraș din listă.';
if (count($limbaje) === 0)                       $erori[] = 'Bifează cel puțin un limbaj.';
if (count(array_diff($limbaje, $LIMBAJE)) > 0)   $erori[] = 'Limbaj neacceptat.';
if (count(array_diff($cursuri, array_keys($CURSURI))) > 0) $erori[] = 'Curs neacceptat.';
if (mb_strlen($observatii) > 300)                $erori[] = 'Observații: maxim 300 caractere.';
// T15.3: sub 18 ani, observatiile (numele parintelui) devin obligatorii
if ($varsta !== null && $varsta < 18 && $observatii === '')
    $erori[] = 'Ești minor: scrie la observații numele părintelui.';
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Rezultat înscriere</title>
    <style>
        body { font-family: system-ui, Arial; max-width: 720px; margin: 2rem }
        .err { color: #b00 }
        th, td { border: 1px solid #ccc; padding: .35rem .6rem; text-align: left }
        table { border-collapse: collapse }
    </style>
</head>

<body>
    <?php if ($erori): ?>
        <h1 class="err">Înscriere respinsă — <?= count($erori) ?> problemă/probleme</h1>
        <ul class="err">
            <?php foreach ($erori as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
        </ul>
        <p><a href="15a.php">← corectează</a></p>

    <?php else: ?>
        <h1 style="color:green">Înscriere validă</h1>
        <table>
            <tr><th>Nume complet</th><td><?= htmlspecialchars("$nume $prenume") ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
            <tr><th>Telefon</th><td><?= htmlspecialchars($telefon) ?></td></tr>
            <tr><th>Vârstă</th><td><?= $varsta ?> ani —
                <?php
                if ($varsta < 18) echo 'minor, necesită acordul părinților';
                elseif ($varsta <= 25) echo 'tarif student';
                else echo 'tarif întreg';
                ?>
            </td></tr>
            <tr><th>Gen</th><td><?= htmlspecialchars($GENURI[$gen]) ?></td></tr>
            <tr><th>Oraș</th><td><?= htmlspecialchars($oras) ?></td></tr>
            <tr><th>Limbaje (<?= count($limbaje) ?>)</th>
                <td><?= htmlspecialchars(implode(', ', $limbaje)) ?></td></tr>
            <tr><th>Cursuri (<?= count($cursuri) ?>)</th>
                <td><?= $cursuri ? htmlspecialchars(implode(', ', array_map(fn($c) => $CURSURI[$c], $cursuri))) : '—' ?></td></tr>
            <tr><th>Observații</th>
                <td><?= $observatii !== '' ? nl2br(htmlspecialchars($observatii)) : '—' ?></td></tr>
            <tr><th>Newsletter</th><td><?= $newsletter ? 'DA (1)' : 'NU (0)' ?></td></tr>
        </table>
        <p>Cost: <?= count($cursuri) ?> × 150 = <strong><?= count($cursuri) * 150 ?> lei</strong></p>
    <?php endif; ?>

    <p><a href="15a.php">← formular</a></p>
</body>

</html>
