<?php
    session_start();

    if (!isset($_SESSION["id_admin"])) {
        header("Location: login_admin.php");
        exit();
    }

    require_once "connect_db_admin.php";

    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Home Admin</title>
</head>
<body>

    <h2>Welcome, <?php echo $_SESSION["username"]; ?></h2>
    <a href="add_product_admin.php">Add product</a>
    <span> | </span>
    <a href="logout_admin.php">Logout</a>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Category</th>
            <th></th>
            <th></th>
        </tr>
        <?php foreach ($products as $product) { ?>
            <tr>
                <td><?php echo $product["id_product"]; ?></td>
                <td><?php echo $product["name"]; ?></td>
                <td><?php echo $product["price"]; ?></td>
                <td><?php echo $product["quantity"]; ?></td>
                <td><?php echo $product["category"]; ?></td>
                <td>
                    <a href="edit_product_admin.php?id=<?php echo $product['id_product']; ?>">Edit</a>
                </td>
                <td>
                    <a href="delete_product_admin.php?id=<?php echo $product['id_product']; ?>">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table><br>
</body>
</html>