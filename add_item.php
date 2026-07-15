<?php
include 'config.php';

// Generate next Item ID (ITM001, ITM002, etc.)
$item_result = $conn->query("SELECT item_id FROM items ORDER BY item_id DESC LIMIT 1");
$last_item = $item_result->fetch_assoc();

if ($last_item) {
    $num = intval(substr($last_item['item_id'], 3)) + 1;
} else {
    $num = 1;
}
$next_item_id = 'ITM' . str_pad($num, 3, '0', STR_PAD_LEFT);

if (isset($_POST['save'])) {
    $id = $_POST['item_id'];
    $name = $_POST['item_name'];
    $cat = $_POST['category_id'];
    $sup = $_POST['supplier_id'];
    $qty = $_POST['quantity'];
    $reorder = $_POST['reorder_level'];

    if ($qty < 0 || $reorder < 0) {
        $error = "Quantity and Reorder Level cannot be negative.";
    } else {
        $conn->query("INSERT INTO items (item_id, item_name, category_id, supplier_id, quantity, reorder_level) VALUES 
            ('$id','$name','$cat','$sup',$qty,$reorder)");
        $success = "Item added successfully!";
        $num++;
        $next_item_id = 'ITM' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

// Fetch categories and suppliers for dropdowns
$categories_list = [];
$categories = $conn->query("SELECT * FROM categories");
while ($row = $categories->fetch_assoc()) {
    $categories_list[] = $row;
}

$suppliers_list = [];
$suppliers = $conn->query("SELECT * FROM suppliers");
while ($row = $suppliers->fetch_assoc()) {
    $suppliers_list[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Item - Inventory System</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@600;900&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #d2f0eaff, #075a53ff); /* same as home.php */
            color: #333;
            text-align: center;
        }
        .container {
            width: 80%;
            max-width: 600px;
            margin: 50px auto;
            background-color: rgba(255,255,255,0.9);
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        h2 {
            font-size: 42px;
            margin-bottom: 25px;
            color: #011c2eff; /* matches home.php title */
            font-weight: 900;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 30px;
            padding: 12px 25px;
            background-color: #ffffffcc;
            color: #03617eff; /* same as home.php button */
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
        }
        a.back-btn:hover {
            background-color: #03617eff;
            color: #fff;
            transform: translateY(-2px);
        }
        form {
            text-align: left;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            margin-top: 25px;
            background-color: #03617eff; /* same as buttons in home.php */
            color: #fff;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            border-radius: 30px;
        }
        button:hover {
            background-color: #013440;
            transform: translateY(-2px);
        }
        .message {
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 16px;
        }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Item</h2>
    <a href="items.php" class="back-btn">⬅</a>

    <?php if (isset($error)) echo "<p class='message error'>$error</p>"; ?>
    <?php if (isset($success)) echo "<p class='message success'>$success</p>"; ?>

    <form method="post">
        <label>Item ID:</label>
        <input type="text" name="item_id" value="<?= $next_item_id ?>" readonly>

        <label>Item Name:</label>
        <input type="text" name="item_name" required>

        <label>Category:</label>
        <select name="category_id" required>
            <option value="">--Select Category--</option>
            <?php foreach($categories_list as $cat) { ?>
                <option value="<?= $cat['category_id'] ?>"><?= $cat['category_name'] ?></option>
            <?php } ?>
        </select>

        <label>Supplier:</label>
        <select name="supplier_id" required>
            <option value="">--Select Supplier--</option>
            <?php foreach($suppliers_list as $sup) { ?>
                <option value="<?= $sup['supplier_id'] ?>"><?= $sup['supplier_name'] ?></option>
            <?php } ?>
        </select>

        <label>Quantity:</label>
        <input type="number" name="quantity" min="0" required>

        <label>Reorder Level:</label>
        <input type="number" name="reorder_level" min="0" required>

        <button type="submit" name="save">Save Item</button>
    </form>
</div>

</body>
</html>

