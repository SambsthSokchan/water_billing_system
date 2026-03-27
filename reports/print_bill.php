<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])){
    echo "No bill selected.";
    exit;
}

$id = intval($_GET['id']);

// Fetch bill details
$sql = "SELECT wm.*, c.name FROM water_meter wm JOIN customers c ON wm.customer_id = c.id WHERE wm.id = $id";
$result = mysqli_query($conn, $sql);

if(!$result || mysqli_num_rows($result) == 0){
    echo "Bill not found.";
    exit;
}

$row = mysqli_fetch_assoc($result);

$previous = $row['previous_number'];
$new = $row['new_number'];
$amount = $new - $previous;

$l1 = min($amount,30);
$l2 = min(max($amount-30,0),5);
$l3 = min(max($amount-35,0),5);
$l4 = max($amount-40,0);

$total = ($l1*1000) + ($l2*1200) + ($l3*1500) + ($l4*2000);

?>
<!DOCTYPE html>
<html>
<head>
<title>Print Water Bill - <?php echo htmlspecialchars($row['name']); ?></title>
<style>
    body { font-family: sans-serif; padding: 20px; max-width: 600px; margin: auto; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
    .details { line-height: 1.6; }
    .total { font-weight: bold; font-size: 1.2em; border-top: 1px dashed #000; padding-top: 10px; margin-top: 20px; }
    
    @media print {
        .no-print { display: none; }
    }
</style>
</head>
<body onload="window.print()">

<div class="header">
    <h2>Water Billing System</h2>
    <h3>Invoice Receipt</h3>
</div>

<div class="details">
    <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
    <p><strong>Date:</strong> <?php echo date('Y-m-d H:i:s', strtotime($row['date'])); ?></p>
    <br>
    
    <p>Previous Number : <?php echo $previous; ?></p>
    <p>New Number : <?php echo $new; ?></p>
    <p>Water Usage : <?php echo $amount; ?> M3</p>
    
    <br>
    <p>Level1 : <?php echo $l1; ?> x 1000 = <?php echo ($l1*1000); ?> R</p>
    <p>Level2 : <?php echo $l2; ?> x 1200 = <?php echo ($l2*1200); ?> R</p>
    <p>Level3 : <?php echo $l3; ?> x 1500 = <?php echo ($l3*1500); ?> R</p>
    <p>Level4 : <?php echo $l4; ?> x 2000 = <?php echo ($l4*2000); ?> R</p>
</div>

<div class="total">
    <p>Total Price : <?php echo $total; ?> Riels</p>
</div>

<div class="no-print" style="margin-top: 30px; text-align: center;">
    <button onclick="window.print()" style="padding: 10px 20px;">Print Again</button>
    <button onclick="window.close()" style="padding: 10px 20px;">Close Window</button>
</div>

</body>
</html>
