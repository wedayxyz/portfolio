<?php
require_once 'config.php';

$title = '';
$author = '';
$category = '';
$copies = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $copies = trim($_POST['copies'] ?? '');

    if ($title === '') {
        $errors[] = 'Book title is required.';
    } elseif (strlen($title) > 150) {
        $errors[] = 'Book title must not exceed 150 characters.';
    }

    if ($author === '') {
        $errors[] = 'Author is required.';
    } elseif (strlen($author) > 100) {
        $errors[] = 'Author must not exceed 100 characters.';
    }

    if ($category === '') {
        $errors[] = 'Category is required.';
    } elseif (strlen($category) > 50) {
        $errors[] = 'Category must not exceed 50 characters.';
    }

    if ($copies === '') {
        $errors[] = 'Number of copies is required.';
    } elseif (filter_var($copies, FILTER_VALIDATE_INT) === false || (int)$copies < 0) {
        $errors[] = 'Copies must be a whole number greater than or equal to zero.';
    }

    if (count($errors) === 0) {
        $sql = "INSERT INTO books (title, author, category, copies)
                VALUES (:title, :author, :category, :copies)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':category' => $category,
            ':copies' => (int)$copies
        ]);

        header('Location: index.php');
        exit;
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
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
    <h1>Add New Book</h1>

    <?php if (count($errors) > 0): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <label for="title">Book Title</label>
        <input type="text" id="title" name="title" maxlength="150" required value="<?php echo e($title); ?>">

        <label for="author">Author</label>
        <input type="text" id="author" name="author" maxlength="100" required value="<?php echo e($author); ?>">

        <label for="category">Category</label>
        <input type="text" id="category" name="category" maxlength="50" required value="<?php echo e($category); ?>">

        <label for="copies">Number of Copies</label>
        <input type="number" id="copies" name="copies" min="0" step="1" required value="<?php echo e($copies); ?>">

        <button type="submit">Save Book</button>
        <a href="index.php">Cancel</a>
    </form>
</div>
</body>
</html>