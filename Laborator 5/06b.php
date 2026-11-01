<!DOCTYPE html>
<html lang="ro"><head><meta charset="utf-8"><title>B - primesc</title></head>
<body>
<h1>Pagina B</h1>
<?php
    $nume = $_POST['nume'] ?? '';
    $prenume = $_POST['prenume'] ?? '';
    if ($nume === '') {
    echo '<p>Nu ai completat numele.</p>';
    } else {
    echo '<p>Buna, ' . htmlspecialchars($nume).' '.
    htmlspecialchars($prenume) . '!</p>';
    }
    var_dump($_POST['varsta']);
?>
<h2>Ce a primit efectiv pagina B:</h2>
<pre><?php print_r($_POST); ?></pre>
<p><a href="06a.html"> Inapoi</a></p>
</body></html>