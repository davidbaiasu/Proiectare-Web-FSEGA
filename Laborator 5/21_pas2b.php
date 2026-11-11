<?php
// T21.1: pasul 2b - cursuri cu select multiple
require __DIR__ . '/21_comun.php';

/* preconditie: pasii 1 si 2 au fost parcursi */
if (!isset($_SESSION['insc']['nume'])) {
    header('Location: 21_pas1.php');
    exit;
}
if (!array_key_exists('oras', $_SESSION['insc'])) {
    header('Location: 21_pas2.php');
    exit;
}

$eroare = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cursuri = $_POST['cursuri'] ?? [];
    if (!is_array($cursuri)) $cursuri = [$cursuri];
    $cursuri = array_values(array_intersect($cursuri, array_keys($CURSURI)));

    if (count($cursuri) === 0) {
        $eroare = 'Alege cel puțin un curs.';
    } else {
        $_SESSION['insc']['cursuri'] = $cursuri;
        header('Location: 21_pas3.php');
        exit;
    }
}
$d = $_SESSION['insc'];
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Pas 2b</title>
    <?= stil() ?>
</head>

<body>
    <?= progres('21_pas2b.php') ?>
    <h1>Cursuri dorite</h1>

    <?php if ($eroare): ?><p class="err"><?= $eroare ?></p><?php endif; ?>

    <form action="" method="post">
        Cursuri (Ctrl + click pentru mai multe):<br>
        <select name="cursuri[]" multiple size="4">
            <?php foreach ($CURSURI as $cod => $den): ?>
                <option value="<?= $cod ?>" <?= in_array($cod, $d['cursuri'] ?? [], true) ? 'selected' : '' ?>><?= htmlspecialchars($den) ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <a href="21_pas2.php">← înapoi</a>
        <button>Continuă →</button>
    </form>
</body>

</html>
