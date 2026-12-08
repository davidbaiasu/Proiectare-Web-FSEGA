<?php
session_start();
require_once 'DBController.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login_admin.php");
    exit;
}

$db = new DBController();
$product_id = $_GET['id'];

try{
    $db->updateDB("DELETE FROM tbl_cart WHERE product_id = ?", [$product_id]);
    $db->updateDB("DELETE FROM products WHERE id = ?", [$product_id]);

    header("Location: admin_home.php");
    exit;
}catch(Exception $e){
    echo "Filmul nu a putut fi sters: " . $e->getMessage();
    echo "<br><a href='admin_home.php'>Inapoi</a>";
}
?>