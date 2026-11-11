<?php
// Problema 18 + T18.1 (nr. randuri configurabil), T18.2 (sortare), T18.3 (numele notei maxime),
// T18.4 (name="elev[i][nume]" => tablou bidimensional direct in $_POST)
$VARIANTE_N = [3, 5, 10];
$n = (int)($_REQUEST['n'] ?? 5);
if (!in_array($n, $VARIANTE_N, true)) {
    $n = 5;
}

// trimis = s-a apasat "Calculeaza" (nu doar schimbarea numarului de randuri)
$trimis = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculeaza']));
$elevi = [];
$erori = [];
$intrare = $_POST['elev'] ?? [];
if (!is_array($intrare)) $intrare = [];

if ($trimis) {
    foreach ($intrare as $i => $rand) {
        $nume = trim($rand['nume'] ?? '');
        $nota = trim($rand['nota'] ?? '');
        $nr = (int)$i + 1;

        if ($nume === '' && $nota === '') continue;
        if ($nume === '') { $erori[] = "Rândul $nr: lipsește numele."; continue; }
        if (!is_numeric($nota)) { $erori[] = "Rândul $nr: nota nu e număr."; continue; }
        $nota = (float)$nota;
        if ($nota < 1 || $nota > 10) { $erori[] = "Rândul $nr: nota trebuie 1–10."; continue; }

        $elevi[] = ['nume' => $nume, 'nota' => $nota];
    }
    // T18.2: descrescator dupa nota
    usort($elevi, fn($a, $b) => $b['nota'] <=> $a['nota']);
}
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Catalog</title>
    <style>
        body { font-family: system-ui, Arial; max-width: 640px; margin: 2rem }
        th, td { border: 1px solid #ccc; padding: .3rem .6rem }
        table { border-collapse: collapse }
        .err { color: #b00 }
        pre { background: #f4f4f4; padding: .6rem }
    </style>
</head>

<body>

    <h1>Catalog — introducere note</h1>

    <form action="" method="post">
        <!-- T18.1 -->
        Număr de rânduri:
        <select name="n">
            <?php foreach ($VARIANTE_N as $v): ?>
                <option value="<?= $v ?>" <?= $v === $n ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="schimba" value="1">Regenerează</button>
        <br><br>

        <table>
            <tr><th>#</th><th>Nume elev</th><th>Nota</th></tr>
            <?php for ($i = 0; $i < $n; $i++): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><input type="text" name="elev[<?= $i ?>][nume]"
                            value="<?= htmlspecialchars($intrare[$i]['nume'] ?? '') ?>"></td>
                    <td><input type="number" step="0.01" name="elev[<?= $i ?>][nota]"
                            value="<?= htmlspecialchars($intrare[$i]['nota'] ?? '') ?>"></td>
                </tr>
            <?php endfor; ?>
        </table>
        <br><button type="submit" name="calculeaza" value="1">Calculează</button>
    </form>

    <?php if ($erori): ?>
        <ul class="err"><?php foreach ($erori as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
    <?php endif; ?>

    <?php if ($trimis && $elevi): ?>
        <?php
        $note = array_column($elevi, 'nota');
        $max = max($note);
        // T18.3: numele elevului (elevilor) cu nota maxima
        $cuMaxim = array_column(array_filter($elevi, fn($e) => $e['nota'] == $max), 'nume');
        ?>
        <h2>Rezultate (<?= count($elevi) ?> elevi), descrescător după notă</h2>
        <table>
            <tr><th>#</th><th>Nume</th><th>Nota</th><th>Situație</th></tr>
            <?php foreach ($elevi as $i => $e): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($e['nume']) ?></td>
                    <td><?= number_format($e['nota'], 2) ?></td>
                    <td><?= $e['nota'] >= 5 ? 'promovat' : 'nepromovat' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p>Media: <strong><?= number_format(array_sum($note) / count($note), 2) ?></strong> |
            Maxim: <?= $max ?> (<?= htmlspecialchars(implode(', ', $cuMaxim)) ?>) |
            Minim: <?= min($note) ?> |
            Promovați: <?= count(array_filter($note, fn($x) => $x >= 5)) ?></p>
    <?php elseif ($trimis): ?>
        <p>Nu ai introdus niciun elev valid.</p>
    <?php endif; ?>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <h3>T18.4 — print_r($_POST)</h3>
        <pre><?php print_r($_POST); ?></pre>
    <?php endif; ?>
</body>

</html>
