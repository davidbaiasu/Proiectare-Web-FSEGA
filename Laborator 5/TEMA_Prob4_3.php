<?php 
require 'comun.php'; 
verificaPasi(3); 

$erori = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['inapoi'])) {
        redirect('pas2.php');
    }

    $tip_act = $_POST['tip_act'] ?? '';
    $motiv = trim($_POST['motiv'] ?? '');
    $ridicare = $_POST['ridicare'] ?? '';
    $gdpr = $_POST['gdpr'] ?? '';

    if (empty($tip_act)) $erori[] = "Alegeți tipul actului.";
    if (mb_strlen($motiv) < 10) $erori[] = "Motivul trebuie să aibă minim 10 caractere.";
    if (empty($ridicare)) $erori[] = "Alegeți modul de ridicare.";
    if (empty($gdpr)) $erori[] = "Trebuie să acceptați acordul GDPR.";

    if (empty($erori)) {
        $_SESSION['pas3'] = $_POST;
        redirect('final.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="utf-8"><title>Pasul 3</title></head>
<body>
    <?php progres(3); afiseazaMesaj(); ?>
    
    <?php if ($erori): ?>
        <div style="color:red; margin-bottom:15px;">
            <?php foreach ($erori as $e) echo "<p>• " . e($e) . "</p>"; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <p>Tip act:</p>
        <input type="radio" name="tip_act" value="ci" <?= (($_SESSION['pas3']['tip_act'] ?? '') === 'ci') ? 'checked' : '' ?>> Carte de identitate<br>
        <input type="radio" name="tip_act" value="certificat" <?= (($_SESSION['pas3']['tip_act'] ?? '') === 'certificat') ? 'checked' : '' ?>> Certificat de naștere<br>
        <input type="radio" name="tip_act" value="adeverinta" <?= (($_SESSION['pas3']['tip_act'] ?? '') === 'adeverinta') ? 'checked' : '' ?>> Adeverință<br><br>

        <p>Motivul cererii:</p>
        <textarea name="motiv" rows="4" cols="40"><?= e($_SESSION['pas3']['motiv'] ?? '') ?></textarea><br><br>

        <p>Mod de ridicare:</p>
        <input type="radio" name="ridicare" value="sediu" <?= (($_SESSION['pas3']['ridicare'] ?? '') === 'sediu') ? 'checked' : '' ?>> La sediu<br>
        <input type="radio" name="ridicare" value="posta" <?= (($_SESSION['pas3']['ridicare'] ?? '') === 'posta') ? 'checked' : '' ?>> Prin poștă<br><br>

        <input type="checkbox" name="gdpr" value="1" <?= (isset($_SESSION['pas3']['gdpr'])) ? 'checked' : '' ?>> Accept prelucrarea datelor (GDPR)<br><br>
        
        <button type="submit" name="inapoi" value="1">&larr; Înapoi</button>
        <button type="submit">Vezi rezumatul &rarr;</button>
    </form>
</body>
</html>