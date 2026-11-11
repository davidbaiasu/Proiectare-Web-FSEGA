<?php
// Problema 5 - Catalogul de produse
require __DIR__ . '/magazin.php';

antet('Papetărie — produse');
?>
<table>
    <tr>
        <th>Produs</th>
        <th class="num">Preț</th>
        <th class="num">Stoc</th>
        <th class="num">În coș</th>
        <th>Adaugă</th>
    </tr>
    <?php foreach ($PRODUSE as $cod => $p): ?>
        <tr>
            <td><?= e($p['denumire']) ?></td>
            <td class="num"><?= lei($p['pret']) ?></td>
            <td class="num"><?= $p['stoc'] ?></td>
            <td class="num"><?= $_SESSION['cos'][$cod] ?? 0 ?></td>
            <td>
                <!-- Cerinta 1: fiecare produs are propriul formular -->
                <form action="adauga.php" method="post">
                    <!-- Cerinta 2: codul se trimite fara sa fie vizibil -->
                    <input type="hidden" name="cod" value="<?= e($cod) ?>">
                    <label for="cant_<?= e($cod) ?>">Cantitate:</label>
                    <input type="number" id="cant_<?= e($cod) ?>" name="cantitate" value="1" min="1" max="<?= $p['stoc'] ?>">
                    <button type="submit">Adaugă în coș</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php subsol(); ?>
