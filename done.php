<?php
include 'db.php';
include 'jwt.php';

$user_id = verifyJWT($_COOKIE['token']);

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "UPDATE tasks 
            SET status = IF(status='done','pending','done') 
            WHERE id=? AND user_id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
?>