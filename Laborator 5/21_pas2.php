<?php
require __DIR__ . '/21_comun.php';

/* nu se poate ajunge direct la pasul 2 */
if (!isset($_SESSION['insc']['nume'])) {
    header('Location: 21_pas1.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $limbaje = $_POST['limbaje'] ?? [];
    if (!is_array($limbaje)) $limbaje = [$limbaje];
    $_SESSION['insc']['limbaje'] = array_values(array_intersect($limbaje, $LIMBAJE));
    $_SESSION['insc']['oras'] = in_array($_POST['oras'] ?? '', $ORASE, true) ? $_POST['oras'] : '';
    header('Location: 21_pas2b.php');   // T21.1: urmeaza pasul 2b
    exit;
}
$d = $_SESSION['insc'];
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Pas 2</title>
    <?= stil() ?>
</head>

<body>
    <?= progres('21_pas2.php') ?>
    <h1>Salut, <?= htmlspecialchars($d['nume']) ?>!</h1>
    <p><em>Numele vine din pasul 1, deși formularul de acolo nu mai există în pagină. Asta face sesiunea.</em></p>

    <form action="" method="post">
        Limbaje:<br>
        <?php foreach ($LIMBAJE as $lb):
            $bifat = in_array($lb, $d['limbaje'] ?? [], true) ? 'checked' : ''; ?>
            <label><input type="checkbox" name="limbaje[]" value="<?= $lb ?>" <?= $bifat ?>> <?= $lb ?></label>
        <?php endforeach; ?>
        <br><br>
        Oraș:
        <select name="oras">
            <option value="">— alege —</option>
            <?php foreach ($ORASE as $o): ?>
                <option value="<?= $o ?>" <?= ($d['oras'] ?? '') === $o ? 'selected' : '' ?>><?= $o ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <a href="21_pas1.php">← înapoi</a>
        <button>Continuă →</button>
    </form>
</body>

</html>
