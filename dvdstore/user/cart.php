<?php

session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: login_user.php");
    exit();
}

require_once "connect_db_user.php";

$id_user = $_SESSION["id_user"];

// Add to cart

if (isset($_GET["action"]) && $_GET["action"] == "add" && isset($_GET["id"])) {

    $id_product = $_GET["id"];

    $stmt = $pdo->prepare(
        "SELECT *
        FROM carts
        WHERE id_user = ? AND id_product = ?"
    );

    $stmt->execute([$id_user, $id_product]);

    $cartItem = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cartItem) {

        $stmt = $pdo->prepare(
            "UPDATE carts
             SET quantity = quantity + 1
             WHERE id_user = ? AND id_product = ?"
        );

        $stmt->execute([
            $id_user,
            $id_product
        ]);

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO carts(id_user, id_product, quantity)
             VALUES (?, ?, 1)"
        );

        $stmt->execute([
            $id_user,
            $id_product
        ]);
    }

    header("Location: cart.php");
    exit();
}

// Increase cart quantity

if (isset($_GET["action"]) && $_GET["action"] == "increase" && isset($_GET["id"])) {

    $id_cart = $_GET["id"];

    $stmt = $pdo->prepare(
        "UPDATE carts
         SET quantity = quantity + 1
         WHERE id_cart = ?"
    );

    $stmt->execute([$id_cart]);

    header("Location: cart.php");
    exit();
}

// Decrease cart quantity

if (isset($_GET["action"]) && $_GET["action"] == "decrease" && isset($_GET["id"])) {

    $id_cart = $_GET["id"];

    $stmt = $pdo->prepare(
        "SELECT quantity
         FROM carts
         WHERE id_cart = ?"
    );

    $stmt->execute([$id_cart]);

    $cartItem = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cartItem["quantity"] <= 1) {

        $stmt = $pdo->prepare(
            "DELETE FROM carts
             WHERE id_cart = ?"
        );

        $stmt->execute([$id_cart]);

    } else {

        $stmt = $pdo->prepare(
            "UPDATE carts
             SET quantity = quantity - 1
             WHERE id_cart = ?"
        );

        $stmt->execute([$id_cart]);
    }

    header("Location: cart.php");
    exit();
}

// Delete cart item

if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {

    $id_cart = $_GET["id"];

    $stmt = $pdo->prepare(
        "DELETE FROM carts
         WHERE id_cart = ?"
    );

    $stmt->execute([$id_cart]);

    header("Location: cart.php");
    exit();
}

// Clear cart

if (isset($_GET["action"]) && $_GET["action"] == "clear") {

    $stmt = $pdo->prepare(
        "DELETE FROM carts
         WHERE id_user = ?"
    );

    $stmt->execute([$id_user]);

    header("Location: cart.php");
    exit();
}

$stmt = $pdo->prepare(
    "SELECT
        carts.id_cart,
        products.name,
        products.price,
        carts.quantity
     FROM carts
     INNER JOIN products
     ON carts.id_product = products.id_product
     WHERE carts.id_user = ?"
);

$stmt->execute([$id_user]);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
</head>
<body>

<h2>Your Cart</h2>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Actions</th>
    </tr>

    <?php

    $grandTotal = 0;

    foreach ($products as $product) {
        $total = $product["price"] * $product["quantity"];
        $grandTotal += $total;
    ?>

    <tr>
        <td><?php echo htmlspecialchars($product["name"]); ?></td>
        <td><?php echo $product["price"]; ?></td>
        <td><?php echo $product["quantity"]; ?></td>
        <td><?php echo number_format($total, 2); ?></td>
        <td>
            <a href="cart.php?action=increase&id=<?php echo $product['id_cart']; ?>">Increase</a>
            |
            <a href="cart.php?action=decrease&id=<?php echo $product['id_cart']; ?>">Decrease</a>
            |
            <a href="cart.php?action=delete&id=<?php echo $product['id_cart']; ?>">Delete</a>
        </td>
    </tr>

    <?php } ?>
</table><br>

<strong>Cart Total:<?php echo number_format($grandTotal, 2); ?></strong><br><br>

<a href="index.php">Continue Shopping</a><br><br>
<a href="cart.php?action=clear">Clear Cart</a><br><br>
<a href="logout_user.php">Logout</a>

</body>
</html>