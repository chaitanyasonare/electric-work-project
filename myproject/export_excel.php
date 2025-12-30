<?php
session_start();
include("dbconnect.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=appointments.csv");

$output = fopen("php://output", "w");

/* Column headings */
fputcsv($output, ['ID','Customer Name','Mobile','Work Type','Address','Date']);

$qry = "SELECT * FROM appointments";
$result = mysqli_query($con, $qry);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['customer_name'],
        $row['mobile'],
        $row['work_type'],
        $row['address'],
        $row['appointment_date']
    ]);
}

fclose($output);
exit();
