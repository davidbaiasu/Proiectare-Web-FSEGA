<?php
session_start();
require_once 'DBController.php';
echo "<h2>Admin login</h2>";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new DBController();
    $query = "SELECT * FROM admins WHERE username = ?";
    $admin = $db->getDBResult($query, [$username]);

    if($admin && password_verify($password, $admin[0]['password'])){
        $_SESSION['admin_id'] = $admin[0]['id'];
        header("Location: admin_home.php");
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

