<?php
require_once 'DBController.php';

echo "<h2>Inregistrare client</h2>";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $db = new DBController();
    $query = "INSERT INTO users (username, password) VALUES (?,?)";
    try{
        $db->updateDB($query, [$username, $password]);
        echo "Inregistrare reusita! <a href='login.php'>Autentifica-te</a>";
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
<a href="login.php">Ai deja cont? Autentifica-te</a><br>
<a href="index.php">Inapoi la magazin</a>