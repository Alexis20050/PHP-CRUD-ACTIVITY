<?php
require 'db.php';
require 'functions.php';
session_start();

$id = $_GET['id'] ?? 0;

// Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    die("Transaction not found.");
}

// Initialize variables with existing data
$item = $data['item'];
$price = $data['price'];
$qty = $data['qty'];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = trim($_POST['item'] ?? '');
    $price = $_POST['price'] ?? 0;
    $qty = $_POST['qty'] ?? 0;

    // Validation
    if (empty($item)) {
        $errors[] = "Item name is required.";
    }
    if (!validate_number($price)) {
        $errors[] = "Price must be a non-negative number.";
    }
    if (!validate_number($qty)) {
        $errors[] = "Quantity must be a non-negative number.";
    }

    if (empty($errors)) {
        $total = compute_total($price, $qty);

        $sql = "UPDATE transactions SET item=:item, price=:price, qty=:qty, total=:total WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item' => $item,
            ':price' => $price,
            ':qty' => $qty,
            ':total' => $total,
            ':id' => $id
        ]);

        redirect('read.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Transaction</h2>

        <!-- Display validation errors -->
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post">
            <label for="item">Item:</label>
            <input type="text" name="item" id="item" 
                   value="<?= htmlspecialchars($item) ?>" required>

            <label for="price">Price:</label>
            <input type="number" step="0.01" name="price" id="price" 
                   value="<?= htmlspecialchars($price) ?>" required>

            <label for="qty">Quantity:</label>
            <input type="number" name="qty" id="qty" 
                   value="<?= htmlspecialchars($qty) ?>" required>

            <button type="submit">Update</button>
            <a href="read.php" class="btn-link">Cancel</a>
        </form>
    </div>
</body>
</html>