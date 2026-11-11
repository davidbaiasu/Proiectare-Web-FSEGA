<?php
// Problema 15 - formularul complet (T15.1: optiunile sunt generate din config.php)
require __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Înscriere</title>
</head>

<body>
    <h1>Formular de înscriere</h1>
    <form action="15b.php" method="post">
        <fieldset>
            <legend>Date personale</legend>
            Nume: <input type="text" name="nume"><br>
            Prenume: <input type="text" name="prenume"><br>
            Email: <input type="email" name="email"><br>
            <!-- T15.2 -->
            Telefon: <input type="tel" name="telefon" placeholder="07xxxxxxxx"><br>
            Vârsta: <input type="number" name="varsta" min="1" max="120">
        </fieldset>

        <fieldset>
            <legend>Gen</legend>
            <?php foreach ($GENURI as $cod => $text): ?>
                <label><input type="radio" name="gen" value="<?= $cod ?>"> <?= htmlspecialchars($text) ?></label>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>Oraș</legend>
            <select name="oras">
                <option value="">— alege un oraș —</option>
                <?php foreach ($ORASE as $o): ?>
                    <option value="<?= htmlspecialchars($o) ?>"><?= htmlspecialchars($o) ?></option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>Limbaje cunoscute</legend>
            <?php foreach ($LIMBAJE as $lb): ?>
                <label><input type="checkbox" name="limbaje[]" value="<?= htmlspecialchars($lb) ?>"> <?= htmlspecialchars($lb) ?></label>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>Cursuri</legend>
            <select name="cursuri[]" multiple size="4">
                <?php foreach ($CURSURI as $cod => $den): ?>
                    <option value="<?= htmlspecialchars($cod) ?>"><?= htmlspecialchars($den) ?></option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>Altele</legend>
            Observații (obligatoriu sub 18 ani: numele părintelui):<br>
            <textarea name="observatii" rows="3" cols="40"></textarea><br>
            <label><input type="checkbox" name="newsletter" value="1"> Vreau newsletter</label>
        </fieldset>

        <input type="hidden" name="sursa" value="lab3">
        <button type="submit" name="actiune" value="trimite">Trimite înscrierea</button>
    </form>
</body>

</html>
