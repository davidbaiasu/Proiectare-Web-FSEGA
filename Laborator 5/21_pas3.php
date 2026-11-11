<?php
require __DIR__ . '/21_comun.php';

$eroare = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* confirmare: mutam inscrierea curenta in lista cumulativa */
    if (isset($_POST['confirma']) && isset($_SESSION['insc']['cursuri'])) {
        // T21.4: verificare finala, pentru cazul in care emailul a fost confirmat intre timp
        if (emailDejaInscris($_SESSION['insc']['email'])) {
            $eroare = 'Emailul ' . $_SESSION['insc']['email'] . ' are deja o înscriere confirmată.';
        } else {
            $_SESSION['inscrisi'][] = $_SESSION['insc'];
            unset($_SESSION['insc']);
            header('Location: 21_pas3.php');
            exit;
        }
    }

    /* T21.3: renunta la inscriere */
    if (isset($_POST['renunta'])) {
        unset($_SESSION['insc']);
        $_SESSION['flash'] = 'Ai renunțat la înscriere. Poți începe una nouă.';
        header('Location: 21_pas1.php');
        exit;
    }

    if (isset($_POST['goleste'])) {
        $_SESSION['inscrisi'] = [];
        header('Location: 21_pas3.php');
        exit;
    }
}

// daca exista o inscriere incepute dar neterminata, o trimitem la pasul care lipseste
$d = $_SESSION['insc'] ?? null;
if ($d !== null && !isset($d['cursuri'])) {
    header('Location: ' . (array_key_exists('oras', $d) ? '21_pas2b.php' : '21_pas2.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Pas 3</title>
    <?= stil() ?>
</head>

<body>
    <?= progres('21_pas3.php') ?>
    <h1>Confirmare</h1>

    <?php if ($eroare): ?><p class="err"><?= htmlspecialchars($eroare) ?></p><?php endif; ?>

    <?php if ($d): ?>
        <ul>
            <li>Nume: <?= htmlspecialchars($d['nume']) ?></li>
            <li>Email: <?= htmlspecialchars($d['email']) ?></li>
            <li>Oraș: <?= htmlspecialchars($d['oras'] ?: '—') ?></li>
            <li>Limbaje: <?= htmlspecialchars(implode(', ', $d['limbaje'] ?? [])) ?: '—' ?></li>
            <li>Cursuri: <?= htmlspecialchars(implode(', ', array_map(fn($c) => $CURSURI[$c], $d['cursuri']))) ?></li>
        </ul>
        <form action="" method="post">
            <a href="21_pas2b.php">← modifică</a>
            <button name="confirma" value="1">Confirmă înscrierea</button>
            <button name="renunta" value="1">Renunță la înscriere</button>
        </form>
    <?php else: ?>
        <p>Nu există o înscriere în curs. <a href="21_pas1.php">Începe una nouă</a></p>
    <?php endif; ?>

    <h2>Înscrieri confirmate în această sesiune: <?= count($_SESSION['inscrisi']) ?></h2>
    <?php if ($_SESSION['inscrisi']): ?>
        <table>
            <tr><th>#</th><th>Nume</th><th>Email</th><th>Oraș</th><th>Limbaje</th><th>Cursuri</th></tr>
            <?php foreach ($_SESSION['inscrisi'] as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($p['nume']) ?></td>
                    <td><?= htmlspecialchars($p['email']) ?></td>
                    <td><?= htmlspecialchars($p['oras'] ?: '—') ?></td>
                    <td><?= htmlspecialchars(implode(', ', $p['limbaje'] ?? [])) ?></td>
                    <td><?= htmlspecialchars(implode(', ', $p['cursuri'] ?? [])) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <form action="" method="post">
            <button name="goleste" value="1">Golește lista</button>
            <a href="21_pas1.php">Înscriere nouă</a>
        </form>
    <?php endif; ?>

    <p><small>ID sesiune: <code><?= session_id() ?></code></small></p>
</body>

</html>
