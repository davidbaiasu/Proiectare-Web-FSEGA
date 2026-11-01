<?php
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;
    $termeni = isset($_POST['termeni']) ? 1 : 0;
    $acord_gdpr = isset($_POST['acord_gdpr']) ? 1 : 0;
    $vreau_diploma = isset($_POST['vreau_diploma']) ? 1 : 0;
    $student_erasmus = isset($_POST['student_erasmus']) ? 1 : 0;

    if ( !$acord_gdpr ){
        echo "<p>Trebuie acceptat GDPR-ul</p>";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Brut</h2>
    <pre><?php print_r($_POST); ?></pre>
    <p>Cheia 'newsletter' exista in $_POST?
        <strong><?= isset($_POST['newsletter']) ? 'DA' : 'NU' ?></strong>
    </p>
    <p>Newsletter: <?= $newsletter ? 'abonat' : 'neabonat' ?>
        -> In baza de date: <code><?= $newsletter ?></code></p>
    <p>Termeni: <?= $termeni ? 'acceptati' : 'NEacceptati' ?>
        (valoarea trimisa a fost: <code><?= htmlspecialchars($_POST['termeni'] ?? '(lipsa)')
                                        ?></code>)</p>
    <?php if (!$termeni): ?>
        <p style="color:#b00">Nu poti continua fara sa accepti termenii.</p>
    <?php endif; ?>
    <table style="border: 1px solid black; border-collapse: collapse;">
        <tr>
            <th>Checkbox</th>
            <th>On / Off</th>
        </tr>
        <tr>
            <td>newsletter</td>
            <td><?= $newsletter ?></td>
        </tr>
        <tr>
            <td>termeni</td>
            <td><?= $termeni ?></td>
        </tr>
        <tr>
            <td>acord_gdpr</td>
            <td><?= $acord_gdpr ?></td>
        </tr>
        <tr>
            <td>vreau_diploma</td>
            <td><?= $vreau_diploma ?></td>
        </tr>
        <tr>
            <td>student_erasmus</td>
            <td><?= $student_erasmus ?></td>
        </tr>
    </table>
</body>

</html>