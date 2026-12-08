<?php
require_once 'DBController.php';

$db = new DBController();
$id = $_GET['id'];

$product = $db->getDBResult("SELECT p.id, p.name, p.price, p.category_id, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?", [$id]);

echo "<h1>Magazin DVD</h1>";
echo "<h2>" . htmlspecialchars($product[0]['name']) . "</h2>";
echo "<p>Categorie: " . htmlspecialchars($product[0]['category_name']) . "</p>";
echo "<p>Pret: " . $product[0]['price'] . " lei</p>";

echo "<a href='add_to_cart.php?product_id=" . $product[0]['id'] . "'>Adauga in cos</a><br><br>";
echo "<a href='products.php?category_id=" . $product[0]['category_id'] . "'>Inapoi la filme</a>";
?>