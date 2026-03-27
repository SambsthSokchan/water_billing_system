<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

// Join customers and meter readings
$sql = "SELECT wm.id, c.name, wm.previous_number, wm.new_number, wm.date
        FROM water_meter wm
        JOIN customers c ON wm.customer_id = c.id
        ORDER BY wm.date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Water Bill Report</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="header">
    <h2>Water Billing System</h2>
</div>

<div class="container">
    <div class="sidebar">
        <a href="../customers/add_customer.php">Add Customer</a>
        <a href="../customers/customer_list.php">Customer List</a>
        <a href="../meter/meter_input.php">Input Water Meter</a>
        <a href="water_report.php" class="active">Water Bill Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="content">
        <div class="card">
            <h3>Water Bill Report</h3>

            <?php
            // Display success message
            if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
                echo "<div class='alert alert-success'><b>Success:</b> Bill record deleted successfully.</div>";
            }
            ?>

<table>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Previous Number</th>
<th>New Number</th>
<th>Usage (M3)</th>
<th>Level1</th>
<th>Level2</th>
<th>Level3</th>
<th>Level4</th>
<th>Total (Riels)</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)) {
    $previous = $row['previous_number'];
    $new = $row['new_number'];
    $amount = $new - $previous;

    // Calculate tier
    $l1 = min($amount,30);
    $l2 = min(max($amount-30,0),5);
    $l3 = min(max($amount-35,0),5);
    $l4 = max($amount-40,0);

    $total = ($l1*1000) + ($l2*1200) + ($l3*1500) + ($l4*2000);

    echo "<tr>";
    echo "<td>".htmlspecialchars($row['id'])."</td>";
    echo "<td>".htmlspecialchars($row['name'])."</td>";
    echo "<td>".htmlspecialchars($previous)."</td>";
    echo "<td>".htmlspecialchars($new)."</td>";
    echo "<td>".$amount."</td>";
    echo "<td>".$l1."</td>";
    echo "<td>".$l2."</td>";
    echo "<td>".$l3."</td>";
    echo "<td>".$l4."</td>";
    echo "<td>".$total."</td>";
    echo "<td>".date('Y-m-d H:i:s', strtotime($row['date']))."</td>";
    echo "<td>";
    echo "<a href='delete_bill.php?id=".$row['id']."' class='btn btn-delete'>Delete</a> ";
    echo "<button onclick='printBill(".$row['id'].")' class='btn'>Print</button>";
    echo "</td>";
    echo "</tr>";
}
?>

            </table>
        </div>
    </div>
</div>

<script>
function printBill(id) {
    // Open a new window for printing the specific bill
    var printWindow = window.open('print_bill.php?id=' + id, '_blank');
}
</script>

</body>
</html>