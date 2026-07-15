<?php
include 'config.php';
$result = $conn->query("SELECT * FROM suppliers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Suppliers - Inventory System</title>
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
            width: 85%;
            max-width: 900px;
            margin: 50px auto;
            background-color: rgba(255,255,255,0.9);
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        h2 {
            font-size: 42px;
            margin-bottom: 25px;
            color: #011c2eff; /* matches home.php title style */
            font-weight: 900;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 30px;
            padding: 12px 25px;
            background-color: #ffffffcc; /* semi-transparent white */
            color: #03617eff; /* same as home.php button color */
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: background 0.3s, color 0.3s, transform 0.2s;
        }
        a.back-btn:hover {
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
            background: #03617eff; /* matches buttons */
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f4f4f4;
        }
        tr:hover {
            background-color: #d1f0f0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Suppliers</h2>
    <a href="index.php" class="back-btn">⬅</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['supplier_id'] ?></td>
            <td><?= $row['supplier_name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['contact_number'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>

