<?php
session_start();
require_once 'DBController.php';

$product_id = $_GET['product_id'];

if(!isset($_SESSION['user_id'])){
    $_SESSION['pending_product'] = $product_id;
    header("Location: login.php");
    exit;
}

$db = new DBController();
$member_id = $_SESSION['user_id'];
$quantity = 1;

$query = "INSERT INTO tbl_cart (product_id, quantity, member_id) VALUES (?,?,?)";
$db->updateDB($query, [$product_id, $quantity, $member_id]);

header("Location: cart.php");
exit;
?>