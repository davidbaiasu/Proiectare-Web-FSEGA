<?php
// Codul concursului nu poate fi modificat
$cod_concurs = "CONC2026";


$valori = [
    'nume_prenume'      => '',
    'data'              => '',
    'clasa'             => '',
    'judet'             => '',
    'email'             => '',
    'telefon'           => '',
    'sectiune'          => 'info',   // presetat
    'limbaje'           => [],
    'tricou'            => '',
    'insotitori'        => '0',
    'observatii'        => '',
    'gdpr'              => '',
];

    $judete = [
        'Alba','Arad','Argeș','Bacău','Bihor','Bistrița-Năsăud','Botoșani','Brăila','Brașov',
        'București','Buzău','Călărași','Caraș-Severin','Cluj','Constanța','Covasna','Dâmbovița',
        'Dolj','Galați','Giurgiu','Gorj','Harghita','Hunedoara','Ialomița','Iași','Ilfov',
        'Maramureș','Mehedinți','Mureș','Neamț','Olt','Prahova','Satu Mare','Sălaj','Sibiu',
        'Suceava','Teleorman','Timiș','Tulcea','Vaslui','Vâlcea','Vrancea'
    ];

$erori = [];
$trimis = false;
$foto_info = '—';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trimis = true;

    // Preluăm valorile
    foreach ($valori as $k => $v) {
        if ($k === 'limbaje') {
            $valori[$k] = $_POST['limbaje'] ?? [];
            if (!is_array($valori[$k])) $valori[$k] = [$valori[$k]];
        } elseif ($k === 'gdpr') {
            $valori[$k] = $_POST['gdpr'] ?? '';
        } else {
            $valori[$k] = trim($_POST[$k] ?? '');
        }
    }

    // Validări
    $regex_name = "/^[A-Z][a-z]+([ -][A-Z][a-z]+)*$/";
    if ($valori['nume_prenume'] === '' || !preg_match($regex_name, $valori['nume_prenume'])) {
        $erori[] = "Numele introdus nu este valid sau lipsește.";
    }

    $data_nasterii = DateTime::createFromFormat('!Y-m-d', $valori['data']);
    $azi = new DateTime('today');
    if (!$data_nasterii || $data_nasterii->format('Y-m-d') !== $valori['data']) {
        $erori[] = "Data nașterii nu este validă.";
    } elseif ($data_nasterii > $azi) {
        $erori[] = "Data nașterii nu poate fi în viitor.";
    }

    $clasa_int = (int)$valori['clasa'];
    if ($clasa_int < 9 || $clasa_int > 12) {
        $erori[] = "Clasa trebuie să fie între a IX-a și a XII-a.";
    }


    if (!in_array($valori['judet'], $judete, true)) {
        $erori[] = "Alege un județ din listă.";
    }

    $parola            = $_POST['parola'] ?? '';
    $confirmare_parola = $_POST['confirmare_parola'] ?? '';
    if ($parola === '' || $parola !== $confirmare_parola) {
        $erori[] = "Parolele introduse nu coincid sau lipsesc.";
    }

    if (!filter_var($valori['email'], FILTER_VALIDATE_EMAIL)) {
        $erori[] = "Email-ul este introdus greșit.";
    }

    if (!in_array($valori['sectiune'], ['info','mate','fizica'], true)) {
        $erori[] = "Secțiunea aleasă nu este validă.";
    }

    $limbaje_ok = ['cpp','python','java','php','js'];
    $valori['limbaje'] = array_values(array_intersect($valori['limbaje'], $limbaje_ok));

    if (!in_array($valori['tricou'], ['S','M','L','XL'], true)) {
        $erori[] = "Alege o mărime de tricou validă.";
    }

    $insotitori_int = filter_var($valori['insotitori'], FILTER_VALIDATE_INT);
    if ($insotitori_int === false || $insotitori_int < 0 || $insotitori_int > 3) {
        $erori[] = "Numărul de însoțitori trebuie să fie între 0 și 3.";
    }

    if ($valori['gdpr'] !== 'gdpr') {
        $erori[] = "Nu putem înregistra înscrierea fără acordul GDPR.";
    }

    // Fotografie
    if (!empty($_FILES['fotografie']) && $_FILES['fotografie']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['fotografie'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $erori[] = "Fotografia nu a putut fi încărcată (cod " . (int)$f['error'] . ").";
        } else {
            $foto_info = $f['name'] . ' (' . (int)$f['size'] . ' bytes, ' . htmlspecialchars($f['type']) . ')';
            // Opțional: move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . basename($f['name']));
        }
    }
}


function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Înscriere concurs</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; }
        fieldset { margin-bottom: 12px; }
        label { display: inline-block; min-width: 90px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        .err { color: #b00; }
    </style>
</head>

<body>
    <h1>Înscriere concurs</h1>

    <?php if ($trimis && !$erori): ?>
        <!-- ====== REZULTAT ====== -->
        <h2>Datele primite</h2>
        <table>
            <tr><th>Camp</th><th>Valoare</th></tr>
            <tr><td>Nume și prenume</td><td><?= e($valori['nume_prenume']) ?></td></tr>
            <tr><td>Data nașterii</td><td><?= e($valori['data']) ?></td></tr>
            <tr><td>Clasa</td><td><?= e($valori['clasa']) ?></td></tr>
            <tr><td>Județ</td><td><?= e($valori['judet']) ?></td></tr>
            <tr><td>Email</td><td><?= e($valori['email']) ?></td></tr>
            <tr><td>Parolă cont</td><td><?= e($parola) ?></td></tr>
            <tr><td>Confirmare parolă</td><td><?= e($confirmare_parola) ?></td></tr>
            <tr><td>Telefon</td><td><?= e($valori['telefon']) ?></td></tr>
            <tr><td>Secțiune</td><td><?= e($valori['sectiune']) ?></td></tr>
            <tr>
                <td>Limbaje cunoscute</td>
                <td><?= $valori['limbaje'] ? e(implode(', ', $valori['limbaje'])) : '(niciunul)' ?></td>
            </tr>
            <tr><td>Mărime tricou</td><td><?= e($valori['tricou']) ?></td></tr>
            <tr><td>Număr însoțitori</td><td><?= e($valori['insotitori']) ?></td></tr>
            <tr><td>Mențiuni speciale</td><td><?= nl2br(e($valori['observatii'])) ?></td></tr>
            <tr><td>Fotografie</td><td><?= e($foto_info) ?></td></tr>
            <tr><td>Acord GDPR</td><td><?= e($valori['gdpr']) ?></td></tr>
            <tr><td>Cod concurs</td><td><?= e($cod_concurs) ?></td></tr>
        </table>
        <p><a href="concurs.php">Înscriere nouă</a></p>

    <?php else: ?>
        <!-- ====== FORMULAR ====== -->
        <?php if ($erori): ?>
            <ul class="err">
                <?php foreach ($erori as $er): ?>
                    <li><?= e($er) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">

            <fieldset>
                <legend>Informații candidat</legend>

                <label for="nume_prenume">Nume și prenume:</label>
                <input type="text" id="nume_prenume" name="nume_prenume"
                       value="<?= e($valori['nume_prenume']) ?>" required><br>

                <label for="data">Data nașterii:</label>
                <input type="date" id="data" name="data"
                       value="<?= e($valori['data']) ?>" required><br>

                <span>Clasa:</span><br>
                <?php foreach ([9 => 'a IX-a', 10 => 'a X-a', 11 => 'a XI-a', 12 => 'a XII-a'] as $v => $txt): ?>
                    <input type="radio" id="clasa<?= $v ?>" name="clasa" value="<?= $v ?>"
                        <?= (string)$valori['clasa'] === (string)$v ? 'checked' : '' ?> required>
                    <label for="clasa<?= $v ?>"><?= $txt ?></label>
                <?php endforeach; ?><br>

                <label for="judet">Județ:</label>
                <select id="judet" name="judet" required>
                    <option value="">-- alege --</option>
                    <?php foreach ($judete as $j): ?>
                        <option value="<?= e($j) ?>" <?= $valori['judet'] === $j ? 'selected' : '' ?>>
                            <?= e($j) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </fieldset>

            <fieldset>
                <legend>Date de contact</legend>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email"
                       value="<?= e($valori['email']) ?>" required><br>

                <label for="parola">Parolă:</label>
                <input type="password" id="parola" name="parola" required><br>

                <label for="confirmare_parola">Confirmare:</label>
                <input type="password" id="confirmare_parola" name="confirmare_parola" required><br>

                <label for="telefon">Telefon:</label>
                <input type="text" id="telefon" name="telefon"
                       value="<?= e($valori['telefon']) ?>"><br>
            </fieldset>

            <fieldset>
                <legend>Informații înscriere</legend>

                <span>Secțiune:</span><br>
                <?php foreach (['info' => 'Informatică', 'mate' => 'Matematică', 'fizica' => 'Fizică'] as $v => $txt): ?>
                    <input type="radio" id="sec-<?= $v ?>" name="sectiune" value="<?= $v ?>"
                        <?= $valori['sectiune'] === $v ? 'checked' : '' ?>>
                    <label for="sec-<?= $v ?>"><?= $txt ?></label>
                <?php endforeach; ?><br>

                <span>Limbaje cunoscute:</span><br>
                <?php foreach (['cpp' => 'C++', 'python' => 'Python', 'java' => 'Java', 'php' => 'PHP', 'js' => 'JavaScript'] as $v => $txt): ?>
                    <input type="checkbox" id="lb-<?= $v ?>" name="limbaje[]" value="<?= $v ?>"
                        <?= in_array($v, $valori['limbaje'], true) ? 'checked' : '' ?>>
                    <label for="lb-<?= $v ?>"><?= $txt ?></label>
                <?php endforeach; ?><br>

                <span>Mărime tricou:</span><br>
                <?php foreach (['S','M','L','XL'] as $v): ?>
                    <input type="radio" id="tr-<?= $v ?>" name="tricou" value="<?= $v ?>"
                        <?= $valori['tricou'] === $v ? 'checked' : '' ?>>
                    <label for="tr-<?= $v ?>"><?= $v ?></label>
                <?php endforeach; ?><br>

                <label for="insotitori">Însoțitori:</label>
                <input type="range" id="insotitori" name="insotitori" min="0" max="3"
                    value="<?= e($valori['insotitori']) ?>"
                    oninput="document.getElementById('afisaj_insotitori').textContent = this.value;">
                <strong><span id="afisaj_insotitori"><?= e($valori['insotitori']) ?></span></strong><br>
            </fieldset>

            <fieldset>
                <legend>Alte informații</legend>

                <label for="observatii">Mențiuni:</label><br>
                <textarea id="observatii" name="observatii" rows="4" cols="60"><?= e($valori['observatii']) ?></textarea><br>

                <label for="fotografie">Fotografie:</label>
                <input type="file" id="fotografie" name="fotografie" accept="image/*"><br>

                <input type="checkbox" id="gdpr" name="gdpr" value="gdpr"
                    <?= $valori['gdpr'] === 'gdpr' ? 'checked' : '' ?> required>
                <label for="gdpr">Accept prelucrarea datelor (GDPR)</label>
            </fieldset>

            <fieldset>
                <legend>Trimitere</legend>
                <button type="submit">Trimite</button>
                <button type="reset">Resetează</button>
            </fieldset>
        </form>
    <?php endif; ?>
</body>

</html>