<?php
    session_start();

    $categories = ["horror", "comedy", "action"];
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
            echo "<p>Not logged in | <a href='login.php'>Login</a> | <a href='register.php'>Register</a></p>";
        }
        else {
            echo "<p>Logged in as: " . htmlspecialchars($_SESSION["username"])
                . " | <a href='cart.php'>Cart</a> | <a href='logout.php'>Logout</a></p>";
        }
    ?>

    <h2>Categories</h2>
    <ul>
        <?php foreach ($categories as $category) { ?>
            <li>
                <a href="products.php?category=<?php echo $category; ?>"><?php echo ucfirst($category); ?></a>
            </li>
        <?php } ?>
    </ul>

</body>
</html>
