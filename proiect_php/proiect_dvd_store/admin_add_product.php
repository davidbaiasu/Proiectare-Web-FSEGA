<?php
session_start();
require_once 'DBController.php';
if(!isset($_SESSION['admin_id'])){
    header("Location: login_admin.php");
    exit;
}

$db = new DBController();
$query = "SELECT * FROM categories ORDER BY name";
$categories = $db->getDBResult($query);

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $query = "INSERT INTO products (name, price, category_id) VALUES (?,?,?)";
    try{
        $db->updateDB($query, [$name, $price, $category_id]);
        echo "Produs adaugat!";

    }catch(Exception $e){
        echo "Produsul nu a putut fi adaugat! ". $e->getMessage();
    }
}

?>

<h2>Adauga un film</h2>
<form method = "post">
    Nume: <input type = "text" name = "name" required><br>
    Pret: <input type = "number" name = "price" step = "0.01" min = "0" required><br>
    Categorie: <select name="category_id" required>
        <?php
        foreach($categories as $category){
            echo "<option value='" . $category['id'] . "'>" . htmlspecialchars($category['name']) . "</option>";
        }
        ?>
    </select>
    <button type="submit">Adauga</button>
</form>
<a href="admin_home.php">Inapoi la panou</a>

