<?php

$INTREBARI = [
    1 => [
        'text' => 'Ce protocol traduce un nume de domeniu (ex. google.com) într-o adresă IP?',
        'tip' => 'radio',
        'variante' => ['a' => 'DHCP', 'b' => 'DNS', 'c' => 'FTP', 'd' => 'ARP'],
        'corect' => 'b'
    ],
    2 => [
        'text' => 'Pe ce port ascultă implicit un server HTTPS?',
        'tip' => 'radio',
        'variante' => ['a' => '80', 'b' => '21', 'c' => '443', 'd' => '8080'],
        'corect' => 'c'
    ],
    3 => [
        'text' => 'Câte niveluri are modelul de referință OSI?',
        'tip' => 'radio',
        'variante' => ['a' => '4', 'b' => '5', 'c' => '6', 'd' => '7'],
        'corect' => 'd'
    ],
    4 => [
        'text' => 'Ce dispozitiv conectează rețele diferite și alege drumul pachetelor?',
        'tip' => 'radio',
        'variante' => ['a' => 'Hub', 'b' => 'Switch', 'c' => 'Router', 'd' => 'Repetor'],
        'corect' => 'c'
    ],
    5 => [
        'text' => 'Care dintre următoarele este o adresă IPv4 privată?',
        'tip' => 'radio',
        'variante' => ['a' => '192.168.1.10', 'b' => '8.8.8.8', 'c' => '172.217.0.1', 'd' => '1.1.1.1'],
        'corect' => 'a'
    ],
    6 => [
        'text' => 'Care dintre următoarele protocoale lucrează la nivelul transport? (mai multe răspunsuri)',
        'tip' => 'checkbox',
        'variante' => ['a' => 'TCP', 'b' => 'IP', 'c' => 'UDP', 'd' => 'HTTP'],
        'corect' => ['a', 'c']
    ],
    7 => [
        'text' => 'Care dintre următoarele sunt topologii de rețea? (mai multe răspunsuri)',
        'tip' => 'checkbox',
        'variante' => ['a' => 'Stea', 'b' => 'Magistrală (bus)', 'c' => 'Piramidă', 'd' => 'Inel'],
        'corect' => ['a', 'b', 'd']
    ],
    8 => [
        'text' => 'Cum se numește comanda folosită pentru a testa dacă un host răspunde în rețea (trimite pachete ICMP)?',
        'tip' => 'text',
        'corect' => 'ping'
    ],
];

const PUNCTE_PE_INTREBARE = 1;
const VARIANTA_TEST = 'A';


$afiseaza_rezultat = false;
$eroare_nume = false;
$rezultate = [];
$total_puncte = 0;
$nume = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nume = trim($_POST['nume'] ?? '');
    
    // Dacă nu a completat numele, nu corectăm
    if ($nume === '') {
        $eroare_nume = true;
    } else {
        $afiseaza_rezultat = true;

        foreach ($INTREBARI as $nr => $q) {
            $cheie_post = 'q' . $nr;
            $raspuns_elev = null;
            $stare = 'neatins';
            
            // folosesc ?? ca sa nu imi dea eroare daca nu a bifat nimic
            if ($q['tip'] === 'radio') {
                $raspuns_elev = $_POST[$cheie_post] ?? null;
            } elseif ($q['tip'] === 'checkbox') {
                $raspuns_elev = $_POST[$cheie_post] ?? [];
                if (!is_array($raspuns_elev)) $raspuns_elev = [$raspuns_elev];
            } else {
                $raspuns_elev = trim($_POST[$cheie_post] ?? '');
            }

            // Verificare dacă e neatins
            $este_gol = ($q['tip'] === 'checkbox') ? count($raspuns_elev) === 0 : ($raspuns_elev === null || $raspuns_elev === '');

            if ($este_gol) {
                $stare = 'neatins';
            } else {
                // Verificare corectitudine
                if ($q['tip'] === 'radio') {
                    $stare = ($raspuns_elev === $q['corect']) ? 'corect' : 'gresit';
                } elseif ($q['tip'] === 'checkbox') {
                    sort($raspuns_elev);
                    $corecte_sortate = $q['corect'];
                    sort($corecte_sortate);
                    $stare = ($raspuns_elev === $corecte_sortate) ? 'corect' : 'gresit';
                } else {
                    // Comparație fără majuscule/minuscule și fără spații
                    $stare = (mb_strtolower($raspuns_elev) === mb_strtolower($q['corect'])) ? 'corect' : 'gresit';
                }
            }

            if ($stare === 'corect') {
                $total_puncte += PUNCTE_PE_INTREBARE;
            }

           
            $text_elev = '';
            $text_corect = '';

            if ($stare === 'gresit') {
                if ($q['tip'] === 'radio') {
                    $text_elev = $q['variante'][$raspuns_elev] ?? 'N/A';
                } elseif ($q['tip'] === 'checkbox') {
                    $tmp = [];
                    foreach ($raspuns_elev as $r) { $tmp[] = $q['variante'][$r] ?? 'N/A'; }
                    $text_elev = implode(', ', $tmp);
                } else {
                    $text_elev = $raspuns_elev;
                }

                if ($q['tip'] === 'checkbox') {
                    $tmp = [];
                    foreach ($q['corect'] as $r) { $tmp[] = $q['variante'][$r]; }
                    $text_corect = implode(', ', $tmp);
                } elseif ($q['tip'] === 'radio') {
                    $text_corect = $q['variante'][$q['corect']];
                } else {
                    $text_corect = $q['corect'];
                }
            }

            $rezultate[$nr] = [
                'stare' => $stare,
                'text_elev' => $text_elev,
                'text_corect' => $text_corect
            ];
        }

        $maxim_puncte = count($INTREBARI) * PUNCTE_PE_INTREBARE;
        $nota = ($total_puncte / $maxim_puncte) * 10;
    }
}

function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>Test Rețele</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 20px auto; }
        fieldset { margin-bottom: 15px; border: 1px solid #ccc; padding: 10px; }
        legend { font-weight: bold; background: #eee; padding: 0 5px; }
        .q-text { font-weight: bold; margin-bottom: 10px; }
        .optiune { margin-bottom: 5px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background: #eee; }
        .corect { color: green; font-weight: bold; }
        .gresit { color: red; font-weight: bold; }
        .neatins { color: #888; font-style: italic; }
        .nota-finala { font-size: 24px; margin-top: 20px; color: #0056b3; }
        .eroare-box { color: red; background: #ffe6e6; padding: 15px; border: 1px solid red; margin-bottom: 20px; }
    </style>
</head>
<body>

<?php if ($eroare_nume): ?>
    <div class="eroare-box">
        <h2>Eroare</h2>
        <p>Nu ați completat numele. Testul nu a fost corectat.</p>
        <p><a href="TEMA_Prob3.php">Înapoi la test</a></p>
    </div>

<?php elseif ($afiseaza_rezultat): ?>
    <!-- ================= AFIȘARE REZULTATE ================= -->
    <h1>Rezultatul Testului</h1>
    <p><strong>Elev:</strong> <?= e($nume) ?></p>
    <p><strong>Varianta:</strong> <?= e($_POST['varianta'] ?? '') ?></p>

    <table>
        <tr>
            <th>Întrebarea</th>
            <th>Stare</th>
            <th>Detalii (dacă e greșit)</th>
        </tr>
        <?php foreach ($rezultate as $nr => $r): ?>
            <tr>
                <td>Întrebarea <?= $nr ?></td>
                <td class="<?= $r['stare'] ?>"><?= strtoupper($r['stare']) ?></td>
                <td>
                    <?php if ($r['stare'] === 'gresit'): ?>
                        Ai răspuns: <em><?= e($r['text_elev']) ?></em>.<br>
                        Corect era: <strong><?= e($r['text_corect']) ?></strong>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><strong>Punctaj total:</strong> <?= $total_puncte ?> / <?= $maxim_puncte ?></p>
    <p class="nota-finala"><strong>Nota:</strong> <?= number_format($nota, 2) ?></p>

    <p><a href="TEMA_Prob3.php">Reia testul</a></p>

<?php else: ?>
    <!-- ================= AFIȘARE FORMULAR ================= -->
    <h1>Test: Rețele de calculatoare (Varianta <?= VARIANTA_TEST ?>)</h1>

    <form action="" method="post">
        <!-- Câmp invizibil pentru varianta -->
        <input type="hidden" name="varianta" value="<?= VARIANTA_TEST ?>">

        <fieldset>
            <legend>Date elev</legend>
            <label for="nume">Numele și prenumele:</label>
            <input type="text" id="nume" name="nume">
        </fieldset>

        <?php foreach ($INTREBARI as $nr => $q): ?>
            <fieldset>
                <legend>Întrebarea <?= $nr ?></legend>
                <div class="q-text"><?= e($q['text']) ?></div>

                <?php if ($q['tip'] === 'radio'): ?>
                    <?php foreach ($q['variante'] as $cod => $text): ?>
                        <div class="optiune">
                            <input type="radio" name="q<?= $nr ?>" id="q<?= $nr ?>_<?= $cod ?>" value="<?= $cod ?>">
                            <label for="q<?= $nr ?>_<?= $cod ?>"><?= $cod ?>) <?= e($text) ?></label>
                        </div>
                    <?php endforeach; ?>

                <?php elseif ($q['tip'] === 'checkbox'): ?>
                    <?php foreach ($q['variante'] as $cod => $text): ?>
                        <div class="optiune">
                            <input type="checkbox" name="q<?= $nr ?>[]" id="q<?= $nr ?>_<?= $cod ?>" value="<?= $cod ?>">
                            <label for="q<?= $nr ?>_<?= $cod ?>"><?= $cod ?>) <?= e($text) ?></label>
                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <label for="q<?= $nr ?>">Răspuns:</label>
                    <input type="text" id="q<?= $nr ?>" name="q<?= $nr ?>">
                <?php endif; ?>
            </fieldset>
        <?php endforeach; ?>

        <button type="submit">Trimite testul</button>
        <button type="reset">Șterge răspunsurile</button>
    </form>
<?php endif; ?>

</body>
</html>