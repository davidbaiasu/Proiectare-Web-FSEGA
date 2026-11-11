<?php
// Problema 5 - Cosul de cumparaturi
require __DIR__ . '/magazin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Stergerea unei linii (buton POST, nu link GET - un link ar putea fi "apasat" de un robot)
    if (isset($_POST['sterge'])) {
        $cod = $_POST['sterge'];
        if (isset($_SESSION['cos'][$cod])) {
            unset($_SESSION['cos'][$cod]);
            flash('ok', '„' . $PRODUSE[$cod]['denumire'] . '” a fost scos din coș.');
        }
        redirect('cos.php');
    }

    // Cerinta 6: modificarea cantitatilor direct in tabel
    if (isset($_POST['actualizeaza'])) {
        $cantitati = $_POST['cant'] ?? [];
        $erori_inainte = count($_SESSION['flash'] ?? []);
        foreach ($cantitati as $cod => $val) {
            if (!isset($_SESSION['cos'][$cod]) || !isset($PRODUSE[$cod])) {
                continue;
            }
            $n = filter_var($val, FILTER_VALIDATE_INT);
            if ($n === false || $n < 0) {
                flash('eroare', 'Cantitate invalidă pentru „' . $PRODUSE[$cod]['denumire'] . '”. Linia nu a fost modificată.');
            } elseif ($n === 0) {
                unset($_SESSION['cos'][$cod]);   // 0 = stergere
            } elseif ($n > $PRODUSE[$cod]['stoc']) {
                flash('eroare', 'Stoc insuficient pentru „' . $PRODUSE[$cod]['denumire'] . '” (maxim '
                    . $PRODUSE[$cod]['stoc'] . '). Linia nu a fost modificată.');
            } else {
                $_SESSION['cos'][$cod] = $n;
            }
        }
        if (count($_SESSION['flash'] ?? []) === $erori_inainte) {
            flash('ok', 'Coșul a fost actualizat.');
        }
        redirect('cos.php');
    }
}

antet('Coșul meu');

// Cerinta 10: cos gol => mesaj prietenos
if (empty($_SESSION['cos'])):
?>
    <p>Coșul tău este gol deocamdată. <a href="produse.php">Aruncă o privire prin produse</a> — sigur găsești ceva util!</p>
<?php
else:
    $total = 0;
?>
    <form method="post" action="cos.php">
        <table>
            <tr>
                <th>Denumire</th>
                <th class="num">Preț unitar</th>
                <th class="num">Cantitate</th>
                <th class="num">Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($_SESSION['cos'] as $cod => $cant):
                $p = $PRODUSE[$cod];
                $subtotal = $p['pret'] * $cant;
                $total += $subtotal;
            ?>
                <tr>
                    <td><?= e($p['denumire']) ?></td>
                    <td class="num"><?= lei($p['pret']) ?></td>
                    <td class="num">
                        <input type="number" name="cant[<?= e($cod) ?>]" value="<?= $cant ?>" min="0" max="<?= $p['stoc'] ?>">
                    </td>
                    <td class="num"><?= lei($subtotal) ?></td>
                    <td><button type="submit" name="sterge" value="<?= e($cod) ?>">Șterge</button></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="3">Total general</th>
                <th class="num"><?= lei($total) ?></th>
                <th></th>
            </tr>
        </table>
        <p>
            <button type="submit" name="actualizeaza" value="1">Actualizează cantitățile</button>
            <small>(cantitatea 0 scoate produsul din coș)</small>
        </p>
    </form>

    <!-- Cerinta 8: golire completa, cu confirmare -->
    <form method="get" action="goleste.php">
        <button type="submit">Golește coșul</button>
    </form>
<?php endif; ?>
<?php subsol(); ?>
