<?php
$orase  = ['Cluj-Napoca', 'Bucuresti', 'Iasi', 'Timisoara', 'Brasov'];
$judete = ['CJ' => 'Cluj', 'B' => 'București', 'IS' => 'Iași'];

// $_REQUEST ca sa putem testa si prin URL (T12.3): 12b.php?oras=Paris
$oras  = $_REQUEST['oras'] ?? '';
$judet = $_REQUEST['judet'] ?? '';

$orasValid = ($oras !== '' && in_array($oras, $orase, true));
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Brut</h2>
    <pre>POST: <?php print_r($_POST); ?>GET: <?php print_r($_GET); ?></pre>

    <p>Oraș:
        <?php if ($oras === ''): ?>
            <em>nu ai ales niciun oraș</em>
        <?php elseif (!$orasValid): ?>
            <strong style="color:#b00">valoare neacceptată: <?= htmlspecialchars($oras) ?></strong>
        <?php else: ?>
            <?= htmlspecialchars($oras) ?>
        <?php endif; ?>
    </p>

    <!-- T12.1: numele judetului plecand de la codul primit -->
    <p>Județ:
        <?php if (isset($judete[$judet])): ?>
            <?= htmlspecialchars($judete[$judet]) ?> (cod: <?= htmlspecialchars($judet) ?>)
        <?php else: ?>
            <strong style="color:#b00">cod de județ necunoscut</strong>
        <?php endif; ?>
        <em>— observă: ai primit un cod deși utilizatorul nu a atins lista.</em>
    </p>
    <p><a href="12a.php">Înapoi</a></p>
</body>

</html>
