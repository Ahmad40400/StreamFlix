<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $genre = $_POST["genre"];
    $rating = $_POST["rating"];
    $trailer_link = $_POST["trailer_link"];

    $poster = "default.jpg";
    if (isset($_FILES["poster"]) && $_FILES["poster"]["name"] != "") {
        $poster = basename($_FILES["poster"]["name"]);
        move_uploaded_file($_FILES["poster"]["tmp_name"], "images/" . $poster);
    }

    $stmt = $pdo->prepare("INSERT INTO movies (title, description, genre, rating, poster, trailer_link) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $genre, $rating, $poster, $trailer_link]);

    echo "<script>alert('Movie added successfully!'); window.location='add_movie.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Movie - StreamFlix</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
<div class="container mt-5">
    <h2>Add New Movie</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" class="form-control my-2" placeholder="Movie Title" required>
        <textarea name="description" class="form-control my-2" placeholder="Movie Description" required></textarea>
        <input type="text" name="genre" class="form-control my-2" placeholder="Genre" required>
        <input type="number" step="0.1" name="rating" class="form-control my-2" placeholder="Rating out of 10" required>
        <input type="url" name="trailer_link" class="form-control my-2" placeholder="YouTube Trailer URL" required>
        <label class="form-label">Poster Image:</label>
        <input type="file" name="poster" class="form-control my-2" required>
        <button type="submit" class="btn btn-success mt-3">Add Movie</button>
    </form>
</div>
</body>
</html>
