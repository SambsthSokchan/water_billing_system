<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="header">
    <h2>Water Billing System</h2>
</div>

<div class="container">

<div class="sidebar">

<a href="dashboard.php" class="active">Dashboard</a>

<a href="customers/add_customer.php">Add Customer</a>

<a href="customers/customer_list.php">Customer List</a>

<a href="meter/meter_input.php">Input Water Meter</a>

<a href="reports/water_report.php">Water Bill Report</a>

<a href="logout.php">Logout</a>

</div>

<div class="content">

<div class="card">

<h3>Dashboard</h3>

<p>Welcome: <b><?php echo htmlspecialchars($_SESSION['user']); ?></b></p>

<p>This is Water Billing Management System.</p>

</div>

</div>

</div>

</body>
</html>