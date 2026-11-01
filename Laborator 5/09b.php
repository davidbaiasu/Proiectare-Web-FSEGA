<?php
$gen = $_POST['gen'] ?? null; // poate lipsi complet!
$forma = $_POST['forma'] ?? null;
$nivel = $_POST['nivel'] ?? null;
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Brut</h2>
    <pre><?php print_r($_POST); ?></pre>
    <p>Gen selectat:
        <?php
        switch ($gen) {
            case 'M':
                echo 'Masculin';
                break;
            case 'F':
                echo 'Feminin';
                break;
            case 'N':
                echo 'Nu declar';
                break;
            default:
                echo '<em>nimic selectat</em>';
        }
        ?>
    </p>
    <p>Nivel selectat:
        <?php
        switch ($nivel) {
            case 'incepator':
                echo 'Incepator';
                break;
            case 'mediu':
                echo 'Mediu';
                break;
            case 'avansat':
                echo 'Avansat';
                break;
            default:
                echo '<em>nimic selectat ;(</em>';
        }
        ?>
    </p>
    <p>Pentru coloana <code>gen ENUM('M','F','N')</code> s-ar scrie:
        <code><?= $gen === null ? 'NULL' : "'" . htmlspecialchars($gen) . "'" ?></code>
    </p>
    <p>Forma de studiu: <?= htmlspecialchars($forma ?? '-') ?></p>
</body>

</html>