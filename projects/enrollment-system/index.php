<?php
require_once 'config.php';

$sql = "SELECT * FROM enrollments ORDER BY id DESC";
$stmt = $pdo->query($sql);
$records = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Information System</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 25px; font-family: Arial, sans-serif; background: #f4f6f8; color: #222; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        h1 { margin-top: 0; }
        a, button { display: inline-block; padding: 8px 12px; margin: 2px; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .add { background: #1769aa; color: white; }
        .home-link { background: #e8e8e8; color: #222; }
        .view { background: #e7f1ff; color: #174d80; }
        .edit { background: #fff1cc; color: #765300; }
        .delete { background: #ffe1e1; color: #9b2020; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 11px; text-align: left; }
        th { background: #f0f2f4; }
        .empty { padding: 18px; background: #f7f7f7; margin-top: 20px; }
        @media (max-width: 700px) { .container { padding: 15px; overflow-x: auto; } body { padding: 10px; } }
    </style>

</head>
<body>
<div class="container">
    <h1>Enrollment Information System</h1>
    <a class="home-link" href="../../index.html#projects">← Back</a>
    <a class="add" href="create.php">+ Add New Enrollment</a>

    <?php if (count($records) > 0): ?>
        <table>
            <tr><th>ID</th><th>Student Number</th><th>Student Name</th><th>Course</th><th>Semester</th><th>Status</th><th>Actions</th></tr>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td><?php echo e($record['id']); ?></td>
                    <td><?php echo e($record['student_number']); ?></td>
                    <td><?php echo e($record['student_name']); ?></td>
                    <td><?php echo e($record['course_name']); ?></td>
                    <td><?php echo e($record['semester']); ?></td>
                    <td><?php echo e($record['status']); ?></td>
                    <td>
                        <a class="view" href="view.php?id=<?php echo e($record['id']); ?>">View</a>
                        <a class="edit" href="edit.php?id=<?php echo e($record['id']); ?>">Edit</a>
                        <a class="delete" href="delete.php?id=<?php echo e($record['id']); ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="empty">No records found.</p>
    <?php endif; ?>

</div>
</body>
</html>
