<?php
    session_start();

    require_once "connect_db_admin.php";

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];

        $stmt = $pdo->prepare(
            "SELECT * FROM admins WHERE username = ?"
        );

        $stmt->execute([$username]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin["password"])){
            $_SESSION["id_admin"] = $admin["id_admin"];
            $_SESSION["username"] = $admin["username"];

            header("Location: admin_home.php");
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
    <title>Login Admin</title>
</head>
<body>

    <h2>Login Admin</h2>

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

    <a href="register_admin.php">I don't have an account</a>

</body>
</html>