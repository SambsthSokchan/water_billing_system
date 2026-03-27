<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit;
}

// Initialize session array if it doesn't exist
if (!isset($_SESSION['pending_customers'])) {
    $_SESSION['pending_customers'] = [];
}

// Add customer to the session array
if(isset($_POST['add_to_array'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    
    $_SESSION['pending_customers'][] = [
        'name' => $name,
        'phone' => $phone,
        'address' => $address
    ];
}

// Enter all customers in the array into the database
if(isset($_POST['save_to_db'])){
    if(!empty($_SESSION['pending_customers'])) {
        $stmt = mysqli_prepare($conn, "INSERT INTO customers(name, phone, address) VALUES (?, ?, ?)");
        
        foreach($_SESSION['pending_customers'] as $customer) {
            mysqli_stmt_bind_param($stmt, "sss", $customer['name'], $customer['phone'], $customer['address']);
            mysqli_stmt_execute($stmt);
        }
        
        // Clear the array after saving
        $_SESSION['pending_customers'] = [];
        echo "<script>alert('All Customers Saved to Database Successfully!');</script>";
    } else {
        echo "<script>alert('No customers in the list to save!');</script>";
    }
}

// Clear the array
if(isset($_POST['clear_array'])){
    $_SESSION['pending_customers'] = [];
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Add Customer</title>
<link rel="stylesheet" href="../css/style.css">
<style>
    .customer-table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px;}
    .customer-table th, .customer-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    .customer-table th { background-color: #f2f2f2; }
    .btn-success { background-color: #28a745; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; }
    .btn-danger { background-color: #dc3545; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; }
    .btn-success:hover { background-color: #218838; }
    .btn-danger:hover { background-color: #c82333; }
    .action-buttons { display: flex; gap: 10px; }
</style>
</head>

<body>

<div class="header">
    <h2>Water Billing System</h2>
</div>

<div class="container">

<div class="sidebar">
    <a href="add_customer.php" class="active">Add Customer</a>
    <a href="customer_list.php">Customer List</a>
    <a href="../meter/meter_input.php">Input Water Meter</a>
    <a href="../reports/water_report.php">Water Bill Report</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">
    <div class="card">
        <h3>Add Customer to List</h3>
        <form method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address">
            </div>
            <button type="submit" name="add_to_array">Add to List</button>
        </form>

        <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

        <h3>Pending Customers List (Not Yet in Database)</h3>
        <table class="customer-table">
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
            </tr>
            <?php 
            if(!empty($_SESSION['pending_customers'])): 
                foreach($_SESSION['pending_customers'] as $index => $customer):
            ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                <td><?php echo htmlspecialchars($customer['address']); ?></td>
            </tr>
            <?php 
                endforeach;
            else:
            ?>
            <tr><td colspan="4" style="text-align: center;">No customers in list.</td></tr>
            <?php endif; ?>
        </table>

        <form method="POST" class="action-buttons">
            <button type="submit" name="save_to_db" class="btn-success">Enter into Database</button>
            <button type="submit" name="clear_array" class="btn-danger">Clear List</button>
        </form>
    </div>
</div>

</div>

</body>
</html>