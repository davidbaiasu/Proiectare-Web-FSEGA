<?php
// Problema 4 - Pasul 2: adresa
require __DIR__ . '/cerere_comun.php';
cerePasiAnteriori(2);

$erori = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = [
        'judet'      => $_POST['judet'] ?? '',
        'oras'       => trim($_POST['oras'] ?? ''),
        'strada'     => trim($_POST['strada'] ?? ''),
        'numar'      => trim($_POST['numar'] ?? ''),
        'cod_postal' => trim($_POST['cod_postal'] ?? ''),
    ];
    // ce s-a scris se pastreaza, chiar daca mergem inapoi
    $_SESSION['cerere']['pas2'] = $date;

    if (isset($_POST['inapoi'])) {
        // Cerinta 3: inapoi la pasul anterior, fara validare
        $_SESSION['pas_ok'][2] = false;
        redirect('pas1.php');
    }

    if (!array_key_exists($date['judet'], $JUDETE)) {
        $erori[] = 'Alege un județ din listă.';
    }
    if ($date['oras'] === '') {
        $erori[] = 'Orașul este obligatoriu.';
    }
    if ($date['strada'] === '') {
        $erori[] = 'Strada este obligatorie.';
    }
    if (!preg_match('/^\d+[A-Za-z]?$/', $date['numar'])) {
        $erori[] = 'Numărul trebuie să fie de forma 12 sau 12A.';
    }
    if (!preg_match('/^\d{6}$/', $date['cod_postal'])) {
        $erori[] = 'Codul poștal are exact 6 cifre.';
    }

    if (!$erori) {
        $_SESSION['pas_ok'][2] = true;
        redirect('pas3.php');
    }
    $_SESSION['pas_ok'][2] = false;
}

antet('Adresa', 2);
afiseazaErori($erori);
?>
<form method="post" action="pas2.php">
    <fieldset>
        <legend>Adresa de domiciliu</legend>
        <label for="judet">Județ:</label>
        <select id="judet" name="judet">
            <option value="">-- alege --</option>
            <?php foreach ($JUDETE as $cod => $nume): ?>
                <option value="<?= e($cod) ?>" <?= val(2, 'judet') === $cod ? 'selected' : '' ?>><?= e($nume) ?></option>
            <?php endforeach; ?>
        </select><br>

        <label for="oras">Oraș:</label>
        <input type="text" id="oras" name="oras" value="<?= e(val(2, 'oras')) ?>"><br>

        <label for="strada">Strada:</label>
        <input type="text" id="strada" name="strada" value="<?= e(val(2, 'strada')) ?>"><br>

        <label for="numar">Numărul:</label>
        <input type="text" id="numar" name="numar" value="<?= e(val(2, 'numar')) ?>"><br>

        <label for="cod_postal">Cod poștal:</label>
        <input type="text" id="cod_postal" name="cod_postal" maxlength="6" value="<?= e(val(2, 'cod_postal')) ?>">
    </fieldset>
    <button type="submit" name="inapoi" value="1">&larr; Înapoi</button>
    <button type="submit">Pasul următor &rarr;</button>
</form>
<?php subsol(); ?>
