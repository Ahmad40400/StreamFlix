<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user"];
$item_id = $_POST["item_id"];
$item_type = $_POST["item_type"];

$stmt = $pdo->prepare("DELETE FROM watchlist WHERE user_id = ? AND item_id = ? AND item_type = ?");
$stmt->execute([$user_id, $item_id, $item_type]);

header("Location: watchlist.php");