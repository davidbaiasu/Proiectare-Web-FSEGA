<?php
$toate = ['PHP', 'SQL', 'JS', 'Python'];

$limbaje = $_POST['limbaje'] ?? [];          // fallback = TABLOU GOL, nu ''
if (!is_array($limbaje)) $limbaje = [$limbaje]; // plasa de siguranta
// pastram doar valorile din lista alba
$limbaje = array_values(array_intersect($limbaje, $toate));

// T11.3: minim 1, maxim 3 limbaje
$eroare = '';
if (count($limbaje) < 1) {
    $eroare = 'Trebuie să bifezi cel puțin un limbaj.';
} elseif (count($limbaje) > 3) {
    $eroare = 'Poți bifa cel mult 3 limbaje.';
}

// T11.2: limbajele NEbifate
$nebifate = array_diff($toate, $limbaje);
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Brut</h2>
    <pre><?php print_r($_POST); ?></pre>

    <p>Tipul lui $_POST['limbaje']: <strong><?= gettype($_POST['limbaje'] ?? null) ?></strong></p>
    <p>Tipul lui $_POST['gresit']: <strong><?= gettype($_POST['gresit'] ?? null) ?></strong></p>

    <?php if ($eroare): ?>
        <p style="color:#b00"><strong><?= $eroare ?></strong></p>
    <?php else: ?>
        <h3>Limbaje bifate: <?= count($limbaje) ?></h3>
        <ol>
            <?php foreach ($limbaje as $i => $lb): ?>
                <li>indice <?= $i ?> → <?= htmlspecialchars($lb) ?></li>
            <?php endforeach; ?>
        </ol>

        <p>Pentru coloana <code>limbaje VARCHAR(255)</code>:
            <code><?= htmlspecialchars(implode(',', $limbaje)) ?></code></p>

        <p>Știi PHP? <?= in_array('PHP', $limbaje) ? 'DA' : 'NU' ?></p>
    <?php endif; ?>

    <h3>Limbaje nebifate (T11.2)</h3>
    <p><?= $nebifate ? htmlspecialchars(implode(', ', $nebifate)) : '<em>niciunul — le-ai bifat pe toate</em>' ?></p>

    <p><a href="11a.php">Înapoi</a></p>
</body>

</html>
