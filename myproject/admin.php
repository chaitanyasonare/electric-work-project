<?php
session_start();
include("dbconnect.php");

/* 🔐 Protect admin page */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* 📊 Fetch data from database (change table name if needed) */
$query = "SELECT * FROM appointments";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f8;
            padding:20px;
        }
        h2{
            text-align:center;
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
            background:#fff;
        }
        th, td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
        }
        th{
            background:#667eea;
            color:white;
        }
        tr:hover{
            background:#f1f1f1;
        }
        .logout{
            float:right;
            background:#e74c3c;
            color:#fff;
            padding:8px 15px;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>

<body>

<a href="logout.php" class="logout">Logout</a>

<h2>Welcome Admin : <?= $_SESSION['admin']; ?></h2>

<table>
    <tr>
        <th>ID</th>
        <th>Customer Name</th>
        <th>Mobile</th>
        <th>Work Type</th>
        <th>Address</th>
        <th>Date</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['customer_name']}</td>
                    <td>{$row['mobile']}</td>
                    <td>{$row['work_type']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['appointment_date']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No records found</td></tr>";
    }
    ?>
</table>

</body>
</html>
