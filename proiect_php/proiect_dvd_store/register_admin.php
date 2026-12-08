<?php
require_once 'DBController.php';
echo '<h1>Inregistrare Admin</h1>';

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $db = new DBController();
    $query = "INSERT INTO admins (username, password) VALUES (?,?)";
    try{
        $db->updateDB($query, [$username, $password]);
        echo "Inregistrare reusita!";
    }catch(Exception $e){
        echo "Eroare la inregistrare: " . $e->getMessage();
    }
}
?>


<form method="POST">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Register</button>
</form>
