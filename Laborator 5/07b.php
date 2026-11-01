<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Rezultat</title>
</head>

<body>
    <h1>Pagina B</h1>
    <p>Metoda cererii: <strong><?= $_SERVER['REQUEST_METHOD'] ?></strong></p>
    <p>URL-ul cerut: <code><?= htmlspecialchars($_SERVER['REQUEST_URI']) ?></code></p>
    <h2>$_GET</h2>
    <pre><?php print_r($_GET); ?></pre>
    <h2>$_POST</h2>
    <pre><?php print_r($_POST); ?></pre>
    <p><a href="07a.html">Inapoi</a></p>
    <?php print_r($_REQUEST) ?>
</body>

</html>