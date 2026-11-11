<?php
// Problema 3 - Chestionar cu grila si punctaj (pagina A)
require __DIR__ . '/intrebari.php';
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Test - Retele de calculatoare</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; }
        fieldset { margin-bottom: 15px; }
        legend { font-weight: bold; }
    </style>
</head>

<body>
    <h1>Test: Retele de calculatoare</h1>

    <form action="rezultat.php" method="post">
        <!-- camp invizibil cu varianta testului -->
        <input type="hidden" name="varianta" value="<?= VARIANTA_TEST ?>">

        <fieldset>
            <legend>Date elev</legend>
            <label for="nume">Numele si prenumele:</label>
            <input type="text" id="nume" name="nume">
        </fieldset>

        <?php foreach ($INTREBARI as $nr => $q): ?>
            <fieldset>
                <legend>Intrebarea <?= $nr ?></legend>
                <p><?= htmlspecialchars($q['text']) ?></p>

                <?php if ($q['tip'] === 'radio'): ?>
                    <?php foreach ($q['variante'] as $cod => $text): ?>
                        <input type="radio" id="q<?= $nr ?>_<?= $cod ?>" name="q<?= $nr ?>" value="<?= $cod ?>">
                        <label for="q<?= $nr ?>_<?= $cod ?>"><?= $cod ?>) <?= htmlspecialchars($text) ?></label><br>
                    <?php endforeach; ?>

                <?php elseif ($q['tip'] === 'checkbox'): ?>
                    <?php foreach ($q['variante'] as $cod => $text): ?>
                        <!-- [] la final => PHP primeste un tablou cu toate valorile bifate -->
                        <input type="checkbox" id="q<?= $nr ?>_<?= $cod ?>" name="q<?= $nr ?>[]" value="<?= $cod ?>">
                        <label for="q<?= $nr ?>_<?= $cod ?>"><?= $cod ?>) <?= htmlspecialchars($text) ?></label><br>
                    <?php endforeach; ?>

                <?php else: ?>
                    <label for="q<?= $nr ?>">Raspuns:</label>
                    <input type="text" id="q<?= $nr ?>" name="q<?= $nr ?>">
                <?php endif; ?>
            </fieldset>
        <?php endforeach; ?>

        <button type="submit">Trimite testul</button>
        <button type="reset">Sterge raspunsurile</button>
    </form>
</body>

</html>
