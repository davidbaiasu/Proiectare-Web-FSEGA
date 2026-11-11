<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Pagina B</h2>
    <p>Nume primit: <strong><?= htmlspecialchars($_POST['nume'] ?? '(nimic)') ?></strong></p>
    <p><a href="19c.php">Mergi la pagina C →</a></p>
</body>

</html>
