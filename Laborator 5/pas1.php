<?php
// Problema 4 - Pasul 1: date personale
require __DIR__ . '/cerere_comun.php';

$erori = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = [
        'nume'          => trim($_POST['nume'] ?? ''),
        'prenume'       => trim($_POST['prenume'] ?? ''),
        'cnp'           => trim($_POST['cnp'] ?? ''),
        'data_nasterii' => trim($_POST['data_nasterii'] ?? ''),
    ];

    if ($date['nume'] === '') {
        $erori[] = 'Numele este obligatoriu.';
    }
    if ($date['prenume'] === '') {
        $erori[] = 'Prenumele este obligatoriu.';
    }
    if (!cnpValid($date['cnp'])) {
        $erori[] = 'CNP-ul trebuie să aibă 13 cifre și o cifră de control corectă.';
    }

    $d = DateTime::createFromFormat('!Y-m-d', $date['data_nasterii']);
    if (!$d || $d->format('Y-m-d') !== $date['data_nasterii']) {
        $erori[] = 'Data nașterii nu este validă.';
    } elseif ($d > new DateTime('today')) {
        $erori[] = 'Data nașterii nu poate fi în viitor.';
    }

    // datele raman in sesiune oricum, pentru repopulare
    $_SESSION['cerere']['pas1'] = $date;

    if (!$erori) {
        // Cerinta 2: salvare imediat dupa validare
        $_SESSION['pas_ok'][1] = true;
        redirect('pas2.php');   // POST-Redirect-GET
    }
    $_SESSION['pas_ok'][1] = false;
}

antet('Date personale', 1);
afiseazaErori($erori);
?>
<form method="post" action="pas1.php">
    <fieldset>
        <legend>Date personale</legend>
        <label for="nume">Nume:</label>
        <input type="text" id="nume" name="nume" value="<?= e(val(1, 'nume')) ?>"><br>

        <label for="prenume">Prenume:</label>
        <input type="text" id="prenume" name="prenume" value="<?= e(val(1, 'prenume')) ?>"><br>

        <label for="cnp">CNP:</label>
        <input type="text" id="cnp" name="cnp" maxlength="13" value="<?= e(val(1, 'cnp')) ?>"><br>

        <label for="data_nasterii">Data nașterii:</label>
        <input type="date" id="data_nasterii" name="data_nasterii" value="<?= e(val(1, 'data_nasterii')) ?>">
    </fieldset>
    <button type="submit">Pasul următor &rarr;</button>
</form>
<?php subsol(); ?>
