<?php
include 'config.php';

// Generate next Transaction ID (TRX001, TRX002, etc.)
$trx_result = $conn->query("SELECT transaction_id FROM transactions ORDER BY transaction_id DESC LIMIT 1");
$last_trx = $trx_result->fetch_assoc();

if ($last_trx) {
    $num = intval(substr($last_trx['transaction_id'], 3)) + 1;
} else {
    $num = 1;
}
$next_trx_id = 'TRX' . str_pad($num, 3, '0', STR_PAD_LEFT);

if (isset($_POST['save'])) {
    $id = $_POST['transaction_id'];
    $item = $_POST['item_id'];
    $type = $_POST['transaction_type'];
    $qty = $_POST['quantity'];
    $date = $_POST['transaction_date'];

    // Prevent negative stock for OUT
    if ($type == 'OUT') {
        $current = $conn->query("SELECT quantity FROM items WHERE item_id='$item'")->fetch_assoc();
        if ($qty > $current['quantity']) {
            $error = "Cannot remove more than current stock ($current[quantity])";
        }
    }

    if (!isset($error)) {
        $conn->query("INSERT INTO transactions (transaction_id, item_id, transaction_type, quantity, transaction_date) 
                      VALUES ('$id','$item','$type',$qty,'$date')");

        if ($type == 'IN') {
            $conn->query("UPDATE items SET quantity = quantity + $qty WHERE item_id='$item'");
        } else {
            $conn->query("UPDATE items SET quantity = quantity - $qty WHERE item_id='$item'");
        }

        $success = "Transaction saved successfully!";
        $num++;
        $next_trx_id = 'TRX' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

// Fetch items for dropdown
$items_list = [];
$result = $conn->query("SELECT * FROM items");
while ($row = $result->fetch_assoc()) {
    $items_list[] = $row;
}

// Fetch all transactions for display
$transactions = $conn->query("
    SELECT t.*, i.item_name 
    FROM transactions t
    JOIN items i ON t.item_id = i.item_id
    ORDER BY t.transaction_date DESC, t.transaction_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transactions - Inventory System</title>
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
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            background-color: rgba(255,255,255,0.9);
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        h2 {
            font-size: 42px;
            color: #011c2eff; /* same as home.php headings */
            margin-bottom: 25px;
            font-weight: 900;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 25px;
            padding: 12px 25px;
            background-color: #ffffffcc;
            color: #03617eff; /* same as home.php buttons */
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
            margin-bottom: 40px;
        }
        label {
            display: block;
            font-weight: bold;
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
            margin-top: 20px;
            background-color: #03617eff; /* same as home.php buttons */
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
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            font-size: 16px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #03617eff;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f4f4f4;
        }
        tr:hover {
            background-color: #d1f0f0;
        }
        .message {
            font-weight: bold;
            margin-bottom: 15px;
        }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<div class="container">
    <h2>New Transaction</h2>
    <a href="index.php" class="back-btn">⬅</a>

    <?php if (isset($error)) echo "<p class='message error'>$error</p>"; ?>
    <?php if (isset($success)) echo "<p class='message success'>$success</p>"; ?>

    <form method="post">
        <label>Transaction ID:</label>
        <input type="text" name="transaction_id" value="<?= $next_trx_id ?>" readonly>

        <label>Item:</label>
        <select name="item_id" required>
            <option value="">--Select Item--</option>
            <?php foreach($items_list as $i) { ?>
                <option value="<?= $i['item_id'] ?>"><?= $i['item_name'] ?> (Stock: <?= $i['quantity'] ?>)</option>
            <?php } ?>
        </select>

        <label>Type:</label>
        <select name="transaction_type" required>
            <option value="IN">IN</option>
            <option value="OUT">OUT</option>
        </select>

        <label>Quantity:</label>
        <input type="number" name="quantity" min="1" required>

        <label>Date:</label>
        <input type="date" name="transaction_date" required>

        <button type="submit" name="save">Save Transaction</button>
    </form>

    <h2>Transaction History</h2>
    <table>
        <tr>
            <th>Transaction ID</th>
            <th>Item</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Date</th>
        </tr>
        <?php if ($transactions->num_rows > 0): ?>
            <?php while($row = $transactions->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['transaction_id'] ?></td>
                    <td><?= $row['item_name'] ?></td>
                    <td><?= $row['transaction_type'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['transaction_date'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align:center;">No transactions yet.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
