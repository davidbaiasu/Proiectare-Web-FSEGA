<?php
    $destinatie   = $_POST['destinatie'] ?? '';
    $nopti        = $_POST['nopti'] ?? '';
    $tipcamera    = $_POST['tipcamera'] ?? '';
    $servicii     = $_POST['servicii'] ?? [];
    $masa         = $_POST['masa'] ?? '';
    $cod_reducere = $_POST['cod_reducere'] ?? '';
    $participanti = $_POST['participanti'] ?? '';

    if ( !empty($cod_reducere) && $cod_reducere !== "ELEV10" ) {
        echo "<script>alert('Codul de reducere introdus nu este valid');</script>";
    }

    $afisare_extras_cont = true;

?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Calcul pret excursie</title>
</head>

<body>
    <header>
        <h1>Calcul pret excursie</h1>
    </header>

    <main>
        <form action="" method="POST">
            
            <fieldset>
                <legend>Destinatie</legend>
                <label>Praga <input type="radio" name="destinatie" value="praga" <?= ($destinatie === 'praga') ? 'checked' : '' ?>></label><br>
                <label>Viena <input type="radio" name="destinatie" value="viena" <?= ($destinatie === 'viena') ? 'checked' : '' ?>></label><br>
                <label>Budapesta <input type="radio" name="destinatie" value="budapesta" <?= ($destinatie === 'budapesta') ? 'checked' : '' ?>></label>
            </fieldset>

            <fieldset>
                <legend>Numar nopti</legend>
                <label>Intre 2 si 7 nopti: <input type="number" name="nopti" min="2" max="7" value="<?= htmlspecialchars($nopti) ?>"></label>
            </fieldset>

            <fieldset>
                <legend>Tip camera</legend>
                <label>Single <input type="radio" name="tipcamera" value="single" <?= ($tipcamera === 'single') ? 'checked' : '' ?>></label><br>
                <label>Dubla <input type="radio" name="tipcamera" value="dubla" <?= ($tipcamera === 'dubla') ? 'checked' : '' ?>></label><br>
                <label>Tripla <input type="radio" name="tipcamera" value="tripla" <?= ($tipcamera === 'tripla') ? 'checked' : '' ?>></label>
            </fieldset>

            <fieldset>
                <legend>Servicii optionale</legend>
                <label>Asigurare <input type="checkbox" name="servicii[]" value="asigurare" <?= in_array('asigurare', $servicii) ? 'checked' : '' ?>></label><br>
                <label>Transfer aeroport <input type="checkbox" name="servicii[]" value="transfer_aeroport" <?= in_array('transfer_aeroport', $servicii) ? 'checked' : '' ?>></label><br>
                <label>Ghid <input type="checkbox" name="servicii[]" value="ghid" <?= in_array('ghid', $servicii) ? 'checked' : '' ?>></label><br>
                <label>Bilete muzee <input type="checkbox" name="servicii[]" value="bilete_muzee" <?= in_array('bilete_muzee', $servicii) ? 'checked' : '' ?>></label>
            </fieldset>

            <fieldset>
                <legend>Masa</legend>
                <label>Fara <input type="radio" name="masa" value="fara" <?= ($masa === 'fara') ? 'checked' : '' ?>></label><br>
                <label>Mic dejun <input type="radio" name="masa" value="mic_dejun" <?= ($masa === 'mic_dejun') ? 'checked' : '' ?>></label><br>
                <label>Demipensiune <input type="radio" name="masa" value="demipensiune" <?= ($masa === 'demipensiune') ? 'checked' : '' ?>></label>
            </fieldset>

            <fieldset>
                <legend>Cod reducere</legend>
                <label>Cod: <input type="text" name="cod_reducere" value="<?= htmlspecialchars($cod_reducere) ?>"></label>
            </fieldset>

            <fieldset>
                <legend>Numar participanti</legend>
                <label>Intre 1 si 10 participanti: <input type="number" name="participanti" min="1" max="10" value="<?= htmlspecialchars($participanti) ?>"></label>
            </fieldset>

            <br>
            <button type="submit">Calculeaza / Trimite</button>
            <button type="reset">Reseteaza</button>
        </form>
        
        <?php
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $afisare_extras_cont = false;
            }

            if (empty($afisare_extras_cont)) {
                exit;
            }

            $pret_destinatie = 0;
            $nume_destinatie = '';
            switch ($destinatie) {
                case 'praga': 
                    $pret_destinatie = 450; 
                    $nume_destinatie = 'Praga (450 lei)'; 
                    break;
                case 'viena': 
                    $pret_destinatie = 520; 
                    $nume_destinatie = 'Viena (520 lei)'; 
                    break;
                case 'budapesta': 
                    $pret_destinatie = 380; 
                    $nume_destinatie = 'Budapesta (380 lei)'; 
                    break;
            }

            $nr_nopti = (int)$nopti;
            $cost_nopti = $nr_nopti * 90;

            $cost_camera = 0;
            $nume_camera = 'Dubla (0 lei)';
            if ($tipcamera === 'single') {
                $cost_camera = 150;
                $nume_camera = 'Single (+150 lei)';
            } elseif ($tipcamera === 'tripla') {
                $cost_camera = -80;
                $nume_camera = 'Tripla (-80 lei)';
            }

            $cost_masa_total = 0;
            $nume_masa = 'Fara masa';
            if ($masa === 'mic_dejun') {
                $cost_masa_total = $nr_nopti * 35;
                $nume_masa = "Mic dejun ({$nr_nopti} nopti x 35 lei)";
            } elseif ($masa === 'demipensiune') {
                $cost_masa_total = $nr_nopti * 70;
                $nume_masa = "Demipensiune ({$nr_nopti} nopti x 70 lei)";
            }

            $cost_servicii = 0;
            $lista_servicii_alese = [];
            $preturi_servicii = [
                'asigurare' => ['nume' => 'Asigurare', 'pret' => 60],
                'transfer_aeroport' => ['nume' => 'Transfer aeroport', 'pret' => 40],
                'ghid' => ['nume' => 'Ghid', 'pret' => 75],
                'bilete_muzee' => ['nume' => 'Bilete muzee', 'pret' => 55]
            ];

            $subtotal_persoana = $pret_destinatie + $cost_nopti + $cost_camera + $cost_masa_total + $cost_servicii;

            $nr_participanti = max(1, (int)$participanti);
            $total_fara_reducere = $subtotal_persoana * $nr_participanti;

            $valoare_reducere = 0;
            if ($cod_reducere === "ELEV10") {
                $valoare_reducere = $total_fara_reducere * 0.10;
                $subtotal_persoana *= 0.9;
            }

            $total_general = $total_fara_reducere - $valoare_reducere;
        ?>

        <h2>Bon Fiscal</h2>
        <table border="1" cellpadding="8" style="border-collapse: collapse; margin-top: 15px; width: 100%;">
            <tr style="background-color: #e9ecef; font-weight: bold;">
                <th>Descriere / Linie cost</th>
                <th>Valoare</th>
            </tr>
            <tr>
                <td>Destinatie: <?= htmlspecialchars($nume_destinatie) ?></td>
                <td><?= $pret_destinatie ?> lei</td>
            </tr>
            <tr>
                <td>Numar nopti (<?= $nr_nopti ?> nopti x 90 lei)</td>
                <td><?= $cost_nopti ?> lei</td>
            </tr>
            <tr>
                <td>Tip camera: <?= htmlspecialchars($nume_camera) ?></td>
                <td><?= $cost_camera ?> lei</td>
            </tr>
            <tr>
                <td>Masa: <?= htmlspecialchars($nume_masa) ?></td>
                <td><?= $cost_masa_total ?> lei</td>
            </tr>
            <tr>
                <td>Servicii optionale: <?= !empty($lista_servicii_alese) ? implode(', ', $lista_servicii_alese) : 'Niciunul' ?></td>
                <td><?= $cost_servicii ?> lei</td>
            </tr>
            <?php if ($cod_reducere === "ELEV10"): ?>
            <tr>
                <td>Reducere aplicata (-10%)</td>
                <td>-<?= number_format($valoare_reducere, 2) ?> lei</td>
            </tr>
            <?php endif; ?>
            <tr style="background-color: #e9ecef; font-weight: bold;">
                <td>TOTAL / persoana</td>
                <td><?= number_format($subtotal_persoana, 2) ?> lei</td>
            <tr>
            <tr>
                <td>Numar participanti</td>
                <td><?= $nr_participanti ?></td>
            </tr>
            <tr style="background-color: #e9ecef; font-weight: bold;">
                <td>TOTAL</td>
                <td><?= number_format($total_general, 2) ?> lei</td>
            </tr>
        </table>

    </main>

</body>
</html>