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
        echo "Product does not exist.";
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $stmt = $pdo->prepare(
            "DELETE FROM products WHERE id_product = ? LIMIT 1"
        );

        $stmt->execute([$id_product]);

        header("Location: home_admin.php");
        exit();
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete product</title>
</head>
<body>

    <h2>Delete confirmation</h2>

    <p>Produs: <strong><?php echo htmlspecialchars($product["name"]); ?></strong></p>
    <p>Are you sure you want to delete this product?</p>

    <form method="post">
        <input type="submit" value="Yes, delete it">
    </form><br>

    <a href="home_admin.php">No, go back home</a>

</body>
</html>