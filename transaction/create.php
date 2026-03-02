<?php
require 'db.php';
require 'functions.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = trim($_POST['item'] ?? '');
    $price = $_POST['price'] ?? 0;
    $qty = $_POST['qty'] ?? 0;

    // Server-side validation
    $errors = [];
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

        $sql = "INSERT INTO transactions (item, price, qty, total) VALUES (:item, :price, :qty, :total)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item' => $item,
            ':price' => $price,
            ':qty' => $qty,
            ':total' => $total
        ]);

        // Clear any old session data
        unset($_SESSION['errors'], $_SESSION['old']);
        redirect('read.php');
    } else {
        // Store errors and old input in session and redirect back to form
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = ['item' => $item, 'price' => $price, 'qty' => $qty];
        redirect('index.php');
    }
} else {
    // If someone tries to access create.php directly without POST, redirect to form
    redirect('index.php');
}
?>