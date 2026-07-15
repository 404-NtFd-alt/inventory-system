<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management System - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@600;900&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #d2f0eaff, #075a53ff); /* same as home.php */
            color: #333;
        }
        .container {
            width: 80%;
            max-width: 800px;
            margin: 50px auto;
            background-color: rgba(225, 250, 240, 0.9);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            text-align: center;
        }
        h1 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #011c2eff; /* gradient-inspired dark color */
            font-weight: 900;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }
        .home-link {
            display: inline-block;
            margin-bottom: 25px;
            font-size: 14px;
            color: #03617eff;
            text-decoration: none;
            background: #ffffffcc; /* white with transparency */
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: background 0.3s, color 0.3s, transform 0.2s;
        }
        .home-link:hover {
            background: #03617eff;
            color: #fff;
            transform: translateY(-2px);
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin: 15px 0;
        }
        a {
            display: block;
            padding: 15px;
            background-color: #03617eff; /* matches home.php text color */
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: background-color 0.3s, transform 0.2s;
        }
        a:hover {
            background-color: #034d5aff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Inventory Overview</h1>
    
    <!-- Back to Homepage Button -->
    <a href="home.php" class="home-link">←</a>

    <ul>
        <li><a href="categories.php">Categories</a></li>
        <li><a href="suppliers.php">Suppliers</a></li>
        <li><a href="items.php">View Items</a></li>
        <li><a href="add_item.php">Add Item</a></li>
        <li><a href="transactions.php">Transaction (INCOMING/ OUTGOING)</a></li>
        <li><a href="reports/low_stock.php">Low Stock Report</a></li>
        <li><a href="reports/monthly_usage.php">Monthly Usage Report</a></li>
    </ul>

</div>

</body>
</html>
