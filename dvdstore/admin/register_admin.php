<?php
    require_once "connect_db_admin.php";

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];

        if (empty($username) || empty($password)){
            $message = "All the fields are mandatory!";
        }
        else if (!preg_match('/^[a-zA-Z]+$/', $username)){
            $message = "Username may only contain letters!";
        }
        else{
            $stmt = $pdo->prepare(
                "SELECT id_admin FROM admins WHERE username = ?"
            );

            $stmt->execute([$username]);

            if ($stmt->rowCount() > 0)
            {
                $message = "Username does already existent!";
            }
            else
            {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    "INSERT INTO admins(username, password)
                    VALUES(?, ?)"
                );

                if ($stmt->execute([$username, $hashedPassword])){
                    $message = "Account created successfully!";
                }
                else{
                    $message = "An error has occured while creating an account!";
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Admin</title>
    <meta charset="UTF-8">
</head>
<body>

    <h2>Register Admin</h2>

    <form method="POST">

        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>

    </form>

    <p><?php echo $message; ?></p>

    <a href="login_admin.php">I have an account</a>

</body>
</html>