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



/*  الفلترة */
$filter = $_GET['filter'] ?? 'all';
if ($filter == 'done') {
    $sql = "SELECT * FROM tasks WHERE user_id=? AND status='done'";
} elseif ($filter == 'pending') {
    $sql = "SELECT * FROM tasks WHERE user_id=? AND status='pending'";
} else {
    $sql = "SELECT * FROM tasks WHERE user_id=?";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة المهام</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="overlay">
        <div class="container">
            <h1>📋 لوحة المهام</h1>
            
            <a href="logout.php">
                <button>تسجيل خروج</button></a><br><br>

                <a href="add-task.html">
                    <button type="button">➕ إضافة مهمة</button></a><br><br>
                    
                    <!-- الفلترة -->
                    <div class="filters">
                        <a href="dashboard.php?filter=all">
                            <button type="button">📋 الكل</button></a>
                            <a href="dashboard.php?filter=done">

                                <button type="button">✅ المكتملة</button></a>
                                <a href="dashboard.php?filter=pending">

                                    <button type="button">⏳ غير المكتملة</button></a></div>

                                    <!--  عرض المهام -->
                                      <?php if ($result->num_rows > 0) { ?>
                                      <?php while($task = $result->fetch_assoc()) { ?>
                                      <div class="task"><h5><?php echo $task['title']; ?></h5><div><a href="update-task.php?id=<?php echo $task['id']; ?>">
                                        <button>✔️</button></a>

                                        <a href="delete-task.php?id=<?php echo $task['id']; ?>"onclick="return confirm('هل تريد حذف المهمة؟');">
                                            <button>🗑️</button></a>
                                        </div>
                                    </div>
                                    
                                    <?php } ?>
                                    <?php } else { ?>
                                    <p>لا توجد مهام</p>
                                    <?php } ?>
                                </div>
                            </body>
                            </html>