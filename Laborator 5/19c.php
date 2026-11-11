<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Pagina C</h2>
    <p>Nume: <strong><?= htmlspecialchars($_POST['nume'] ?? '(nimic — s-a pierdut!)') ?></strong></p>
    <pre><?php print_r($_POST); ?></pre>
</body>

</html>
