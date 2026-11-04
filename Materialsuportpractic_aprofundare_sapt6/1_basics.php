<!DOCTYPE html>
<html>
<head>
 <title> Bazele HTML și PHP</title>
 <meta charset="UTF-8">
</head>
<body>
 <h1>Prima noastră pagină PHP</h1>

 <?php
 // Variabile simple
 $nume = "John";
 $varsta = 25;

 // Afișare folosind HTML și PHP
 echo "<p>Numele meu este $nume și am $varsta ani.</p>";
 ?>
 <!-- Formular basic -->
 <form method="post" action="">
 <input type="text" name="nume_user" placeholder="Introdu numele">
 <input type="submit" value="Trimite">
 </form>
 <?php
 if(isset($_POST['nume_user'])) {
 echo "<p>Salut, " . $_POST['nume_user'] . "!</p>";
 }
 ?>
</body>
</html>