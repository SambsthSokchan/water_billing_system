<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

$sql = "SELECT * FROM customers";
$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Customer List</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="header">
    <h2>Water Billing System</h2>
</div>

<div class="container">

    <div class="sidebar">
        <a href="add_customer.php">Add Customer</a>
        <a href="customer_list.php" class="active">Customer List</a>
        <a href="../meter/meter_input.php">Input Water Meter</a>
        <a href="../reports/water_report.php">Water Bill Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="content">
        <div class="card">
            <h3>Customer List</h3>

            <?php
            // Display error messages
            if (isset($_GET['error']) && $_GET['error'] == 'has_bills') {
                echo "<div class='alert alert-danger'><b>Cannot delete:</b> This customer has associated water bills. Please delete their bills first.</div>";
            }
            if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
                echo "<div class='alert alert-success'><b>Success:</b> Customer deleted successfully.</div>";
            }
            ?>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Address</th>
<th style="width: 15%;">Action</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

echo "<tr>";

echo "<td>".htmlspecialchars($row['id'])."</td>";
echo "<td>".htmlspecialchars($row['name'])."</td>";
echo "<td>".htmlspecialchars($row['phone'])."</td>";
echo "<td>".htmlspecialchars($row['address'])."</td>";
echo "<td>";
echo "<a href='edit_customer.php?id=".$row['id']."' class='btn btn-edit'>Edit</a> ";
echo "<a href='delete_customer.php?id=".$row['id']."' class='btn btn-delete'>Delete</a>";
echo "</td>";
echo "</tr>";

}

?>

            </table>
        </div>
    </div>
</div>

</body>
</html>