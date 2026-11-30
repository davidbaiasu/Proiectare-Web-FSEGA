<?php
    session_start();

    if (!isset($_SESSION["id_admin"])) {
        header("Location: login_admin.php");
        exit();
    }

    require_once "connect_db_admin.php";

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = trim($_POST["name"]);
        $price = $_POST["price"];
        $quantity = $_POST["quantity"];
        $category = $_POST["category"];

        if (!empty($name) && !empty($price) && !empty($quantity) && !empty($category)) {

            $stmt = $pdo->prepare(
                "INSERT INTO products (name, price, quantity, category)
                VALUES (?, ?, ?, ?)"
            );

            if ($stmt->execute([$name, $price, $quantity, $category])) {

                header("Location: home_admin.php");
                exit();
            } else {

                $message = "Eroare la adaugarea produsului.";
            }
        } else {

            $message = "Completeaza toate campurile.";
        }
    }
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Adauga produs</title>
</head>
<body>
    <h2>Adauga produs</h2>

    <form method="post">
        <label>Nume produs:</label><br>
        <input type="text" name="name"><br>
        <label>Pret:</label><br>
        <input type="number" name="price"><br>
        <label>Cantitate:</label><br>
        <input type="number" name="quantity"><br><br>
        <label for="category">Category:</label>
        <select name="category" id="category">
            <option value="horror">horror</option>
            <option value="comedy">comedy</option>
            <option value="action">action</option>
        </select>
        <br><br>
        <input type="submit" value="Add"><br>
    </form>

    <p><?php echo $message; ?></p>
    <p><a href="home_admin.php">Home</a></p>

</body>
</html>