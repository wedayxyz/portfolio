<?php
require_once 'config.php';

$id = 0;
$student_number = '';
$student_name = '';
$course_name = '';
$semester = '';
$status = '';
$errors = [];
$record = false;
$allowedStatuses = ['Enrolled', 'Dropped'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id === null || $id <= 0) {
        $errors[] = 'Record not found.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
        if (!$record) { $errors[] = 'Record not found.'; }
    }
    $student_number = trim($_POST['student_number'] ?? '');
    $student_name = trim($_POST['student_name'] ?? '');
    $course_name = trim($_POST['course_name'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $status = $_POST['status'] ?? '';
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
    }
    if ($record) {
        $student_number = $record['student_number'];
        $student_name = $record['student_name'];
        $course_name = $record['course_name'];
        $semester = $record['semester'];
        $status = $record['status'];
    } else { $errors[] = 'Record not found.'; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    if ($student_number === '') { $errors[] = 'Student number is required.'; }
    elseif (strlen($student_number) > 30) { $errors[] = 'Student number must not exceed 30 characters.'; }
    if ($student_name === '') { $errors[] = 'Student name is required.'; }
    elseif (strlen($student_name) > 100) { $errors[] = 'Student name must not exceed 100 characters.'; }
    if ($course_name === '') { $errors[] = 'Course name is required.'; }
    elseif (strlen($course_name) > 100) { $errors[] = 'Course name must not exceed 100 characters.'; }
    if ($semester === '') { $errors[] = 'Semester is required.'; }
    elseif (strlen($semester) > 50) { $errors[] = 'Semester must not exceed 50 characters.'; }
    if (!in_array($status, $allowedStatuses, true)) { $errors[] = 'Choose a valid enrollment status.'; }

    if (count($errors) === 0) {
        $sql = "UPDATE enrollments
                SET student_number = :student_number, student_name = :student_name,
                    course_name = :course_name, semester = :semester, status = :status
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':student_number' => $student_number,
            ':student_name' => $student_name,
            ':course_name' => $course_name,
            ':semester' => $semester,
            ':status' => $status,
            ':id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Enrollment</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 25px; font-family: Arial, sans-serif; background: #f4f6f8; color: #222; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #bbb; border-radius: 4px; }
        button, a { display: inline-block; padding: 10px 14px; margin-top: 18px; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; }
        button { background: #1769aa; color: white; }
        a { background: #e8e8e8; color: #222; }
        .errors { background: #ffe6e6; color: #8a1717; padding: 12px 28px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Enrollment</h1>
    <?php if (count($errors) > 0): ?><ul class="errors"><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ($record): ?>
    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="<?php echo e($id); ?>">
        <label for="student_number">Student Number</label>
        <input type="text" id="student_number" name="student_number" maxlength="30" required value="<?php echo e($student_number); ?>">
        <label for="student_name">Student Name</label>
        <input type="text" id="student_name" name="student_name" maxlength="100" required value="<?php echo e($student_name); ?>">
        <label for="course_name">Course Name</label>
        <input type="text" id="course_name" name="course_name" maxlength="100" required value="<?php echo e($course_name); ?>">
        <label for="semester">Semester</label>
        <input type="text" id="semester" name="semester" maxlength="50" required value="<?php echo e($semester); ?>">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="Enrolled" <?php echo $status === 'Enrolled' ? 'selected' : ''; ?>>Enrolled</option>
            <option value="Dropped" <?php echo $status === 'Dropped' ? 'selected' : ''; ?>>Dropped</option>
        </select>
        <button type="submit">Update Enrollment</button>
        <a href="index.php">Cancel</a>
    </form>
    <?php else: ?><a href="index.php">Back to List</a><?php endif; ?>
</div>
</body>
</html>
