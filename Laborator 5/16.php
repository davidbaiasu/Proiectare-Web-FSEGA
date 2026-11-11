<?php
// Problema 16 - sticky form + T16.1 (textarea), T16.2 (radio gen), T16.3 (campuri cu erori in rosu)
$LIMBAJE = ['PHP', 'SQL', 'JS', 'Python'];
$ORASE   = ['Cluj-Napoca', 'Bucuresti', 'Iasi', 'Timisoara'];
$GENURI  = ['M' => 'Masculin', 'F' => 'Feminin', 'N' => 'Nu declar'];

$trimis = ($_SERVER['REQUEST_METHOD'] === 'POST');
$erori = [];   // T16.3: tablou ASOCIATIV camp => mesaj

$nume       = trim($_POST['nume'] ?? '');
$email      = trim($_POST['email'] ?? '');
$varsta     = trim($_POST['varsta'] ?? '');
$oras       = $_POST['oras'] ?? '';
$gen        = $_POST['gen'] ?? '';
$observatii = trim($_POST['observatii'] ?? '');
$limbaje    = $_POST['limbaje'] ?? [];
if (!is_array($limbaje)) $limbaje = [$limbaje];

if ($trimis) {
    if (mb_strlen($nume) < 3)                       $erori['nume'] = 'Numele: minim 3 caractere.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erori['email'] = 'Email invalid.';
    if (!is_numeric($varsta) || (int)$varsta < 16 || (int)$varsta > 100)
                                                    $erori['varsta'] = 'Vârsta: număr între 16 și 100.';
    if (!in_array($oras, $ORASE, true))             $erori['oras'] = 'Alege un oraș.';
    if (!array_key_exists($gen, $GENURI))           $erori['gen'] = 'Alege genul.';
    if (count($limbaje) === 0)                      $erori['limbaje'] = 'Bifează cel puțin un limbaj.';
    if (mb_strlen($observatii) > 300)               $erori['observatii'] = 'Observații: maxim 300 caractere.';
}

// clasa CSS pentru un camp: "eroare" daca are eroare
function cls(array $erori, string $camp): string
{
    return isset($erori[$camp]) ? 'class="eroare"' : '';
}
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Formular + procesare, un singur fișier</title>
    <style>
        body { font-family: system-ui, Arial; max-width: 640px; margin: 2rem }
        .err { color: #b00 }
        input.eroare, select.eroare, textarea.eroare { border: 2px solid #d00; background: #fff0f0; }
        fieldset.eroare { border: 2px solid #d00; }
    </style>
</head>

<body>

    <?php if ($trimis && !$erori): ?>

        <h1 style="color:green">Înscriere reușită</h1>
        <p>Mulțumim, <?= htmlspecialchars($nume) ?> (<?= htmlspecialchars($GENURI[$gen]) ?>).
            Limbaje: <?= htmlspecialchars(implode(', ', $limbaje)) ?>.</p>
        <?php if ($observatii !== ''): ?>
            <p>Observații:<br><?= nl2br(htmlspecialchars($observatii)) ?></p>
        <?php endif; ?>
        <p><a href="16.php">Înscrie altă persoană</a></p>

    <?php else: ?>

        <h1>Formular de înscriere</h1>

        <?php if ($erori): ?>
            <ul class="err">
                <?php foreach ($erori as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
            </ul>
        <?php endif; ?>

        <form action="" method="post">
            Nume: <input type="text" name="nume" <?= cls($erori, 'nume') ?>
                value="<?= htmlspecialchars($nume) ?>"><br><br>

            Email: <input type="email" name="email" <?= cls($erori, 'email') ?>
                value="<?= htmlspecialchars($email) ?>"><br><br>

            Vârsta: <input type="number" name="varsta" <?= cls($erori, 'varsta') ?>
                value="<?= htmlspecialchars($varsta) ?>"><br><br>

            <!-- T16.2: radio repopulat -->
            <fieldset <?= cls($erori, 'gen') ?>>
                <legend>Gen</legend>
                <?php foreach ($GENURI as $cod => $text): ?>
                    <label><input type="radio" name="gen" value="<?= $cod ?>" <?= $gen === $cod ? 'checked' : '' ?>>
                        <?= htmlspecialchars($text) ?></label>
                <?php endforeach; ?>
            </fieldset><br>

            Oraș:
            <select name="oras" <?= cls($erori, 'oras') ?>>
                <option value="">— alege —</option>
                <?php foreach ($ORASE as $o): ?>
                    <option value="<?= htmlspecialchars($o) ?>" <?= $o === $oras ? 'selected' : '' ?>>
                        <?= htmlspecialchars($o) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <fieldset <?= cls($erori, 'limbaje') ?>>
                <legend>Limbaje</legend>
                <?php foreach ($LIMBAJE as $lb): ?>
                    <label>
                        <input type="checkbox" name="limbaje[]" value="<?= $lb ?>"
                            <?= in_array($lb, $limbaje, true) ? 'checked' : '' ?>>
                        <?= $lb ?>
                    </label>
                <?php endforeach; ?>
            </fieldset><br>

            <!-- T16.1: textarea repopulata (valoarea intre etichete, nu in value) -->
            Observații:<br>
            <textarea name="observatii" rows="4" cols="50" <?= cls($erori, 'observatii') ?>><?= htmlspecialchars($observatii) ?></textarea>
            <br><br>

            <button>Trimite</button>
        </form>

    <?php endif; ?>
</body>

</html>
