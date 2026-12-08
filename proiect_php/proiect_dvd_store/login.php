<?php
session_start();
require_once 'DBController.php';

echo "<h2>Autentificare client</h2>";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new DBController();
    $query = "SELECT * FROM users WHERE username = ?";
    $user = $db->getDBResult($query, [$username]);

    if($user && password_verify($password, $user[0]['password'])){
        $_SESSION['user_id'] = $user[0]['id'];

        if(isset($_SESSION['pending_product'])){
            $query = "INSERT INTO tbl_cart (product_id, quantity, member_id) VALUES (?,?,?)";
            $db->updateDB($query, [$_SESSION['pending_product'], 1, $_SESSION['user_id']]);
            unset($_SESSION['pending_product']);
            header("Location: cart.php");
            exit;
        }

        header("Location: index.php");
        exit;
    }else{
        echo "Invalid username or password";
    }
}
?>

<form method="POST">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
<a href="register.php">Nu ai cont? Inregistreaza-te</a><br>
<a href="index.php">Inapoi la magazin</a>