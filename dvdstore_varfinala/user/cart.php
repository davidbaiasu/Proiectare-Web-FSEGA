<?php

session_start();

if (!isset($_SESSION["id_user"])) {

    // retinem in sesiune produsul ales, ca sa fie adaugat in cos dupa login
    if (isset($_GET["action"]) && $_GET["action"] == "add" && isset($_GET["id"])) {
        $_SESSION["add_id"] = (int)$_GET["id"];
        $_SESSION["add_quantity"] = isset($_GET["quantity"]) ? (int)$_GET["quantity"] : 1;
    }

    header("Location: login.php");
    exit();
}

require_once "connect_db_user.php";

$id_user = $_SESSION["id_user"];

// Add to cart

if (isset($_GET["action"]) && $_GET["action"] == "add" && isset($_GET["id"])) {

    $id_product = $_GET["id"];
    $quantity = 1;

    if (isset($_GET["quantity"]) && (int)$_GET["quantity"] > 0) {
        $quantity = (int)$_GET["quantity"];
    }

    $stmt = $pdo->prepare(
        "SELECT *
        FROM tbl_cart
        WHERE id_member = ? AND product_id = ?"
    );

    $stmt->execute([$id_user, $id_product]);

    $cartItem = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cartItem) {

        $stmt = $pdo->prepare(
            "UPDATE tbl_cart
             SET quantity = quantity + ?
             WHERE id_member = ? AND product_id = ?"
        );

        $stmt->execute([
            $quantity,
            $id_user,
            $id_product
        ]);

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO tbl_cart(id_member, product_id, quantity)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $id_user,
            $id_product,
            $quantity
        ]);
    }

    header("Location: cart.php");
    exit();
}

// Update cart quantity (0 = stergere)

if (isset($_POST["action"]) && $_POST["action"] == "update" && isset($_POST["id"])) {

    $id_cart = $_POST["id"];
    $quantity = (int)$_POST["quantity"];

    if ($quantity <= 0) {

        $stmt = $pdo->prepare(
            "DELETE FROM tbl_cart
             WHERE id = ? AND id_member = ?"
        );

        $stmt->execute([$id_cart, $id_user]);

    } else {

        $stmt = $pdo->prepare(
            "UPDATE tbl_cart
             SET quantity = ?
             WHERE id = ? AND id_member = ?"
        );

        $stmt->execute([$quantity, $id_cart, $id_user]);
    }

    header("Location: cart.php");
    exit();
}

// Delete cart item

if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {

    $id_cart = $_GET["id"];

    $stmt = $pdo->prepare(
        "DELETE FROM tbl_cart
         WHERE id = ? AND id_member = ?"
    );

    $stmt->execute([$id_cart, $id_user]);

    header("Location: cart.php");
    exit();
}

// Clear cart

if (isset($_GET["action"]) && $_GET["action"] == "clear") {

    $stmt = $pdo->prepare(
        "DELETE FROM tbl_cart
         WHERE id_member = ?"
    );

    $stmt->execute([$id_user]);

    header("Location: cart.php");
    exit();
}

$stmt = $pdo->prepare(
    "SELECT
        tbl_cart.id AS id_cart,
        products.name,
        products.price,
        tbl_cart.quantity
     FROM tbl_cart
     INNER JOIN products
     ON tbl_cart.product_id = products.id_product
     WHERE tbl_cart.id_member = ?"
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
        <td>
            <form method="post" action="cart.php">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?php echo $product['id_cart']; ?>">
                <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" min="0">
                <input type="submit" value="Update">
            </form>
        </td>
        <td><?php echo number_format($total, 2); ?></td>
        <td>
            <a href="cart.php?action=delete&id=<?php echo $product['id_cart']; ?>">Delete</a>
        </td>
    </tr>

    <?php } ?>
</table><br>

<strong>Cart Total:<?php echo number_format($grandTotal, 2); ?></strong><br><br>

<a href="index.php">Continue Shopping</a><br><br>
<a href="cart.php?action=clear">Clear Cart</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>