<?php
// T13.1: fiecare curs are denumire si pret propriu
$catalog = [
    'Web'    => ['denumire' => 'Tehnologii Web',          'pret' => 150],
    'BD'     => ['denumire' => 'Baze de date',            'pret' => 180],
    'Mobile' => ['denumire' => 'Programare mobilă',       'pret' => 200],
    'AI'     => ['denumire' => 'Inteligență artificială', 'pret' => 250],
    'Retele' => ['denumire' => 'Rețele',                  'pret' => 120],
];

$cursuri = $_POST['cursuri'] ?? [];
if (!is_array($cursuri)) $cursuri = [$cursuri];

// pastram doar codurile valide
$cursuri = array_values(array_intersect($cursuri, array_keys($catalog)));

$subtotal = 0;
foreach ($cursuri as $cod) {
    $subtotal += $catalog[$cod]['pret'];
}
// T13.2: 10% reducere de la 3 cursuri in sus
$reducere = count($cursuri) >= 3 ? round($subtotal * 0.10, 2) : 0;
$total = $subtotal - $reducere;
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Brut</h2>
    <pre><?php print_r($_POST); ?></pre>

    <h3>Ai ales <?= count($cursuri) ?> curs(uri)</h3>
    <?php if ($cursuri): ?>
        <ul>
            <?php foreach ($cursuri as $cod): ?>
                <li><?= htmlspecialchars($catalog[$cod]['denumire']) ?>
                    <small>(cod: <?= $cod ?>)</small> — <?= $catalog[$cod]['pret'] ?> lei</li>
            <?php endforeach; ?>
        </ul>
        <p>Pentru coloana <code>cursuri</code>:
            <code><?= htmlspecialchars(implode(',', $cursuri)) ?></code></p>

        <table border="1" cellpadding="5" style="border-collapse: collapse">
            <tr><td>Subtotal</td><td align="right"><?= number_format($subtotal, 2) ?> lei</td></tr>
            <tr><td>Reducere <?= $reducere > 0 ? '(10%, 3+ cursuri)' : '' ?></td>
                <td align="right">-<?= number_format($reducere, 2) ?> lei</td></tr>
            <tr><th>Total</th><th align="right"><?= number_format($total, 2) ?> lei</th></tr>
        </table>
    <?php else: ?>
        <p><em>Nu ai ales nimic.</em></p>
    <?php endif; ?>
</body>

</html>
