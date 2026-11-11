<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Altă pagină, aceeași sesiune</h2>
    <p>Nume: <strong><?= htmlspecialchars($_SESSION['nume'] ?? '(nimic)') ?></strong></p>
    <p>Vizite: <?= $_SESSION['vizite'] ?? 0 ?></p>
    <p>Prima vizită: <?= $_SESSION['prima'] ?? '—' ?></p>
    <p>ID sesiune: <code><?= session_id() ?></code> — <em>identic cu cel de pe pagina anterioară</em></p>
    <p><a href="19d.php">← înapoi</a></p>
</body>

</html>
