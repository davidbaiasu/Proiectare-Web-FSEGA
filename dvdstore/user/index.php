<?php
    session_start();
    require_once "connect_db_user.php";

    $products = [];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $category = $_POST["category"];

        if ($category == "all") {

            $stmt = $pdo->query(
                "SELECT * FROM products"
            );

        } 
        else {

            $stmt = $pdo->prepare(
                "SELECT * FROM products
                WHERE category = ?"
            );

            $stmt->execute([$category]);
        }

        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>DVD Store</title>
</head>
<body>

    <h1>DVD Store</h1>
    <?php
        if (!isset($_SESSION["username"])) {
            echo "<p>Not logged in</p>";
        }
        else {
            echo "<p>Logged in as: "
                . htmlspecialchars($_SESSION["username"])
                . "</p>";
        }
    ?>  
    <form method="post">
        <label for="category">Choose a category:</label>
        <select name="category" id="category">
            <option value="all">All</option>
            <option value="horror">Horror</option>
            <option value="comedy">Comedy</option>
            <option value="action">Action</option>
        </select>
        <input type="submit" value="Search">
    </form>

    <br>

<?php if (!empty($products)) { ?>

    <table border="1">

        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th></th>
        </tr>

        <?php foreach ($products as $product) { ?>
        <tr>
            <td><?php echo htmlspecialchars($product["name"]); ?></td>
            <td><?php echo $product["price"]; ?></td>
            <td><?php echo htmlspecialchars($product["category"]); ?></td>
            <td>
                <a href="cart.php?action=add&id=<?php echo $product['id_product']; ?>">Add to cart</a>
            </td>
        </tr>
        <?php } ?>

    </table>

<?php } ?>

</body>
</html>