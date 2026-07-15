<?php
include 'config.php';
$result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories - Inventory System</title>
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
            color: #011c2eff; /* gradient-inspired dark color */
            font-weight: 900;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 30px;
            padding: 12px 20px;
            background-color: #ffffffcc; /* white with transparency */
            color: #03617eff; /* matches home.php color */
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
    <h2>Categories</h2>
    <a href="index.php" class="back-btn">⬅</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['category_id'] ?></td>
            <td><?= $row['category_name'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
