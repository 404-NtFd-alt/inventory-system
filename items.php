<?php
include 'config.php';

// Fetch items with category and supplier names
$result = $conn->query("
    SELECT i.*, c.category_name, s.supplier_name
    FROM items i
    JOIN categories c ON i.category_id = c.category_id
    JOIN suppliers s ON i.supplier_id = s.supplier_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Items List - Inventory System</title>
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
            max-width: 1000px;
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
        a.button {
            display: inline-block;
            margin: 10px 10px 30px 10px;
            padding: 12px 25px;
            background-color: #ffffffcc; /* semi-transparent white */
            color: #03617eff; /* same as home.php button */
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: background 0.3s, color 0.3s, transform 0.2s;
        }
        a.button:hover {
            background-color: #03617eff;
            color: #fff;
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 15px 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #03617eff; /* same as buttons */
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f4f4f4;
        }
        tr:hover {
            background-color: #d1f0f0;
        }
        td a {
            color: #03617eff; /* match buttons */
            text-decoration: none;
            font-weight: bold;
        }
        td a:hover {
            color: #013440;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Items List</h2>
    <a href="index.php" class="button">⬅</a>
    <a href="add_item.php" class="button">Add New Item</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Supplier</th>
            <th>Quantity</th>
            <th>Reorder Level</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['item_id'] ?></td>
            <td><?= $row['item_name'] ?></td>
            <td><?= $row['category_name'] ?></td>
            <td><?= $row['supplier_name'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['reorder_level'] ?></td>
            <td>
                <a href="edit_item.php?id=<?= $row['item_id'] ?>">Edit</a> | 
                <a href="delete_item.php?id=<?= $row['item_id'] ?>" onclick="return confirm('Delete this item?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>

