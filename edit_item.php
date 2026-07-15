<?php
include 'config.php';
$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['item_name'];
    $qty = $_POST['quantity'];
    $reorder = $_POST['reorder_level'];

    $conn->query("UPDATE items 
                  SET item_name='$name',
                      quantity=$qty,
                      reorder_level=$reorder
                  WHERE item_id='$id'");
    header("Location: items.php");
}

$item = $conn->query("SELECT * FROM items WHERE item_id='$id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            text-align: center;
            color: #333;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background-color: rgba(255,255,255,0.95);
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            font-size: 28px;
            color: #2c3e50;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
            margin-bottom: 25px;
        }
        label {
            display: block;
            text-align: left;
            font-weight: bold;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            padding: 12px 25px;
            background-color: #2c3e50;
            color: #fff;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }
        button:hover {
            background-color: #34495e;
            transform: translateY(-2px);
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 20px;
            background-color: #2c3e50;
            color: #fff;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
        }
        a.back-btn:hover {
            background-color: #34495e;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Item</h2>
    <a href="items.php" class="back-btn">⬅</a>
    <form method="post">
        <label>Item Name:</label>
        <input type="text" name="item_name" value="<?= htmlspecialchars($item['item_name']) ?>" required>

        <label>Quantity:</label>
        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0" required>

        <label>Reorder Level:</label>
        <input type="number" name="reorder_level" value="<?= $item['reorder_level'] ?>" min="0" required>

        <button name="update">Update Item</button>
    </form>
</div>
</body>
</html>

