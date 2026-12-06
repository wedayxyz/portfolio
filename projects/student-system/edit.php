<?php
require_once 'config.php';
$id = 0;
$student_number = '';
$full_name = '';
$email = '';
$course = '';
$year_level = '';
$errors = [];
$record = false;
$allowedYears = ['1', '2', '3', '4'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id === null || $id <= 0) { $errors[] = 'Record not found.'; }
    else {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
        if (!$record) { $errors[] = 'Record not found.'; }
    }
    $student_number = trim($_POST['student_number'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $year_level = $_POST['year_level'] ?? '';
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
    }
    if ($record) {
        $student_number = $record['student_number'];
        $full_name = $record['full_name'];
        $email = $record['email'];
        $course = $record['course'];
        $year_level = (string)$record['year_level'];
    } else { $errors[] = 'Record not found.'; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    if ($student_number === '') { $errors[] = 'Student number is required.'; }
    elseif (strlen($student_number) > 30) { $errors[] = 'Student number must not exceed 30 characters.'; }
    if ($full_name === '') { $errors[] = 'Full name is required.'; }
    elseif (strlen($full_name) > 100) { $errors[] = 'Full name must not exceed 100 characters.'; }
    if ($email === '') { $errors[] = 'Email is required.'; }
    elseif (strlen($email) > 100 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) { $errors[] = 'Enter a valid email address of no more than 100 characters.'; }
    if ($course === '') { $errors[] = 'Course is required.'; }
    elseif (strlen($course) > 100) { $errors[] = 'Course must not exceed 100 characters.'; }
    if (!in_array((string)$year_level, $allowedYears, true)) { $errors[] = 'Choose a year level from 1 to 4.'; }
    if (count($errors) === 0) {
        $sql = "UPDATE students SET student_number = :student_number, full_name = :full_name,
                email = :email, course = :course, year_level = :year_level WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':student_number' => $student_number, ':full_name' => $full_name,
            ':email' => $email, ':course' => $course, ':year_level' => (int)$year_level, ':id' => $id]);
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
    <title>Edit Student</title>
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
    <h1>Edit Student</h1>
    <?php if (count($errors) > 0): ?><ul class="errors"><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ($record): ?>
    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="<?php echo e($id); ?>">
        <label for="student_number">Student Number</label>
        <input type="text" id="student_number" name="student_number" maxlength="30" required value="<?php echo e($student_number); ?>">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" maxlength="100" required value="<?php echo e($full_name); ?>">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" required value="<?php echo e($email); ?>">
        <label for="course">Course</label>
        <input type="text" id="course" name="course" maxlength="100" required value="<?php echo e($course); ?>">
        <label for="year_level">Year Level</label>
        <select id="year_level" name="year_level" required>
            <option value="">Select year level</option>
            <?php foreach ($allowedYears as $year): ?><option value="<?php echo e($year); ?>" <?php echo (string)$year_level === $year ? 'selected' : ''; ?>><?php echo e($year); ?></option><?php endforeach; ?>
        </select>
        <button type="submit">Update Student</button>
        <a href="index.php">Cancel</a>
    </form>
    <?php else: ?><a href="index.php">Back to List</a><?php endif; ?>
</div>
</body>
</html>
