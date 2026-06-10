<?php
include 'db.php';
include 'jwt.php';

if (!isset($_COOKIE['token'])) {
    header("Location: login.html");
    exit;
}

$user_id = verifyJWT($_COOKIE['token']);

if (!$user_id) {
    header("Location: login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $desc  = $_POST['description'];

    $sql = "INSERT INTO tasks (user_id, title, description, status) VALUES (?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $title, $desc);
    $stmt->execute();

    header("Location: dashboard.php");
}
?>