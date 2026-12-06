<?php
require_once 'config.php';
$id = 0;
$product_name = '';
$category = '';
$price = '';
$stock = '';
$errors = [];
$record = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id === null || $id <= 0) { $errors[] = 'Record not found.'; }
    else {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
        if (!$record) { $errors[] = 'Record not found.'; }
    }
    $product_name = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
    }
    if ($record) {
        $product_name = $record['product_name'];
        $category = $record['category'];
        $price = number_format((float)$record['price'], 2, '.', '');
        $stock = $record['stock'];
    } else { $errors[] = 'Record not found.'; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    if ($product_name === '') { $errors[] = 'Product name is required.'; }
    elseif (strlen($product_name) > 100) { $errors[] = 'Product name must not exceed 100 characters.'; }
    if ($category === '') { $errors[] = 'Category is required.'; }
    elseif (strlen($category) > 50) { $errors[] = 'Category must not exceed 50 characters.'; }
    if ($price === '') { $errors[] = 'Price is required.'; }
    elseif (!preg_match('/^\d+(?:\.\d{1,2})?$/', $price) || (float)$price > 99999999.99) { $errors[] = 'Price must be nonnegative and have no more than two decimal places.'; }
    if ($stock === '') { $errors[] = 'Stock is required.'; }
    elseif (!preg_match('/^\d+$/', $stock) || (float)$stock > 2147483647) { $errors[] = 'Stock must be a whole number greater than or equal to zero.'; }

    if (count($errors) === 0) {
        $sql = "UPDATE products SET product_name = :product_name, category = :category,
                price = :price, stock = :stock WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':product_name' => $product_name, ':category' => $category,
            ':price' => $price, ':stock' => (int)$stock, ':id' => $id]);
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
    <title>Edit Product</title>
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
    <h1>Edit Product</h1>
    <?php if (count($errors) > 0): ?><ul class="errors"><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ($record): ?>
    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="<?php echo e($id); ?>">
        <label for="product_name">Product Name</label>
        <input type="text" id="product_name" name="product_name" maxlength="100" required value="<?php echo e($product_name); ?>">
        <label for="category">Category</label>
        <input type="text" id="category" name="category" maxlength="50" required value="<?php echo e($category); ?>">
        <label for="price">Price</label>
        <input type="number" id="price" name="price" min="0" step="0.01" required value="<?php echo e($price); ?>">
        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" min="0" step="1" required value="<?php echo e($stock); ?>">
        <button type="submit">Update Product</button>
        <a href="index.php">Cancel</a>
    </form>
    <?php else: ?><a href="index.php">Back to List</a><?php endif; ?>
</div>
</body>
</html>

