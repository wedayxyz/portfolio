<?php
require_once 'config.php';
$errors = [];
$record = false;
$id = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id === null || $id <= 0) { $errors[] = 'Record not found.'; }
    else {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
        if (!$record) { $errors[] = 'Record not found.'; }
        else {
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = :id");
            $stmt->execute([':id' => $id]);
            header('Location: index.php');
            exit;
        }
    }
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
    }
    if (!$record) { $errors[] = 'Record not found.'; }
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Booking</title>
    <style>
        body { margin: 0; padding: 25px; font-family: Arial, sans-serif; background: #f4f6f8; color: #222; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        .warning { padding: 14px; background: #fff1d6; border-radius: 4px; }
        button, a { display: inline-block; padding: 10px 14px; margin-top: 15px; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; }
        button { background: #b42323; color: white; }
        a { background: #e8e8e8; color: #222; }
        .errors { background: #ffe6e6; color: #8a1717; padding: 12px 28px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Delete Booking</h1>
    <?php if (count($errors) > 0): ?><ul class="errors"><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ($record): ?>
        <div class="warning">
            <p>Are you sure you want to delete this booking?</p>
            <p><strong>Guest Name:</strong> <?php echo e($record['guest_name']); ?></p>
            <p><strong>Room Number:</strong> <?php echo e($record['room_number']); ?></p>
            <p><strong>Check-in:</strong> <?php echo e($record['check_in']); ?></p>
            <p><strong>Check-out:</strong> <?php echo e($record['check_out']); ?></p>
        </div>
        <form method="POST" action="delete.php">
            <input type="hidden" name="id" value="<?php echo e($record['id']); ?>">
            <button type="submit">Confirm Delete</button>
            <a href="index.php">Cancel</a>
        </form>
    <?php else: ?><a href="index.php">Back to List</a><?php endif; ?>
</div>
</body>
</html>
