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
<title>Input Water Meter</title>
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
        <a href="meter_input.php" class="active">Input Water Meter</a>
        <a href="../reports/water_report.php">Water Bill Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="content">
        <div class="card">
            <h3>Input Water Meter</h3>

            <form action="calculate_bill.php" method="POST">

                <div class="form-group">
                    <label>Customer</label>
                    <input type="text" list="customers" name="customer_name" id="customer_name" required autocomplete="off" placeholder="Type or select a customer...">
                    <datalist id="customers">
                    <?php
                    while($row=mysqli_fetch_assoc($result)){
                        echo "<option data-id='".$row['id']."' value='".htmlspecialchars($row['name'])."'></option>";
                    }
                    ?>
                    </datalist>
                    <input type="hidden" name="customer_id" id="customer_id" required>
                </div>

                <div class="form-group">
                    <label>Previous Number</label>
                    <input type="number" name="previous" id="previous" required>
                </div>

                <div class="form-group">
                    <label>New Number</label>
                    <input type="number" name="new" required>
                </div>

                <button type="submit">Calculate</button>

            </form>

            <?php if (!empty($_SESSION['pending_bills'])): ?>
            <div style="margin-top: 20px;">
                <h4>Pending Bills (<?= count($_SESSION['pending_bills']) ?> record<?= count($_SESSION['pending_bills']) > 1 ? 's' : '' ?>)</h4>
                <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
                    <thead style="background:#f0f0f0;">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Previous</th>
                            <th>New</th>
                            <th>Usage (M3)</th>
                            <th>L1</th>
                            <th>L2</th>
                            <th>L3</th>
                            <th>L4</th>
                            <th>Total (Riels)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($_SESSION['pending_bills'] as $i => $bill): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($bill['customer_name']) ?></td>
                            <td><?= $bill['previous'] ?></td>
                            <td><?= $bill['new'] ?></td>
                            <td><?= $bill['amount'] ?></td>
                            <td><?= $bill['l1'] * 1000 ?></td>
                            <td><?= $bill['l2'] * 1200 ?></td>
                            <td><?= $bill['l3'] * 1500 ?></td>
                            <td><?= $bill['l4'] * 2000 ?></td>
                            <td><b><?= number_format($bill['total']) ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="margin-top:12px; display:flex; gap:10px;">
                    <form action="save_bills.php" method="POST">
                        <button type="submit" style="background:#28a745; color:white; padding:8px 18px; border:none; border-radius:4px; cursor:pointer;">
                            Save All to Database
                        </button>
                    </form>
                    <form action="clear_pending.php" method="POST">
                        <button type="submit" style="background:#dc3545; color:white; padding:8px 18px; border:none; border-radius:4px; cursor:pointer;">
                            Clear All
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <script>
            function fetchPreviousNumber(customerId) {
                if (!customerId) return;
                
                var xhr = new XMLHttpRequest();
                xhr.open("GET", "get_previous_number.php?customer_id=" + customerId, true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById("previous").value = xhr.responseText.trim();
                    }
                };
                xhr.send();
            }

            // Listen for input changes to map name back to ID
            document.getElementById('customer_name').addEventListener('input', function() {
                var inputVal = this.value;
                var options = document.getElementById('customers').options;
                var customerId = '';
                
                for (var i = 0; i < options.length; i++) {
                    if (options[i].value === inputVal) {
                        customerId = options[i].getAttribute('data-id');
                        break;
                    }
                }
                
                document.getElementById('customer_id').value = customerId;
                
                // Fetch previous number when a valid customer is selected
                if (customerId) {
                    fetchPreviousNumber(customerId);
                } else {
                    document.getElementById('previous').value = '';
                }
            });
            </script>
        </div>
    </div>
</div>

</body>
</html>