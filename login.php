<?php
require "config/database.php"; if(session_status()===PHP_SESSION_NONE)session_start(); $error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){$email=filter_var($_POST["email"]??"",FILTER_VALIDATE_EMAIL);$password=$_POST["password"]??"";
$stmt=$pdo->prepare("SELECT id,name,password_hash FROM students WHERE email=?");$stmt->execute([$email]);$s=$stmt->fetch();
if($s && password_verify($password,$s["password_hash"])){session_regenerate_id(true);$_SESSION["student_id"]=$s["id"];$_SESSION["student_name"]=$s["name"];header("Location: student_dashboard.php");exit;}else $error="Invalid email or password.";}
$pageTitle="Student Login";require "includes/header.php"; ?>
<div class="form-card"><h1>Student Login</h1><?php if($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button>Login</button></form><p>New student? <a href="register.php">Register here</a></p></div>
<?php require "includes/footer.php"; ?>
