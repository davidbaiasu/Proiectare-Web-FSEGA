<?php
    session_start();
    require_once "connect_db_user.php";

    if (!isset($_GET["category"])) {
        header("Location: index.php");
        exit();
    }

    $category = $_GET["category"];

    $stmt = $pdo->prepare(
        "SELECT * FROM products
        WHERE category = ?"
    );

    $stmt->execute([$category]);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Products</title>
</head>
<body>

    <h2>Category: <?php echo htmlspecialchars(ucfirst($category)); ?></h2>

    <?php if (!empty($products)) { ?>

        <table border="1" cellpadding="10">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th></th>
            </tr>

            <?php foreach ($products as $product) { ?>
            <tr>
                <td><img src="images/<?php echo htmlspecialchars($product["image"] ?? ''); ?>" alt="Imagine" width="100"></td>
                <td><?php echo htmlspecialchars($product["name"]); ?></td>
                <td><?php echo $product["price"]; ?></td>
                <td>
                    <a href="product.php?id=<?php echo $product['id_product']; ?>">View product</a>
                </td>
            </tr>
            <?php } ?>
        </table>

    <?php } else { ?>
        <p>There are no products in this category.</p>
    <?php } ?>

    <br>
    <a href="index.php">Back to categories</a>

</body>
</html>
