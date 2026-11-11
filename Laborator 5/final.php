<?php
// Problema 4 - Rezumat si confirmare finala
require __DIR__ . '/cerere_comun.php';

// Dupa confirmare: pagina de multumire. Sesiunea e deja goala, deci un refresh nu arata date.
if (isset($_GET['confirmat'])) {
    antet('Cerere înregistrată', TOTAL_PASI + 1);
    echo '<p>Cererea ta a fost înregistrată cu numărul <strong>' . e($_GET['confirmat']) . '</strong>.</p>';
    echo '<p>Datele au fost șterse din sesiune. <a href="pas1.php">Completează o cerere nouă</a></p>';
    subsol();
    exit;
}

cerePasiAnteriori(TOTAL_PASI + 1);   // toti cei 3 pasi trebuie sa fie validati

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirma'])) {
    $numar = 'CR-' . date('Ymd-His');
    // aici s-ar salva in baza de date...

    // Cerinta 6: golire completa a sesiunii
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();

    redirect('final.php?confirmat=' . urlencode($numar));   // POST-Redirect-GET
}

$p1 = $_SESSION['cerere']['pas1'];
$p2 = $_SESSION['cerere']['pas2'];
$p3 = $_SESSION['cerere']['pas3'];

antet('Rezumatul cererii', TOTAL_PASI + 1);
?>
<table>
    <tr><th colspan="2">Pasul 1 — Date personale <a href="pas1.php">(modifică)</a></th></tr>
    <tr><td>Nume</td><td><?= e($p1['nume']) ?></td></tr>
    <tr><td>Prenume</td><td><?= e($p1['prenume']) ?></td></tr>
    <tr><td>CNP</td><td><?= e($p1['cnp']) ?></td></tr>
    <tr><td>Data nașterii</td><td><?= e($p1['data_nasterii']) ?></td></tr>

    <tr><th colspan="2">Pasul 2 — Adresa <a href="pas2.php">(modifică)</a></th></tr>
    <tr><td>Județ</td><td><?= e($JUDETE[$p2['judet']]) ?></td></tr>
    <tr><td>Oraș</td><td><?= e($p2['oras']) ?></td></tr>
    <tr><td>Strada</td><td><?= e($p2['strada']) ?></td></tr>
    <tr><td>Numărul</td><td><?= e($p2['numar']) ?></td></tr>
    <tr><td>Cod poștal</td><td><?= e($p2['cod_postal']) ?></td></tr>

    <tr><th colspan="2">Pasul 3 — Detaliile cererii <a href="pas3.php">(modifică)</a></th></tr>
    <tr><td>Tipul actului</td><td><?= e($TIPURI_ACT[$p3['tip_act']]) ?></td></tr>
    <tr><td>Motivul</td><td><?= nl2br(e($p3['motiv'])) ?></td></tr>
    <tr><td>Modul de ridicare</td><td><?= e($MODURI_RIDICARE[$p3['ridicare']]) ?></td></tr>
    <tr><td>Acord GDPR</td><td>da</td></tr>
</table>

<form method="post" action="final.php" style="margin-top: 15px">
    <button type="submit" name="confirma" value="1">Confirm și trimit cererea</button>
</form>
<?php subsol(); ?>
