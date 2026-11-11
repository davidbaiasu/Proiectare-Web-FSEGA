<?php
// Problema 3 - Chestionar cu grila si punctaj (pagina B)
require __DIR__ . '/intrebari.php';

$nume     = trim($_POST['nume'] ?? '');
$varianta = $_POST['varianta'] ?? '';

// Cerinta 5: fara nume, testul nu se corecteaza
$fara_nume = ($nume === '');

// Transforma un cod de varianta (sau o lista de coduri) in text lizibil
function textVariante(array $q, $raspuns): string
{
    $coduri = is_array($raspuns) ? $raspuns : [$raspuns];
    $parti = [];
    foreach ($coduri as $cod) {
        $parti[] = isset($q['variante'][$cod]) ? $cod . ') ' . $q['variante'][$cod] : '(valoare necunoscuta)';
    }
    return implode(', ', $parti);
}

$rezultate = [];   // nr => ['stare' => corect|gresit|neatins, 'raspuns' => ..., 'corect' => ...]
$total = 0;

if (!$fara_nume) {
    foreach ($INTREBARI as $nr => $q) {
        $cheie = 'q' . $nr;

        if ($q['tip'] === 'radio') {
            // ?? null evita "Undefined array key" cand nu s-a bifat nimic
            $r = $_POST[$cheie] ?? null;
            if ($r === null) {
                $stare = 'neatins';
            } else {
                $stare = ($r === $q['corect']) ? 'corect' : 'gresit';
            }
            $text_raspuns = $r === null ? '' : textVariante($q, $r);
            $text_corect  = textVariante($q, $q['corect']);

        } elseif ($q['tip'] === 'checkbox') {
            $r = $_POST[$cheie] ?? [];
            if (!is_array($r)) {
                $r = [$r];
            }
            if (count($r) === 0) {
                $stare = 'neatins';
            } else {
                // punctaj doar daca sunt bifate TOATE corecte si NICIUNA gresita
                $bifate = $r;
                $corecte = $q['corect'];
                sort($bifate);
                sort($corecte);
                $stare = ($bifate === $corecte) ? 'corect' : 'gresit';
            }
            $text_raspuns = count($r) ? textVariante($q, $r) : '';
            $text_corect  = textVariante($q, $q['corect']);

        } else { // text
            $r = trim($_POST[$cheie] ?? '');
            if ($r === '') {
                $stare = 'neatins';
            } else {
                // comparatie fara majuscule/minuscule si fara spatii la capete
                $stare = (mb_strtolower($r) === mb_strtolower($q['corect'])) ? 'corect' : 'gresit';
            }
            $text_raspuns = $r;
            $text_corect  = $q['corect'];
        }

        $puncte = ($stare === 'corect') ? PUNCTE_PE_INTREBARE : 0;
        $total += $puncte;

        $rezultate[$nr] = [
            'stare'   => $stare,
            'puncte'  => $puncte,
            'raspuns' => $text_raspuns,
            'corect'  => $text_corect,
        ];
    }
}

$maxim = count($INTREBARI) * PUNCTE_PE_INTREBARE;
$nota  = $maxim > 0 ? round($total / $maxim * 10, 2) : 0;

$neatinse = array_filter($rezultate, fn($r) => $r['stare'] === 'neatins');
$gresite  = array_filter($rezultate, fn($r) => $r['stare'] === 'gresit');
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Rezultat test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        .corect { color: green; } .gresit { color: #b00; } .neatins { color: #888; }
    </style>
</head>

<body>
    <h1>Rezultatul testului</h1>

    <?php if ($fara_nume): ?>
        <p class="gresit"><strong>Nu ai completat numele. Testul nu a fost corectat.</strong></p>
        <p><a href="test.php">Inapoi la test</a></p>

    <?php else: ?>
        <p>Elev: <strong><?= htmlspecialchars($nume) ?></strong></p>
        <p>Varianta testului: <strong><?= htmlspecialchars($varianta) ?></strong></p>

        <h2>Punctaj pe intrebari</h2>
        <table>
            <tr><th>Intrebarea</th><th>Stare</th><th>Puncte</th></tr>
            <?php foreach ($rezultate as $nr => $r): ?>
                <tr>
                    <td><?= $nr ?></td>
                    <td class="<?= $r['stare'] ?>"><?= $r['stare'] ?></td>
                    <td><?= $r['puncte'] ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th>Total</th><th></th><th><?= $total ?> / <?= $maxim ?></th>
            </tr>
        </table>

        <h2>Nota: <?= number_format($nota, 2) ?></h2>

        <?php if ($gresite): ?>
            <h2>Raspunsuri gresite</h2>
            <ul>
                <?php foreach ($gresite as $nr => $r): ?>
                    <li>
                        <strong>Intrebarea <?= $nr ?></strong>:
                        ai raspuns <span class="gresit"><?= htmlspecialchars($r['raspuns']) ?></span>,
                        corect era <span class="corect"><?= htmlspecialchars($r['corect']) ?></span>.
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($neatinse): ?>
            <h2>Intrebari neatinse</h2>
            <p class="neatins">Nu ai raspuns la intrebarile: <?= implode(', ', array_keys($neatinse)) ?>.</p>
        <?php endif; ?>

        <p><a href="test.php">Reia testul</a></p>
    <?php endif; ?>
</body>

</html>
