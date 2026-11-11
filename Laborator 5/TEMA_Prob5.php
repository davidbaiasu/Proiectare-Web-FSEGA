<?php
session_start();

// 1. Definirea catalogului
$PRODUSE = [
    'P01' => ['nume' => 'Caiet A4 matematică', 'pret' => 6.50, 'stoc' => 10],
    'P02' => ['nume' => 'Pix albastru', 'pret' => 2.00, 'stoc' => 25],
    'P03' => ['nume' => 'Creion HB', 'pret' => 1.50, 'stoc' => 50],
    'P04' => ['nume' => 'Radieră', 'pret' => 1.20, 'stoc' => 15],
    'P05' => ['nume' => 'Riglă 30 cm', 'pret' => 4.00, 'stoc' => 8],
    'P06' => ['nume' => 'Set markere', 'pret' => 18.90, 'stoc' => 5],
];

if (!isset($_SESSION['cos'])) {
    $_SESSION['cos'] = [];
}
if (!isset($_SESSION['mesaj'])) {
    $_SESSION['mesaj'] = '';
}

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function totalInCos() {
    return array_sum($_SESSION['cos']);
}

$pagina = $_GET['pagina'] ?? 'produse';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['adauga'])) {
        $cod = $_POST['cod'] ?? '';
        $cant = filter_var($_POST['cantitate'] ?? 0, FILTER_VALIDATE_INT);

        if (!isset($PRODUSE[$cod])) {
            $_SESSION['mesaj'] = "Produs inexistent.";
        } elseif ($cant === false || $cant < 1) {
            $_SESSION['mesaj'] = "Cantitatea trebuie să fie un număr întreg pozitiv.";
        } else {
            $in_cos = $_SESSION['cos'][$cod] ?? 0;
            
            // verificare stoc
            if ($in_cos + $cant > $PRODUSE[$cod]['stoc']) {
                $disponibil = $PRODUSE[$cod]['stoc'] - $in_cos;
                $_SESSION['mesaj'] = "Stoc insuficient pentru " . $PRODUSE[$cod]['nume'] . ". Mai poți adăuga maxim $disponibil bucăți.";
            } else {
                $_SESSION['cos'][$cod] = $in_cos + $cant;
                $_SESSION['mesaj'] = "Produsul a fost adăugat în coș!";
            }
        }
        header("Location: ?pagina=produse"); exit;
    }

    if (isset($_POST['actualizeaza'])) {
        $noi_cantitati = $_POST['cantitate'] ?? [];
        $eroare_gasita = false;

        foreach ($noi_cantitati as $cod => $val) {
            if (!isset($_SESSION['cos'][$cod])) continue;
            
            $n = filter_var($val, FILTER_VALIDATE_INT);

            if ($n === false || $n < 0) {
                $_SESSION['mesaj'] = "Cantitate invalidă la " . $PRODUSE[$cod]['nume'] . ".";
                $eroare_gasita = true;
            } elseif ($n === 0) {
                unset($_SESSION['cos'][$cod]); 
            } elseif ($n > $PRODUSE[$cod]['stoc']) {
                $_SESSION['mesaj'] = "Stoc insuficient la " . $PRODUSE[$cod]['nume'] . " (maxim " . $PRODUSE[$cod]['stoc'] . ").";
                $eroare_gasita = true;
            } else {
                $_SESSION['cos'][$cod] = $n;
            }
        }
        if (!$eroare_gasita) $_SESSION['mesaj'] = "Coșul a fost actualizat.";
        header("Location: ?pagina=cos"); exit;
    }

    if (isset($_POST['sterge'])) {
        $cod = $_POST['sterge'];
        unset($_SESSION['cos'][$cod]);
        $_SESSION['mesaj'] = "Produsul a fost șters din coș.";
        header("Location: ?pagina=cos"); exit;
    }

    if (isset($_POST['confirma_golire'])) {
        $_SESSION['cos'] = [];
        $_SESSION['mesaj'] = "Coșul a fost golit.";
        header("Location: ?pagina=cos"); exit;
    }
}

$mesaj = $_SESSION['mesaj'];
$_SESSION['mesaj'] = '';
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="utf-8"><title>Magazin Papetărie</title></head>
<body style="font-family: sans-serif; max-width: 800px; margin: 20px auto;">

    <div style="display:flex; justify-content:space-between; background:#eee; padding:10px; margin-bottom:20px;">
        <div>
            <a href="?pagina=produse" style="margin-right: 15px; text-decoration:none; font-weight:bold;">🛒 Catalog Produse</a>
            <a href="?pagina=cos" style="text-decoration:none; font-weight:bold;">Coșul Meu</a>
        </div>
        <div><strong>Coș: <?= totalInCos() ?> produse</strong></div>
    </div>

    <?php if ($mesaj): ?>
        <p style="color:red; border:1px solid red; padding:10px; background:#ffe6e6;"><?= e($mesaj) ?></p>
    <?php endif; ?>

    <!-- ========================================== -->
    <!-- PAGINA: PRODUSE -->
    <!-- ========================================== -->
    <?php if ($pagina === 'produse'): ?>
        <h1>Catalog Produse</h1>
        <table border="1" cellpadding="10" style="width:100%; border-collapse:collapse;">
            <tr style="background:#f4f4f4;">
                <th>Produs</th>
                <th>Preț</th>
                <th>Stoc disponibil</th>
                <th>Adaugă în coș</th>
            </tr>
            <?php foreach ($PRODUSE as $cod => $p): 
                $in_cos = $_SESSION['cos'][$cod] ?? 0;
                // Stocul ramas disponibil
                $stoc_disponibil = $p['stoc'] - $in_cos;
            ?>
                <tr>
                    <td><?= e($p['nume']) ?></td>
                    <td><?= number_format($p['pret'], 2) ?> lei</td>
                    
                    <!-- Aici afișăm stocul actualizat -->
                    <td style="color: <?= $stoc_disponibil == 0 ? 'red' : 'black' ?>;">
                        <strong><?= $stoc_disponibil ?></strong> buc 
                        <small>(Total: <?= $p['stoc'] ?>)</small>
                    </td>
                    
                    <td>
                        <?php if ($stoc_disponibil > 0): ?>
                            <form method="post" style="display:flex; gap:5px;">
                                <input type="hidden" name="cod" value="<?= e($cod) ?>">
                                <!-- Setăm valoarea maximă din input la stocul disponibil -->
                                <input type="number" name="cantitate" value="1" min="1" max="<?= $stoc_disponibil ?>" style="width:60px;">
                                <button type="submit" name="adauga" value="1">Adaugă</button>
                            </form>
                        <?php else: ?>
                            <span style="color:red; font-weight:bold;">Stoc epuizat</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    <!-- ========================================== -->
    <!-- PAGINA: COȘ -->
    <!-- ========================================== -->
    <?php elseif ($pagina === 'cos'): ?>
        <h1>Coșul Meu</h1>
        
        <?php if (empty($_SESSION['cos'])): ?>
            <p style="font-size: 18px; padding: 20px; background:#e3f6e3;">Coșul tău este gol. <a href="?pagina=produse">Mergi la cumpărături</a>.</p>
        
        <?php else: ?>
            <form method="post">
                <table border="1" cellpadding="10" style="width:100%; border-collapse:collapse;">
                    <tr style="background:#f4f4f4;">
                        <th>Produs</th>
                        <th>Preț unitar</th>
                        <th>Cantitate</th>
                        <th>Subtotal</th>
                        <th>Șterge</th>
                    </tr>
                    <?php 
                    $total_general = 0;
                    foreach ($_SESSION['cos'] as $cod => $cant): 
                        $p = $PRODUSE[$cod];
                        $subtotal = $p['pret'] * $cant;
                        $total_general += $subtotal;
                    ?>
                        <tr>
                            <td><?= e($p['nume']) ?></td>
                            <td><?= number_format($p['pret'], 2) ?> lei</td>
                            <td>
                                <input type="number" name="cantitate[<?= e($cod) ?>]" value="<?= $cant ?>" min="0" max="<?= $p['stoc'] ?>" style="width:60px;">
                            </td>
                            <td><?= number_format($subtotal, 2) ?> lei</td>
                            <td>
                                <button type="submit" name="sterge" value="<?= e($cod) ?>" style="color:red;">Șterge</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background:#f4f4f4;">
                        <th colspan="3" style="text-align:right;">Total general:</th>
                        <th colspan="2"><?= number_format($total_general, 2) ?> lei</th>
                    </tr>
                </table>
                <br>
                <button type="submit" name="actualizeaza" value="1">Actualizează cantitățile</button>
                <small>(Cantitatea 0 șterge produsul)</small>
            </form>

            <br><br>
            <a href="?pagina=goleste" style="padding:10px 15px; background:#f8d7da; color:#721c24; text-decoration:none; border:1px solid #f5c6cb; border-radius:5px;">Golește complet coșul</a>
        <?php endif; ?>

    <!-- ========================================== -->
    <!-- PAGINA: CONFIRMARE GOLIRE -->
    <!-- ========================================== -->
    <?php elseif ($pagina === 'goleste'): ?>
        <h1>Golire Coș</h1>
        <p style="font-size:18px;">Ești sigur că vrei să ștergi toate cele <strong><?= totalInCos() ?></strong> produse din coș?</p>
        
        <form method="post" style="margin-top:20px;">
            <button type="submit" name="confirma_golire" value="1" style="padding:10px 20px; background:red; color:white; border:none; border-radius:5px; cursor:pointer;">Da, golește</button>
            <a href="?pagina=cos" style="margin-left:15px; text-decoration:none; color:black; padding:10px;">Nu, anulează</a>
        </form>
    <?php endif; ?>

</body>
</html>