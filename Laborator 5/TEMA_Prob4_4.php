<?php 
require 'comun.php'; 

// Dacă sesiunea a fost distrusă cu succes, afișăm mesajul
if (isset($_GET['success'])) {
    echo "<h1>Succes!</h1><p>Cererea a fost trimisă. Sesiunea a fost golită complet.</p>";
    echo "<p><a href='pas1.php'>Începe o cerere nouă</a></p>";
    exit;
}

verificaPasi(4); 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirma'])) {
    // 6. Golim sesiunea complet
    $_SESSION = [];
    
    // Ștergem cookie-ul de sesiune
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    
    redirect('final.php?success=1');
}

$p1 = $_SESSION['pas1'];
$p2 = $_SESSION['pas2'];
$p3 = $_SESSION['pas3'];
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="utf-8"><title>Rezumat Final</title></head>
<body>
    <h1>Rezumatul cererii</h1>
    
    <h3>Pasul 1: Date personale <a href="pas1.php">(modifică)</a></h3>
    <ul>
        <li>Nume complet: <?= e($p1['nume']) ?> <?= e($p1['prenume']) ?></li>
        <li>CNP: <?= e($p1['cnp']) ?></li>
        <li>Data nașterii: <?= e($p1['data_nasterii']) ?></li>
    </ul>

    <h3>Pasul 2: Adresa <a href="pas2.php">(modifică)</a></h3>
    <ul>
        <li>Județ: <?= e($p2['judet']) ?></li>
        <li>Oraș: <?= e($p2['oras']) ?></li>
        <li>Stradă: <?= e($p2['strada']) ?>, Nr. <?= e($p2['numar']) ?></li>
        <li>Cod poștal: <?= e($p2['cod_postal']) ?></li>
    </ul>

    <h3>Pasul 3: Detalii act <a href="pas3.php">(modifică)</a></h3>
    <ul>
        <li>Tip act: <?= e($p3['tip_act']) ?></li>
        <li>Motiv: <?= nl2br(e($p3['motiv'])) ?></li>
        <li>Ridicare: <?= e($p3['ridicare']) ?></li>
        <li>GDPR: Acceptat</li>
    </ul>

    <hr>
    <form method="post">
        <button type="submit" name="confirma" value="1" style="padding:10px 20px; font-size:16px;">Confirmă și trimite cererea</button>
    </form>
</body>
</html>