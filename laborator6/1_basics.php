<!DOCTYPE html>
<html>

<head>
    <title> Bazele HTML și PHP</title>
    <meta charset="UTF-8">
    <style>
        body{
            background-color: beige;
        }
        .page-title{
            text-align: center;
        }
        p {
            text-align: center;
        }
        p:hover {
            font-size: 20px;
        }
        form {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        input[type=text]{
            border: 2px solid red;
        }
       
    </style>
</head>

<body>
    <h1 class="page-title">Prima noastră pagină PHP</h1>

    <?php

        $nume = "John";
        $varsta = 25;

        echo "<p>Numele meu este $nume și am $varsta ani.</p>";
    ?>
    <form method="post" action="">
        <input type="text" name="nume_user" placeholder="Introdu numele">
        <input type="submit" value="Trimite">
    </form>
    <?php
        if (isset($_POST['nume_user'])) {
            echo "<p>Salut, " . $_POST['nume_user'] . "!</p>";
        }
    ?>
</body>

</html>