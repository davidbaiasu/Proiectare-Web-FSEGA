<?php
session_start();
require_once 'DBController.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login_admin.php");
    exit;
}

$db = new DBController();

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $query = "UPDATE products SET name = ?, price = ?, category_id = ? WHERE id = ?";
    try{
        $db->updateDB($query, [$name, $price, $category_id, $id]);
        header("Location: admin_home.php");
        exit;
    }catch(Exception $e){
        echo "Filmul nu a putut fi modificat: " . $e->getMessage();
    }
}

$id = $_GET['id'];
$product = $db->getDBResult("SELECT * FROM products WHERE id = ?", [$id]);
$categories = $db->getDBResult("SELECT * FROM categories ORDER BY name");
?>

<h2>Editeaza filmul</h2>
<form method="post">
    <input type="hidden" name="id" value="<?php echo $product[0]['id']; ?>">
    Nume: <input type="text" name="name" value="<?php echo htmlspecialchars($product[0]['name']); ?>" required><br>
    Pret: <input type="number" name="price" step="0.01" min="0" value="<?php echo $product[0]['price']; ?>" required><br>
    Categorie: <select name="category_id">
        <?php
        foreach($categories as $category){
            if($category['id'] == $product[0]['category_id']){
                echo "<option value='" . $category['id'] . "' selected>" . htmlspecialchars($category['name']) . "</option>";
            }else{
                echo "<option value='" . $category['id'] . "'>" . htmlspecialchars($category['name']) . "</option>";
            }
        }
        ?>
    </select><br>
    <button type="submit">Salveaza</button>
</form>
<a href="admin_home.php">Inapoi</a>