<?php
// Problema 4 - Pasul 3: detaliile cererii
require __DIR__ . '/cerere_comun.php';
cerePasiAnteriori(3);   // cine intra direct aici e trimis la pas1.php

$erori = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = [
        'tip_act'   => $_POST['tip_act'] ?? '',
        'motiv'     => trim($_POST['motiv'] ?? ''),
        'ridicare'  => $_POST['ridicare'] ?? '',
        'gdpr'      => isset($_POST['gdpr']) ? '1' : '',
    ];
    $_SESSION['cerere']['pas3'] = $date;

    if (isset($_POST['inapoi'])) {
        $_SESSION['pas_ok'][3] = false;
        redirect('pas2.php');
    }

    if (!array_key_exists($date['tip_act'], $TIPURI_ACT)) {
        $erori[] = 'Alege tipul actului.';
    }
    if (mb_strlen($date['motiv']) < 10) {
        $erori[] = 'Descrie motivul cererii (minim 10 caractere).';
    }
    if (!array_key_exists($date['ridicare'], $MODURI_RIDICARE)) {
        $erori[] = 'Alege modul de ridicare.';
    }
    if ($date['gdpr'] !== '1') {
        $erori[] = 'Trebuie să accepți prelucrarea datelor (GDPR).';
    }

    if (!$erori) {
        $_SESSION['pas_ok'][3] = true;
        redirect('final.php');
    }
    $_SESSION['pas_ok'][3] = false;
}

antet('Detaliile cererii', 3);
afiseazaErori($erori);
?>
<form method="post" action="pas3.php">
    <fieldset>
        <legend>Tipul actului</legend>
        <?php foreach ($TIPURI_ACT as $cod => $nume): ?>
            <input type="radio" id="tip_<?= $cod ?>" name="tip_act" value="<?= $cod ?>" <?= val(3, 'tip_act') === $cod ? 'checked' : '' ?>>
            <label for="tip_<?= $cod ?>"><?= e($nume) ?></label><br>
        <?php endforeach; ?>
    </fieldset>

    <fieldset>
        <legend>Motivul cererii</legend>
        <label for="motiv">Motiv:</label><br>
        <textarea id="motiv" name="motiv" rows="5" cols="60"><?= e(val(3, 'motiv')) ?></textarea>
    </fieldset>

    <fieldset>
        <legend>Modul de ridicare</legend>
        <?php foreach ($MODURI_RIDICARE as $cod => $nume): ?>
            <input type="radio" id="rid_<?= $cod ?>" name="ridicare" value="<?= $cod ?>" <?= val(3, 'ridicare') === $cod ? 'checked' : '' ?>>
            <label for="rid_<?= $cod ?>"><?= e($nume) ?></label><br>
        <?php endforeach; ?>
    </fieldset>

    <input type="checkbox" id="gdpr" name="gdpr" value="1" <?= val(3, 'gdpr') === '1' ? 'checked' : '' ?>>
    <label for="gdpr" style="min-width:0">Sunt de acord cu prelucrarea datelor personale (GDPR)</label>
    <br><br>

    <button type="submit" name="inapoi" value="1">&larr; Înapoi</button>
    <button type="submit">Vezi rezumatul &rarr;</button>
</form>
<?php subsol(); ?>
