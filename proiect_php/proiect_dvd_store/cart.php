<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$member_id = $_SESSION['user_id'];

$cart_items = $db->getDBResult("SELECT p.name, p.price, c.quantity, c.id, c.product_id FROM tbl_cart c JOIN products p ON c.product_id = p.id WHERE c.member_id = ?", [$member_id]);

echo "<h1>Coș de cumpărături</h1>";

foreach ($cart_items as $item) {
    echo "<div>" . htmlspecialchars($item['name']) . " - $" . htmlspecialchars($item['price']) .
    " <form method='post' action='update_cart.php'>
        <input type='number' name='quantity' value='" . $item['quantity'] . "' min='1' />
        <input type='hidden' name='cart_id' value='" . $item['id'] . "' />
        <input type='submit' value='Actualizează' />
    </form>
    <a href='remove_from_cart.php?cart_id=" . $item['id'] . "'>Scoate</a>
    </div>";
}

echo "<a href='empty_cart.php'>Golește coșul</a><br>";
echo "<a href='index.php'>Continuă cumpărăturile</a><br>";
echo "<a href='logout.php'>Logout</a>";
?>