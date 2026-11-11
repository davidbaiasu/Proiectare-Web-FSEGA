<?php
// Problema 12 + T12.1 (judete din tablou asociativ) + T12.2 (orase grupate cu optgroup)
$regiuni = [
    'Transilvania' => ['Cluj-Napoca', 'Brasov'],
    'Muntenia'     => ['Bucuresti'],
    'Moldova'      => ['Iasi'],
    'Banat'        => ['Timisoara'],
];
$judete = ['CJ' => 'Cluj', 'B' => 'București', 'IS' => 'Iași'];
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <form action="12b.php" method="post">
        Oraș:
        <select name="oras">
            <option value="">— alege un oraș —</option>
            <?php foreach ($regiuni as $regiune => $orase): ?>
                <optgroup label="<?= htmlspecialchars($regiune) ?>">
                    <?php foreach ($orase as $o): ?>
                        <option value="<?= htmlspecialchars($o) ?>"><?= htmlspecialchars($o) ?></option>
                    <?php endforeach; ?>
                </optgroup>
            <?php endforeach; ?>
        </select>

        <br><br>
        Județ (fără opțiune vidă, intenționat):
        <select name="judet">
            <?php foreach ($judete as $cod => $nume): ?>
                <option value="<?= htmlspecialchars($cod) ?>"><?= htmlspecialchars($nume) ?></option>
            <?php endforeach; ?>
        </select>

        <br><br><button>Trimite</button>
    </form>
</body>

</html>
