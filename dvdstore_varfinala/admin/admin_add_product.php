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
        $image = trim($_POST["image"]);
        $descriere = trim($_POST["descriere"]);
        $price = trim($_POST["price"]);
        $quantity = trim($_POST["quantity"]);
        $category = $_POST["category"];

        if ($name == "" || $price == "" || $quantity == "" || $category == "") {

            $message = "Completeaza toate campurile.";
        } else if (!is_numeric($price) || $price <= 0) {

            $message = "Pret invalid.";
        } else if (!ctype_digit($quantity)) {

            $message = "Cantitate invalida.";
        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO products (name, image, descriere, price, quantity, category)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            if ($stmt->execute([$name, $image, $descriere, $price, $quantity, $category])) {

                header("Location: admin_home.php");
                exit();
            } else {

                $message = "Eroare la adaugarea produsului.";
            }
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
        <label>Imagine:</label><br>
        <input type="text" name="image"><br>
        <label>Descriere:</label><br>
        <textarea name="descriere" rows="4" cols="40"></textarea><br>
        <label>Pret:</label><br>
        <input type="number" step="0.01" name="price"><br>
        <label>Cantitate:</label><br>
        <input type="number" min="0" name="quantity"><br><br>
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
    <p><a href="admin_home.php">Home</a></p>

</body>
</html>