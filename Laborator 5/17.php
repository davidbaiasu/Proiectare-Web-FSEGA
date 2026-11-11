<?php
/* 1. INDEXAT */
$orase = ['Cluj-Napoca', 'Bucuresti', 'Iasi', 'Timisoara'];

/* 2. ASOCIATIV */
$student = [
    'nume'   => 'Pop',
    'varsta' => 21,
    'oras'   => 'Cluj-Napoca',
    'medie'  => 8.75,
];

/* 3. BIDIMENSIONAL (T17.1: al cincilea participant adaugat) */
$participanti = [
    ['nume' => 'Pop',     'varsta' => 21, 'oras' => 'Cluj-Napoca', 'medie' => 8.75],
    ['nume' => 'Ionescu', 'varsta' => 20, 'oras' => 'Iasi',        'medie' => 9.20],
    ['nume' => 'Marin',   'varsta' => 23, 'oras' => 'Bucuresti',   'medie' => 7.40],
    ['nume' => 'Dumitru', 'varsta' => 22, 'oras' => 'Timisoara',   'medie' => 9.80],
];
$participanti[] = ['nume' => 'Vasile', 'varsta' => 19, 'oras' => 'Cluj-Napoca', 'medie' => 9.05];

// T17.4
function mediaGenerala(array $p): float
{
    if (count($p) === 0) {
        return 0.0;
    }
    return array_sum(array_column($p, 'medie')) / count($p);
}

// afiseaza un tablou de participanti ca tabel (folosit de mai multe ori)
function tabelParticipanti(array $lista): void
{
    echo '<table><tr><th>#</th><th>Nume</th><th>Vârstă</th><th>Oraș</th><th>Medie</th></tr>';
    foreach ($lista as $i => $p) {
        echo '<tr><td>' . ($i + 1) . '</td><td>' . htmlspecialchars($p['nume']) . '</td><td>'
            . $p['varsta'] . '</td><td>' . htmlspecialchars($p['oras']) . '</td><td>'
            . number_format($p['medie'], 2) . '</td></tr>';
    }
    echo '</table>';
}
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Tablouri</title>
    <style>
        body { font-family: system-ui, Arial; max-width: 720px; margin: 2rem }
        th, td { border: 1px solid #ccc; padding: .3rem .6rem }
        table { border-collapse: collapse }
        pre { background: #f4f4f4; padding: .6rem }
    </style>
</head>

<body>

    <h2>1. Tablou indexat — <?= count($orase) ?> elemente</h2>
    <pre><?php print_r($orase); ?></pre>
    <ul>
        <?php foreach ($orase as $i => $o): ?>
            <li>[<?= $i ?>] <?= htmlspecialchars($o) ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Primul: <?= $orase[0] ?> | Ultimul: <?= $orase[count($orase) - 1] ?></p>
    <p>Alipite: <?= implode(' · ', $orase) ?></p>

    <h2>2. Tablou asociativ</h2>
    <?php foreach ($student as $cheie => $valoare): ?>
        <p><strong><?= $cheie ?>:</strong> <?= htmlspecialchars((string)$valoare) ?></p>
    <?php endforeach; ?>
    <p>Chei: <?= implode(', ', array_keys($student)) ?></p>
    <p>Are cheia 'email'? <?= isset($student['email']) ? 'da' : 'nu' ?></p>

    <h2>3. Tablou bidimensional afișat ca tabel</h2>
    <table>
        <tr><th>#</th><th>Nume</th><th>Vârstă</th><th>Oraș</th><th>Medie</th></tr>
        <?php foreach ($participanti as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($p['nume']) ?></td>
                <td><?= $p['varsta'] ?></td>
                <td><?= htmlspecialchars($p['oras']) ?></td>
                <td><?= number_format($p['medie'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="4">Media generală (T17.4: mediaGenerala())</th>
            <th><?= number_format(mediaGenerala($participanti), 2) ?></th>
        </tr>
    </table>

    <h2>T17.1 — Participanți cu media ≥ 9</h2>
    <?php
    $peste9 = array_values(array_filter($participanti, fn($p) => $p['medie'] >= 9));
    tabelParticipanti($peste9);
    ?>

    <h2>T17.2 — Participanți pe oraș</h2>
    <?php
    $nr = [];
    foreach ($participanti as $p) {
        $nr[$p['oras']] = ($nr[$p['oras']] ?? 0) + 1;
    }
    ?>
    <table>
        <tr><th>Oraș</th><th>Nr.</th></tr>
        <?php foreach ($nr as $oras => $cati): ?>
            <tr><td><?= htmlspecialchars($oras) ?></td><td><?= $cati ?></td></tr>
        <?php endforeach; ?>
    </table>

    <h2>T17.3 — Sortați alfabetic după nume</h2>
    <?php
    $alfabetic = $participanti;
    usort($alfabetic, fn($a, $b) => strcmp($a['nume'], $b['nume']));
    tabelParticipanti($alfabetic);
    ?>

    <h2>Operații utile</h2>
    <?php
    $varste = array_column($participanti, 'varsta');
    sort($orase);
    $copie = $participanti;
    usort($copie, fn($a, $b) => $b['medie'] <=> $a['medie']);
    ?>
    <p>Vârste: <?= implode(', ', $varste) ?> |
        min <?= min($varste) ?>, max <?= max($varste) ?>,
        medie <?= round(array_sum($varste) / count($varste), 1) ?></p>
    <p>Orașe sortate: <?= implode(', ', $orase) ?></p>
    <p>Cel mai bun: <?= $copie[0]['nume'] ?> (<?= $copie[0]['medie'] ?>)</p>
</body>

</html>
