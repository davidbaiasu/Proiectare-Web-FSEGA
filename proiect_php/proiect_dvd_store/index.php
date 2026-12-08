<?php
require_once 'DBController.php';

$db = new DBController();
$categories = $db->getDBResult("SELECT * FROM categories ORDER BY name");

echo "<h1>Magazin DVD</h1>";
echo "<h2>Categorii</h2>";

echo "<ul>";
foreach($categories as $category){
    echo "<li><a href='products.php?category_id=" . $category['id'] . "'>" . htmlspecialchars($category['name']) . "</a></li>";
}
echo "</ul>";
echo "<a href='cart.php'>Coșul meu</a>";
?>