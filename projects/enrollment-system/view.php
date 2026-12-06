<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$record = false;
if ($id !== false && $id !== null && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Details</title>
    <style>
        body { margin: 0; padding: 25px; font-family: Arial, sans-serif; background: #f4f6f8; color: #222; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        p { padding: 10px; border-bottom: 1px solid #eee; }
        a { display: inline-block; padding: 10px 14px; margin-top: 15px; background: #1769aa; color: white; border-radius: 4px; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h1>Enrollment Details</h1>
    <?php if ($record): ?>
        <p><strong>ID:</strong> <?php echo e($record['id']); ?></p>
        <p><strong>Student Number:</strong> <?php echo e($record['student_number']); ?></p>
        <p><strong>Student Name:</strong> <?php echo e($record['student_name']); ?></p>
        <p><strong>Course:</strong> <?php echo e($record['course_name']); ?></p>
        <p><strong>Semester:</strong> <?php echo e($record['semester']); ?></p>
        <p><strong>Status:</strong> <?php echo e($record['status']); ?></p>
    <?php else: ?><p>Record not found.</p><?php endif; ?>
    <a href="index.php">Back to List</a>
</div>
</body>
</html>
