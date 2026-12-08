<?php
require_once 'DBController.php';

$db = new DBController();
$category_id = $_GET['category_id'];

$category = $db->getDBResult("SELECT * FROM categories WHERE id = ?", [$category_id]);
$products = $db->getDBResult("SELECT * FROM products WHERE category_id = ? ORDER BY name", [$category_id]);

echo "<h1>Magazin DVD</h1>";
echo "<h2>" . htmlspecialchars($category[0]['name']) . "</h2>";

echo "<ul>";
foreach($products as $product){
    echo "<li><a href='product.php?id=" . $product['id'] . "'>" . htmlspecialchars($product['name']) . "</a> - " . $product['price'] . " lei</li>";
}
echo "</ul>";

echo "<a href='index.php'>Inapoi la categorii</a>";
?>