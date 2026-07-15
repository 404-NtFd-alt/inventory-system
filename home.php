<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management System for School Supplies</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@600;900&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #d2f0eaff, #075a53ff);
            text-align: center;
            color: #333;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background-color: rgba(83, 210, 233, 0.3);
            box-shadow: 0 4px 12px rgba(33, 3, 104, 0.3);
            gap: 20px; /* space between logos and text */
            flex-wrap: wrap; /* wrap on small screens */
        }

        header img {
            width: 150px; /* slightly bigger */
            height: auto;
        }

        .header-text {
            max-width: 800px;
        }

        .header-text h1 {
            font-weight: 900;
            font-size: 62px;
            background: linear-gradient(45deg, #011c2eff, #830979ff, #04145aff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.25);
            margin: 0;
        }

        .header-text p {
            font-size: 24px;
            font-weight: 600;
            margin-top: 10px;
            color: #03617eff;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }

        .members {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .member-box {
            background-color: rgba(132, 193, 204, 0.95);
            border: 2px solid #2c3e50;
            border-radius: 8px;
            padding: 10px 30px;
            width: 220px;
            font-size: 15px;
            font-weight: bold;
            color: #2c3e50;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .member-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }

        .btn-dashboard {
            display: inline-block;
            margin-top: 30px;
            padding: 18px 25px;
            background-color: #fff;
            color: #2c3e50;
            border-radius: 30px;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: background-color 0.3s, color 0.3s, transform 0.3s;
        }

        .btn-dashboard:hover {
            background-color: #2c3e50;
            color: #fff;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

<header>
    <img src="bicolcollege-removebg-preview (1).png" alt="Left Logo">
    <div class="header-text">
        <h1>Inventory Management System for School Supplies</h1>
        <p>Welcome to our system where it helps track school supplies efficiently!</p>
    </div>
    <img src="358128165_104543732708720_3985330444724219284_n-removebg-preview (1).png" alt="Right Logo">
</header>

<section>
    <h4>Members</h4>
    <div class="members">
        <div class="member-box">Kathlyn Ann F. Maggay</div>
        <div class="member-box">Rhea Borigas</div>
        <div class="member-box">Hannigirl Rodriguez</div>
        <div class="member-box">Dandale Abiad</div>
    </div>
</section>

<a href="index.php" class="btn-dashboard">→</a>

</body>
</html>
