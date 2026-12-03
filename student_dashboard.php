<?php
require "config/database.php";if(session_status()===PHP_SESSION_NONE)session_start();if(empty($_SESSION["student_id"])){header("Location: login.php");exit;}
$stmt=$pdo->prepare("SELECT name,email,phone,course,created_at FROM students WHERE id=?");$stmt->execute([$_SESSION["student_id"]]);$student=$stmt->fetch();
$pageTitle="Student Dashboard";require "includes/header.php"; ?>
<h1>Student Dashboard</h1><div class="panel"><h2>Welcome, <?= htmlspecialchars($student["name"]??"Student") ?></h2><p><b>Email:</b> <?= htmlspecialchars($student["email"]??"") ?></p><p><b>Phone:</b> <?= htmlspecialchars($student["phone"]??"") ?></p><p><b>Course:</b> <?= htmlspecialchars($student["course"]??"") ?></p><p><b>Registered:</b> <?= htmlspecialchars($student["created_at"]??"") ?></p><a class="btn" href="logout.php">Logout</a></div>
<?php require "includes/footer.php"; ?>
