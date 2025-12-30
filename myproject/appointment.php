<?php
include("dbconnect.php"); // Make sure $con is correct
$success = false;
$error = "";

if(isset($_POST["regbt"]))
{
    $cn = mysqli_real_escape_string($con, $_POST["customer_name"]);
    $mb = mysqli_real_escape_string($con, $_POST["mobile"]);
    $adr = mysqli_real_escape_string($con, $_POST["address"]);
    $wt = mysqli_real_escape_string($con, $_POST["work_type"]);
    $ad = mysqli_real_escape_string($con, $_POST["appointment_date"]);

    $qry = "INSERT INTO appointments (customer_name, mobile, address, work_type, appointment_date)
            VALUES ('$cn', '$mb', '$adr', '$wt', '$ad')";

    if(mysqli_query($con, $qry)){
        $success = true;
    } else {
        $error = "Failed to book appointment. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sonare Electric Work | Appointment Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <?php if($success){ ?>
    <!-- Redirect after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=index.php">
    <?php } ?>

    <style>
        body{
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card{
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .card-header{
            background: #ffc107;
            color: #000;
            font-weight: bold;
            text-align: center;
            font-size: 1.4rem;
            border-radius: 15px 15px 0 0;
        }
        .btn-custom{
            background: #28a745;
            color: #fff;
            font-weight: 600;
            border-radius: 30px;
        }
        .btn-custom:hover{
            background: #218838;
        }
        .form-control{
            border-radius: 30px;
        }
        .footer-text{
            text-align: center;
            margin-top: 15px;
            font-size: 0.9rem;
            color: #666;
        }
        .success-msg{
            text-align:center;
            background:#d4edda;
            color:#155724;
            padding:15px;
            border-radius:10px;
            margin-bottom:15px;
        }
        .error-msg{
            text-align:center;
            background:#f8d7da;
            color:#721c24;
            padding:15px;
            border-radius:10px;
            margin-bottom:15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if($success){ ?>
                <div class="success-msg">
                    <h4>Booking Successful!</h4>
                    <p>You will be redirected to the home page in 3 seconds...</p>
                </div>
            <?php } elseif($error!=""){ ?>
                <div class="error-msg">
                    <p><?= $error ?></p>
                </div>
            <?php } ?>
            <div class="card">
                <div class="card-header">
                    🔌 Sonare Electric Work
                </div>
                <div class="card-body">
                    <p class="text-center mb-4">Book an Electric Fitting Appointment</p>

                    <form method="post">
                        <div class="form-group">
                            <input type="text" name="customer_name" class="form-control" placeholder="Customer Name" required>
                        </div>

                        <div class="form-group">
                            <input type="tel" name="mobile" class="form-control" placeholder="Mobile Number" pattern="[0-9]{10}" title="Enter 10 digit mobile number" required>
                        </div>

                        <div class="form-group">
                            <textarea name="address" class="form-control" rows="3" placeholder="Work Address" required></textarea>
                        </div>

                        <div class="form-group">
                            <select name="work_type" class="form-control" required>
                                <option value="">Select Work Type</option>
                                <option>New Wiring</option>
                                <option>Fan / Light Fitting</option>
                                <option>Switch Board Repair</option>
                                <option>Short Circuit Issue</option>
                                <option>Other Electrical Work</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <input type="date" name="appointment_date" id="appointmentDate" class="form-control" required>
                        </div>

                        <button type="submit" name="regbt" class="btn btn-custom btn-block">Book Appointment</button>
                    </form>
                </div>
            </div>

            <div class="footer-text">
                © 2025 Sonare Electric Work | Reliable & Professional Service
            </div>
        </div>
    </div>
</div>

<script>
    const dateInput = document.getElementById('appointmentDate');
    const today = new Date();
    const todayISO = today.toISOString().split('T')[0];
    dateInput.setAttribute('min', todayISO);

    dateInput.addEventListener('change', function () {
        const selectedDate = new Date(this.value);
        const day = selectedDate.getDay(); // 0 = Sunday
        if (day === 0) {
            alert('Sunday is an off day. Please select another date.');
            this.value = '';
        }
    });
</script>

</body>
</html>
