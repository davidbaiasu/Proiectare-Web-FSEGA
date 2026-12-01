<?php
    session_start();
    require_once "connect_db_user.php";

    if (!isset($_GET["id"])) {
        header("Location: index.php");
        exit();
    }

    $id_product = $_GET["id"];

    $stmt = $pdo->prepare(
        "SELECT * FROM products
        WHERE id_product = ?"
    );

    $stmt->execute([$id_product]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "Product does not exist!";
        exit();
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product["name"]); ?></title>
</head>
<body>

    <h2><?php echo htmlspecialchars($product["name"]); ?></h2>

    <img src="images/<?php echo htmlspecialchars($product["image"] ?? ''); ?>" alt="Imagine" width="200">

    <p><?php echo htmlspecialchars($product["descriere"] ?? ''); ?></p>
    <p><strong>Price:</strong> <?php echo $product["price"]; ?></p>
    <p><strong>Category:</strong> <?php echo htmlspecialchars($product["category"]); ?></p>

    <form action="cart.php" method="get">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?php echo $product['id_product']; ?>">
        <label>Quantity:</label>
        <input type="number" name="quantity" value="1" min="1">
        <input type="submit" value="Add to cart">
    </form>

    <br>
    <a href="products.php?category=<?php echo urlencode($product['category']); ?>">Back to products</a>

</body>
</html>
