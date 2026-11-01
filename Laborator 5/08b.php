<?php
    $obs = trim($_POST['observatii'] ?? '');
    if ( mb_strlen($obs) > 200 ){
        echo "<p>Error: text longer than 200 chars </p>";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Valoare bruta</h2>
    <pre><?php var_dump($obs); ?></pre>
    <h2>Afisare gresita (randurile se pierd)</h2>
    <p><?= htmlspecialchars($obs) ?></p>
    <h2>Afisare corecta</h2>
    <p>
        <?php
        $str_textarea = explode("\n", $obs);
            foreach ($str_textarea as $str) {
                echo htmlspecialchars($str) . "<br>\n";
            }
         ?>
    </p>
    <p>Caractere: <?= mb_strlen($obs) ?> |
        Randuri: <?= $obs === '' ? 0 : count(explode("\n", $obs)) ?></p>
</body>

</html>