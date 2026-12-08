<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$cart_id = $_GET['cart_id'];
$member_id = $_SESSION['user_id'];

$query = "DELETE FROM tbl_cart WHERE id = ? AND member_id = ?";
$db->updateDB($query, [$cart_id, $member_id]);

header("Location: cart.php");
exit;
?>