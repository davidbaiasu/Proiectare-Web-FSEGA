<?php
    session_start();

    require_once "connect_db_user.php";

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE username = ?"
        );

        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])){
            $_SESSION["id_user"] = $user["id_user"];
            $_SESSION["username"] = $user["username"];

            // daca a apasat "Add to cart" inainte de login, produsul se adauga acum in cos
            if (isset($_SESSION["add_id"])) {
                $id = $_SESSION["add_id"];
                $quantity = $_SESSION["add_quantity"];

                unset($_SESSION["add_id"]);
                unset($_SESSION["add_quantity"]);

                header("Location: cart.php?action=add&id=$id&quantity=$quantity");
                exit();
            }

            header("Location: cart.php");
            exit();
        }
        else{
            $message = "Username or password are incorrect!";
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login user</title>
</head>
<body>

    <h2>Login user</h2>

    <form method="POST">

        <label>Username:</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>

    </form>

    <p><?php echo $message; ?></p>

    <a href="register.php">I don't have an account</a>

</body>
</html>