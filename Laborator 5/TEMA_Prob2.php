<?php

$destinatii = [
    'praga'     => ['nume' => 'Praga', 'pret' => 450],
    'viena'     => ['nume' => 'Viena', 'pret' => 520],
    'budapesta' => ['nume' => 'Budapesta', 'pret' => 380]
];

$camere = [
    'single' => ['nume' => 'Single', 'modificare' => 150],
    'dubla'  => ['nume' => 'Dublă', 'modificare' => 0],
    'tripla' => ['nume' => 'Triplă', 'modificare' => -80]
];

$servicii_preturi = [
    'asigurare' => ['nume' => 'Asigurare', 'pret' => 60],
    'transfer'  => ['nume' => 'Transfer aeroport', 'pret' => 40],
    'ghid'      => ['nume' => 'Ghid', 'pret' => 75],
    'bilete'    => ['nume' => 'Bilete muzee', 'pret' => 55]
];

$mese = [
    'fara'          => ['nume' => 'Fără masă', 'pret_pe_noapte' => 0],
    'mic_dejun'     => ['nume' => 'Mic dejun', 'pret_pe_noapte' => 35],
    'demipensiune'  => ['nume' => 'Demipensiune', 'pret_pe_noapte' => 70]
];


$erori = [];
$avertismente = [];
$calculeaza = false;

// Valori implicite (pentru repopulare)
$d_ales      = $_POST['destinatie'] ?? '';
$nopti       = $_POST['nopti'] ?? '';
$camera_aleasa = $_POST['tipcamera'] ?? 'dubla';
$servicii_alese = $_POST['servicii'] ?? [];
$masa_aleasa = $_POST['masa'] ?? 'fara';
$cod_reducere = trim($_POST['cod_reducere'] ?? '');
$participanti = $_POST['participanti'] ?? '1';

// Dacă formularul a fost trimis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Validare Destinație
    if (empty($d_ales) || !array_key_exists($d_ales, $destinatii)) {
        $erori[] = "Te rugăm să alegi o destinație validă.";
    }

    // Validare Nopți
    if (!is_numeric($nopti) || $nopti < 2 || $nopti > 7) {
        $erori[] = "Numărul de nopți trebuie să fie între 2 și 7.";
    }

    // Validare Participanți
    if (!is_numeric($participanti) || $participanti < 1 || $participanti > 10) {
        $erori[] = "Numărul de participanți trebuie să fie între 1 și 10.";
    }

    // Avertisment cod reducere
    if (!empty($cod_reducere) && $cod_reducere !== 'ELEV10') {
        $avertismente[] = "Codul de reducere „{$cod_reducere}” nu este valid și a fost ignorat.";
    }

    // Dacă nu sunt erori, putem calcula
    if (empty($erori)) {
        $calculeaza = true;
        
        // --- CALCULE ---
        $n = (int)$nopti;
        $p = (int)$participanti;

        $pret_destinatie = $destinatii[$d_ales]['pret'];
        $cost_nopti = $n * 90;
        $cost_camera = $camere[$camera_aleasa]['modificare'];
        
        $cost_servicii = 0;
        $nume_servicii_alese = [];
        if (is_array($servicii_alese)) {
            foreach ($servicii_alese as $s) {
                if (isset($servicii_preturi[$s])) {
                    $cost_servicii += $servicii_preturi[$s]['pret'];
                    $nume_servicii_alese[] = $servicii_preturi[$s]['nume'];
                }
            }
        }

        $cost_masa_pe_noapte = $mese[$masa_aleasa]['pret_pe_noapte'];
        $cost_masa_total = $cost_masa_pe_noapte * $n;

        // Subtotal per persoană
        $subtotal_persoana = $pret_destinatie + $cost_nopti + $cost_camera + $cost_servicii + $cost_masa_total;

        // Reducere
        $reducere_persoana = 0;
        if ($cod_reducere === 'ELEV10') {
            $reducere_persoana = $subtotal_persoana * 0.10;
        }

        // Total per persoană după reducere
        $total_persoana = $subtotal_persoana - $reducere_persoana;

        // Total general
        $total_general = $total_persoana * $p;
    }
}

function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>Calculator Excursie</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; }
        fieldset { margin-bottom: 15px; border: 1px solid #ccc; padding: 10px; }
        legend { font-weight: bold; }
        .eroare { color: red; background: #ffe6e6; padding: 10px; border: 1px solid red; margin-bottom: 15px;}
        .avertisment { color: #856404; background: #fff3cd; padding: 10px; border: 1px solid #ffeeba; margin-bottom: 15px;}
        .bon { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .bon th, .bon td { border: 1px solid #333; padding: 8px; text-align: left; }
        .bon th { background: #eee; }
        .total-row { font-weight: bold; background: #e0e0e0; }
        label { display: inline-block; margin-bottom: 5px; }
    </style>
</head>
<body>

    <h1>Calculator preț excursie</h1>

    <?php if ($erori): ?>
        <div class="eroare">
            <ul>
                <?php foreach ($erori as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($avertismente): ?>
        <div class="avertisment">
            <?php foreach ($avertismente as $av): ?>
                <p><?= e($av) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- FORMULARUL -->
    <form action="" method="post">
        
        <fieldset>
            <legend>Destinație (obligatoriu)</legend>
            <select name="destinatie" id="destinatie">
                <option value="">-- alege --</option>
                <?php foreach ($destinatii as $cod => $d): ?>
                    <option value="<?= $cod ?>" <?= $d_ales === $cod ? 'selected' : '' ?>>
                        <?= e($d['nume']) ?> (<?= $d['pret'] ?> lei)
                    </option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>Detalii cazare</legend>
            <label for="nopti">Număr nopți (2-7):</label>
            <input type="number" name="nopti" id="nopti" min="2" max="7" value="<?= e($nopti) ?>"><br><br>

            <label>Tip cameră:</label><br>
            <?php foreach ($camere as $cod => $c): ?>
                <input type="radio" name="tipcamera" id="cam_<?= $cod ?>" value="<?= $cod ?>" 
                    <?= $camera_aleasa === $cod ? 'checked' : '' ?>>
                <label for="cam_<?= $cod ?>"><?= e($c['nume']) ?> (<?= $c['modificare'] > 0 ? '+' : '' ?><?= $c['modificare'] ?> lei)</label><br>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>Servicii opționale</legend>
            <?php foreach ($servicii_preturi as $cod => $s): ?>
                <input type="checkbox" name="servicii[]" id="srv_<?= $cod ?>" value="<?= $cod ?>"
                    <?= in_array($cod, $servicii_alese) ? 'checked' : '' ?>>
                <label for="srv_<?= $cod ?>"><?= e($s['nume']) ?> (+<?= $s['pret'] ?> lei)</label><br>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>Masă</legend>
            <?php foreach ($mese as $cod => $m): ?>
                <input type="radio" name="masa" id="masa_<?= $cod ?>" value="<?= $cod ?>" 
                    <?= $masa_aleasa === $cod ? 'checked' : '' ?>>
                <label for="masa_<?= $cod ?>"><?= e($m['nume']) ?> (<?= $m['pret_pe_noapte'] > 0 ? '+'.$m['pret_pe_noapte'].' lei/noapte' : '0 lei' ?>)</label><br>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>Alte detalii</legend>
            <label for="cod_reducere">Cod reducere:</label>
            <input type="text" name="cod_reducere" id="cod_reducere" value="<?= e($cod_reducere) ?>"><br><br>

            <label for="participanti">Număr participanți (1-10):</label>
            <input type="number" name="participanti" id="participanti" min="1" max="10" value="<?= e($participanti) ?>">
        </fieldset>

        <button type="submit">Calculează</button>
        <button type="reset">Resetează</button>
    </form>

    <!-- REZULTATUL (doar dacă $calculeaza este true) -->
    <?php if ($calculeaza): ?>
        <h2>Defalcare cost (Bon Fiscal)</h2>
        <table class="bon">
            <tr>
                <th>Descriere</th>
                <th>Cost / persoană</th>
            </tr>
            <tr>
                <td>Destinație: <?= e($destinatii[$d_ales]['nume']) ?></td>
                <td><?= $pret_destinatie ?> lei</td>
            </tr>
            <tr>
                <td>Cazare: <?= $n ?> nopți × 90 lei</td>
                <td><?= $cost_nopti ?> lei</td>
            </tr>
            <tr>
                <td>Camera: <?= e($camere[$camera_aleasa]['nume']) ?></td>
                <td><?= $cost_camera ?> lei</td>
            </tr>
            <tr>
                <td>Masă: <?= e($mese[$masa_aleasa]['nume']) ?> (<?= $n ?> nopți)</td>
                <td><?= $cost_masa_total ?> lei</td>
            </tr>
            <tr>
                <td>Servicii: <?= $nume_servicii_alese ? implode(', ', $nume_servicii_alese) : 'Niciunul' ?></td>
                <td><?= $cost_servicii ?> lei</td>
            </tr>
            
            <?php if ($reducere_persoana > 0): ?>
                <tr>
                    <td>Reducere ELEV10 (-10%)</td>
                    <td>-<?= number_format($reducere_persoana, 2) ?> lei</td>
                </tr>
            <?php endif; ?>

            <tr class="total-row">
                <td>Subtotal / persoană</td>
                <td><?= number_format($total_persoana, 2) ?> lei</td>
            </tr>
            <tr>
                <td>Număr participanți</td>
                <td>× <?= $p ?></td>
            </tr>
            <tr class="total-row" style="background: #cce5ff;">
                <td>TOTAL GENERAL</td>
                <td><?= number_format($total_general, 2) ?> lei</td>
            </tr>
        </table>
    <?php endif; ?>

</body>
</html>