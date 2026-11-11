<?php
// Problema 5 - Golirea completa a cosului, cu pas de confirmare
require __DIR__ . '/magazin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['confirm'] ?? '') === 'da') {
        $_SESSION['cos'] = [];
        flash('ok', 'Coșul a fost golit.');
    }
    redirect('cos.php');
}

// GET: doar intrebam, nu schimbam nimic (GET nu trebuie sa modifice date)
antet('Golește coșul');

if (empty($_SESSION['cos'])):
?>
    <p>Coșul este deja gol. <a href="produse.php">Înapoi la produse</a></p>
<?php else: ?>
    <p>Ești sigur că vrei să scoți toate cele <strong><?= nrProduseInCos() ?></strong> produse din coș?</p>
    <form method="post" action="goleste.php">
        <button type="submit" name="confirm" value="da">Da, golește coșul</button>
        <button type="submit" name="confirm" value="nu">Nu, păstrează-l</button>
    </form>
<?php endif; ?>
<?php subsol(); ?>
