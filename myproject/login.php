
<?php
session_start();
include("dbconnect.php");

$error = "";   // ✅ ADD THIS LINE


if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $qry = "SELECT * FROM admins WHERE username='$username'";
    $result = mysqli_query($con, $qry);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if($password === $row['password']){
            $_SESSION['admin'] = $username;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Wrong password";
        }

    } else {
        $error = "Admin not found";
    }
}
?>




<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | Feedback & Complaint Portal</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body{
            margin:0;
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#667eea,#764ba2);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .login-container{
            background:#fff;
            width:420px;
            padding:30px;
            border-radius:14px;
            box-shadow:0 20px 40px rgba(0,0,0,0.3);
        }

        .portal-title{
            text-align:center;
            margin-bottom:10px;
        }

        .portal-title span{
            font-size:45px;
        }

        .portal-title h2{
            margin:5px 0;
        }

        p.subtitle{
            text-align:center;
            color:#777;
            font-size:14px;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:15px;
            border-radius:8px;
            border:1px solid #ccc;
            font-size:14px;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:20px;
            border:none;
            border-radius:8px;
            background:#667eea;
            color:#fff;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
        }

        button:hover{
            background:#764ba2;
        }

        .error{
            background:#f8d7da;
            color:#721c24;
            padding:10px;
            border-radius:6px;
            margin-top:10px;
            text-align:center;
        }

        .footer-text{
            margin-top:20px;
            text-align:center;
            font-size:13px;
            color:#666;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="portal-title">
        <span>🧑‍💼</span>
        <h2>Admin Login</h2>
        <p class="subtitle">Authorized access only</p>
    </div>

    <?php if ($error!="") { ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Admin Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>


    <div class="footer-text">
        Secure Complaint Management System
    </div>

</div>

</body>
</html>

