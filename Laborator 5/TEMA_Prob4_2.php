<?php 
require 'comun.php'; 
verificaPasi(2); 

$erori = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['inapoi'])) {
        redirect('pas1.php');
    }

    $judet = trim($_POST['judet'] ?? '');
    $oras = trim($_POST['oras'] ?? '');
    $strada = trim($_POST['strada'] ?? '');
    $numar = trim($_POST['numar'] ?? '');
    $cp = trim($_POST['cod_postal'] ?? '');

    if (empty($judet)) $erori[] = "Județul este obligatoriu.";
    if (empty($oras)) $erori[] = "Orașul este obligatoriu.";
    if (empty($strada)) $erori[] = "Strada este obligatorie.";
    if (empty($numar)) $erori[] = "Numărul este obligatoriu.";
    if (empty($cp)) $erori[] = "Codul poștal este obligatoriu.";

    if (empty($erori)) {
        $_SESSION['pas2'] = $_POST;
        redirect('pas3.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="utf-8"><title>Pasul 2</title></head>
<body>
    <?php progres(2); afiseazaMesaj(); ?>
    
    <?php if ($erori): ?>
        <div style="color:red; margin-bottom:15px;">
            <?php foreach ($erori as $e) echo "<p>• " . e($e) . "</p>"; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        Județ: <input type="text" name="judet" value="<?= e($_SESSION['pas2']['judet'] ?? '') ?>"><br><br>
        Oraș: <input type="text" name="oras" value="<?= e($_SESSION['pas2']['oras'] ?? '') ?>"><br><br>
        Stradă: <input type="text" name="strada" value="<?= e($_SESSION['pas2']['strada'] ?? '') ?>"><br><br>
        Număr: <input type="text" name="numar" value="<?= e($_SESSION['pas2']['numar'] ?? '') ?>"><br><br>
        Cod poștal: <input type="text" name="cod_postal" value="<?= e($_SESSION['pas2']['cod_postal'] ?? '') ?>"><br><br>
        
        <button type="submit" name="inapoi" value="1">&larr; Înapoi</button>
        <button type="submit">Pasul următor &rarr;</button>
    </form>
</body>
</html>