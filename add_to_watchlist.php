<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user"];

// Check if it's a movie or show being added
if (isset($_POST["movie_id"])) {
    $item_id = $_POST["movie_id"];
    $item_type = 'movie';
} elseif (isset($_POST["show_id"])) {
    $item_id = $_POST["show_id"];
    $item_type = 'show';
} else {
    header("Location: main.php");
    exit;
}

// Prevent duplicate entries
$stmt = $pdo->prepare("SELECT * FROM watchlist WHERE user_id = ? AND item_id = ? AND item_type = ?");
$stmt->execute([$user_id, $item_id, $item_type]);

if ($stmt->rowCount() == 0) {
    $insert = $pdo->prepare("INSERT INTO watchlist (user_id, item_id, item_type) VALUES (?, ?, ?)");
    $insert->execute([$user_id, $item_id, $item_type]);
}

// Redirect back to the appropriate page
if ($item_type === 'movie') {
    header("Location: main.php");
} else {
    header("Location: shows.php");
}