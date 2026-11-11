<?php
// $_REQUEST ca sa se poata face si testul din T14.3 (trimitere prin URL / GET)
$actiune = $_REQUEST['actiune'] ?? '';
$pret    = (float)($_REQUEST['pret'] ?? 0);

// T14.2: cantitatea trebuie sa fie intreaga, intre 1 si 10
$cantitate = filter_var(
    $_REQUEST['cantitate'] ?? '',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 10]]
);
$cantitate_valida = ($cantitate !== false);
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Brut</h2>
    <pre>POST: <?php print_r($_POST); ?>GET: <?php print_r($_GET); ?></pre>

    <p>Buton apăsat: <strong><?= htmlspecialchars($actiune) ?></strong></p>
    <?php
    switch ($actiune) {
        case 'adauga':
            if (!$cantitate_valida) {
                echo '<p style="color:#b00">Eroare: cantitatea trebuie să fie un număr întreg între 1 și 10. Nu s-a calculat nimic.</p>';
                break;
            }
            printf(
                '<p>Adăugat în coș: %d × %.2f lei = <strong>%.2f lei</strong></p>',
                $cantitate, $pret, $cantitate * $pret
            );
            break;
        case 'salveaza':
            echo '<p>Produs salvat în lista de dorințe.</p>';
            break;
        case 'renunta':
            echo '<p>Operație anulată.</p>';
            break;
        default:
            echo '<p>Acțiune necunoscută.</p>';
    }
    ?>
    <p>Sursa (câmp ascuns): <code><?= htmlspecialchars($_REQUEST['sursa'] ?? '—') ?></code></p>
</body>

</html>
