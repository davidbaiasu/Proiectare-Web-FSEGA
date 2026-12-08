<?php
session_start();
require_once 'DBController.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login_admin.php");
    exit;
}

echo "<p>Bine ai venit!</p>";

$db = new DBController();
$products = $db->getDBResult("SELECT p.id, p.name, p.price, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.name");

echo "<h2>Panou de administrare</h2>";
echo "<a href = 'admin_add_product.php'>Adauga</a> | <a href = 'logout_admin.php'>Logout</a>";

echo "<table border = '1'>";
echo "<tr>
         <th>Nume</th>
         <th>Pret</th>
         <th>Categorie</th>
         <th>Actiuni</th>
       </tr>";

foreach($products as $product){
    echo "<tr>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . $product['price'] . "</td>";
    echo "<td>" . htmlspecialchars($product['category_name']) . "</td>";
    echo "<td>
            <a href='admin_edit_product.php?id=" . $product['id'] . "'>Editeaza</a> |
            <a href='admin_delete_product.php?id=" . $product['id'] . "'>Sterge</a>
          </td>";
    echo "</tr>";
}
echo "</table>";



