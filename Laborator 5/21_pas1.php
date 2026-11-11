<?php
require __DIR__ . '/21_comun.php';

$erori = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nume  = trim($_POST['nume'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (mb_strlen($nume) < 3)                       $erori[] = 'Nume: minim 3 caractere.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erori[] = 'Email invalid.';
    elseif (emailDejaInscris($email))               $erori[] = 'Există deja o înscriere confirmată cu acest email.';

    if (!$erori) {
        $_SESSION['insc']['nume']  = $nume;
        $_SESSION['insc']['email'] = $email;
        header('Location: 21_pas2.php');
        exit;
    }
}
$d = $_SESSION['insc'] ?? [];
$mesaj = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="utf-8">
    <title>Pas 1</title>
    <?= stil() ?>
</head>

<body>
    <?= progres('21_pas1.php') ?>
    <h1>Date personale</h1>

    <?php if ($mesaj): ?><p style="color:green"><?= htmlspecialchars($mesaj) ?></p><?php endif; ?>
    <?php if ($erori): ?>
        <ul class="err"><?php foreach ($erori as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
    <?php endif; ?>

    <form action="" method="post">
        Nume: <input type="text" name="nume" value="<?= htmlspecialchars($d['nume'] ?? '') ?>"><br><br>
        Email: <input type="email" name="email" value="<?= htmlspecialchars($d['email'] ?? '') ?>"><br><br>
        <button>Continuă →</button>
    </form>
    <p><a href="21_pas3.php">Vezi înscrierile confirmate</a></p>
</body>

</html>
