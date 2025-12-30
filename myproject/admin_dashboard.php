<?php
session_start();
include("dbconnect.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$qry = "SELECT * FROM appointments ORDER BY id DESC";
$result = mysqli_query($con, $qry);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f4f6f8;
            margin:0;
        }
        header{
            background:#2c3e50;
            color:#fff;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        a.btn{
            background:#27ae60;
            color:white;
            padding:8px 14px;
            text-decoration:none;
            border-radius:5px;
            margin-left:10px;
        }
        a.logout{
            background:#e74c3c;
        }
        .container{
            padding:25px;
        }
        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }
        th, td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
        }
        th{
            background:#34495e;
            color:white;
        }
        tr:hover{
            background:#f1f1f1;
        }
    </style>
</head>

<body>

<header>
    <h2>Admin Dashboard</h2>
    <div>
        <a href="export_excel.php" class="btn">⬇ Export Excel</a>
        <a href="logout.php" class="btn logout">Logout</a>
    </div>
</header>

<div class="container">
    <h3>Appointments Data</h3>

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
</div>

</body>
</html>
