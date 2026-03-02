<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add New Transaction</h2>

        <!-- Display validation errors if any -->
        <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($_SESSION['errors'] as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>

        <form method="post" action="create.php">
            <label for="item">Item:</label>
            <input type="text" name="item" id="item" 
                   value="<?= isset($_SESSION['old']['item']) ? htmlspecialchars($_SESSION['old']['item']) : '' ?>" required>

            <label for="price">Price:</label>
            <input type="number" step="0.01" name="price" id="price" 
                   value="<?= isset($_SESSION['old']['price']) ? htmlspecialchars($_SESSION['old']['price']) : '' ?>" required>

            <label for="qty">Quantity:</label>
            <input type="number" name="qty" id="qty" 
                   value="<?= isset($_SESSION['old']['qty']) ? htmlspecialchars($_SESSION['old']['qty']) : '' ?>" required>

            <button type="submit">Save Transaction</button>
        </form>
        <br>
        <a href="read.php" class="btn-link">View All Transactions</a>
    </div>
</body>
</html>
<?php
// Clear old input after displaying
unset($_SESSION['old']);
?>