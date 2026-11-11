<?php
// Problema 11 + T11.1: checkbox-urile sunt generate dintr-un tablou
$toate = ['PHP', 'SQL', 'JS', 'Python'];
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Grup de checkbox-uri</title>
</head>

<body>
    <form action="11b.php" method="post">
        <fieldset>
            <legend>Limbaje cunoscute — name se termină cu [ ] (minim 1, maxim 3)</legend>
            <?php foreach ($toate as $lb): ?>
                <label><input type="checkbox" name="limbaje[]" value="<?= htmlspecialchars($lb) ?>"> <?= htmlspecialchars($lb) ?></label>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>GREȘIT, intenționat — fără [ ]</legend>
            <label><input type="checkbox" name="gresit" value="A"> A</label>
            <label><input type="checkbox" name="gresit" value="B"> B</label>
            <label><input type="checkbox" name="gresit" value="C"> C</label>
        </fieldset>
        <button>Trimite</button>
    </form>
</body>

</html>
