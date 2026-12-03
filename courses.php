<?php $pageTitle="Courses"; require "includes/header.php"; ?>
<h1>Courses & Departments</h1><div class="grid"><?php foreach(["B.A. – Bachelor of Arts","B.Com. – Bachelor of Commerce","B.Sc. – Bachelor of Science","M.A. – Master of Arts"] as $course): ?><div class="card"><h3><?= htmlspecialchars($course) ?></h3><p>For eligibility, subjects, seats and duration, contact the college admission office.</p></div><?php endforeach; ?></div>
<?php require "includes/footer.php"; ?>
