<?php
// Problema 20 + T20.1 (cumulare dupa denumire), T20.2 (TVA 19%), T20.3 (modificare cantitati),
// T20.4 (stergere prin butoane POST), T20.5 (mesaj flash dupa redirect)
session_start();

if (!isset($_SESSION['cos'])) $_SESSION['cos'] = [];

const TVA = 0.19;
$mesaj = '';

function inapoi(string $flash = ''): void
{
    if ($flash !== '') {
        $_SESSION['flash'] = $flash;   // T20.5
    }
    header('Location: 20_cos.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actiune = $_POST['actiune'] ?? '';

    switch ($actiune) {
        /* ---- ADAUGA ---- */
        case 'adauga':
            $den  = trim($_POST['denumire'] ?? '');
            $pret = trim($_POST['pret'] ?? '');
            $cant = trim($_POST['cantitate'] ?? '');

            if ($den === '')                                   $mesaj = 'Denumirea lipsește.';
            elseif (!is_numeric($pret) || (float)$pret <= 0)   $mesaj = 'Preț invalid.';
            elseif (!ctype_digit($cant) || (int)$cant < 1)     $mesaj = 'Cantitate invalidă.';
            else {
                // T20.1: daca exista deja un produs cu aceeasi denumire, crestem cantitatea
                foreach ($_SESSION['cos'] as $i => $p) {
                    if (mb_strtolower($p['denumire']) === mb_strtolower($den)) {
                        $_SESSION['cos'][$i]['cantitate'] += (int)$cant;
                        inapoi('Cantitate actualizată pentru „' . $p['denumire'] . '”.');
                    }
                }
                $_SESSION['cos'][] = [
                    'denumire'  => $den,
                    'pret'      => (float)$pret,
                    'cantitate' => (int)$cant,
                ];
                inapoi('Produs adăugat.');   // POST-Redirect-GET
            }
            break;

        /* ---- STERGE UN ELEMENT (T20.4: prin POST) ---- */
        case 'sterge':
            $i = (int)($_POST['index'] ?? -1);
            if (isset($_SESSION['cos'][$i])) {
                unset($_SESSION['cos'][$i]);
                $_SESSION['cos'] = array_values($_SESSION['cos']);
            }
            inapoi('Produs șters.');

        /* ---- STERGE ULTIMUL ---- */
        case 'pop':
            array_pop($_SESSION['cos']);
            inapoi('Ultimul produs a fost șters.');

        /* ---- GOLESTE TOT ---- */
        case 'goleste':
            $_SESSION['cos'] = [];
            inapoi('Coșul a fost golit.');

        /* ---- T20.3: ACTUALIZEAZA CANTITATILE ---- */
        case 'actualizeaza':
            foreach ($_POST['cant'] ?? [] as $i => $c) {
                $i = (int)$i;
                if (!isset($_SESSION['cos'][$i])) continue;
                $c = trim((string)$c);
                if (!ctype_digit($c)) continue;          // valoare invalida: ignorata
                if ((int)$c === 0) {
                    unset($_SESSION['cos'][$i]);           // 0 = scoate produsul
                } else {
                    $_SESSION['cos'][$i]['cantitate'] = (int)$c;
                }
            }
            $_SESSION['cos'] = array_values($_SESSION['cos']);
            inapoi('Coșul a fost actualizat.');
    }
}

// T20.5: mesajul flash se afiseaza o singura data
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$cos = $_SESSION['cos'];
$total = 0;
foreach ($cos as $p) $total += $p['pret'] * $p['cantitate'];
$valoareTva = $total * TVA;
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Coș</title>
    <style>
        body { font-family: system-ui, Arial; max-width: 820px; margin: 2rem }
        th, td { border: 1px solid #ccc; padding: .35rem .6rem }
        table { border-collapse: collapse }
        .err { color: #b00 } .ok { color: green }
        td form { margin: 0 }
        input[type=number] { width: 70px }
    </style>
</head>

<body>
    <h1>Coș de cumpărături (în sesiune, fără bază de date)</h1>

    <?php if ($flash): ?><p class="ok"><?= htmlspecialchars($flash) ?></p><?php endif; ?>
    <?php if ($mesaj): ?><p class="err"><?= htmlspecialchars($mesaj) ?></p><?php endif; ?>

    <form action="" method="post">
        <input type="hidden" name="actiune" value="adauga">
        Produs: <input type="text" name="denumire">
        Preț: <input type="number" step="0.01" name="pret">
        Cant.: <input type="number" name="cantitate" value="1">
        <button>Adaugă</button>
    </form>

    <h2>Produse în coș: <?= count($cos) ?></h2>

    <?php if ($cos): ?>
        <!-- un singur formular pentru actualizare; butoanele de stergere trimit actiune=sterge + index -->
        <form action="" method="post" id="formCos">
            <table>
                <tr><th>#</th><th>Produs</th><th>Preț</th><th>Cant.</th><th>Subtotal</th><th>TVA 19%</th><th></th></tr>
                <?php foreach ($cos as $i => $p):
                    $sub = $p['pret'] * $p['cantitate']; ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($p['denumire']) ?></td>
                        <td><?= number_format($p['pret'], 2) ?> lei</td>
                        <td><input type="number" name="cant[<?= $i ?>]" value="<?= $p['cantitate'] ?>" min="0"></td>
                        <td><?= number_format($sub, 2) ?> lei</td>
                        <td><?= number_format($sub * TVA, 2) ?> lei</td>
                        <td>
                            <button type="submit" form="sterge<?= $i ?>">×</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr><th colspan="4">Total fără TVA</th><th colspan="3"><?= number_format($total, 2) ?> lei</th></tr>
                <tr><th colspan="4">TVA (19%)</th><th colspan="3"><?= number_format($valoareTva, 2) ?> lei</th></tr>
                <tr><th colspan="4">TOTAL cu TVA</th><th colspan="3"><?= number_format($total + $valoareTva, 2) ?> lei</th></tr>
            </table>
            <p><button name="actiune" value="actualizeaza">Actualizează coșul</button></p>
        </form>

        <!-- formulare separate (POST) pentru stergerea fiecarei linii; butoanele de mai sus le trimit prin atributul form -->
        <?php foreach ($cos as $i => $p): ?>
            <form action="" method="post" id="sterge<?= $i ?>">
                <input type="hidden" name="actiune" value="sterge">
                <input type="hidden" name="index" value="<?= $i ?>">
            </form>
        <?php endforeach; ?>

        <form action="" method="post" style="display:inline">
            <button name="actiune" value="pop">Șterge ultimul</button>
            <button name="actiune" value="goleste">Golește coșul</button>
        </form>
    <?php else: ?>
        <p><em>Coșul e gol.</em></p>
    <?php endif; ?>

    <h3>Cum arată sesiunea</h3>
    <pre><?php print_r($_SESSION); ?></pre>
</body>

</html>
