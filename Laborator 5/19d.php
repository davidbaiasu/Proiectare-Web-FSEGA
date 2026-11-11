<?php
session_start();                    // OBLIGATORIU, inaintea oricarui output

if (isset($_GET['reset'])) {
    session_destroy();
    header('Location: 19d.php');    // redirect; functioneaza doar fara output inainte
    exit;
}

$_SESSION['vizite'] = ($_SESSION['vizite'] ?? 0) + 1;
// T19.1: momentul primei vizite (??= atribuie doar daca cheia nu exista)
$_SESSION['prima'] ??= date('H:i:s');

if (isset($_POST['nume'])) {
    $_SESSION['nume'] = trim($_POST['nume']);
}
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Sesiune</title>
</head>

<body>
    <h2>Pagina cu sesiune</h2>

    <p>Ai vizitat această pagină <strong><?= $_SESSION['vizite'] ?></strong> ori.
        <em>(apasă F5 de câteva ori)</em></p>

    <!-- T19.2 -->
    <?php if ($_SESSION['vizite'] > 5): ?>
        <p style="color:green"><strong>Revii des pe aici!</strong></p>
    <?php endif; ?>

    <p>Prima vizită în această sesiune: <strong><?= $_SESSION['prima'] ?></strong></p>

    <p>Nume memorat în sesiune:
        <strong><?= htmlspecialchars($_SESSION['nume'] ?? '(încă nimic)') ?></strong></p>

    <form action="" method="post">
        Nume: <input type="text" name="nume"><button>Memorează în sesiune</button>
    </form>

    <h3>Conținutul complet al sesiunii</h3>
    <pre><?php print_r($_SESSION); ?></pre>

    <p>ID sesiune: <code><?= session_id() ?></code></p>
    <p><a href="19e.php">Mergi la altă pagină →</a> |
        <a href="?reset=1">Șterge sesiunea</a></p>
</body>

</html>
