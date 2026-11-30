<?php
    session_start();

    if (!isset($_SESSION["id_admin"])) {
        header("Location: login_admin.php");
        exit();
    }

    require_once "connect_db_admin.php";

    if (!isset($_GET["id"])) {
        header("Location: home_admin.php");
        exit();
    }

    $id_product = $_GET["id"];

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id_product = ?"
    );

    $stmt->execute([$id_product]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "Product does not exist!";
        exit();
    }

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = trim($_POST["name"]);
        $price = $_POST["price"];
        $quantity = $_POST["quantity"];
        $category = $_POST["category"];

        $stmt = $pdo->prepare(
            "UPDATE products
            SET name = ?, price = ?, quantity = ?, category = ?
            WHERE id_product = ?"
        );
        
        $stmt->execute([
            $name,
            $price,
            $quantity,
            $category,
            $id_product
        ]);

        if ($stmt->rowCount() == 1) {
            header("Location: home_admin.php");
            exit();
        }
        else{
            $message = "Error during edit of product.";
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit product</title>
</head>
<body>

    <h2>Edit product</h2>
    <form method="post">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name"
        value="<?php echo htmlspecialchars($product['name']); ?>" required><br><br>

        <label for="price">Price:</label><br>
        <input type="number" id="price" name="price"
            value="<?php echo $product['price']; ?>" required><br><br>

        <label for="quantity">Quantity:</label><br>
        <input type="number" id="quantity" name="quantity"
            value="<?php echo $product['quantity']; ?>" required> <br><br>
        
            <label for="category">Categorie:</label>
        <select name="category" id="category">
            <option value="horror"
                <?php if ($product["category"] == "horror") echo "selected"; ?>>
                Horror
            </option>
            <option value="comedy"
                <?php if ($product["category"] == "comedy") echo "selected"; ?>>
                Comedy
            </option>
            <option value="action"
                <?php if ($product["category"] == "action") echo "selected"; ?>>
                Action
            </option>
        </select>
        <br>     
        <input type="submit" value="Save">
    </form>

    <?php echo $message."<br>"; ?>
    <a href="home_admin.php">Home</a>

</body>
</html>
