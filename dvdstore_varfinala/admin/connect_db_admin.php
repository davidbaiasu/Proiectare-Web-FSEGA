<?php
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'magazin2';
    try {
        $pdo = new PDO("mysql:host=$hostname;dbname=$db", $username, $password);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // echo 'Conectat la baza de date: ' . $db;

    } catch (PDOException $e) {
        echo 'Unable to connect to the database' . $e->getMessage();
        exit();
    }
?>