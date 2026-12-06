<?php
require_once 'config.php';
$guest_name = '';
$room_number = '';
$check_in = '';
$check_out = '';
$errors = [];

function validDate($value) {
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guest_name = trim($_POST['guest_name'] ?? '');
    $room_number = trim($_POST['room_number'] ?? '');
    $check_in = trim($_POST['check_in'] ?? '');
    $check_out = trim($_POST['check_out'] ?? '');

    if ($guest_name === '') { $errors[] = 'Guest name is required.'; }
    elseif (strlen($guest_name) > 100) { $errors[] = 'Guest name must not exceed 100 characters.'; }
    if ($room_number === '') { $errors[] = 'Room number is required.'; }
    elseif (strlen($room_number) > 20) { $errors[] = 'Room number must not exceed 20 characters.'; }
    $checkInValid = validDate($check_in);
    $checkOutValid = validDate($check_out);
    if (!$checkInValid) { $errors[] = 'Enter a valid check-in date in YYYY-MM-DD format.'; }
    if (!$checkOutValid) { $errors[] = 'Enter a valid check-out date in YYYY-MM-DD format.'; }
    if ($checkInValid && $checkOutValid && $check_out <= $check_in) { $errors[] = 'Check-out date must be later than check-in date.'; }

    if (count($errors) === 0) {
        $sql = "INSERT INTO bookings (guest_name, room_number, check_in, check_out)
                VALUES (:guest_name, :room_number, :check_in, :check_out)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':guest_name' => $guest_name, ':room_number' => $room_number,
            ':check_in' => $check_in, ':check_out' => $check_out]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Booking</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 25px; font-family: Arial, sans-serif; background: #f4f6f8; color: #222; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #bbb; border-radius: 4px; }
        button, a { display: inline-block; padding: 10px 14px; margin-top: 18px; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; }
        button { background: #1769aa; color: white; }
        a { background: #e8e8e8; color: #222; }
        .errors { background: #ffe6e6; color: #8a1717; padding: 12px 28px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Add New Booking</h1>
    <?php if (count($errors) > 0): ?><ul class="errors"><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form method="POST" action="create.php">
        <label for="guest_name">Guest Name</label>
        <input type="text" id="guest_name" name="guest_name" maxlength="100" required value="<?php echo e($guest_name); ?>">
        <label for="room_number">Room Number</label>
        <input type="text" id="room_number" name="room_number" maxlength="20" required value="<?php echo e($room_number); ?>">
        <label for="check_in">Check-in Date</label>
        <input type="date" id="check_in" name="check_in" required value="<?php echo e($check_in); ?>">
        <label for="check_out">Check-out Date</label>
        <input type="date" id="check_out" name="check_out" required value="<?php echo e($check_out); ?>">
        <button type="submit">Save Booking</button>
        <a href="index.php">Cancel</a>
    </form>
</div>
</body>
</html>
