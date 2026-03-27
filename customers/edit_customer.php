<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

// Fetch specific customer data
$stmt = mysqli_prepare($conn, "SELECT * FROM customers WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

// If the form is submitted
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update_stmt = mysqli_prepare($conn, "UPDATE customers SET name=?, phone=?, address=? WHERE id=?");
    mysqli_stmt_bind_param($update_stmt, "sssi", $name, $phone, $address, $id);
    mysqli_stmt_execute($update_stmt);

    header("Location: customer_list.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Customer</title>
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
            <h3>Edit Customer</h3>

            <form method="POST">
                
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>">
                </div>
                
                <button type="submit" name="update">Update Customer</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
