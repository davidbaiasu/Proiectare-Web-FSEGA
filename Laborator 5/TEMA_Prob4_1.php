<?php
session_start();

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

$pas = $_GET['pas'] ?? 1;

if ($pas === 'success') {
    echo "<h1>Succes!</h1><p>Cererea a fost trimisă. Sesiunea a fost golită complet.</p>";
    echo "<p><a href='TEMA_Prob4_1.php?pas=1'>Începe o cerere nouă</a></p>";
    exit;
}

if ($pas == 2 && !isset($_SESSION['pas1'])) {
    $_SESSION['mesaj'] = "Trebuie să completezi pasul 1 mai întâi.";
    header("Location: ?pas=1"); exit;
}
if ($pas == 3 && !isset($_SESSION['pas2'])) {
    $_SESSION['mesaj'] = "Trebuie să completezi pasul 2 mai întâi.";
    header("Location: ?pas=1"); exit;
}
if ($pas == 'final' && !isset($_SESSION['pas3'])) {
    $_SESSION['mesaj'] = "Trebuie să completezi pasul 3 mai întâi.";
    header("Location: ?pas=1"); exit;
}

$erori = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($pas == 1) {
        $nume = trim($_POST['nume'] ?? '');
        $prenume = trim($_POST['prenume'] ?? '');
        $cnp = trim($_POST['cnp'] ?? '');
        $data = trim($_POST['data_nasterii'] ?? '');

        if (empty($nume)) $erori[] = "Numele este obligatoriu.";
        if (empty($prenume)) $erori[] = "Prenumele este obligatoriu.";
        if (strlen($cnp) !== 13) $erori[] = "CNP-ul trebuie să aibă exact 13 caractere.";
        
        if (empty($data)) {
            $erori[] = "Data nașterii este obligatorie.";
        } else {
            $data_obj = DateTime::createFromFormat('Y-m-d', $data);
            $azi = new DateTime('today');
            
            if (!$data_obj) {
                $erori[] = "Formatul datei este invalid.";
            } elseif ($data_obj > $azi) {
                $erori[] = "Data nașterii nu poate fi în viitor!";
            }
        }

        if (empty($erori)) {
            $_SESSION['pas1'] = $_POST;
            header("Location: ?pas=2"); exit;
        }
    }
    
    if ($pas == 2) {
        if (isset($_POST['inapoi'])) {
            header("Location: ?pas=1"); exit;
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
            header("Location: ?pas=3"); exit;
        }
    }

    if ($pas == 3) {
        if (isset($_POST['inapoi'])) {
            header("Location: ?pas=2"); exit;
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
            header("Location: ?pas=final"); exit;
        }
    }

    if ($pas == 'final' && isset($_POST['confirma'])) {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        session_destroy();
        
        header("Location: ?pas=success"); exit;
    }
}

function progres($p) {
    if ($p === 'final') $p = 4;
    $procent = ($p / 4) * 100;
    echo "<p><strong>Pasul $p din 4</strong></p>";
    echo "<div style='background:#ddd; width:100%; height:20px; border-radius:10px; margin-bottom:20px;'>";
    echo "<div style='background:#2a7ae2; width:{$procent}%; height:20px; border-radius:10px;'></div></div>";
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="utf-8"><title>Cerere Act</title></head>
<body style="font-family: sans-serif; max-width: 600px; margin: 20px auto;">

    <?php if (isset($_SESSION['mesaj'])): ?>
        <div style="color:red; border:1px solid red; padding:10px; margin-bottom:15px; background:#ffe6e6;">
            <?= e($_SESSION['mesaj']); unset($_SESSION['mesaj']); ?>
        </div>
    <?php endif; ?>

    <?php if ($erori): ?>
        <div style="color:red; margin-bottom:15px;">
            <?php foreach ($erori as $e) echo "<p>• " . e($e) . "</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($pas == 1): ?>
        <?php progres(1); ?>
        <h2>Pasul 1: Date personale</h2>
        <form method="post">
            Nume: <input type="text" name="nume" value="<?= e($_SESSION['pas1']['nume'] ?? '') ?>"><br><br>
            Prenume: <input type="text" name="prenume" value="<?= e($_SESSION['pas1']['prenume'] ?? '') ?>"><br><br>
            CNP: <input type="text" name="cnp" maxlength="13" value="<?= e($_SESSION['pas1']['cnp'] ?? '') ?>"><br><br>
            Data nașterii: <input type="date" name="data_nasterii" value="<?= e($_SESSION['pas1']['data_nasterii'] ?? '') ?>"><br><br>
            <button type="submit">Pasul următor &rarr;</button>
        </form>

    <?php elseif ($pas == 2): ?>
        <?php progres(2); ?>
        <h2>Pasul 2: Adresa</h2>
        <form method="post">
            Județ: <input type="text" name="judet" value="<?= e($_SESSION['pas2']['judet'] ?? '') ?>"><br><br>
            Oraș: <input type="text" name="oras" value="<?= e($_SESSION['pas2']['oras'] ?? '') ?>"><br><br>
            Stradă: <input type="text" name="strada" value="<?= e($_SESSION['pas2']['strada'] ?? '') ?>"><br><br>
            Număr: <input type="text" name="numar" value="<?= e($_SESSION['pas2']['numar'] ?? '') ?>"><br><br>
            Cod poștal: <input type="text" name="cod_postal" value="<?= e($_SESSION['pas2']['cod_postal'] ?? '') ?>"><br><br>
            
            <button type="submit" name="inapoi" value="1">&larr; Înapoi</button>
            <button type="submit">Pasul următor &rarr;</button>
        </form>

    <?php elseif ($pas == 3): ?>
        <?php progres(3); ?>
        <h2>Pasul 3: Detalii act</h2>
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

    <?php elseif ($pas == 'final'): ?>
        <?php progres('final'); ?>
        <h2>Rezumatul cererii</h2>
        
        <?php 
        $p1 = $_SESSION['pas1'] ?? [];
        $p2 = $_SESSION['pas2'] ?? [];
        $p3 = $_SESSION['pas3'] ?? [];
        ?>

        <h3>Pasul 1: Date personale</h3>
        <ul>
            <li>Nume complet: <?= e($p1['nume'] ?? '') ?> <?= e($p1['prenume'] ?? '') ?></li>
            <li>CNP: <?= e($p1['cnp'] ?? '') ?></li>
            <li>Data nașterii: <?= e($p1['data_nasterii'] ?? '') ?></li>
        </ul>

        <h3>Pasul 2: Adresa</h3>
        <ul>
            <li>Județ: <?= e($p2['judet'] ?? '') ?></li>
            <li>Oraș: <?= e($p2['oras'] ?? '') ?></li>
            <li>Stradă: <?= e($p2['strada'] ?? '') ?>, Nr. <?= e($p2['numar'] ?? '') ?></li>
            <li>Cod poștal: <?= e($p2['cod_postal'] ?? '') ?></li>
        </ul>

        <h3>Pasul 3: Detalii act</h3>
        <ul>
            <li>Tip act: <?= e($p3['tip_act'] ?? '') ?></li>
            <li>Motiv: <?= nl2br(e($p3['motiv'] ?? '')) ?></li>
            <li>Ridicare: <?= e($p3['ridicare'] ?? '') ?></li>
            <li>GDPR: Acceptat</li>
        </ul>

        <hr>
        <form method="post">
            <button type="submit" name="confirma" value="1" style="padding:10px 20px; font-size:16px;">Confirmă și trimite cererea</button>
        </form>
        <br>
        <a href="?pas=3">&larr; Modifică datele</a>
    <?php endif; ?>

</body>
</html>