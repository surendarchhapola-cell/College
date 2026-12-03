<?php
require "config/database.php"; $pageTitle="Student Registration"; $error="";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $name=trim($_POST["name"]??""); $email=filter_var($_POST["email"]??"",FILTER_VALIDATE_EMAIL);
    $phone=trim($_POST["phone"]??""); $course=trim($_POST["course"]??""); $password=$_POST["password"]??"";
    if (!$name || !$email || !$course || strlen($password)<8) $error="Please complete all required fields. Password must be at least 8 characters.";
    else {
        try {$stmt=$pdo->prepare("INSERT INTO students(name,email,phone,course,password_hash) VALUES(?,?,?,?,?)");
            $stmt->execute([$name,$email,$phone,$course,password_hash($password,PASSWORD_DEFAULT)]);
            $success="Registration successful. You can now log in.";
        } catch(PDOException $e) {$error=$e->getCode()==="23000"?"This email is already registered.":"Could not register. Please try again.";}
    }
}
require "includes/header.php"; ?>
<div class="form-card"><h1>Student Registration</h1><?php if($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?><?php if(!empty($success)): ?><p class="alert"><?= htmlspecialchars($success) ?> <a href="login.php">Login</a></p><?php endif; ?>
<form method="post"><label>Full Name *</label><input name="name" required maxlength="120"><label>Email *</label><input type="email" name="email" required><label>Phone</label><input name="phone" maxlength="20"><label>Course *</label><select name="course" required><option value="">Select course</option><?php foreach(["B.A.","B.Com.","B.Sc.","M.A."] as $c): ?><option><?= $c ?></option><?php endforeach; ?></select><label>Password (minimum 8 characters) *</label><input type="password" name="password" minlength="8" required><button type="submit">Create Account</button></form></div>
<?php require "includes/footer.php"; ?>
