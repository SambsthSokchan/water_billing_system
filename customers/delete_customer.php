<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // First, delete related water bills to prevent foreign key errors
    $stmt_bills = mysqli_prepare($conn, "DELETE FROM water_meter WHERE customer_id=?");
    mysqli_stmt_bind_param($stmt_bills, "i", $id);
    mysqli_stmt_execute($stmt_bills);
    
    // Now delete the customer safely
    $stmt = mysqli_prepare($conn, "DELETE FROM customers WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    
    header("Location: customer_list.php?msg=deleted");
    exit();
}

header("Location: customer_list.php");
exit();
?>
